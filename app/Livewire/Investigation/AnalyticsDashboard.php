<?php

namespace App\Livewire\Investigation;

use Livewire\Component;
use App\Services\PopulationAnalyticsService;

/**
 * Population analytics dashboard — ML-style algorithms across all patient
 * reports, rendered with Chart.js graphs.
 */
class AnalyticsDashboard extends Component
{
    public int $trendDays = 30;
    public int $outlierMin = 5;

    /** Single shared instance so the service's request-scoped cache actually works. */
    private ?PopulationAnalyticsService $service = null;

    public function getService(): PopulationAnalyticsService
    {
        return $this->service ??= app(PopulationAnalyticsService::class);
    }

    public function getOverviewProperty()
    {
        return $this->getService()->overview();
    }

    public function getDistributionProperty()
    {
        return $this->getService()->distributionStats();
    }

    public function getOutliersProperty()
    {
        return $this->getService()->outliers($this->outlierMin);
    }

    public function getAbnormalRatesProperty()
    {
        return $this->getService()->abnormalRates();
    }

    public function getTatProperty()
    {
        return $this->getService()->tatAnalysis();
    }

    public function getTrendProperty()
    {
        return $this->getService()->volumeTrend($this->trendDays);
    }

    public function getRiskDistributionProperty()
    {
        return $this->getService()->riskDistribution();
    }

    public function changeTrendDays($days)
    {
        $this->trendDays = (int) $days;
    }

    public function render()
    {
        return view('livewire.investigation.analytics-dashboard', [
            'overview'        => $this->overview,
            'distribution'    => $this->distribution,
            'outliers'        => $this->outliers,
            'abnormalRates'   => $this->abnormalRates,
            'tat'             => $this->tat,
            'trend'           => $this->trend,
            'riskDistribution' => $this->riskDistribution,
        ]);
    }
}
