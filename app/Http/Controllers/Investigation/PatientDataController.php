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

            $base['details'] = [
                'masterDepartment'   => 'PATHO',
                'department'         => $dept,
                'method'             => $method,
                'barcodeNo'          => substr($labNo, 1),
                'billNo'             => $order->bill_no,
                'billed'             => $order->bill_date ? $order->bill_date->format('Y-m-d H:i:s') : '',
                'sampleCollected'    => $sample && $sample->collected_at ? $sample->collected_at->format('Y-m-d H:i:s') . ' (' . ($sample->collectedBy->name ?? 'System') . ')' : 'Not Collected',
                'departmentReceived' => 'Pending',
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

            $testGroups = [];
            foreach ($order->samples as $sample) {
                $test = $sample->test;
                $groupName = $test->group->name ?? 'MISC';

                $testsList = [];
                $findingsMap = $sample->findings->keyBy('test_parameter_id');

                foreach ($test->parameters as $param) {
                    $finding = $findingsMap->get($param->id);
                    $testsList[] = [
                        'paramId' => $param->id,
                        'sampleId' => $sample->id,
                        'name' => $param->name,
                        'finding' => $finding ? $finding->result_value : '',
                        'unit' => $param->unit,
                        'refRange' => $param->reference_range,
                        'isHeader' => $param->is_header,
                        'flag' => $finding ? $finding->flag : null
                    ];
                }

                $newStatus = match($sample->status) {
                    'Verified' => 'Verified',
                    'Finding Entered' => 'Entered',
                    'Collected' => 'DR',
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
                'department' => 'Department Received',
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

    public function dashboardData()
    {
        $departments = TestDepartment::all();
        $testCount = [];
        foreach ($departments as $dept) {
            $testCount[] = [
                'name' => strtoupper($dept->name),
                'val' => Test::where('department_id', $dept->id)->count(),
                'trend' => '0',
            ];
        }

        $totalOrders = LabOrder::count();
        $collectedSamples = Sample::where('status', 'Collected')->count();
        $completedSamples = Sample::whereIn('status', ['Finding Entered', 'Verified', 'Dispatched'])->count();
        $pendingSamples = Sample::where('status', 'Pending')->count();

        $opCount = LabOrder::where('patient_from', 'OP')->count();
        $ipCount = LabOrder::where('patient_from', 'IP')->count();
        $erCount = LabOrder::where('patient_from', 'ER')->count();

        return [
            'testCount' => $testCount,
            'chartData' => [
                'categories' => ['Billed', 'Collected', 'Completed', 'Pending'],
                'series' => [
                    ['name' => 'OP', 'data' => [$opCount, (int) round($collectedSamples * ($opCount / max(1, $totalOrders))), (int) round($completedSamples * ($opCount / max(1, $totalOrders))), (int) round($pendingSamples * ($opCount / max(1, $totalOrders)))]],
                    ['name' => 'IP', 'data' => [$ipCount, (int) round($collectedSamples * ($ipCount / max(1, $totalOrders))), (int) round($completedSamples * ($ipCount / max(1, $totalOrders))), (int) round($pendingSamples * ($ipCount / max(1, $totalOrders)))]],
                    ['name' => 'ER', 'data' => [$erCount, (int) round($collectedSamples * ($erCount / max(1, $totalOrders))), (int) round($completedSamples * ($erCount / max(1, $totalOrders))), (int) round($pendingSamples * ($erCount / max(1, $totalOrders)))]],
                ]
            ]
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
