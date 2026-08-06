<?php

namespace App\Services\Concerns;

use App\Models\Finding;
use App\Models\Patient;

/**
 * Shared lookup for the patient's most recent numeric finding, used by the
 * smart-queue scoring, follow-up recommendation and clinical analytics.
 */
trait FindsLatestFinding
{
    protected function lastFinding(Patient $patient): ?Finding
    {
        return Finding::query()
            ->whereHas('sample.labOrder', fn ($q) => $q->where('patient_id', $patient->id))
            ->whereNotNull('result_value')
            ->orderByDesc('entered_at')
            ->first();
    }
}
