<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Unified search service with a pluggable driver.
 *
 *  - driver = database (default): PostgreSQL ILIKE — zero infrastructure.
 *  - driver = elasticsearch:     queries an Elasticsearch instance over HTTP
 *    (no new composer dependency). Falls back to the database driver when ES
 *    is unreachable so the app never hard-fails.
 *
 * Set SEARCH_DRIVER=database|elasticsearch and, for ES,
 * ELASTICSEARCH_HOST=http://host:9200 in .env.
 */
class SearchService
{
    public function __construct(private readonly string $driver = '') {}

    public function driver(): string
    {
        return $this->driver ?: (string) config('services.search.driver', 'database');
    }

    /**
     * Search patients by name / UHID / phone. Returns Patient models.
     */
    public function patients(string $query, int $limit = 10): \Illuminate\Support\Collection
    {
        $query = trim($query);
        if ($query === '') {
            return collect();
        }

        if ($this->driver() === 'elasticsearch' && $this->esReachable()) {
            $ids = $this->esSearch('patients', $query, $limit);
            if ($ids->isNotEmpty()) {
                return \App\Models\Patient::whereIn('id', $ids)
                    ->orderByRaw('array_position(ARRAY[' . $ids->implode(',') . ']::bigint[], id)')
                    ->get();
            }
        }

        return $this->dbPatients($query, $limit);
    }

    /**
     * Search doctors by name / specialization.
     */
    public function doctors(string $query, int $limit = 10): \Illuminate\Support\Collection
    {
        $query = trim($query);
        if ($query === '') {
            return collect();
        }

        $like = \Illuminate\Support\Facades\DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';

        return \App\Models\Doctor::query()
            ->where('name', $like, "%{$query}%")
            ->orWhere('specialization', $like, "%{$query}%")
            ->active()
            ->limit($limit)
            ->get();
    }

    private function dbPatients(string $query, int $limit)
    {
        $like = \Illuminate\Support\Facades\DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';

        return \App\Models\Patient::query()
            ->where('name', $like, "%{$query}%")
            ->orWhere('uhid', $like, "%{$query}%")
            ->orWhere('phone', $like, "%{$query}%")
            ->orderBy('id', 'desc')
            ->limit($limit)
            ->get();
    }

    private function esSearch(string $index, string $query, int $limit): \Illuminate\Support\Collection
    {
        try {
            $response = Http::timeout(3)->get($this->esUrl() . '/' . $index . '/_search', [
                'q' => $query,
                'size' => $limit,
                '_source' => 'id',
            ]);

            if ($response->failed()) {
                return collect();
            }

            return collect($response->json('hits.hits', []))
                ->pluck('_source.id')
                ->map(fn ($id) => (int) $id);
        } catch (\Throwable $e) {
            Log::warning('Elasticsearch search failed: ' . $e->getMessage());
            return collect();
        }
    }

    private function esReachable(): bool
    {
        if ($this->esUrl() === '') {
            return false;
        }
        try {
            return Http::timeout(2)->get($this->esUrl())->successful();
        } catch (\Throwable) {
            return false;
        }
    }

    private function esUrl(): string
    {
        return rtrim((string) config('services.search.elasticsearch_host', ''), '/');
    }
}
