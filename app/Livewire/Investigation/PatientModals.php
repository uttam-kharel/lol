<?php

namespace App\Livewire\Investigation;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Http\Controllers\Investigation\PatientDataController;
use App\Models\LabOrder;
use App\Models\Sample;
use App\Models\Finding;
use App\Models\Dispatch;
use App\Models\User;
use App\Validation\SampleRules;
use App\Validation\FindingRules;
use App\Validation\DispatchRules;
use App\Validation\VerificationRules;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

/**
 * PatientModals Livewire Component
 *
 * Handles all patient-related pop-up modals in the Pathology investigation view:
 *  - Eye (details) modal
 *  - Lab No modal → tabs: Sample Collection, Findings Entry, Verification, Dispatch
 *
 * Data is loaded by calling the PatientDataController directly (no HTTP overhead).
 * When you replace the dummy data with real DB calls, only the controller needs updating.
 */
class PatientModals extends Component
{
    // -----------------------------------------------------------------------
    // State
    // -----------------------------------------------------------------------

    /** Currently loaded labNo */
    public ?string $labNo = null;

    // Eye-icon / details modal
    public bool  $showDetailsModal = false;
    public array $detailsData      = [];

    // Lab-No modal (tabbed)
    public bool   $showLabModal  = false;
    public string $activeLabTab  = 'sample-collection';
    public array  $patientHeader = [];

    // Tab-specific data
    public array $sampleCollectionData = [];
    public array $findingsEntryData    = [];
    public array $verificationData     = [];
    public array $dispatchData         = [];

    // Tracks selected groups in Pending tab
    public array $selectedPendingGroups= [];

    // Loading flag
    public bool $loading = false;

    // -----------------------------------------------------------------------
    // Livewire Event Listeners
    // -----------------------------------------------------------------------

    /**
     * Open the eye-icon Details modal for a given labNo.
     * Triggered by: Livewire.dispatch('open-details-modal', { labNo: '...' })
     */
    #[On('open-details-modal')]
    public function openDetailsModal(string $labNo): void
    {
        $this->labNo            = $labNo;
        $this->loading          = true;
        $this->showDetailsModal = true;

        $controller = new PatientDataController();

        try {
            $response          = $controller->details(request(), $labNo);
            $this->detailsData = $response->getData(true);
        } catch (\Exception $e) {
            $this->detailsData = [];
        }

        $this->loading = false;
    }

    /**
     * Open the Lab-No tabbed modal and load all 4 tabs.
     * Triggered by: Livewire.dispatch('open-lab-modal', { labNo: '...', tab: '...' })
     */
    #[On('open-lab-modal')]
    public function openLabModal(string $labNo, string $tab = 'sample-collection'): void
    {
        $this->labNo        = $labNo;
        $this->activeLabTab = $tab;
        $this->loading      = true;
        $this->showLabModal = true;

        $this->loadAllLabData($labNo);

        $this->loading = false;
    }

    /**
     * Switch tabs inside the lab modal.
     */
    public function switchLabTab(string $tab): void
    {
        $this->activeLabTab = $tab;
    }

    /**
     * Close the Details modal.
     */
    public function closeDetailsModal(): void
    {
        $this->showDetailsModal = false;
        $this->detailsData      = [];
        $this->labNo            = null;
    }

    /**
     * Close the Lab modal.
     */
    public function closeLabModal(): void
    {
        $this->showLabModal         = false;
        $this->patientHeader        = [];
        $this->sampleCollectionData = [];
        $this->findingsEntryData    = [];
        $this->verificationData     = [];
        $this->dispatchData         = [];
        $this->labNo                = null;
    }

    // -----------------------------------------------------------------------
    // Internal helpers
    // -----------------------------------------------------------------------

