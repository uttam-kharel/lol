<?php

namespace App\Services;

use App\Models\Finding;
use App\Models\Patient;
use App\Models\TestParameter;

/**
 * Delta analysis — compares a patient's current result against their previous
 * results for the same parameter, computing the % deviation and flagging
 * significant changes (useful for clinicians and AI feature engineering).
 */
class DeltaAnalysisService
{
    /**
     * Previous (verified/entered) findings for the same parameter & patient,
     * newest first. Excludes the current finding.
     */
    public function historyFor(Patient $patient, TestParameter $parameter, ?int $excludeFindingId = null)
    {
        return Finding::query()
            ->whereHas('sample', function ($q) use ($patient) {
                $q->whereHas('labOrder', fn ($l) => $l->where('patient_id', $patient->id));
            })
            ->where('test_parameter_id', $parameter->id)
            ->when($excludeFindingId, fn ($q) => $q->where('id', '!=', $excludeFindingId))
            ->whereNotNull('result_value')
            ->where('result_value', '!=', '')
            ->with(['sample.labOrder', 'referenceRange'])
            ->orderByDesc('entered_at')
            ->get();
    }

    /**
     * Compute delta metadata for a numeric result against the previous numeric result.
     *
     * @return array{previous: ?array, deviation: ?float, is_significant: bool}
     */
    public function compute(?string $currentValue, ?Finding $previous, ?float $threshold = null): array
    {
        if ($currentValue === null || $currentValue === '' || $previous === null) {
            return ['previous' => null, 'deviation' => null, 'is_significant' => false];
        }

        $current = filter_var($currentValue, FILTER_VALIDATE_FLOAT);
        $prior   = filter_var($previous->result_value, FILTER_VALIDATE_FLOAT);

        // A zero prior makes a percentage deviation undefined (e.g. 0 -> 5 is
        // infinite %). We intentionally report no deviation in that case and let
        // the normal/critical flag carry the clinical signal instead.
        if ($current === false || $prior === false || $prior == 0) {
            return [
                'previous' => $this->snapshot($previous),
                'deviation' => null,
                'is_significant' => false,
            ];
        }

        $deviation = (($current - $prior) / abs($prior)) * 100;

        $threshold = $threshold ?? 20.0; // default 20% deviation is significant
        $isSignificant = abs($deviation) >= abs($threshold);

        return [
            'previous' => $this->snapshot($previous),
            'deviation' => round($deviation, 2),
            'is_significant' => $isSignificant,
        ];
    }

    /**
     * Build the delta_previous snapshot stored on a finding.
     */
    public function snapshot(Finding $finding): array
    {
        return [
            'finding_id'   => $finding->id,
            'lab_no'       => $finding->sample->labOrder->lab_no ?? null,
            'bill_date'    => $finding->sample->labOrder->bill_date?->format('Y-m-d') ?? null,
            'result_value' => $finding->result_value,
            'flag'         => $finding->flag,
            'entered_at'   => $finding->entered_at?->format('Y-m-d H:i:s'),
        ];
    }
}
