<?php

namespace App\Services;

use App\Models\SequenceDefinition;
use Illuminate\Support\Facades\DB;

/**
 * Generates automatic running numbers (e.g. L26000001) from sequence_definitions.
 *
 * The counter resets yearly by default and the numeric portion is zero-padded to
 * the configured length. Example: prefix "L", length 8, yearly reset -> L26000001.
 */
class LabNumberService
{
    /**
     * Generate the next number for a sequence definition (by name or entity).
     *
     * @param string $identifier sequence name or entity key (e.g. 'lab_order')
     */
    public function next(string $identifier, ?int $departmentId = null): string
    {
        return DB::transaction(function () use ($identifier, $departmentId) {
            $definition = SequenceDefinition::query()
                ->where('active', true)
                ->where(fn ($q) => $q->where('name', $identifier)->orWhere('entity', $identifier))
                ->when($departmentId, fn ($q) => $q
                    ->where(fn ($q2) => $q2->whereNull('department_id')->orWhere('department_id', $departmentId)))
                ->orderByRaw('CASE WHEN department_id IS NOT NULL THEN 0 ELSE 1 END')
                ->lockForUpdate()
                ->first();

            // Fallback: derive/upsert a default lab_order sequence
            if (!$definition) {
                $definition = SequenceDefinition::firstOrCreate(
                    ['entity' => 'lab_order', 'name' => 'Lab Order Number'],
                    [
                        'prefix'       => 'L',
                        'length'       => 8,
                        'step'         => 1,
                        'next_value'   => 1,
                        'reset_period' => 'yearly',
                        'active'       => true,
                    ]
                );
            }

            $this->rollIfDue($definition);

            $value  = $definition->next_value;
            $prefix = $definition->prefix ?? '';
            $suffix = $definition->suffix ?? '';
            $padded = str_pad((string) $value, $definition->length, '0', STR_PAD_LEFT);

            $definition->increment('next_value', $definition->step);

            return $prefix . $padded . $suffix;
        });
    }

    /**
     * Reset the counter when the configured reset period has elapsed.
     */
    private function rollIfDue(SequenceDefinition $definition): void
    {
        $key = match ($definition->reset_period) {
            'daily'   => now()->format('Ymd'),
            'monthly' => now()->format('Ym'),
            'yearly'  => now()->format('Y'),
            default   => null,
        };

        if ($key === null) {
            return;
        }

        if ($definition->reset_key !== $key) {
            $definition->update([
                'next_value' => 1,
                'reset_key'  => $key,
            ]);
        }
    }

    /**
     * Preview the next number without consuming it (for UI hints).
     */
    public function preview(string $identifier): string
    {
        $definition = SequenceDefinition::where('active', true)
            ->where(fn ($q) => $q->where('name', $identifier)->orWhere('entity', $identifier))
            ->first()
            ?? SequenceDefinition::where('entity', 'lab_order')->first();

        if (!$definition) {
            return 'L00000001';
        }

        $value = $definition->next_value;
        return ($definition->prefix ?? '') . str_pad((string) $value, $definition->length, '0', STR_PAD_LEFT) . ($definition->suffix ?? '');
    }
}
