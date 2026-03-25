<?php

namespace App\Http\Controllers\Investigation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LabOrder;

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

    public function details(Request $request, string $labNo)
    {
        try {
            [$order, $base] = $this->getOrderData($labNo);
            
            // Just use the first sample for details summary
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

                // Merge into existing group or create new
                $foundGroup = false;
                foreach ($testGroups as &$tg) {
                    if ($tg['groupName'] === $groupName) {
                        $tg['tests'] = array_merge($tg['tests'], $testsList);
                        // Elevate status if newStatus is "higher" (rough logic)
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
                    'verifiedDate'  => '', // To be updated when verification model is used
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
        return [
            'testCount' => [
                ['name' => 'HEMATOLOGY', 'val' => \App\Models\Test::whereHas('department', function($q) { $q->where('name', 'HAEMATOLOGY'); })->count(), 'trend' => '0'],
                ['name' => 'BIOCHEMISTRY', 'val' => \App\Models\Test::whereHas('department', function($q) { $q->where('name', 'BIOCHEMISTRY'); })->count(), 'trend' => '0'],
                ['name' => 'SEROLOGY', 'val' => \App\Models\Test::whereHas('department', function($q) { $q->where('name', 'SEROLOGY'); })->count(), 'trend' => '0'],
            ],
            'chartData' => [
                'categories' => ['Billed', 'Collected', 'Completed', 'Pending'],
                'series' => [
                    ['name' => 'OP', 'data' => [\App\Models\LabOrder::where('patient_from', 'OP')->count(), \App\Models\Sample::where('status', 'Collected')->count(), \App\Models\Finding::count(), 0]],
                    ['name' => 'IP', 'data' => [\App\Models\LabOrder::where('patient_from', 'IP')->count(), 0, 0, 0]],
                    ['name' => 'ER', 'data' => [0, 0, 0, 0]],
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
            $hasFindings = \App\Models\Finding::whereIn('sample_id', $o->samples->pluck('id'))->exists();
            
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
