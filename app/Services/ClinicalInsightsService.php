<?php

namespace App\Services;

use App\Models\Finding;
use App\Models\Patient;

/**
 * Clinical analytics engine.
 *
 * A transparent, explainable set of algorithms applied to a patient's lab
 * history:
 *  - z-score:       how far a result sits from the centre of its reference
 *                   range, in reference-range "standard deviations".
 *  - trend slope:   least-squares slope across a parameter's history (per day).
 *  - risk index:    weighted aggregate (critical/abnormal flags + significant
 *                   deltas + trend direction) producing a Low/Moderate/High/
 *                   Critical outcome for the patient's most recent report.
 *  - outcome text:  a human-readable conclusion for reports.
 *
 * Every number is explainable — each point maps to a documented factor.
 */
class ClinicalInsightsService
{
    /**
     * Compute the z-score of a finding against its reference range.
     * Returns null when the range is incomplete.
     */
    public function zScore(?Finding $finding): ?float
    {
        if (!$finding || !is_numeric($finding->result_value)) {
            return null;
        }

        $low = $finding->normal_low;
        $high = $finding->normal_high;
        if ($low === null || $high === null || (float) $high <= (float) $low) {
            return null;
        }

        $value = (float) $finding->result_value;
        $mid = ((float) $low + (float) $high) / 2;
        // Approximate SD as a quarter of the reference span (common heuristic)
        $sd = ((float) $high - (float) $low) / 4;
        if ($sd <= 0) {
            return null;
        }

        return round(($value - $mid) / $sd, 2);
    }

    /**
     * Least-squares slope (per day) across a parameter's history.
     * @param array<int, array{date: string, value: float}> $points oldest→newest
     */
    public function trendSlope(array $points): ?float
    {
        $n = count($points);
        if ($n < 2) {
            return null;
        }

        // Convert dates to days since the first point
        $x = [];
        $y = [];
        $base = null;
        foreach ($points as $p) {
            $day = (int) round(strtotime((string) $p['date']) / 86400);
            $base ??= $day;
            $x[] = $day - $base;
            $y[] = (float) $p['value'];
        }

        $xMean = array_sum($x) / $n;
        $yMean = array_sum($y) / $n;

        $num = 0.0;
        $den = 0.0;
        for ($i = 0; $i < $n; $i++) {
            $num += ($x[$i] - $xMean) * ($y[$i] - $yMean);
            $den += ($x[$i] - $xMean) ** 2;
        }

        if ($den == 0) {
            return null;
        }

        return round($num / $den, 4);
    }

    /**
     * Risk assessment for the patient's latest report (most recent lab order
     * that has at least one finding).
     *
     * @return array{level: string, score: int, factors: array<int, string>, findings: int, abnormal: int, critical: int}
     */
    public function riskIndex(Patient $patient): array
    {
        $order = \App\Models\LabOrder::query()
            ->where('patient_id', $patient->id)
            ->whereHas('samples.findings', fn ($q) => $q->whereNotNull('result_value')->where('result_value', '!=', ''))
            ->with(['samples.findings.parameter'])
            ->latest('bill_date')
            ->first();

        $findings = $order?->samples->flatMap(fn ($s) => $s->findings) ?? collect();

        $score = 0;
        $factors = [];
        $abnormal = 0;
        $critical = 0;
        $count = 0;

        foreach ($findings as $finding) {
            if ($finding->result_value === null || $finding->result_value === '') {
                continue;
            }
            $count++;
            $flag = $finding->flag;

            if (in_array($flag, ['Critical', 'Critical High', 'Critical Low', 'critical'])) {
                $score += 3;
                $critical++;
                $factors[] = ($finding->parameter?->name ?? 'Parameter') . ': critical value';
            } elseif ($flag && $flag !== 'Normal') {
                $score += 1;
                $abnormal++;
                $factors[] = ($finding->parameter?->name ?? 'Parameter') . ': abnormal (' . $flag . ')';
            }

            // Significant delta on this report
            if ((float) $finding->delta_deviation_value > 0 && $finding->delta_previous) {
                $score += 1;
                $factors[] = ($finding->parameter?->name ?? 'Parameter') . ': significant change vs previous';
            }
        }

        if ($count === 0) {
            return ['level' => 'No Data', 'score' => 0, 'factors' => [], 'findings' => 0, 'abnormal' => 0, 'critical' => 0];
        }

        // Normalise to a 0-100 scale
        $score = min(100, (int) round($score / max(1, $count) * 20));

        $level = match (true) {
            $score >= 60 => 'Critical',
            $score >= 35 => 'High',
            $score >= 15 => 'Moderate',
            default => 'Low',
        };

        return [
            'level' => $level,
            'score' => $score,
            'factors' => array_slice(array_unique($factors), 0, 6),
            'findings' => $count,
            'abnormal' => $abnormal,
            'critical' => $critical,
        ];
    }

    /**
     * Human-readable outcome paragraph used on reports.
     */
    public function outcomeText(Patient $patient): string
    {
        $risk = $this->riskIndex($patient);

        if ($risk['level'] === 'No Data') {
            return 'No laboratory findings available for analysis.';
        }

        $parts = [
            "Risk assessment: {$risk['level']} (score {$risk['score']}/100)",
            "{$risk['findings']} parameter(s) evaluated",
        ];

        if ($risk['critical'] > 0) {
            $parts[] = "{$risk['critical']} critical value(s) require immediate clinical review";
        } elseif ($risk['abnormal'] > 0) {
            $parts[] = "{$risk['abnormal']} abnormal value(s) warrant follow-up";
        } else {
            $parts[] = 'all values within reference ranges';
        }

        if (!empty($risk['factors'])) {
            $parts[] = 'Key factors: ' . implode('; ', $risk['factors']);
        }

        return implode('. ', $parts) . '.';
    }

    /**
     * Per-parameter analytics: z-score of the latest value + trend slope.
     * @param array<int, Finding> $findings same parameter, newest first
     */
    public function parameterAnalytics(array $findings): array
    {
        if (empty($findings)) {
            return ['latest_z' => null, 'trend_slope' => null, 'trend_direction' => '—', 'points' => 0];
        }

        $latest = $findings[0];
        $points = collect($findings)->reverse()->map(function ($f) {
            return [
                'date' => $f->entered_at?->format('Y-m-d') ?? $f->sample?->labOrder?->bill_date?->format('Y-m-d'),
                'value' => (float) $f->result_value,
            ];
        })->filter(fn ($p) => $p['date'] !== null && is_finite($p['value']))->values()->all();

        $slope = $this->trendSlope($points);
        $direction = match (true) {
            $slope === null => '—',
            $slope > 0.05 => 'Rising',
            $slope < -0.05 => 'Falling',
            default => 'Stable',
        };

        return [
            'latest_z' => $this->zScore($latest),
            'trend_slope' => $slope,
            'trend_direction' => $direction,
            'points' => count($points),
        ];
    }
}