    private function loadAllLabData(string $labNo): void
    {
        $controller = new PatientDataController();

        try {
            // Sample Collection
            $sc = $controller->sampleCollection(request(), $labNo)->getData(true);
            $this->patientHeader        = $this->extractHeader($sc);
            $this->sampleCollectionData = $sc['sampleCollection'] ?? [];

            // Findings Entry
            $fe = $controller->findingsEntry(request(), $labNo)->getData(true);
            $this->findingsEntryData = $fe['findingsEntry'] ?? [];

            // Verification
            $vr = $controller->verification(request(), $labNo)->getData(true);
            $this->verificationData = $vr['verification'] ?? [];

            // Dispatch
            $dp = $controller->dispatch(request(), $labNo)->getData(true);
            $this->dispatchData = $dp['dispatch'] ?? [];

        } catch (\Exception $e) {
            // silently ignore — add flash messages when needed
        }
    }

    private function extractHeader(array $data): array
    {
        return [
            'labNo'       => $data['labNo']       ?? '',
            'uhid'        => $data['uhid']         ?? '',
            'patientName' => $data['patientName']  ?? '',
            'age'         => $data['age']          ?? '',
            'gender'      => $data['gender']       ?? '',
            'phoneNo'     => $data['phoneNo']      ?? '',
            'address'     => $data['address']      ?? '',
            'billNo'      => $data['billNo']       ?? '',
            'billDate'    => $data['billDate']     ?? '',
            'patientFrom' => $data['patientFrom']  ?? '',
            'patientType' => $data['patientType']  ?? '',
            'referredBy'  => $data['referredBy']   ?? '',
        ];
    }

    // -----------------------------------------------------------------------
    // Data Saving Methods
    // -----------------------------------------------------------------------
    public function markMultipleAsCollected($sampleIds)
    {
        if (!is_array($sampleIds)) {
            $sampleIds = [$sampleIds];
        }

        $validator = Validator::make(['sampleIds' => $sampleIds], SampleRules::collection());
        if ($validator->fails()) {
            $this->dispatch('show-toast', ['type' => 'error', 'message' => 'Invalid samples selected for collection.']);
            return;
        }

        $user = User::first();
        $userId = auth()->check() ? auth()->id() : $user->id;

        Sample::whereIn('id', $sampleIds)->update([
            'status' => 'Collected',
            'collected_by' => $userId,
            'collected_at' => now(),
        ]);

        $this->loadAllLabData($this->labNo);
        $this->dispatch('refreshPathologyTable');
    }

    public function unmarkMultipleAsCollected($sampleIds)
    {
        if (!is_array($sampleIds)) {
            $sampleIds = [$sampleIds];
        }

        $validator = Validator::make(['sampleIds' => $sampleIds], SampleRules::collection());
        if ($validator->fails()) {
            $this->dispatch('show-toast', ['type' => 'error', 'message' => 'Invalid samples selected.']);
            return;
        }

        Sample::whereIn('id', $sampleIds)->update([
            'status' => 'Pending',
            'collected_by' => null,
            'collected_at' => null,
        ]);

        $this->loadAllLabData($this->labNo);
        $this->dispatch('refreshPathologyTable');
    }

    public function printAndCollect()
    {
        $validator = Validator::make(['labNo' => $this->patientHeader['labNo'] ?? ''], SampleRules::printAndCollect());
        if ($validator->fails()) {
            $this->dispatch('show-toast', ['type' => 'error', 'message' => 'No patient lab number available for barcode generation.']);
            return;
        }

        // 1. Dispatch the Javascript Print Event
        $this->dispatch('print-barcode-action', 
            labNo: $this->patientHeader['labNo'] ?? '',
            name: $this->patientHeader['patientName'] ?? 'Unknown',
            age: $this->patientHeader['age'] ?? '',
            gender: $this->patientHeader['gender'] ?? ''
        );
        $this->dispatch('show-toast', ['type' => 'success', 'message' => 'Barcode successfully generated and sent to printer.']);

        // 2. Auto-collect Selected or All Pending Samples
        $sampleIds = [];
        
        $groupsToProcess = count($this->selectedPendingGroups) > 0 
            ? array_intersect_key($this->sampleCollectionData['pending'] ?? [], array_flip($this->selectedPendingGroups))
            : ($this->sampleCollectionData['pending'] ?? []);

        foreach ($groupsToProcess as $group) {
            $sampleIds = array_merge($sampleIds, Collection::make($group['tests'])->pluck('id')->toArray());
        }
        
        if (count($sampleIds) > 0) {
            $this->markMultipleAsCollected($sampleIds);
            $this->selectedPendingGroups = []; // Reset after collection
        }
    }

