<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Investigation\ReportController;
use Illuminate\Http\Request;

/**
 * Top-level Reports module: a directory of every report in the system,
 * grouped by category, each opening the real report page.
 */
class ReportsController extends Controller
{
    public function dashboard(Request $request)
    {
        $categories = [
            'Lab Reports' => collect(ReportController::REPORTS)->map(fn ($r, $slug) => [
                'title' => $r['title'],
                'desc'  => $r['desc'],
                'icon'  => $r['icon'],
                'color' => $r['color'],
                'href'  => '/modules/investigation/report/'.$slug,
            ])->values(),

            'Analysis' => collect([
                [
                    'title' => 'Delta Analysis',
                    'desc'  => "Compare a patient's results over time with delta deviation, trends & risk",
                    'icon'  => 'M3 3v18h18M8 17v-5m4 5v-9m4 9v-3',
                    'color' => 'warning',
                    'href'  => '/modules/investigation/delta-analysis',
                ],
                [
                    'title' => 'Analytics Dashboard',
                    'desc'  => 'Population statistics, outlier detection & risk distribution across all findings',
                    'icon'  => 'M3 3v18h18M18 17V9m-5 8V5m-5 12v-6',
                    'color' => 'info',
                    'href'  => '/modules/investigation/analytics',
                ],
            ]),
        ];

        $all = collect($categories)->flatten(1);

        return view('modules.reports.dashboard', [
            'module'       => 'reports',
            'moduleConfig' => \App\Models\Module::find('reports'),
            'categories'   => $categories,
            'total'        => $all->count(),
        ]);
    }
}
