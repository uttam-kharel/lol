<?php

namespace App\Http\Controllers\Investigation;

use App\Http\Controllers\Controller;
use App\Models\Finding;
use App\Models\LabOrder;
use App\Models\Sample;
use App\Models\Test;
use App\Models\TestDepartment;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class PatientDataController extends Controller
{
    private function getOrderData($labNo)
    {
        $order = LabOrder::with([
            'patient',
            'samples.test.department',
            'samples.test.parameters',
            'samples.findings',
            'samples.collectedBy'
        ])->where('lab_no', $labNo)->first();

        if (!$order) {
            throw new \Exception("Lab Order not found");
        }

        $p = $order->patient;

        $base = [
            'labNo'       => $order->lab_no,
            'uhid'        => $p->uhid,
            'patientName' => $p->name,
            'age'         => $p->age,
            'gender'      => $p->gender,
            'phoneNo'     => $p->phone,
            'address'     => $p->address,
            'billNo'      => $order->bill_no,
            'billDate'    => $order->bill_date ? $order->bill_date->format('Y-m-d H:i:s') : '',
            'patientFrom' => $order->patient_from,
            'patientType' => $order->patient_type,
            'referredBy'  => $order->referred_by,
        ];

        return [$order, $base];
    }

    #[OA\Get(
        path: '/investigation/patient/{labNo}/details',
        summary: 'Patient Details',
        description: 'Retrieves summary/header information for a patient\'s lab order. Returns patient demographics, billing info, and the first sample\'s details.',
        tags: ['Investigation'],
        security: [['sanctum' => []]],
    )]
    #[OA\Parameter(name: 'labNo', in: 'path', required: true, description: 'The lab order number', schema: new OA\Schema(type: 'string'))]
    #[OA\Response(response: 200, description: 'Patient details with billing and first sample info')]
    #[OA\Response(response: 404, description: 'Lab Order not found')]
    public function details(Request $request, string $labNo)
    {
        try {
            [$order, $base] = $this->getOrderData($labNo);

            $sample = $order->samples->first();
            $dept = $sample ? ($sample->test->department->name ?? '') : '';
            $method = $sample ? $sample->test->method : '';

            // Real department-received state: derived from the sample status
            // instead of the old hardcoded 'Pending'.
            $received = match ($sample?->status) {
                'Verified'     => 'Verified',
                'Dispatched'   => 'Dispatched',
                'Finding Entered' => 'Finding Entered',
                'Collected'    => 'Collected',
                null           => 'Not Collected',
                default        => $sample->status,
            };
            
            $base['details'] = [
                'masterDepartment'   => $dept ?: 'MISC',
                'department'         => $dept,
                'method'             => $method,
                'barcodeNo'          => substr($labNo, 1),
                'billNo'             => $order->bill_no,
                'billed'             => $order->bill_date ? $order->bill_date->format('Y-m-d H:i:s') : '',
                'sampleCollected'    => $sample && $sample->collected_at ? $sample->collected_at->format('Y-m-d H:i:s') . ' (' . ($sample->collectedBy->name ?? 'System') . ')' : 'Not Collected',
                'departmentReceived' => $received,
                'uploadedFile'       => null,
            ];

            return response()->json($base);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 404);
        }
    }

    #[OA\Get(
        path: '/investigation/patient/{labNo}/sample-collection',
        summary: 'Sample Collection',
        description: 'Retrieves sample collection status grouped into pending and complete lists. Pending samples are grouped by department, complete samples by specimen type.',
        tags: ['Investigation'],
        security: [['sanctum' => []]],
    )]
    #[OA\Parameter(name: 'labNo', in: 'path', required: true, description: 'The lab order number', schema: new OA\Schema(type: 'string'))]
    #[OA\Response(response: 200, description: 'Sample collection status grouped into pending and complete')]
    #[OA\Response(response: 404, description: 'Lab Order not found')]
    public function sampleCollection(Request $request, string $labNo)
    {
        try {
            [$order, $base] = $this->getOrderData($labNo);

            $pending = [];
            $complete = [];

            foreach ($order->samples as $sample) {
                $test = $sample->test;
                $deptName = $test->department->name ?? 'MISC';
                $specimen = $sample->specimen_type ?? 'Unknown';

                $item = [
                    'id'       => $sample->id,
                    'testName' => $test->name,
                    'remarks'  => $sample->remarks ?? '',
                    'stat'     => $sample->is_stat,
                    'status'   => $sample->status,
                ];

                if ($sample->status === 'Pending') {
                    if (!isset($pending[$deptName])) {
                        $pending[$deptName] = [];
                    }
                    $pending[$deptName][] = $item;
                } else {
                    if (!isset($complete[$specimen])) {
                        $complete[$specimen] = [];
                    }
                    $complete[$specimen][] = $item;
                }
            }

            $pendingFormatted = [];
            foreach ($pending as $dept => $tests) {
                $pendingFormatted[] = [
                    'department' => $dept,
                    'tests' => $tests,
                    'testNames' => collect($tests)->pluck('testName')->join('; '),
                ];
            }

            $completeFormatted = [];
            foreach ($complete as $spec => $tests) {
                $completeFormatted[] = [
                    'specimen' => $spec,
                    'tests' => $tests,
                    'testNames' => collect($tests)->pluck('testName')->join('; '),
                ];
            }

            $base['sampleCollection'] = [
                'pending' => $pendingFormatted,
                'complete' => $completeFormatted,
            ];
            return response()->json($base);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 404);
        }
    }

    #[OA\Get(
        path: '/investigation/patient/{labNo}/findings-entry',
        summary: 'Findings Entry',
        description: 'Retrieves test parameters grouped by test group for entering lab results. Existing findings are matched to parameters with units and reference ranges.',
        tags: ['Investigation'],
        security: [['sanctum' => []]],
    )]
    #[OA\Parameter(name: 'labNo', in: 'path', required: true, description: 'The lab order number', schema: new OA\Schema(type: 'string'))]
    #[OA\Response(response: 200, description: 'Test parameters grouped by group for findings entry')]
    #[OA\Response(response: 404, description: 'Lab Order not found')]
    public function findingsEntry(Request $request, string $labNo)
    {
        try {
            [$order, $base] = $this->getOrderData($labNo);

            $refService = app(\App\Services\ReferenceRangeService::class);
            $deltaService = app(\App\Services\DeltaAnalysisService::class);
            $patient = $order->patient;
            $ageYears = $this->extractAgeYears($patient->age ?? null);

            $testGroups = [];
            foreach ($order->samples as $sample) {
                $test = $sample->test;
                $groupName = $test->group->name ?? 'MISC';

                $testsList = [];
                $findingsMap = $sample->findings->keyBy('test_parameter_id');

                foreach ($test->parameters as $param) {
                    $finding = $findingsMap->get($param->id);

                    // Resolve the gender/age-specific reference range + flag
                    $range = $refService->resolveFor($param, $patient->gender ?? null, $ageYears);
                    $rangeId = $finding?->reference_range_id ?? $range?->id ?? null;
                    $displayRange = $finding?->display_range
                        ?? $range?->display_range
                        ?? $param->reference_range;

                    $flag = $finding?->flag;
                    if ($finding && empty($flag)) {
                        $flag = $refService->flag($finding->result_value, $range);
                    }

                    // Delta analysis: previous result for the same parameter & patient
                    $previous = $deltaService->historyFor($patient, $param, $finding?->id)->first();
                    $computed = $deltaService->compute($finding?->result_value, $previous, $test->delta_deviation);

                    $testsList[] = [
                        'paramId' => $param->id,
                        'sampleId' => $sample->id,
                        'name' => $param->name,
                        'finding' => $finding ? $finding->result_value : '',
                        'unit' => $param->unit,
                        'refRange' => $displayRange,
                        'refRangeId' => $rangeId,
                        'normalLow' => $finding?->normal_low ?? $range?->normal_low,
                        'normalHigh' => $finding?->normal_high ?? $range?->normal_high,
                        'criticalLow' => $finding?->critical_low ?? $range?->critical_low,
                        'criticalHigh' => $finding?->critical_high ?? $range?->critical_high,
                        'resultType' => $test->result_type ?? 'numeric',
                        'decimalPrecision' => $test->decimal_precision,
                        'showFlag' => $test->show_flag ?? true,
                        'isHeader' => $param->is_header,
                        'flag' => $flag ?: null,
                        'abnormal' => $finding?->abnormal ?? null,
                        'deltaDeviation' => $computed['deviation'],
                        'deltaSignificant' => $computed['is_significant'],
                        'deltaPrevious' => $computed['previous'],
                    ];
                }
                
                // Workflow: Sample Collection → Finding Entry directly.
                // There is no separate 'Department Received' ('DR') stage —
                // collected samples are immediately ready for findings entry.
                $newStatus = match($sample->status) {
                    'Verified' => 'Verified',
                    'Finding Entered' => 'Entered',
                    default => 'Pending'
                };

                $foundGroup = false;
                foreach ($testGroups as &$tg) {
                    if ($tg['groupName'] === $groupName) {
                        $tg['tests'] = array_merge($tg['tests'], $testsList);
                        if ($newStatus === 'Verified' || ($newStatus === 'Entered' && $tg['status'] !== 'Verified')) {
                            $tg['status'] = $newStatus;
                        }
                        $foundGroup = true;
                        break;
                    }
                }

                if (!$foundGroup) {
                    $testGroups[] = [
                        'groupName' => $groupName,
                        'status' => $newStatus,
                        'tests' => $testsList
                    ];
                }
            }

            $base['findingsEntry'] = [
                'testGroups' => $testGroups
            ];

            return response()->json($base);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 404);
        }
    }

    #[OA\Get(
        path: '/investigation/patient/{labNo}/verification',
        summary: 'Verification',
        description: 'Retrieves the same data as Findings Entry but under the verification key for the verification workflow step.',
        tags: ['Investigation'],
        security: [['sanctum' => []]],
    )]
    #[OA\Parameter(name: 'labNo', in: 'path', required: true, description: 'The lab order number', schema: new OA\Schema(type: 'string'))]
    #[OA\Response(response: 200, description: 'Test parameters grouped for verification')]
    #[OA\Response(response: 404, description: 'Lab Order not found')]
    public function verification(Request $request, string $labNo)
    {
        $response = $this->findingsEntry($request, $labNo);
        $data = $response->getData(true);
        if (isset($data['findingsEntry'])) {
            $data['verification'] = $data['findingsEntry'];
            unset($data['findingsEntry']);
        }
        return response()->json($data);
    }

    #[OA\Get(
        path: '/investigation/patient/{labNo}/dispatch',
        summary: 'Dispatch',
        description: 'Retrieves sample dispatch status for releasing finalized reports. Status codes: D (Dispatched), V (Verified), FE (Finding Entered), C (Collected).',
        tags: ['Investigation'],
        security: [['sanctum' => []]],
    )]
    #[OA\Parameter(name: 'labNo', in: 'path', required: true, description: 'The lab order number', schema: new OA\Schema(type: 'string'))]
    #[OA\Response(response: 200, description: 'Dispatch status for each sample')]
    #[OA\Response(response: 404, description: 'Lab Order not found')]
    public function dispatch(Request $request, string $labNo)
    {
        try {
            [$order, $base] = $this->getOrderData($labNo);

            $tests = [];
            foreach ($order->samples as $sample) {
                $isDispatched = $sample->status === 'Dispatched';
                $tests[] = [
                    'id'            => $sample->id,
                    'sampleId'      => $sample->id,
                    'testName'      => $sample->test->name,
                    'department'    => $sample->test->department->name ?? 'MISC',
                    'status'        => $sample->status === 'Dispatched' ? 'D' : ($sample->status === 'Verified' ? 'V' : ($sample->status === 'Finding Entered' ? 'FE' : ($sample->status === 'Collected' ? 'C' : 'Pending'))),
                    'collectedDate' => $sample->collected_at ? $sample->collected_at->format('Y-m-d H:i:s') : '',
                    'collectedBy'   => $sample->collectedBy->name ?? '',
                    'verifiedDate'  => '',
                    'verifiedBy'    => '',
                    'dispatched'    => $isDispatched,
                ];
            }

            $base['dispatch'] = ['tests' => $tests];
            return response()->json($base);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 404);
        }
    }

    private function extractAgeYears(?string $age): ?int
    {
        if (!$age) return null;
        preg_match('/(\d+(?:\.\d+)?)/', $age, $m);
        $value = (float) ($m[1] ?? 0);
        $type = strtoupper(substr(trim(preg_replace('/\d/', '', $age)), 0, 1));
        return match ($type) {
            'D' => (int) ($value / 365),
            'M' => (int) ($value / 12),
            default => (int) $value,
        };
    }

    public function dashboardData(?string $period = 'today')
    {
        $period = in_array($period, ['today', 'week', 'month', 'all']) ? $period : 'today';

        $since = match ($period) {
            'today' => now()->startOfDay(),
            'week'  => now()->startOfWeek(),
            'month' => now()->startOfMonth(),
            default => null,
        };

        // Real test counts per department — every department in the catalog,
        // with the share of its tests that already have results (percentages
        // are computed from live findings, never faked).
        $testCount = \App\Models\TestDepartment::withCount('tests')
            ->get()
            ->map(function ($dept) {
                $count = $dept->tests_count;
                $withResults = \App\Models\Test::where('department_id', $dept->id)
                    ->whereHas('parameters.findings')
                    ->count();
                return [
                    'name'  => $dept->name,
                    'val'   => $count,
                    'trend' => $count > 0 ? (int) round($withResults / $count * 100) . '%' : '0%',
                ];
            })
            ->sortByDesc('val')
            ->values();

        // Real lifecycle counts for the selected period, split by patient source.
        $seriesData = fn (string $from) => [
            \App\Models\LabOrder::where('patient_from', $from)->when($since, fn ($q) => $q->where('bill_date', '>=', $since))->count(),
            \App\Models\Sample::whereHas('labOrder', fn ($q) => $q->where('patient_from', $from))->where('status', 'Collected')->when($since, fn ($q) => $q->where('updated_at', '>=', $since))->count(),
            \App\Models\Sample::whereHas('labOrder', fn ($q) => $q->where('patient_from', $from))->whereIn('status', ['Finding Entered', 'Verified', 'Dispatched'])->when($since, fn ($q) => $q->where('updated_at', '>=', $since))->count(),
            \App\Models\Sample::whereHas('labOrder', fn ($q) => $q->where('patient_from', $from))->where('status', 'Pending')->count(),
        ];

        $chartData = [
            'categories' => ['Billed', 'Collected', 'Completed', 'Pending'],
            'series' => [
                ['name' => 'OP', 'data' => $seriesData('OP')],
                ['name' => 'IP', 'data' => $seriesData('IP')],
                ['name' => 'ER', 'data' => $seriesData('ER')],
            ],
        ];

        // Bill chart — real revenue vs bills for the period.
        $billChart = [
            'categories' => ['Bills', 'Revenue (x1000)', 'Unpaid'],
            'series' => [
                ['name' => 'Bills', 'data' => [
                    \App\Models\LabOrder::when($since, fn ($q) => $q->where('bill_date', '>=', $since))->count(),
                    (float) \App\Models\LabOrder::where('payment_status', 'Paid')->when($since, fn ($q) => $q->where('bill_date', '>=', $since))->sum('paid_amount') / 1000,
                    \App\Models\LabOrder::whereNotIn('payment_status', ['Paid', 'Refunded'])->when($since, fn ($q) => $q->where('bill_date', '>=', $since))->count(),
                ]],
            ],
        ];

        // Real TAT: avg hours from collection → verification for the period.
        $tat = \App\Models\Sample::with('verifications')
            ->whereNotNull('collected_at')
            ->whereHas('verifications')
            ->when($since, fn ($q) => $q->whereHas('verifications', fn ($v) => $v->where('verified_at', '>=', $since)))
            ->get()
            ->map(function ($s) {
                $v = $s->verifications->sortByDesc('verified_at')->first();
                // Carbon 3 diffInMinutes() is signed — use abs() so a
                // verification after collection yields a positive duration.
                return $v ? abs($v->verified_at->diffInMinutes($s->collected_at) / 60) : null;
            })
            ->filter()
            ->pipe(fn ($c) => $c->isEmpty() ? null : round($c->avg(), 1));

        // Real analyzer-ish status: how many tests are sitting at each stage.
        $analyzerStatus = [
            ['name' => 'Pending Collection', 'val' => \App\Models\Sample::where('status', 'Pending')->count(), 'tone' => 'warning'],
            ['name' => 'In Progress', 'val' => \App\Models\Sample::whereIn('status', ['Collected', 'Finding Entered'])->count(), 'tone' => 'info'],
            ['name' => 'Verified', 'val' => \App\Models\Sample::where('status', 'Verified')->count(), 'tone' => 'success'],
            ['name' => 'Dispatched', 'val' => \App\Models\Sample::where('status', 'Dispatched')->count(), 'tone' => 'accent'],
        ];

        return [
            'period'       => $period,
            'testCount'    => $testCount,
            'chartData'    => $chartData,
            'billChart'    => $billChart,
            'tatHours'     => $tat,
            'analyzerStatus' => $analyzerStatus,
        ];
    }

    /**
     * Wall-screen (TV display) queue data: orders split by pipeline stage.
     * Used both for the initial page render and the auto-refresh JSON endpoint.
     */
    public function displayScreenData()
    {
        // Orders billed within the last 24h are still live; completed ones stay
        // visible briefly so staff can see what just rolled off the line.
        $orders = LabOrder::with(['patient', 'samples.test'])
            ->where('bill_date', '>=', now()->subDay()->startOfDay())
            ->orderBy('bill_date', 'desc')
            ->get();

        $awaiting = [];
        $processing = [];
        $completed = [];

        foreach ($orders as $o) {
            $tests = $o->samples
                ->map(fn ($s) => $s->test->name ?? 'Unknown')
                ->unique()
                ->values()
                ->take(4)
                ->all();

            $total = $o->samples->count();
            $pending = $o->samples->where('status', 'Pending')->count();
            $verified = $o->samples->whereIn('status', ['Verified', 'Dispatched'])->count();

            $row = [
                'labNo'     => $o->lab_no,
                'uhid'      => $o->patient->uhid ?? '',
                'name'      => $o->patient->name ?? '',
                'age'       => $o->patient->age ?? '',
                'gender'    => $o->patient->gender ?? '',
                'tests'     => $tests,
                'testCount' => $total,
                'time'      => $o->bill_date ? $o->bill_date->format('H:i') : '',
            ];

            if ($total > 0 && $verified === $total) {
                $completed[] = $row;
            } elseif ($pending === $total) {
                $awaiting[] = $row;
            } else {
                $processing[] = $row;
            }
        }

        return [
            // Orders come in bill_date desc, so the head of each list is the
            // most recent — exactly what a wall display should highlight.
            'awaiting'    => array_slice($awaiting, 0, 12),
            'processing'  => array_slice($processing, 0, 12),
            'completed'   => array_slice($completed, 0, 8),
            'counts'      => [
                'awaiting'   => count($awaiting),
                'processing' => count($processing),
                'completed'  => count($completed),
            ],
            'updatedAt'   => now()->format('H:i:s'),
        ];
    }

    public function patientList()
    {
        $orders = LabOrder::with(['patient', 'samples.test'])->orderBy('created_at', 'desc')->take(30)->get();
        $patients = [];

        foreach ($orders as $o) {
            $tests = $o->samples->map(function($s) { return $s->test->name; })->toArray();

            $totalSamples = $o->samples->count();
            $collectedSamples = $o->samples->where('status', 'Collected')->count();
            $hasFindings = Finding::whereIn('sample_id', $o->samples->pluck('id'))->exists();

            $status = 'Pending';
            if ($totalSamples > 0 && $collectedSamples === $totalSamples) {
                $status = 'Sample Collected';
            }
            if ($hasFindings) {
                $status = 'Finding Entered';
            }

            $patients[] = [
                'labNo' => $o->lab_no,
                'uhid' => $o->patient->uhid,
                'billNo' => $o->bill_no,
                'billDate' => $o->bill_date ? $o->bill_date->format('Y-m-d H:i:s') : '',
                'name' => $o->patient->name,
                'age' => $o->patient->age,
                'gender' => $o->patient->gender,
                'referredBy' => $o->referred_by,
                'patientFrom' => $o->patient_from,
                'barcode' => substr($o->lab_no, 1),
                'investigations' => $tests,
                'status' => $status
            ];
        }

        return $patients;
    }
}
