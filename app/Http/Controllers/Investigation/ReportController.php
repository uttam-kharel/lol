<?php

namespace App\Http\Controllers\Investigation;

use App\Http\Controllers\Controller;
use App\Models\Finding;
use App\Models\LabOrder;
use App\Models\LabSetupItem;
use App\Models\Patient;
use App\Models\Sample;
use App\Models\Test;
use App\Models\TestDepartment;
use App\Models\TestParameter;
use App\Services\PopulationAnalyticsService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

/**
 * Investigation → Report module. Serves every report link from the sidebar
 * with real, computed data from the laboratory database.
 *
 * Each report slug resolves to a Blade partial under
 * resources/views/modules/investigation/reports/{slug}.blade.php and a data
 * method below. All queries are eager-loaded and grouped in PHP to keep the
 * pages responsive at seed scale.
 */
class ReportController extends Controller
{
    public const REPORTS = [
        'agent-wise-test' => [
            'title' => 'Agent Wise Test', 'color' => 'primary',
            'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z',
            'desc' => 'Tests collected per collecting agent',
        ],
        'analyzer-quality-control' => [
            'title' => 'Analyzer Quality Control', 'color' => 'info',
            'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
            'desc' => 'Result flag distribution & analyzer dictionary',
        ],
        'analyzer-result' => [
            'title' => 'Analyzer Result', 'color' => 'secondary',
            'icon' => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
            'desc' => 'Latest entered results across the lab',
        ],
        'department-wise-collection' => [
            'title' => 'Department Wise Collection', 'color' => 'warning',
            'icon' => 'M3 21h18M5 21V7l7-4 7 4v14M9 21v-4h6v4',
            'desc' => 'Sample volume & revenue per department',
        ],
        'hranalysis' => [
            'title' => 'Diagnosis Data Analysis (H/R)', 'color' => 'error',
            'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
            'desc' => 'Patient risk distribution & health analytics',
        ],
        'microbiology-culture' => [
            'title' => 'Microbiology Culture', 'color' => 'success',
            'icon' => 'M7 21a4 4 0 01-4-4c0-2 1-3 1-3s-1-1-1-3a4 4 0 014-4c0-3 2-5 3-5s3 2 3 5a4 4 0 014 4c0 2-1 3-1 3s1 1 1 3a4 4 0 01-4 4H7z',
            'desc' => 'Culture & sensitivity results',
        ],
        'test-done-on' => [
            'title' => 'Number Of Test Done', 'color' => 'primary',
            'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
            'desc' => 'Test volume per test over a date range',
        ],
        'outsource-sample' => [
            'title' => 'Outsource Sample', 'color' => 'warning',
            'icon' => 'M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4',
            'desc' => 'Samples sent to external laboratories',
        ],
        'patient-test-details' => [
            'title' => 'Patient Test Details', 'color' => 'info',
            'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z',
            'desc' => 'Full test history for a patient',
        ],
        'test-reference' => [
            'title' => 'Test Reference', 'color' => 'secondary',
            'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
            'desc' => 'Reference ranges & population statistics per parameter',
        ],
        'tat' => [
            'title' => 'Turn Around Time', 'color' => 'success',
            'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
            'desc' => 'Workflow turnaround by stage & department',
        ],
        'workflow-status' => [
            'title' => 'Workflow Status', 'color' => 'warning',
            'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4',
            'desc' => 'Samples grouped by workflow stage',
        ],
        'worklist' => [
            'title' => 'Worklist', 'color' => 'error',
            'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4',
            'desc' => 'Pending work: collect, entry, verify',
        ],
        'findings-entered' => [
            'title' => 'Findings Entered', 'color' => 'success',
            'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
            'desc' => 'Reports ready — orders with findings entered, viewable as PDF',
        ],
    ];

    /** Driver-aware case-insensitive LIKE (SQLite `like` vs PostgreSQL `ilike`). */
    private function like(string $value): string
    {
        return '%' . strtolower($value) . '%';
    }

    public function show(Request $request, string $report)
    {
        if (!isset(self::REPORTS[$report])) {
            abort(404);
        }

        $method = 'data' . str($report)->camel()->ucfirst();
        $data = method_exists($this, $method) ? $this->{$method}($request) : [];

        return view('modules.investigation.report', [
            'module' => 'investigation',
            'moduleConfig' => \App\Models\Module::find('investigation'),
            'report' => $report,
            'meta' => self::REPORTS[$report],
            'data' => $data,
        ]);
    }

    // -----------------------------------------------------------------------
    // Data methods (one per report slug)
    // -----------------------------------------------------------------------

