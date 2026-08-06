<?php

namespace App\Services;

use App\Models\Finding;
use App\Models\LabOrder;
use App\Models\Sample;
use App\Models\TestParameter;
use Illuminate\Support\Collection;

/**
 * Population analytics engine — ML-style algorithms applied across ALL
 * patient reports (not a single patient):
 *
 *  - distributionStats:  mean / median / std-dev / percentiles / IQR for every
 *                        numeric parameter across the whole population.
 *  - outliers:           IQR fence + modified z-score (MAD-based) detection,
 *                        surfaced per parameter with patient context.
 *  - abnormalRates:      abnormal + critical rate per department and per test,
 *                        the population-level "quality" signals.
 *  - tatAnalysis:        turnaround-time breakdown by workflow stage
 *                        (collection → entry → verification → dispatch),
 *                        including per-department averages and SLA breach rate.
 *  - volumeTrend:        test volume per day (last N days) for workload/trend.
 *  - riskDistribution:   how the population splits across the ClinicalInsights
 *                        risk levels (Low / Moderate / High / Critical).
 *  - departmentPerformance: aggregate of the above per department.
 *
 * Every algorithm is deterministic and explainable — no black boxes.
 */
class PopulationAnalyticsService
{
    /** @var array<string, array> request-scoped cache for heavy computations */
    private array $cache = [];

    public function __construct(
        private readonly ClinicalInsightsService $insights = new ClinicalInsightsService()
    ) {
    }

    /**
     * Quick overview card numbers for the analytics dashboard.
     *
     * @return array{orders: int, samples: int, findings: int, abnormal: int,
     *               critical: int, avg_tat_hours: ?float, patients: int}
     */
    public function overview(): array
    {
        // SQLite stores booleans as 0/1, PostgreSQL stores true/false — the
        // portable form is `CASE WHEN abnormal THEN ...` which works on both.
        $findings = Finding::query()
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN abnormal THEN 1 ELSE 0 END) as abnormal')
            ->selectRaw("SUM(CASE WHEN flag IN ('Critical','Critical High','Critical Low') THEN 1 ELSE 0 END) as critical")
            ->first();

