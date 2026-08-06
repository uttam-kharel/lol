<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PatientAdminController extends Controller
{
    /**
     * Base patient query for the given filter window (today | week | month | year).
     * Shared by the dashboard and the CSV export so both always agree.
     */
    private function filteredQuery(string $filter)
    {
        $query = \App\Models\Patient::query();

        if ($filter === 'today') {
            $query->whereDate('created_at', today());
        } elseif ($filter === 'week') {
            $query->where('created_at', '>=', now()->startOfWeek());
        } elseif ($filter === 'month') {
            $query->where('created_at', '>=', now()->startOfMonth());
        }

        return $query;
    }

    public function dashboard(Request $request)
    {
        $filter = $request->get('filter', 'month'); // today, week, month, year

        $totalPatients = \App\Models\Patient::count();
        $filteredPatients = $this->filteredQuery($filter)->count();

        // Gender Distribution (Real Data)
        $genderData = \App\Models\Patient::select('gender', \DB::raw('count(*) as count'))
            ->groupBy('gender')
            ->get();

        // Age Distribution (Real Data)
        $allPatients = \App\Models\Patient::all();
        $ageGroups = ['0-12y' => 0, '13-19y' => 0, '20-39y' => 0, '40-59y' => 0, '60+' => 0];
        foreach ($allPatients as $p) {
            $age = (int) $p->age;
            if ($age <= 12) $ageGroups['0-12y']++;
            elseif ($age <= 19) $ageGroups['13-19y']++;
            elseif ($age <= 39) $ageGroups['20-39y']++;
            elseif ($age <= 59) $ageGroups['40-59y']++;
            else $ageGroups['60+']++;
        }

        // Doctor-Wise Patient Load (Real Data from LabOrders)
        $doctorLoad = \App\Models\LabOrder::select('referred_by', \DB::raw('count(*) as count'))
            ->whereNotNull('referred_by')
            ->groupBy('referred_by')
            ->orderBy('count', 'desc')
            ->take(5)
            ->get();

        // Real patient-derived numbers (replaces the old hardcoded zeros).
        $inPatients = \App\Models\LabOrder::where('patient_from', 'IP')
            ->distinct()->count('patient_id');
        // Returning patients = anyone with more than one order.
        $followUps = \App\Models\LabOrder::select('patient_id')
            ->groupBy('patient_id')
            ->havingRaw('COUNT(*) > 1')
            ->get()
            ->count();
        $newToday = \App\Models\Patient::whereDate('created_at', today())->count();
        $emergencyToday = \App\Models\LabOrder::where('patient_from', 'ER')
            ->whereDate('created_at', today())
            ->distinct()->count('patient_id');

        // Start of the current filter window (null = all time).
        $periodStart = $this->periodStart($filter);

        // ── Real appointment stats (from the Appointment model) ─────────────
        $apptScope = fn ($q) => $periodStart ? $q->where('appointment_date', '>=', $periodStart) : $q;
        $appointmentsAttended = $apptScope(\App\Models\Appointment::where('status', \App\Models\Appointment::STATUS_COMPLETED))->count();
        $appointmentsCancelled = $apptScope(\App\Models\Appointment::where('status', \App\Models\Appointment::STATUS_CANCELLED))->count();

        // ── Real insurance / scheme stats ───────────────────────────────────
        // Patients carrying a scheme (govt/private insurer) = active claims.
        $schemeClaims = \App\Models\Patient::whereNotNull('scheme')->where('scheme', '!=', '')->count();
        // Scheme patients whose latest order is still unpaid = pending approval.
        $schemePending = \App\Models\LabOrder::where('payment_status', 'Pending')
            ->whereHas('patient', fn ($q) => $q->whereNotNull('scheme')->where('scheme', '!=', ''))
            ->distinct()->count('patient_id');

        // ── Real catalog + finding counts (replaces the Bed Count card) ─────
        $testsCatalog = \App\Models\Test::count();
        $totalFindings = \App\Models\Finding::count();

        // ── Real ADT-style movement (from LabOrder patient_from) ───────────
        $orderScope = fn ($q) => $periodStart ? $q->where('bill_date', '>=', $periodStart) : $q;
        $movement = [
            'admissions'   => $orderScope(\App\Models\LabOrder::where('patient_from', 'IP'))
                ->distinct()->count('patient_id'),
            'discharges'   => $orderScope(\App\Models\LabOrder::whereHas('samples', fn ($s) => $s->where('status', 'Dispatched')))
                ->distinct()->count('patient_id'),
            'transfers'    => $orderScope(\App\Models\LabOrder::where('patient_from', 'ER'))
                ->distinct()->count('patient_id'),
        ];

        // Real 7-day series for the movement sparklines (each metric's own
        // daily counts over the last week).
        $movementTrend = ['admissions' => [], 'discharges' => [], 'transfers' => []];
        for ($i = 6; $i >= 0; $i--) {
            $day = now()->subDays($i)->toDateString();
            $movementTrend['admissions'][] = \App\Models\LabOrder::where('patient_from', 'IP')->whereDate('bill_date', $day)->count();
            $movementTrend['discharges'][] = \App\Models\LabOrder::whereHas('samples', fn ($s) => $s->where('status', 'Dispatched'))->whereDate('bill_date', $day)->count();
            $movementTrend['transfers'][] = \App\Models\LabOrder::where('patient_from', 'ER')->whereDate('bill_date', $day)->count();
        }

        // Real period-over-period change for the movement cards (current
        // window vs the equally-long window immediately before it).
        $prevStart = $periodStart ? (clone $periodStart)->sub($this->periodDuration($filter)) : null;
        $movementPct = [
            'admissions' => $this->pctChange(
                $orderScope(\App\Models\LabOrder::where('patient_from', 'IP'))->count(),
                \App\Models\LabOrder::where('patient_from', 'IP')->when($prevStart, fn ($q) => $q->where('bill_date', '>=', $prevStart)->where('bill_date', '<', $periodStart))->count()
            ),
            'discharges' => $this->pctChange(
                $orderScope(\App\Models\LabOrder::whereHas('samples', fn ($s) => $s->where('status', 'Dispatched')))->count(),
                \App\Models\LabOrder::whereHas('samples', fn ($s) => $s->where('status', 'Dispatched'))->when($prevStart, fn ($q) => $q->where('bill_date', '>=', $prevStart)->where('bill_date', '<', $periodStart))->count()
            ),
            'transfers' => $this->pctChange(
                $orderScope(\App\Models\LabOrder::where('patient_from', 'ER'))->count(),
                \App\Models\LabOrder::where('patient_from', 'ER')->when($prevStart, fn ($q) => $q->where('bill_date', '>=', $prevStart)->where('bill_date', '<', $periodStart))->count()
            ),
        ];

        // 'all' has no previous window — the chip is meaningless, null it out.
        if ($periodStart === null) {
            $movementPct = array_map(fn () => null, $movementPct);
        }

        $data = [
            'filter' => $filter,
            'totalPatients' => $totalPatients,
            'newPatients' => $filteredPatients,
            'ageGroups' => $ageGroups,
            'genderData' => $genderData,
            'doctorLoad' => $doctorLoad,
            'inPatients' => $inPatients,
            'followUps' => $followUps,
            'newToday' => $newToday,
            'emergencyToday' => $emergencyToday,
            'appointmentsAttended' => $appointmentsAttended,
            'appointmentsCancelled' => $appointmentsCancelled,
            'schemeClaims' => $schemeClaims,
            'schemePending' => $schemePending,
            'testsCatalog' => $testsCatalog,
            'totalFindings' => $totalFindings,
            'movement' => $movement,
            'movementPct' => $movementPct,
            'movementTrend' => $movementTrend,
            'recent' => \App\Models\Patient::orderBy('created_at', 'desc')->take(5)->get()->map(function ($patient) {
                return [
                    'name' => $patient->name,
                    'age' => $patient->age,
                    'gender' => $patient->gender,
                    'time' => $patient->created_at->diffForHumans(),
                ];
            })->toArray()
        ];

        return view('modules.patient-administration.dashboard', $data);
    }

    /**
     * Start of the current filter window as a Carbon instance (null = all time).
     */
    private function periodStart(string $filter): ?\Carbon\Carbon
    {
        return match ($filter) {
            'today' => now()->startOfDay(),
            'week'  => now()->startOfWeek(),
            'month' => now()->startOfMonth(),
            default => null,
        };
    }

    /**
     * Length of the current filter window (used to find the previous window).
     */
    private function periodDuration(string $filter): \DateInterval
    {
        return match ($filter) {
            'today' => new \DateInterval('P1D'),
            'week'  => new \DateInterval('P7D'),
            'month' => new \DateInterval('P1M'),
            default => new \DateInterval('P1Y'),
        };
    }

    /**
     * Percentage change between two counts (used for the dashboard trend chips).
     */
    private function pctChange(int $current, int $previous): string
    {
        if ($previous <= 0) {
            return $current > 0 ? '+100%' : '0%';
        }

        $pct = (int) round(($current - $previous) / $previous * 100);
        return ($pct >= 0 ? '+' : '') . $pct . '%';
    }

    /**
     * CSV export of the currently-filtered patient list (same filter logic
     * as the dashboard).
     */
    public function exportCsv(Request $request)
    {
        $filter = $request->get('filter', 'month');

        $patients = $this->filteredQuery($filter)->orderByDesc('created_at')->get();

        $filename = 'patients-' . $filter . '-' . now()->format('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () use ($patients) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['UHID', 'Name', 'Age', 'Gender', 'Phone', 'Address', 'Registered At']);
            foreach ($patients as $p) {
                fputcsv($handle, [
                    $p->uhid,
                    $p->name,
                    $p->age,
                    $p->gender,
                    $p->phone ?? '',
                    $p->address ?? '',
                    $p->created_at?->format('Y-m-d H:i:s') ?? '',
                ]);
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