    private function dataAgentWiseTest(Request $request): array
    {
        $samples = Sample::with(['test', 'collectedBy'])->whereNotNull('collected_by')->get();

        $agents = $samples->groupBy('collected_by')->map(function (Collection $group) {
            return [
                'user'    => $group->first()->collectedBy,
                'total'   => $group->count(),
                'revenue' => $group->sum(fn ($s) => (float) ($s->test?->default_price ?? 0)),
                'tests'   => $group->groupBy('test_id')->map(fn (Collection $tg) => [
                    'test'  => $tg->first()->test,
                    'count' => $tg->count(),
                ])->values(),
            ];
        })->sortByDesc('total')->values();

        return ['agents' => $agents, 'grand_total' => $samples->count()];
    }

    private function dataAnalyzerQualityControl(Request $request): array
    {
        // setTable() is an instance method — cannot be called statically.
        $analyzers = (new LabSetupItem)->setTable('analyzers')->orderBy('name')->get();

        $flagDist = Finding::query()
            ->selectRaw('COALESCE(NULLIF(flag, \'\'), \'Normal\') as flag, COUNT(*) as c')
            ->groupBy('flag')->orderByDesc('c')->get();

        $testQc = Test::with('department')->get()->map(function (Test $test) {
            $ids = $test->parameters()->pluck('id');
            $total = Finding::whereIn('test_parameter_id', $ids)->count();
            $abnormal = Finding::whereIn('test_parameter_id', $ids)->where('abnormal', true)->count();
            $critical = Finding::whereIn('test_parameter_id', $ids)
                ->whereIn('flag', ['Critical', 'Critical High', 'Critical Low'])->count();

            return [
                'test'          => $test,
                'total'         => $total,
                'abnormal'      => $abnormal,
                'critical'      => $critical,
                'abnormal_rate' => $total ? round($abnormal / $total * 100, 1) : 0.0,
                'critical_rate' => $total ? round($critical / $total * 100, 1) : 0.0,
            ];
        })->filter(fn ($r) => $r['total'] > 0)->sortByDesc('abnormal_rate')->values();

        return ['analyzers' => $analyzers, 'flagDist' => $flagDist, 'testQc' => $testQc];
    }

    private function dataAnalyzerResult(Request $request): array
    {
        $findings = Finding::query()
            ->with(['sample.labOrder.patient', 'parameter.test.department', 'referenceRange'])
            ->whereNotNull('result_value')->where('result_value', '!=', '')
            ->latest('entered_at')
            ->take(200)
            ->get();

        return ['findings' => $findings, 'total' => $findings->count()];
    }

    private function dataDepartmentWiseCollection(Request $request): array
    {
        $depts = TestDepartment::with('tests')->get()->map(function (TestDepartment $dept) {
            $testIds = $dept->tests->pluck('id');
            $samples = Sample::whereIn('test_id', $testIds)->with('test')->get();

            return [
                'name'     => $dept->name,
                'tests'    => $testIds->count(),
                'samples'  => $samples->count(),
                'revenue'  => $samples->sum(fn ($s) => (float) ($s->test?->default_price ?? 0)),
            ];
        })->sortByDesc('samples')->values();

        return ['depts' => $depts, 'total_samples' => Sample::count(), 'total_revenue' => $depts->sum('revenue')];
    }

    private function dataHranalysis(Request $request): array
    {
        $svc = app(PopulationAnalyticsService::class);

        $risk = $svc->riskDistribution();

        $gender = Patient::query()
            ->selectRaw('COALESCE(NULLIF(gender, \'\'), \'Other\') as gender, COUNT(*) as c')
            ->groupBy('gender')->orderByDesc('c')->get();

        $abnormal = $svc->abnormalRates();

        return [
            'risk'     => $risk,
            'gender'   => $gender,
            'abnormal' => $abnormal,
            'patients' => Patient::count(),
        ];
    }

    private function dataMicrobiologyCulture(Request $request): array
    {
        $dept = TestDepartment::whereRaw('LOWER(name) LIKE ?', [$this->like('Microbiology')])->first();

        $findings = collect();
        if ($dept) {
            $paramIds = $dept->tests->flatMap->parameters->pluck('id');
            $findings = Finding::with(['sample.labOrder.patient', 'parameter.test'])
                ->whereIn('test_parameter_id', $paramIds)
                ->latest('entered_at')->take(200)->get();
        }

        return ['findings' => $findings, 'count' => $findings->count(), 'dept' => $dept];
    }