    public function printWorklist()
    {
        $this->dispatch('show-toast', ['type' => 'success', 'message' => 'Worklist view generated.']);
    }

    public function saveGroupRemarks($type, $index)
    {
        $group = $this->sampleCollectionData[$type][$index] ?? null;
        if (!$group) return;

        $sampleIds = collect($group['tests'])->pluck('id')->toArray();
        $remarks = $group['remarks'] ?? null;

        $validator = Validator::make(['remarks' => $remarks], SampleRules::remarks());
        if ($validator->fails()) {
            $this->dispatch('show-toast', ['type' => 'error', 'message' => 'Remarks cannot exceed 500 characters.']);
            return;
        }

        if (empty($sampleIds)) {
            $this->dispatch('show-toast', ['type' => 'error', 'message' => 'No samples found to save remarks.']);
            return;
        }
        
        $isStat = false;
        if (isset($group['stat'])) {
            $isStat = $group['stat'] === true || $group['stat'] === '1' || $group['stat'] === 'true';
        }

        Sample::whereIn('id', $sampleIds)->update([
            'remarks' => $remarks,
            'is_stat' => $isStat,
        ]);
    }

    public function saveFindingsEntry()
    {
        $data = ($this->activeLabTab === 'verification') ? $this->verificationData : $this->findingsEntryData;

        $errors = [];
        $hasAnyFinding = false;
        foreach ($data['testGroups'] ?? [] as $gIdx => $group) {
            foreach ($group['tests'] ?? [] as $tIdx => $test) {
                if (!empty($test['isHeader']) || !isset($test['finding'])) {
                    continue;
                }
                $finding = $test['finding'];
                if ($finding !== '' && $finding !== null) {
                    $hasAnyFinding = true;
                    $validator = Validator::make(['finding' => $finding], ['finding' => 'nullable|string|max:500']);
                    if ($validator->fails()) {
                        $errors[] = "Result value for '{$test['name']}' exceeds maximum length (500 chars).";
                    }
                }
            }
        }

        if (!empty($errors)) {
            $this->dispatch('show-toast', ['type' => 'error', 'message' => implode(' | ', $errors)]);
            return;
        }

        $user = User::first();
        $userId = auth()->check() ? auth()->id() : $user->id;

        $updatedSamples = [];

        try {
            foreach ($data['testGroups'] ?? [] as $group) {
                foreach ($group['tests'] as $test) {
                    if (empty($test['isHeader']) && isset($test['finding']) && $test['finding'] !== '') {
                        Finding::updateOrCreate(
                            [
                                'sample_id' => $test['sampleId'],
                                'test_parameter_id' => $test['paramId']
                            ],
                            [
                                'result_value' => $test['finding'],
                                'entered_by' => $userId,
                                'entered_at' => now(),
                            ]
                        );
                        $updatedSamples[] = $test['sampleId'];
                    }
                }
            }

            if (!empty($updatedSamples)) {
                Sample::whereIn('id', array_unique($updatedSamples))
                    ->where('status', '!=', 'Verified')
                    ->where('status', '!=', 'Dispatched')
                    ->update(['status' => 'Finding Entered']);
                
                $this->dispatch('show-toast', ['type' => 'success', 'message' => 'Findings saved successfully.']);
                $this->dispatch('refreshPathologyTable');
                $this->closeLabModal();
            } else {
                 $this->dispatch('show-toast', ['type' => 'info', 'message' => 'No new findings to save.']);
                 $this->loadAllLabData($this->labNo);
            }

        } catch (\Exception $e) {
            $this->dispatch('show-toast', ['type' => 'error', 'message' => 'Error saving findings: ' . $e->getMessage()]);
        }
    }

