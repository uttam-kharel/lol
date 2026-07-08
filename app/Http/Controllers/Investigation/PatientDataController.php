<?php

namespace App\Http\Controllers\Investigation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LabOrder;

/**
 * @group Patient Data (Investigation)
 *
 * Endpoints for retrieving patient investigation data across the lab workflow lifecycle:
 * details, sample collection, findings entry, verification, and dispatch.
 *
 * All endpoints require authentication and return JSON responses.
 * Base path: `/investigation/patient/{labNo}`
 */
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

    /**
     * Patient Details
     *
     * Retrieves summary/header information for a patient's lab order.
     * Returns patient demographics, billing info, and the first sample's details.
     *
     * @urlParam labNo string required The lab order number. Example: L000025
     *
     * @response 200 {
     *   "labNo": "L000025",
     *   "uhid": "UHID-0000059",
     *   "patientName": "Jane Smith",
     *   "age": "32Y",
     *   "gender": "F",
     *   "phoneNo": "9841234567",
     *   "address": "Kathmandu",
     *   "billNo": "BLL0000030",
     *   "billDate": "2026-03-25 14:30:00",
     *   "patientFrom": "OP",
     *   "patientType": "OP",
     *   "referredBy": "Dr. Sharma",
     *   "details": {
     *     "masterDepartment": "PATHO",
     *     "department": "HAEMATOLOGY",
     *     "method": "Auto analyzer",
     *     "barcodeNo": "000025",
     *     "billNo": "BLL0000030",
     *     "billed": "2026-03-25 14:30:00",
     *     "sampleCollected": "2026-03-25 15:00:00 (Dr. Poudel)",
     *     "departmentReceived": "Pending",
     *     "uploadedFile": null
     *   }
     * }
     *
     * @response 404 {
     *   "error": "Lab Order not found"
     * }
     */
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

    /**
     * Sample Collection
     *
     * Retrieves sample collection status grouped into pending and complete lists.
     * Pending samples are grouped by department, complete samples by specimen type.
     *
     * @urlParam labNo string required The lab order number. Example: L000025
     *
     * @response 200 {
     *   "labNo": "L000025",
     *   "uhid": "UHID-0000059",
     *   "patientName": "Jane Smith",
     *   "sampleCollection": {
     *     "pending": [
     *       {
     *         "department": "SEROLOGY",
     *         "tests": [
     *           {
     *             "id": 25,
     *             "testName": "Widal Test",
     *             "remarks": "Fasting required",
     *             "stat": true,
     *             "status": "Pending"
     *           }
     *         ],
     *         "testNames": "Widal Test"
     *       }
     *     ],
     *     "complete": [
     *       {
     *         "specimen": "Blood",
     *         "tests": [
     *           {
     *             "id": 24,
     *             "testName": "CBC",
     *             "remarks": "",
     *             "stat": false,
     *             "status": "Collected"
     *           }
     *         ],
     *         "testNames": "CBC"
     *       }
     *     ]
     *   }
     * }
     *
     * @response 404 {
     *   "error": "Lab Order not found"
     * }
     */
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

    /**
     * Findings Entry
     *
     * Retrieves test parameters grouped by test group for entering lab results.
     * Existing findings are matched to parameters for display alongside units and reference ranges.
     * Status is calculated per group: Verified > Entered > DR > Pending.
     *
     * @urlParam labNo string required The lab order number. Example: L000025
     *
     * @response 200 {
     *   "labNo": "L000025",
     *   "uhid": "UHID-0000059",
     *   "patientName": "Jane Smith",
     *   "findingsEntry": {
     *     "department": "Department Received",
     *     "testGroups": [
     *       {
     *         "groupName": "CBC Panel",
     *         "status": "DR",
     *         "tests": [
     *           {
     *             "paramId": 1,
     *             "sampleId": 24,
     *             "name": "Hemoglobin",
     *             "finding": "13.5",
     *             "unit": "g/dL",
     *             "refRange": "12.0-16.0",
     *             "isHeader": false,
     *             "flag": null
     *           }
     *         ]
     *       }
     *     ]
     *   }
     * }
     *
     * @response 404 {
     *   "error": "Lab Order not found"
     * }
     */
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

    /**
     * Verification
     *
     * Retrieves the same data as Findings Entry but under the `verification` key.
     * This is a convenience wrapper for the verification workflow step.
     *
     * @urlParam labNo string required The lab order number. Example: L000025
     *
     * @response 200 {
     *   "labNo": "L000025",
     *   "uhid": "UHID-0000059",
     *   "patientName": "Jane Smith",
     *   "verification": {
     *     "department": "Department Received",
     *     "testGroups": []
     *   }
     * }
     */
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

    /**
     * Dispatch
     *
     * Retrieves sample dispatch status for releasing finalized reports.
     * Each sample includes status code mapping: D (Dispatched), V (Verified), FE (Finding Entered), C (Collected).
     *
     * @urlParam labNo string required The lab order number. Example: L000025
     *
     * @response 200 {
     *   "labNo": "L000025",
     *   "uhid": "UHID-0000059",
     *   "patientName": "Jane Smith",
     *   "dispatch": {
     *     "tests": [
     *       {
     *         "id": 24,
     *         "sampleId": 24,
     *         "testName": "CBC",
     *         "department": "HAEMATOLOGY",
     *         "status": "C",
     *         "collectedDate": "2026-03-25 15:00:00",
     *         "collectedBy": "Dr. Poudel",
     *         "verifiedDate": "",
     *         "verifiedBy": "",
     *         "dispatched": false
     *       }
     *     ]
     *   }
     * }
     *
     * @response 404 {
     *   "error": "Lab Order not found"
     * }
     */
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

    /**
     * Dashboard Data
     *
     * Returns aggregate statistics for the investigation dashboard: test counts per department,
     * and chart data (billed/collected/completed/pending) split by patient type (OP, IP, ER).
     *
     * This method is called internally by ModuleController.
     *
     * @response {
     *   "testCount": [
     *     {"name": "HEMATOLOGY", "val": 15, "trend": "0"},
     *     {"name": "BIOCHEMISTRY", "val": 22, "trend": "0"},
     *     {"name": "SEROLOGY", "val": 8, "trend": "0"}
     *   ],
     *   "chartData": {
     *     "categories": ["Billed", "Collected", "Completed", "Pending"],
     *     "series": [
     *       {"name": "OP", "data": [120, 45, 30, 0]},
     *       {"name": "IP", "data": [15, 0, 0, 0]},
     *       {"name": "ER", "data": [0, 0, 0, 0]}
     *     ]
     *   }
     * }
     */
    public function dashboardData()
    {
        $departments = \App\Models\TestDepartment::all();
        $testCount = [];
        foreach ($departments as $dept) {
            $testCount[] = [
                'name' => strtoupper($dept->name),
                'val' => \App\Models\Test::where('department_id', $dept->id)->count(),
                'trend' => '0',
            ];
        }

        $totalOrders = \App\Models\LabOrder::count();
        $collectedSamples = \App\Models\Sample::where('status', 'Collected')->count();
        $completedSamples = \App\Models\Sample::whereIn('status', ['Finding Entered', 'Verified', 'Dispatched'])->count();
        $pendingSamples = \App\Models\Sample::where('status', 'Pending')->count();

        $opCount = \App\Models\LabOrder::where('patient_from', 'OP')->count();
        $ipCount = \App\Models\LabOrder::where('patient_from', 'IP')->count();
        $erCount = \App\Models\LabOrder::where('patient_from', 'ER')->count();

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

    /**
     * Patient List
     *
     * Returns the 30 most recent lab orders for the pathology patient list view.
     * Each entry includes patient info, billing, investigations, and computed status.
     *
     * Status resolution: Pending → Sample Collected → Finding Entered.
     *
     * @response [
     *   {
     *     "labNo": "L000025",
     *     "uhid": "UHID-0000059",
     *     "billNo": "BLL0000030",
     *     "billDate": "2026-03-25 14:30:00",
     *     "name": "Jane Smith",
     *     "age": "32Y",
     *     "gender": "F",
     *     "referredBy": "Dr. Sharma",
     *     "patientFrom": "OP",
     *     "barcode": "000025",
     *     "investigations": ["CBC", "Widal Test"],
     *     "status": "Finding Entered"
     *   }
     * ]
     */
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