    private function dataTestDoneOn(Request $request): array
    {
        $days = max(1, min(365, (int) $request->query('days', 30)));

        $since = now()->subDays($days - 1)->startOfDay();

        $rows = Sample::query()
            ->whereDate('created_at', '>=', $since)
            ->with('test.department')
            ->get()
            ->groupBy('test_id')
            ->map(function (Collection $g) {
                $test = $g->first()->test;
                return [
                    'test'   => $test,
                    'dept'   => $test?->department?->name ?? '—',
                    'count'  => $g->count(),
                    'revenue' => $g->sum(fn ($s) => (float) ($s->test?->default_price ?? 0)),
                ];
            })
            ->sortByDesc('count')
            ->values();

        // Daily totals for the chart (plain array — nested writes on a
        // Collection are silently dropped by PHP's overloaded access).
        $daily = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $d = now()->subDays($i)->toDateString();
            $daily[$d] = ['date' => $d, 'samples' => 0];
        }
        foreach (Sample::whereDate('created_at', '>=', $since)->get(['created_at']) as $s) {
            $d = $s->created_at?->toDateString();
            if ($d && isset($daily[$d])) {
                $daily[$d]['samples']++;
            }
        }

        return ['rows' => $rows, 'daily' => collect($daily)->values(), 'days' => $days, 'total' => $rows->sum('count')];
    }

    private function dataOutsourceSample(Request $request): array
    {
        // LOWER(...) LIKE for PostgreSQL compatibility (stored value is 'Outsource').
        $like = $this->like('outsource');
        $samples = Sample::with(['test', 'labOrder.patient'])
            ->where(fn ($q) => $q
                ->whereRaw('LOWER(COALESCE(status, \'\')) LIKE ?', [$like])
                ->orWhereRaw('LOWER(COALESCE(remarks, \'\')) LIKE ?', [$like]))
            ->latest()
            ->take(200)
            ->get();

        return ['samples' => $samples, 'count' => $samples->count()];
    }

    /**
     * Full patient registry in a table (like Delta Analysis): every patient is
     * shown, a search box narrows the list, and clicking "View Details" opens
     * that patient's orders with their findings — no search required first.
     */
    private function dataPatientTestDetails(Request $request): array
    {
        $q = trim((string) $request->query('q', ''));
        $patientId = (int) $request->query('patient', 0);

        $patients = Patient::withCount('labOrders')
            ->when(strlen($q) >= 2, function ($query) use ($q) {
                $like = $this->like($q);
                $query->where(function ($b) use ($like) {
                    $b->whereRaw('LOWER(name) LIKE ?', [$like])
                      ->orWhereRaw('LOWER(uhid) LIKE ?', [$like])
                      ->orWhereRaw('LOWER(phone) LIKE ?', [$like]);
                });
            })
            ->orderByDesc('lab_orders_count')
            ->orderBy('name')
            ->take(100)
            ->get();

        $selected = null;
        $orders = collect();
        if ($patientId) {
            $selected = Patient::find($patientId);
            if ($selected) {
                $orders = LabOrder::where('patient_id', $selected->id)
                    ->with(['samples.test', 'samples.findings.parameter', 'samples.findings.referenceRange'])
                    ->latest('bill_date')->take(20)->get();
            }
        }

        return ['q' => $q, 'patients' => $patients, 'selected' => $selected, 'orders' => $orders];
    }

    private function dataTestReference(Request $request): array
    {
        $params = TestParameter::with(['test.department', 'referenceRanges'])
            ->where('is_header', false)
            ->orderBy('name')
            ->get();

        return ['params' => $params];
    }

    private function dataTat(Request $request): array
    {
        return ['tat' => app(PopulationAnalyticsService::class)->tatAnalysis()];
    }

    private function dataWorkflowStatus(Request $request): array
    {
        $statuses = Sample::query()
            ->selectRaw('COALESCE(NULLIF(status, \'\'), \'Pending\') as status, COUNT(*) as c')
            ->groupBy('status')->orderByDesc('c')->get();

        $byDept = Sample::with('test.department')->get()
            ->groupBy(fn ($s) => $s->test?->department?->name ?? 'General')
            ->map(function (Collection $g) {
                return [
                    'name'   => $g->first()->test?->department?->name ?? 'General',
                    'total'  => $g->count(),
                    'byStatus' => $g->groupBy(fn ($s) => $s->status ?: 'Pending')
                        ->map(fn ($sg) => $sg->count()),
                ];
            })->values();

        return ['statuses' => $statuses, 'byDept' => $byDept, 'total' => Sample::count()];
    }

    private function dataWorklist(Request $request): array
    {
        $filter = (string) $request->query('filter', 'pending');

        $filters = [
            'pending' => ['Pending', 'Samples awaiting collection'],
            'collected' => ['Collected', 'Collected — awaiting finding entry'],
            'entry' => ['Finding Entered', 'Findings entered — awaiting verification'],
            'verify' => ['Verified', 'Verified — ready for dispatch'],
            'outsource' => ['Outsource', 'Samples sent externally'],
            'all' => [null, 'All samples'],
        ];

        [$status, $label] = $filters[$filter] ?? $filters['pending'];

        $samples = Sample::with(['test.department', 'labOrder.patient', 'findings.parameter'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()->take(300)->get();

        // Use the filter KEY (pending/collected/entry/...) as the pill href, not
        // the raw status string, so the controller lookup matches on click.
        $counts = collect($filters)->map(fn ($f, $key) => [
            'key'   => $key,
            'label' => $key,
            'count' => $f[0] ? Sample::where('status', $f[0])->count() : Sample::count(),
        ])->values();

        return ['samples' => $samples, 'filter' => $filter, 'label' => $label, 'counts' => $counts];
    }

    /**
     * Reports-ready list: lab orders that have at least one finding entered,
     * carrying the full workflow metadata (who collected/entered/verified and
     * when) so staff can see reports available after findings entry.
     */
    private function dataFindingsEntered(Request $request): array
    {
        $q = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', 'all');
        $status = in_array($status, ['Finding Entered', 'Verified', 'Dispatched']) ? $status : 'all';

        $orders = LabOrder::with([
            'patient',
            'samples.test.department',
            'samples.collectedBy',
            'samples.findings.parameter',
            'samples.findings.enteredBy',
            'samples.verifications.verifiedBy',
            'dispatches.dispatchedBy',
        ])
            ->whereHas('samples.findings', fn ($f) => $f->whereNotNull('result_value')->where('result_value', '!=', ''))
            ->when($q !== '', fn ($query) => $query->where(function ($b) use ($q) {
                $like = $this->like($q);
                $b->whereRaw('LOWER(lab_no) LIKE ?', [$like])
                  ->orWhereRaw('LOWER(bill_no) LIKE ?', [$like])
                  ->orWhereHas('patient', fn ($p) => $p
                      ->whereRaw('LOWER(name) LIKE ?', [$like])
                      ->orWhereRaw('LOWER(uhid) LIKE ?', [$like]));
            }))
            ->latest('bill_date')
            ->take(100)
            ->get();

        $rows = $orders->map(function (LabOrder $order) {
            $samples = $order->samples;

            // Workflow stage for the whole order.
            $hasDispatched = $order->dispatches->isNotEmpty() || $samples->contains(fn ($s) => $s->status === 'Dispatched');
            $allVerified = $samples->isNotEmpty() && $samples->every(fn ($s) => in_array($s->status, ['Verified', 'Dispatched']));
            $stage = $hasDispatched ? 'Dispatched' : ($allVerified ? 'Verified' : 'Finding Entered');

            $enteredAt = $samples->flatMap->findings->pluck('entered_at')->filter()->max();
            $verifiedAt = $samples->flatMap->verifications->pluck('verified_at')->filter()->max();
            $dispatchedAt = $order->dispatches->first()?->dispatched_at;

            return [
                'order'      => $order,
                'labNo'      => $order->lab_no,
                'billNo'     => $order->bill_no,
                'billDate'   => $order->bill_date?->format('Y-m-d'),
                'patient'    => $order->patient,
                'samples'    => $samples->count(),
                'findings'   => $samples->flatMap->findings->count(),
                'stage'      => $stage,
                'collectedBy' => $samples->map(fn ($s) => $s->collectedBy?->name)->filter()->unique()->implode(', '),
                'enteredBy'  => $samples->flatMap->findings->map(fn ($f) => $f->enteredBy?->name)->filter()->unique()->implode(', '),
                'verifiedBy' => $samples->flatMap->verifications->map(fn ($v) => $v->verifiedBy?->name)->filter()->unique()->implode(', '),
                'enteredAt'  => $enteredAt,
                'verifiedAt' => $verifiedAt,
                'dispatchedAt' => $dispatchedAt,
            ];
        })->values();

        // Counts from the single source of truth ($rows), then apply the stage filter.
        $counts = [
            'all' => $rows->count(),
            'Finding Entered' => $rows->where('stage', 'Finding Entered')->count(),
            'Verified' => $rows->where('stage', 'Verified')->count(),
            'Dispatched' => $rows->where('stage', 'Dispatched')->count(),
        ];

        if ($status !== 'all') {
            $rows = $rows->where('stage', $status)->values();
        }

        return [
            'rows'   => $rows,
            'q'      => $q,
            'status' => $status,
            'counts' => $counts,
        ];
    }

    /**
     * Stream a printable PDF of a lab order's report (findings must be entered).
     */
    public function pdf(LabOrder $labOrder)
    {
        $pdf = app(\App\Services\PortalSyncService::class)->renderPdf($labOrder);

        return response($pdf, 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="report-' . $labOrder->lab_no . '.pdf"',
            'Cache-Control'       => 'private, max-age=0, must-revalidate',
        ]);
    }
}