        return [
            'orders'      => LabOrder::count(),
            'samples'     => Sample::count(),
            'findings'    => (int) ($findings->total ?? 0),
            'abnormal'    => (int) ($findings->abnormal ?? 0),
            'critical'    => (int) ($findings->critical ?? 0),
            'patients'    => \App\Models\Patient::count(),
            'avg_tat_hours' => $this->tatAnalysis()['avg_total_hours'],
        ];
    }

    /**
     * Population statistics per numeric parameter.
     *
     * @return Collection<int, array{
     *   parameter: TestParameter, test_name: string, department: ?string,
     *   count: int, mean: ?float, median: ?float, std_dev: ?float,
     *   p25: ?float, p75: ?float, iqr: ?float, min: ?float, max: ?float,
     *   abnormal_rate: float, critical_rate: float
     * }>
     */
    public function distributionStats(int $minObservations = 2): Collection
    {
        $parameters = TestParameter::query()
            ->with('test.department')
            ->where('is_header', false)
            ->get();

        $ids = $parameters->pluck('id')->all();

        // Batch-load numeric values once, grouped by parameter (kills N+1).
        $numeric = Finding::query()
            ->whereIn('test_parameter_id', $ids)
            ->whereNotNull('result_value')
            ->where('result_value', '!=', '')
            ->get(['test_parameter_id', 'result_value'])
            ->groupBy('test_parameter_id');

        // Single-pass abnormal/critical/total counts per parameter.
        $counts = Finding::query()
            ->whereIn('test_parameter_id', $ids)
            ->selectRaw('test_parameter_id, COUNT(*) as total, '
                . 'SUM(CASE WHEN abnormal THEN 1 ELSE 0 END) as abnormal, '
                . "SUM(CASE WHEN flag IN ('Critical','Critical High','Critical Low') THEN 1 ELSE 0 END) as critical")
            ->groupBy('test_parameter_id')
            ->get()
            ->keyBy('test_parameter_id');

        $rows = $parameters->map(function (TestParameter $param) use ($numeric, $counts) {
            $values = collect($numeric->get($param->id, collect()))
                ->map(fn ($f) => filter_var($f->result_value, FILTER_VALIDATE_FLOAT))
                ->filter(fn ($v) => $v !== false)
                ->values();

            if ($values->isEmpty()) {
                return null;
            }

            $stats = $this->statistics($values->all());
            $c = $counts->get($param->id);
            $total = max(1, (int) ($c->total ?? 0));

            return [
                'parameter'      => $param,
                'test_name'      => $param->test?->name ?? '—',
                'department'     => $param->test?->department?->name ?? null,
                'count'          => $values->count(),
                'mean'           => $stats['mean'],
                'median'         => $stats['median'],
                'std_dev'        => $stats['std_dev'],
                'p25'            => $stats['p25'],
                'p75'            => $stats['p75'],
                'iqr'            => $stats['iqr'],
                'min'            => $stats['min'],
                'max'            => $stats['max'],
                'abnormal_rate'  => round((int) ($c->abnormal ?? 0) / $total * 100, 1),
                'critical_rate'  => round((int) ($c->critical ?? 0) / $total * 100, 1),
            ];
        })->filter()->filter(fn ($r) => $r['count'] >= $minObservations)
          ->sortByDesc(fn ($r) => $r['count'])->values();

        return $rows;
    }

    /**
     * Outlier detection using two independent methods:
     *  - IQR fences (robust, non-parametric)
     *  - modified z-score with MAD (robust to outliers themselves)
     *
     * @param int $minObservations minimum sample size before flagging
     * @return Collection<int, array{
     *   parameter: TestParameter, test_name: string, value: float, flag: string,
     *   method: string, patient: string, uhid: string, lab_no: string, date: ?string
     * }>
     */
    public function outliers(int $minObservations = 5): Collection
    {
        $out = collect();

        foreach (TestParameter::with('test.department')->where('is_header', false)->get() as $param) {
            $numeric = Finding::query()
                ->where('test_parameter_id', $param->id)
                ->whereNotNull('result_value')
                ->where('result_value', '!=', '')
                ->with(['sample.labOrder.patient'])
                ->get()
                ->map(fn ($f) => ['f' => $f, 'v' => filter_var($f->result_value, FILTER_VALIDATE_FLOAT)])
                ->filter(fn ($r) => $r['v'] !== false)
                ->values();

            if ($numeric->count() < $minObservations) {
                continue;
            }

            $values = $numeric->pluck('v')->all();
            $stats = $this->statistics($values);
            $iqr = $stats['iqr'];
            if ($iqr === null || $iqr <= 0) {
                continue;
            }
            $lowerFence = $stats['p25'] - 1.5 * $iqr;
            $upperFence = $stats['p75'] + 1.5 * $iqr;

            // Modified z-score (MAD-based)
            $median = $stats['median'];
            $mad = $this->medianAbsoluteDeviation($values);
            $madScaled = $mad * 1.4826; // consistency constant for normality
            $zThreshold = 3.5;

            foreach ($numeric as $row) {
                $finding = $row['f'];
                $value = $row['v'];
                $reason = [];

                if ($value < $lowerFence || $value > $upperFence) {
                    $reason[] = 'IQR fence';
                }
                if ($madScaled > 0 && abs($value - $median) / $madScaled >= $zThreshold) {
                    $reason[] = 'z-score 3.5σ';
                }
                if (empty($reason)) {
                    continue;
                }

                $out->push([
                    'parameter' => $param,
                    'test_name' => $param->test?->name ?? '—',
                    'value'     => $value,
                    'flag'      => $finding->flag ?? 'Normal',
                    'method'    => implode(' + ', $reason),
                    'patient'   => $finding->sample->labOrder->patient->name ?? '—',
                    'uhid'      => $finding->sample->labOrder->patient->uhid ?? '—',
                    'lab_no'    => $finding->sample->labOrder->lab_no ?? '—',
                    'date'      => $finding->entered_at?->format('Y-m-d') ?? $finding->sample->labOrder->bill_date?->format('Y-m-d'),
                ]);
            }
        }

        return $out->sortByDesc(fn ($r) => abs($r['value']))->take(100)->values();
    }

    /**
     * Abnormal/critical rate per department (and per test).
     *
     * @return Collection<int, array{name: string, total: int, abnormal: int,
     *                               critical: int, abnormal_rate: float, critical_rate: float}>
     */
    public function abnormalRates(): Collection
    {
        $depts = collect();

        foreach (\App\Models\TestDepartment::with('tests.parameters')->get() as $dept) {
            $paramIds = $dept->tests->flatMap->parameters->pluck('id')->unique()->all();
            if (empty($paramIds)) {
                continue;
            }

            $total = Finding::whereIn('test_parameter_id', $paramIds)->count();
            if ($total === 0) {
                continue;
            }

            $abnormal = Finding::whereIn('test_parameter_id', $paramIds)->where('abnormal', true)->count();
            $critical = Finding::whereIn('test_parameter_id', $paramIds)
                ->whereIn('flag', ['Critical', 'Critical High', 'Critical Low'])->count();

            $depts->push([
                'name'          => $dept->name,
                'total'         => $total,
                'abnormal'      => $abnormal,
                'critical'      => $critical,
                'abnormal_rate' => round($abnormal / $total * 100, 1),
                'critical_rate' => round($critical / $total * 100, 1),
            ]);
        }

        return $depts->sortByDesc('abnormal_rate')->values();
    }

    /**
     * Turnaround-time analysis per workflow stage.
     *
     * Stages: bill → collection → entry → verification → dispatch.
     * Returns averages (hours), p95, and SLA breach rate (SLA default 24h).
     *
     * @return array{avg_total_hours: ?float, p95_total_hours: ?float, sla_hours: int,
     *               sla_breach_rate: float, stage_averages: array<string, ?float>,
     *               per_department: Collection<int, array{name: string, avg_total_hours: ?float, samples: int}>}
     */
    public function tatAnalysis(int $slaHours = 24): array
    {
        // Memoize per request — overview() and the dashboard both call this.
        $cacheKey = 'tat:' . $slaHours;
        if (isset($this->cache[$cacheKey])) {
            return $this->cache[$cacheKey];
        }

        $orders = LabOrder::query()
            ->with(['samples.test.department', 'samples.findings' => fn ($q) => $q->whereNotNull('entered_at')->orderBy('entered_at')])
            ->with(['samples.verifications' => fn ($q) => $q->orderBy('verified_at')])
            ->with(['dispatches' => fn ($q) => $q->orderBy('dispatched_at')])
            ->get();

        $totals = [];
        $stageCollect = [
            'bill_to_collect'    => [],
            'collect_to_entry'   => [],
            'entry_to_verify'    => [],
            'verify_to_dispatch' => [],
        ];
        $perDept = [];

        foreach ($orders as $order) {
            $bill = $order->bill_date;
            if (!$bill) {
                continue;
            }

            foreach ($order->samples as $sample) {
                $collect = $sample->collected_at;
                $entry = $sample->findings->first()?->entered_at;
                $verify = $sample->verifications->first()?->verified_at;
                $dispatch = $order->dispatches->first()?->dispatched_at;

                $this->pushHours($stageCollect['bill_to_collect'], $bill, $collect);
                $this->pushHours($stageCollect['collect_to_entry'], $collect, $entry);
                $this->pushHours($stageCollect['entry_to_verify'], $entry, $verify);
                $this->pushHours($stageCollect['verify_to_dispatch'], $verify, $dispatch);

                if ($entry && $bill) {
                    $totals[] = max(0, $bill->diffInHours($entry));
                }

                $deptName = $sample->test?->department?->name ?? 'General';
                $perDept[$deptName][] = $entry && $bill ? max(0, $bill->diffInHours($entry)) : null;
            }
        }

        $avgTotal = $this->average($totals);

        return $this->cache[$cacheKey] = [
            'avg_total_hours'  => $avgTotal,
            'p95_total_hours'  => $this->percentile($totals, 95),
            'sla_hours'        => $slaHours,
            'sla_breach_rate'  => $this->breachRate($totals, $slaHours),
            'stage_averages'   => array_map(fn ($arr) => $this->average($arr), $stageCollect),
            'per_department'   => collect($perDept)->map(fn ($hours, $name) => [
                'name'             => $name,
                'avg_total_hours'  => $this->average(array_values(array_filter($hours, fn ($h) => $h !== null))),
                'samples'          => count(array_filter($hours, fn ($h) => $h !== null)),
            ])->sortByDesc('avg_total_hours')->values(),
        ];
    }

    /**
     * Test volume per day for the last N days (workload trend line).
     *
     * @return Collection<int, array{date: string, samples: int, findings: int}>
     */
    public function volumeTrend(int $days = 30): Collection
    {
        $since = now()->subDays($days - 1)->startOfDay();

        $byDay = collect();
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $byDay[$date] = ['date' => $date, 'samples' => 0, 'findings' => 0];
        }

        $samples = Sample::query()
            ->whereDate('created_at', '>=', $since)
            ->selectRaw('DATE(created_at) as day, COUNT(*) as c')
            ->groupBy('day')->get();

        foreach ($samples as $s) {
            if (isset($byDay[$s->day])) {
                $row = $byDay[$s->day];
                $row['samples'] = (int) $s->c;
                $byDay->put($s->day, $row);
            }
        }

        $findings = Finding::query()
            ->whereDate('entered_at', '>=', $since)
            ->selectRaw('DATE(entered_at) as day, COUNT(*) as c')
            ->groupBy('day')->get();

        foreach ($findings as $f) {
            if (isset($byDay[$f->day])) {
                $row = $byDay[$f->day];
                $row['findings'] = (int) $f->c;
                $byDay->put($f->day, $row);
            }
        }

        return $byDay->values();
    }

    /**
     * Population split across risk levels, using the ClinicalInsights engine.
     *
     * @return array{levels: array<string, int>, avg_score: ?float}
     */
    public function riskDistribution(int $take = 200): array
    {
        $patients = \App\Models\Patient::query()
            ->whereHas('labOrders.samples.findings', fn ($q) => $q->whereNotNull('result_value')->where('result_value', '!=', ''))
            ->take($take)
            ->get();

        $levels = ['Low' => 0, 'Moderate' => 0, 'High' => 0, 'Critical' => 0, 'No Data' => 0];
        $scores = [];

        foreach ($patients as $patient) {
            $risk = $this->insights->riskIndex($patient);
            $levels[$risk['level']] = ($levels[$risk['level']] ?? 0) + 1;
            if ($risk['level'] !== 'No Data') {
                $scores[] = $risk['score'];
            }
        }

        return ['levels' => $levels, 'avg_score' => $this->average($scores)];
    }

    // -----------------------------------------------------------------------
    // Statistical primitives
    // -----------------------------------------------------------------------

    /**
     * @param array<int, float> $values
     * @return array{mean: ?float, median: ?float, std_dev: ?float, p25: ?float,
     *               p75: ?float, iqr: ?float, min: ?float, max: ?float}
     */
    private function statistics(array $values): array
    {
        $n = count($values);
        if ($n === 0) {
            return ['mean' => null, 'median' => null, 'std_dev' => null, 'p25' => null, 'p75' => null, 'iqr' => null, 'min' => null, 'max' => null];
        }

        $sorted = $values;
        sort($sorted, SORT_NUMERIC);

        $mean = array_sum($sorted) / $n;
        $variance = array_sum(array_map(fn ($v) => ($v - $mean) ** 2, $sorted)) / max(1, $n - 1);

        $median = $this->percentile($sorted, 50);
        $p25 = $this->percentile($sorted, 25);
        $p75 = $this->percentile($sorted, 75);

        return [
            'mean'     => round($mean, 4),
            'median'   => round($median, 4),
            'std_dev'  => round(sqrt($variance), 4),
            'p25'      => round($p25, 4),
            'p75'      => round($p75, 4),
            'iqr'      => round($p75 - $p25, 4),
            'min'      => round(min($sorted), 4),
            'max'      => round(max($sorted), 4),
        ];
    }

    /**
     * Linear-interpolation percentile.
     * @param array<int, float> $values
     */
    private function percentile(array $values, float $p): float
    {
        $n = count($values);
        if ($n === 0) {
            return 0.0;
        }
        $sorted = $values;
        sort($sorted, SORT_NUMERIC);
        $rank = ($p / 100) * ($n - 1);
        $lo = (int) floor($rank);
        $hi = (int) ceil($rank);
        if ($lo === $hi) {
            return $sorted[$lo];
        }

        return $sorted[$lo] + ($rank - $lo) * ($sorted[$hi] - $sorted[$lo]);
    }

    /**
     * Median absolute deviation (robust spread measure).
     * @param array<int, float> $values
     */
    private function medianAbsoluteDeviation(array $values): float
    {
        $median = $this->percentile($values, 50);
        $deviations = array_map(fn ($v) => abs($v - $median), $values);

        return $this->percentile($deviations, 50);
    }

    /**
     * @param array<int, ?float> $hours
     */
    private function average(array $hours): ?float
    {
        $clean = array_values(array_filter($hours, fn ($h) => $h !== null));
        if (empty($clean)) {
            return null;
        }

        return round(array_sum($clean) / count($clean), 2);
    }

    /**
     * @param array<int, ?float> $hours
     */
    private function breachRate(array $hours, int $slaHours): float
    {
        $clean = array_values(array_filter($hours, fn ($h) => $h !== null));
        if (empty($clean)) {
            return 0.0;
        }

        $breached = count(array_filter($clean, fn ($h) => $h > $slaHours));

        return round($breached / count($clean) * 100, 1);
    }

    /**
     * @param array<int, ?float> $bucket
     */
    private function pushHours(array &$bucket, $from, $to): void
    {
        if ($from && $to) {
            // Carbon: $from->diffInHours($to) is positive when $to follows $from.
            // Clamp negatives: bad data (entry before bill) must not drag averages down.
            $bucket[] = max(0, $from->diffInHours($to));
        }
    }
}
