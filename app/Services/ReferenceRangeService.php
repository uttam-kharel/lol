<?php

namespace App\Services;

use App\Models\ReferenceRange;
use App\Models\TestParameter;

/**
 * Resolves the applicable reference range for a patient (by gender/age) and
 * computes the result flag (Low / Normal / High / Critical Low / Critical High).
 */
class ReferenceRangeService
{
    /**
     * Resolve the best matching active reference range for a parameter.
     *
     * @param string|null $gender 'M'/'F'/'O' or 'Male'/'Female'
     * @param int|null    $ageYears approximate age in years (may be fractional)
     */
    public function resolveFor(TestParameter $parameter, ?string $gender = null, ?int $ageYears = null): ?ReferenceRange
    {
        $ranges = $parameter->referenceRanges()->where('active', true)->get();
        if ($ranges->isEmpty()) {
            return null;
        }

        $genderKey = $this->normalizeGender($gender);

        // 1. Exact gender match, then age in range
        $match = $ranges->first(function ($r) use ($genderKey, $ageYears) {
            return $this->genderMatches($r->gender, $genderKey)
                && $this->ageInRange($r, $ageYears);
        });
        if ($match) {
            return $match;
        }

        // 2. 'Both' gender, age in range
        $match = $ranges->first(function ($r) use ($ageYears) {
            return $r->gender === 'Both' && $this->ageInRange($r, $ageYears);
        });
        if ($match) {
            return $match;
        }

        // 3. Any active range for this parameter (first by order)
        return $ranges->first();
    }

    /**
     * Compute the flag for a numeric result against a resolved range.
     *
     * Returns one of: Normal, Low, High, Critical Low, Critical High
     */
    public function flag(?string $resultValue, ?ReferenceRange $range): string
    {
        if ($resultValue === null || $resultValue === '' || $range === null) {
            return 'Normal';
        }

        $value = filter_var($resultValue, FILTER_VALIDATE_FLOAT);
        if ($value === false) {
            return 'Normal';
        }

        if ($range->critical_low !== null && $value < $range->critical_low) {
            return 'Critical Low';
        }
        if ($range->critical_high !== null && $value > $range->critical_high) {
            return 'Critical High';
        }
        if ($range->normal_low !== null && $value < $range->normal_low) {
            return 'Low';
        }
        if ($range->normal_high !== null && $value > $range->normal_high) {
            return 'High';
        }

        return 'Normal';
    }

    public function isAbnormal(string $flag): bool
    {
        return in_array($flag, ['Low', 'High', 'Critical Low', 'Critical High'], true);
    }

    private function genderMatches(string $rangeGender, ?string $genderKey): bool
    {
        if ($rangeGender === 'Both') {
            return true;
        }
        if ($genderKey === null) {
            return true;
        }
        $map = [
            'M' => 'Male',
            'F' => 'Female',
        ];
        return ($map[$genderKey] ?? $genderKey) === $rangeGender;
    }

    private function ageInRange(ReferenceRange $range, ?int $ageYears): bool
    {
        if ($ageYears === null) {
            return true;
        }

        $from = $this->toYears($range->age_from, $range->age_from_type);
        $to   = $this->toYears($range->age_to, $range->age_to_type);

        return $ageYears >= $from && $ageYears <= $to;
    }

    private function toYears(int $value, string $type): float
    {
        return match ($type) {
            'Days'   => $value / 365,
            'Months' => $value / 12,
            default  => $value,
        };
    }

    private function normalizeGender(?string $gender): ?string
    {
        if ($gender === null) {
            return null;
        }
        $g = strtoupper(substr(trim($gender), 0, 1));
        return in_array($g, ['M', 'F', 'O'], true) ? $g : null;
    }
}