    public function verifyFindings()
    {
        $validator = Validator::make(['labNo' => $this->labNo], VerificationRules::verify());
        if ($validator->fails()) {
            $this->dispatch('show-toast', ['type' => 'error', 'message' => 'No lab order selected for verification.']);
            return;
        }

        $user = User::first();
        $userId = auth()->check() ? auth()->id() : $user->id;

        $order = LabOrder::where('lab_no', $this->labNo)->first();
        if ($order) {
            foreach ($order->samples as $sample) {
                if ($sample->status === 'Finding Entered' || $sample->status === 'Pending' || $sample->status === 'Collected') {
                    $sample->update(['status' => 'Verified']);
                }
            }
        } else {
            $this->dispatch('show-toast', ['type' => 'error', 'message' => 'Lab order not found.']);
            return;
        }

        $this->dispatch('show-toast', ['type' => 'success', 'message' => 'Result verification complete.']);
        $this->loadAllLabData($this->labNo);
        $this->dispatch('refreshPathologyTable');
        $this->closeLabModal();
    }

    public function previewReport()
    {
        $reportData = $this->generateReportData();
        if ($reportData) {
            $this->dispatch('preview-report-action', $reportData);
        } else {
            $this->dispatch('show-toast', ['type' => 'error', 'message' => 'No report data found.']);
        }
    }

    public $selectAllDispatch = false;
    public $selectedDispatchTests = [];

    public function updatedSelectAllDispatch($value)
    {
        if ($value) {
            $notDispatched = Collection::make($this->dispatchData['tests'] ?? [])->where('dispatched', false)->values();
            foreach ($notDispatched as $idx => $test) {
                $this->selectedDispatchTests[$idx] = $test['id'] ?? $idx;
            }
        } else {
            $this->selectedDispatchTests = [];
        }
    }

    public function dispatchTest($testId)
    {
        $validator = Validator::make(['testId' => $testId], DispatchRules::dispatchTest());
        if ($validator->fails()) {
            $this->dispatch('show-toast', ['type' => 'error', 'message' => 'Invalid sample ID.']);
            return;
        }

        $sample = Sample::find($testId);
        if ($sample) {
            $sample->update(['status' => 'Dispatched']);
            $this->dispatch('show-toast', ['type' => 'success', 'message' => 'Report dispatched successfully!']);
            $this->loadAllLabData($this->labNo);
            $this->dispatch('refreshPathologyTable');
        } else {
            $this->dispatch('show-toast', ['type' => 'error', 'message' => 'Sample not found.']);
        }
    }

    public function dispatchSelected()
    {
        $selectedKeys = array_keys(array_filter($this->selectedDispatchTests));
        if (empty($selectedKeys)) {
            $this->dispatch('show-toast', ['type' => 'warning', 'message' => 'Please select reports to dispatch.']);
            return;
        }

        $validIds = [];
        foreach ($selectedKeys as $idx) {
            $testId = $this->selectedDispatchTests[$idx] ?? null;
            if (is_numeric($testId) && $testId > 0) {
                $validIds[] = $testId;
            }
        }

        $validator = Validator::make(['selectedIds' => $validIds], DispatchRules::dispatchSelected());
        if ($validator->fails()) {
            $this->dispatch('show-toast', ['type' => 'error', 'message' => 'No valid reports selected for dispatch.']);
            return;
        }

        foreach ($validIds as $testId) {
            $sample = Sample::find($testId);
            if ($sample) {
                $sample->update(['status' => 'Dispatched']);
            }
        }

        $this->selectedDispatchTests = [];
        $this->selectAllDispatch = false;

        $this->dispatch('show-toast', ['type' => 'success', 'message' => 'Selected reports dispatched successfully!']);
        $this->loadAllLabData($this->labNo);
        $this->dispatch('refreshPathologyTable');
    }

    public function dispatchReport()
    {
        $validator = Validator::make(['labNo' => $this->labNo], DispatchRules::dispatchReport());
        if ($validator->fails()) {
            $this->dispatch('show-toast', ['type' => 'error', 'message' => 'No lab order selected.']);
            return;
        }

        $user = User::first();
        $userId = auth()->check() ? auth()->id() : $user->id;

        $order = LabOrder::where('lab_no', $this->labNo)->first();
        if ($order) {
            Dispatch::create([
                'lab_order_id' => $order->id,
                'dispatched_by' => $userId,
                'dispatched_at' => now()
            ]);
        } else {
            $this->dispatch('show-toast', ['type' => 'error', 'message' => 'Lab order not found.']);
            return;
        }
        $this->loadAllLabData($this->labNo);
    }

