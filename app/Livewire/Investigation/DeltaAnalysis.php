<?php

namespace App\Livewire\Investigation;

use Livewire\Component;
use Livewire\Attributes\Url;
use App\Models\Patient;
use App\Models\Finding;
use App\Services\DeltaAnalysisService;
use App\Services\ReferenceRangeService;

class DeltaAnalysis extends Component
{
    public string $search = '';

    /**
     * Kept in sync with ?patient= in the URL so a page reload (dev-server HMR
     * restarts, browser refresh, back/forward) restores the open patient
     * instead of bouncing back to the patient list.
     */
    #[Url(as: 'patient')]
    public ?int $selectedPatientId = null;

    public function selectPatient($patientId)
    {
        $this->selectedPatientId = $patientId;
        $this->search = '';
    }

    public function resetPatient()
    {
        $this->selectedPatientId = null;
    }

    /**
     * Every patient, newest activity first. Typing in the search box narrows
     * the list; otherwise the full registry is shown so you can pick anyone.
     */
    public function getPatientsProperty()
    {
        return Patient::query()
            ->withCount('labOrders')
            ->when(strlen($this->search) >= 2, function ($q) {
                $q->where(function ($q) {
                    $q->where('uhid', 'ilike', '%' . $this->search . '%')
                      ->orWhere('name', 'ilike', '%' . $this->search . '%')
                      ->orWhere('phone', 'ilike', '%' . $this->search . '%');
                });
            })
            ->orderByDesc('lab_orders_count')
            ->orderBy('name')
            ->take(250)
            ->get();
    }

    /**
     * Group the patient's findings by parameter, newest first, with
     * computed delta deviation against the previous result.
     */
    public function getGroupedFindingsProperty()
    {
        if (!$this->selectedPatientId) {
            return collect();
        }

        $patient = Patient::find($this->selectedPatientId);
        if (!$patient) {
            return collect();
        }

        $findings = Finding::query()
            ->whereHas('sample', fn ($q) => $q->whereHas('labOrder', fn ($l) => $l->where('patient_id', $patient->id)))
            ->with(['sample.labOrder', 'parameter.test.department', 'referenceRange'])
            ->whereNotNull('result_value')
            ->where('result_value', '!=', '')
            ->orderByDesc('entered_at')
            ->get();

        $delta = new DeltaAnalysisService();
        $refs  = new ReferenceRangeService();
        $insights = new \App\Services\ClinicalInsightsService();

        $grouped = $findings->groupBy('test_parameter_id')->map(function ($items) use ($delta, $insights) {
            $rows = $items->values();

            return [
                'parameter'  => $rows->first()->parameter,
                'testName'   => $rows->first()->parameter?->test?->name ?? '—',
                'unit'       => $rows->first()->parameter?->unit ?? '',
                'history'    => $rows->map(function ($finding, $i) use ($delta, $rows) {
                    $previous = $rows->get($i + 1); // next row is the older one
                    $computed = $delta->compute($finding->result_value, $previous);

                    return [
                        'id'           => $finding->id,
                        'lab_no'       => $finding->sample->labOrder->lab_no ?? '',
                        'bill_date'    => $finding->sample->labOrder->bill_date?->format('Y-m-d'),
                        'entered_at'   => $finding->entered_at?->format('Y-m-d H:i'),
                        'result_value' => $finding->result_value,
                        'flag'         => $finding->flag,
                        'display_range'=> $finding->display_range ?? $finding->referenceRange?->display_range,
                        'deviation'    => $computed['deviation'],
                        'is_significant' => $computed['is_significant'],
                    ];
                }),
                'analytics'  => $insights->parameterAnalytics($rows->all()),
            ];
        })->values();

        // Sort by test name then parameter name
        return $grouped->sortBy(fn ($g) => $g['testName'] . ' ' . ($g['parameter']?->name ?? ''))->values();
    }

    public function getRiskAssessmentProperty()
    {
        if (!$this->selectedPatientId) {
            return null;
        }
        $patient = Patient::find($this->selectedPatientId);
        if (! $patient) {
            return null;
        }
        return app(\App\Services\ClinicalInsightsService::class)->riskIndex($patient);
    }

    public function render()
    {
        // A patient id restored from the URL may no longer exist — drop it so
        // the page falls back to the list instead of rendering a ghost header.
        if ($this->selectedPatientId && ! Patient::whereKey($this->selectedPatientId)->exists()) {
            $this->selectedPatientId = null;
        }

        return view('livewire.investigation.delta-analysis', [
            'patients' => $this->patients,
            'groupedFindings' => $this->groupedFindings,
            'riskAssessment' => $this->riskAssessment,
        ]);
    }
}
