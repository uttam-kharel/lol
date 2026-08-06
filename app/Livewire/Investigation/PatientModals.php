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

    // Sample-collection test search filter
    public string $searchTest = '';

    /**
     * When the collection search changes, drop selections for rows that may
     * no longer be visible so "Print Barcode Sticker" never acts on hidden
     * groups.
     */
    public function updatedSearchTest(): void
    {
        $this->selectedPendingGroups = [];
    }

    // Loading flag
    public bool $loading = false;

    // Portal (public patient site) report viewer
    // The PDF itself is handed to the browser via a JS event, not kept in
    // component state, so large base64 payloads never bloat the Livewire
    // snapshot on subsequent commits.
    public bool  $showPortalReportModal = false;
    public array $portalReport          = [];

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
        $this->showPortalReportModal = false;
        $this->portalReport          = [];
        $this->dispatch('portal-report-clear');
    }

    /**
     * Fetch the published report from the public patient portal (lab-reports
     * API) so staff can see exactly what the patient sees, and show it in a
     * PDF viewer modal.
     */
    public function openPortalReport(): void
    {
        if (!$this->labNo) {
            $this->dispatch('show-toast', ['type' => 'warning', 'message' => 'No lab order open.']);
            return;
        }

        $order = \App\Models\LabOrder::where('lab_no', $this->labNo)->first();
        $hospitalNo = $order?->patient_id !== null ? (string) $order->patient_id : null;

        $result = app(\App\Services\PortalSyncService::class)->fetchReport($this->labNo, $hospitalNo);

        if ($result['success']) {
            $report = $result['report'];
            $pdf = $report['pdf_base64'] ?? null;
            unset($report['pdf_base64']);

            $this->portalReport = $report;
            $this->showPortalReportModal = true;

            if ($pdf) {
                $this->dispatch('portal-report-pdf', pdf: $pdf);
            }
        } else {
            $this->dispatch('show-toast', ['type' => 'warning', 'message' => 'Portal report unavailable: '.$result['message']]);
        }
    }

    public function closePortalReport(): void
    {
        $this->showPortalReportModal = false;
        $this->portalReport          = [];
        $this->dispatch('portal-report-clear');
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

        $refService = app(\App\Services\ReferenceRangeService::class);
        $deltaService = app(\App\Services\DeltaAnalysisService::class);

        $updatedSamples = [];

        try {
            \Illuminate\Support\Facades\DB::transaction(function () use ($data, $refService, $deltaService, $userId, &$updatedSamples) {
                foreach ($data['testGroups'] ?? [] as $group) {
                    foreach ($group['tests'] as $test) {
                        if (empty($test['isHeader']) && isset($test['finding']) && $test['finding'] !== '') {
                            $param = \App\Models\TestParameter::with('referenceRanges')->find($test['paramId']);
                            $finding = \App\Models\Finding::firstOrNew([
                                'sample_id' => $test['sampleId'],
                                'test_parameter_id' => $test['paramId'],
                            ]);

                            // Resolve range + flag for this patient
                            $order = \App\Models\LabOrder::where('lab_no', $this->labNo)->with('patient')->first();
                            $ageYears = $order && $order->patient ? $this->extractAgeYears($order->patient->age) : null;
                            $range = $param ? $refService->resolveFor($param, $order?->patient?->gender, $ageYears) : null;
                            $flag = $range ? $refService->flag($test['finding'], $range) : ($test['flag'] ?? 'Normal');

                            // Delta: previous result for same parameter & patient
                            $previous = ($order && $order->patient && $param)
                                ? $deltaService->historyFor($order->patient, $param, $finding->id)->first()
                                : null;
                            $computed = $deltaService->compute($test['finding'], $previous, $param?->test?->delta_deviation);

                            $finding->fill([
                                'result_value' => $test['finding'],
                                'reference_range_id' => $range?->id ?? $test['refRangeId'] ?? null,
                                'normal_low' => $range?->normal_low ?? $test['normalLow'] ?? null,
                                'normal_high' => $range?->normal_high ?? $test['normalHigh'] ?? null,
                                'critical_low' => $range?->critical_low ?? $test['criticalLow'] ?? null,
                                'critical_high' => $range?->critical_high ?? $test['criticalHigh'] ?? null,
                                'display_range' => $range?->display_range ?? $test['refRange'] ?? null,
                                'flag' => $flag,
                                'abnormal' => $refService->isAbnormal($flag),
                                'delta_deviation_value' => $computed['deviation'],
                                'delta_previous' => $computed['previous'],
                                'entered_by' => $userId,
                                'entered_at' => now(),
                            ])->save();

                            $updatedSamples[] = $test['sampleId'];
                        }
                    }
                }

                if (!empty($updatedSamples)) {
                    // Mark these samples as 'Finding Entered'
                    \App\Models\Sample::whereIn('id', array_unique($updatedSamples))
                        ->where('status', '!=', 'Verified') // Don't downgrade if already verified
                        ->where('status', '!=', 'Dispatched')
                        ->update(['status' => 'Finding Entered']);
                }
            });

            if (!empty($updatedSamples)) {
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

        // Simply marking all samples for this lab order as Verified
        $order = \App\Models\LabOrder::where('lab_no', $this->labNo)
            ->with([
                'patient',
                'samples.test.department',
                'samples.test.parameters',
                'samples.findings.enteredBy',
                'samples.collectedBy',
            ])
            ->first();
        if ($order) {
            foreach ($order->samples as $sample) {
                if (in_array($sample->status, ['Finding Entered', 'Pending', 'Collected', 'Hold'])) {
                    $sample->update(['status' => 'Verified']);
                }
            }
        } else {
            $this->dispatch('show-toast', ['type' => 'error', 'message' => 'Lab order not found.']);
            return;
        }

        $this->dispatch('show-toast', ['type' => 'success', 'message' => 'Result verification complete.']);

        // Publish the verified report to the public patient portal so the patient
        // can view their results online. Non-blocking — a failure just toasts.
        if ($order && $order->patient) {
            $portalService = app(\App\Services\PortalSyncService::class);
            $result = $portalService->pushVerifiedReport($order);

            if ($result['success']) {
                $this->dispatch('show-toast', ['type' => 'success', 'message' => $result['message']]);
            } else {
                $this->dispatch('show-toast', ['type' => 'warning', 'message' => 'Verified locally, but portal push failed: ' . $result['message']]);
            }
        }

        $this->loadAllLabData($this->labNo);
        $this->dispatch('refreshPathologyTable');
        $this->closeLabModal();
    }

    /**
     * Hold / release an unverified order.
     *
     * Toggles: if any unverified sample is currently 'Hold' the order is
     * released back to 'Finding Entered'; otherwise every finding-entered
     * sample is moved to 'Hold' so it leaves the verification queue.
     * Verify still works on held orders (verifyFindings accepts 'Hold').
     */
    public function holdVerification()
    {
        $order = \App\Models\LabOrder::where('lab_no', $this->labNo)->with('samples')->first();
        if (!$order) {
            $this->dispatch('show-toast', ['type' => 'error', 'message' => 'Order not found.']);
            return;
        }

        $samples = $order->samples;
        $hasHold = $samples->contains(fn($s) => $s->status === 'Hold');

        $count = 0;
        foreach ($samples as $sample) {
            if ($hasHold && $sample->status === 'Hold') {
                $sample->update(['status' => 'Finding Entered']);
                $count++;
            } elseif (!$hasHold && in_array($sample->status, ['Finding Entered', 'Pending', 'Collected'])) {
                $sample->update(['status' => 'Hold']);
                $count++;
            }
        }

        $this->dispatch('show-toast', [
            'type' => 'success',
            'message' => $hasHold
                ? ($count > 0 ? $count . ' test' . ($count > 1 ? 's' : '') . ' released from hold.' : 'Nothing to release.')
                : ($count > 0 ? $count . ' test' . ($count > 1 ? 's' : '') . ' held for review.' : 'No unverified tests to hold.'),
        ]);
        $this->loadAllLabData($this->labNo);
        $this->dispatch('refreshPathologyTable');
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

    // -----------------------------------------------------------------------
    // Report Data Generation
    // -----------------------------------------------------------------------

    public function generateReportData()
    {
        $order = \App\Models\LabOrder::with([
            'patient', 
            'samples.test.department', 
            'samples.test.parameters',
            'samples.findings.enteredBy',
            'samples.collectedBy'
        ])->where('lab_no', $this->labNo)->first();

        if (!$order) {
            return null;
        }

        $service = app(\App\Services\PortalSyncService::class);
        $data = $service->reportData($order);
        $data['testGroupsHtml'] = $service->reportGroupsHtml($data['groups']);

        return $data;
    }

    // -----------------------------------------------------------------------
    // Render
    // -----------------------------------------------------------------------

    public function render()
    {
        return view('livewire.investigation.patient-modals');
    }
}