    // -----------------------------------------------------------------------
    // Report Data Generation
    // -----------------------------------------------------------------------

    public function generateReportData()
    {
        $labNo = $this->labNo;

        $order = \App\Models\LabOrder::with([
            'patient', 
            'samples.test.department', 
            'samples.test.parameters',
            'samples.findings.enteredBy',
            'samples.collectedBy'
        ])->where('lab_no', $labNo)->first();

        if (!$order) {
            return null;
        }

        $patient = $order->patient;
        
        $collectedBy = null;
        $enteredBy = null;
        $testGroupsHtml = "";

        // Build groups
        $groups = [];
        foreach ($order->samples as $sample) {
            if (!$collectedBy && $sample->collectedBy) $collectedBy = $sample->collectedBy->name;
            
            $deptName = $sample->test->department->name ?? 'MISC';
            if (!isset($groups[$deptName])) $groups[$deptName] = [];
            
            $findingsMap = $sample->findings->keyBy('test_parameter_id');
            foreach ($sample->test->parameters as $param) {
                $finding = $findingsMap->get($param->id);
                if ($finding && $finding->enteredBy) {
                    $enteredBy = $finding->enteredBy->name;
                }
                $groups[$deptName][] = [
                    'test_name' => $sample->test->name,
                    'param_name' => $param->name,
                    'is_header' => $param->is_header,
                    'result' => $finding ? $finding->result_value : '',
                    'unit' => $param->unit ?? '-',
                    'ref' => $param->reference_range ?? '-'
                ];
            }
        }

        foreach ($groups as $deptName => $params) {
            $testGroupsHtml .= "<div class='results-title'>" . htmlspecialchars($deptName) . "</div>";
            $testGroupsHtml .= "<table class='results-table'><thead><tr><th>Test</th><th>Result</th><th>Units</th><th>Reference Range</th></tr></thead><tbody>";
            
            $currentTest = null;
            foreach ($params as $p) {
                if ($currentTest !== $p['test_name']) {
                    $currentTest = $p['test_name'];
                    $testGroupsHtml .= "<tr><td colspan='4'><b>" . htmlspecialchars($currentTest) . "</b></td></tr>";
                }
                if ($p['is_header']) {
                     $testGroupsHtml .= "<tr><td colspan='4'><i>" . htmlspecialchars($p['param_name']) . "</i></td></tr>";
                } else {
                     $testGroupsHtml .= "<tr><td style='padding-left: 15px;'>" . htmlspecialchars($p['param_name']) . "</td><td>" . htmlspecialchars($p['result']) . "</td><td>" . htmlspecialchars($p['unit']) . "</td><td>" . htmlspecialchars($p['ref']) . "</td></tr>";
                }
            }
            $testGroupsHtml .= "</tbody></table>";
        }

        return [
            'patientName' => strtoupper($patient->name ?? 'Unknown'),
            'ageGender' => ($patient->age ?? '-') . 'Y / ' . substr($patient->gender ?? '-', 0, 1),
            'uhid' => $patient->uhid ?? '-',
            'referredBy' => $order->referred_by ?: 'Dr. Self',
            'labNo' => $order->lab_no,
            'collectedDate' => $order->created_at ? $order->created_at->format('d M Y h:i A') : '-',
            'reportedDate' => date('d M Y h:i A'),
            'patientType' => $order->patient_type ?: 'O.P.D.',
            'testGroupsHtml' => $testGroupsHtml,
            'reportedBy' => $enteredBy ?: ($collectedBy ?: 'Medical Lab Technician'),
            'verifiedBy' => Auth::user() ? Auth::user()->name : ($enteredBy ?? 'System Verified'),
        ];
    }

    // -----------------------------------------------------------------------
    // Render
    // -----------------------------------------------------------------------

    public function render()
    {
        return view('livewire.investigation.patient-modals');
    }
}
