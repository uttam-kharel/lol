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
     * Each row carries live per-patient stats (findings count, last result
     * date, latest value, risk level) so the list is informative at a glance.
     */
    public function getPatientsProperty()
    {
        $patients = Patient::query()
            ->withCount('labOrders')
            ->when(strlen($this->search) >= 2, function ($q) {
                $q->where(function ($q) {
                    $q->where('uhid', 'like', '%' . $this->search . '%')
                      ->orWhere('name', 'like', '%' . $this->search . '%')
                      ->orWhere('phone', 'like', '%' . $this->search . '%');
                });
            })
            ->orderByDesc('lab_orders_count')
            ->orderBy('name')
            ->take(250)
            ->get();

        // Latest finding per patient (findings → samples → lab_orders).
        // DB-agnostic: fetch the newest finding id per patient (ids are
        // monotonic), then hydrate those rows. Avoids Postgres-only
        // DISTINCT ON so the same query runs on SQLite in tests.
        $latestIds = Finding::query()
            ->join('samples', 'samples.id', '=', 'findings.sample_id')
            ->join('lab_orders', 'lab_orders.id', '=', 'samples.lab_order_id')
            ->whereNotNull('findings.result_value')
            ->where('findings.result_value', '!=', '')
            ->whereIn('lab_orders.patient_id', $patients->pluck('id'))
            ->selectRaw('lab_orders.patient_id, MAX(findings.id) as max_id')
            ->groupBy('lab_orders.patient_id')
            ->get()
            ->pluck('max_id');

        $latest = Finding::query()
            ->selectRaw('lab_orders.patient_id, findings.result_value, findings.entered_at, test_parameters.name AS parameter_name')
            ->join('samples', 'samples.id', '=', 'findings.sample_id')
            ->join('lab_orders', 'lab_orders.id', '=', 'samples.lab_order_id')
            ->leftJoin('test_parameters', 'test_parameters.id', '=', 'findings.test_parameter_id')
            ->whereIn('findings.id', $latestIds)
            ->get()
            ->keyBy('patient_id');

        // Findings count per patient.
        $counts = Finding::query()
            ->join('samples', 'samples.id', '=', 'findings.sample_id')
            ->join('lab_orders', 'lab_orders.id', '=', 'samples.lab_order_id')
            ->whereNotNull('findings.result_value')
            ->where('findings.result_value', '!=', '')
            ->whereIn('lab_orders.patient_id', $patients->pluck('id'))
            ->selectRaw('lab_orders.patient_id, count(*) as total')
            ->groupBy('lab_orders.patient_id')
            ->pluck('total', 'patient_id');

        return $patients->map(function ($patient) use ($latest, $counts) {
            $l = $latest->get($patient->id);
            $patient->findings_count = (int) ($counts->get($patient->id) ?? 0);
            $patient->latest_result = $l?->result_value;
            $patient->latest_result_date = $l?->entered_at?->format('d M Y');
            $patient->latest_parameter = $l?->parameter_name;
            return $patient;
        });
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
