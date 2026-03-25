<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PatientAdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $filter = $request->get('filter', 'month'); // today, week, month, year

        $query = \App\Models\Patient::query();
        
        if ($filter === 'today') {
            $query->whereDate('created_at', today());
        } elseif ($filter === 'week') {
            $query->where('created_at', '>=', now()->startOfWeek());
        } elseif ($filter === 'month') {
            $query->where('created_at', '>=', now()->startOfMonth());
        }

        $totalPatients = \App\Models\Patient::count();
        $filteredPatients = $query->count();
        
        // Gender Distribution (Real Data)
        $genderData = \App\Models\Patient::select('gender', \DB::raw('count(*) as count'))
            ->groupBy('gender')
            ->get();
        
        // Age Distribution (Real Data)
        $allPatients = \App\Models\Patient::all();
        $ageGroups = [
            '0-12y' => 0,
            '13-19y' => 0,
            '20-39y' => 0,
            '40-59y' => 0,
            '60+' => 0,
        ];

        foreach ($allPatients as $p) {
            $age = (int)$p->age;
            if ($age <= 12) $ageGroups['0-12y']++;
            elseif ($age <= 19) $ageGroups['13-19y']++;
            elseif ($age <= 39) $ageGroups['20-39y']++;
            elseif ($age <= 59) $ageGroups['40-59y']++;
            else $ageGroups['60+']++;
        }

        // Real Trends: Counts over the last 7 days
        $trends = ['total' => [], 'emergency' => [], 'appointments' => []];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $trends['total'][] = \App\Models\Patient::whereDate('created_at', $date)->count();
            $trends['emergency'][] = \App\Models\LabOrder::where('patient_from', 'ER')->whereDate('created_at', $date)->count();
            $trends['appointments'][] = \App\Models\LabOrder::whereDate('created_at', $date)->count();
        }

        // Doctor-Wise Patient Load (Real Data from LabOrders)
        $doctorLoad = \App\Models\LabOrder::select('referred_by', \DB::raw('count(*) as count'))
            ->whereNotNull('referred_by')
            ->groupBy('referred_by')
            ->orderBy('count', 'desc')
            ->take(5)
            ->get();

        $data = [
            'filter' => $filter,
            'totalPatients' => $totalPatients,
            'newPatients' => $filteredPatients,
            'ageGroups' => $ageGroups,
            'genderData' => $genderData,
            'trends' => $trends,
            'doctorLoad' => $doctorLoad,
            'stats' => [
                ['label' => 'Total Registered', 'value' => $totalPatients, 'trend' => '+12%'],
                ['label' => 'New Today', 'value' => \App\Models\Patient::whereDate('created_at', today())->count(), 'trend' => '+5%'],
                ['label' => 'Total Orders', 'value' => \App\Models\LabOrder::count(), 'trend' => '-2%'],
                ['label' => 'Beds Occupied', 'value' => 0, 'trend' => '0%'],
            ],
            'recent' => \App\Models\Patient::orderBy('created_at', 'desc')->take(5)->get()->map(function($patient) {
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
}
