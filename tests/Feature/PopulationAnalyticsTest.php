<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Finding;
use App\Models\LabOrder;
use App\Models\Patient;
use App\Models\Sample;
use App\Models\Test;
use App\Models\TestDepartment;
use App\Models\TestParameter;
use App\Services\PopulationAnalyticsService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PopulationAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    private function makePatient(string $uhid = 'UH-1'): Patient
    {
        return Patient::create([
            'uhid' => $uhid,
            'name' => 'Analytics Patient ' . $uhid,
            'gender' => 'Male',
            'age' => '35 Years',
            'phone' => '9800000000',
        ]);
    }

    private function makeOrder(Patient $patient, string $labNo = 'L1', $billDate = null): LabOrder
    {
        return LabOrder::create([
            'patient_id' => $patient->id,
            'lab_no' => $labNo,
            'bill_no' => 'BL-' . $labNo,
            'bill_date' => $billDate ?? now()->subDays(2),
        ]);
    }

    private function makeFinding(Patient $patient, string $labNo, TestParameter $param, $value, array $extra = []): Finding
    {
        $order = $this->makeOrder($patient, $labNo);
        $sample = Sample::create([
            'lab_order_id' => $order->id,
            'test_id' => $param->test_id,
            'status' => 'Verified',
            'collected_at' => now()->subDay(),
        ]);

        return Finding::create(array_merge([
            'sample_id' => $sample->id,
            'test_parameter_id' => $param->id,
            'result_value' => (string) $value,
            'flag' => 'Normal',
            'abnormal' => false,
            'entered_at' => now(),
            'entered_by' => null,
        ], $extra));
    }

    private function makeParameter(string $name = 'Glucose'): TestParameter
    {
        $dept = TestDepartment::create(['name' => 'Biochemistry']);
        $test = Test::create(['name' => 'Glucose Test', 'department_id' => $dept->id]);
        return TestParameter::create(['test_id' => $test->id, 'name' => $name, 'is_header' => false, 'unit' => 'mg/dL']);
    }

    public function test_distribution_stats_computes_median_and_std_dev()
    {
        $param = $this->makeParameter();
        $p = $this->makePatient();
        foreach ([10, 20, 30, 40, 50] as $v) {
            $this->makeFinding($p, 'L' . $v, $param, $v);
        }

        $service = new PopulationAnalyticsService();
        $stats = $service->distributionStats()->firstWhere('parameter.id', $param->id);

        $this->assertNotNull($stats);
        $this->assertEquals(5, $stats['count']);
        $this->assertEquals(30, $stats['mean']);
        $this->assertEquals(30, $stats['median']);
        $this->assertNotNull($stats['std_dev']);
        $this->assertEquals(10, $stats['min']);
        $this->assertEquals(50, $stats['max']);
    }

    public function test_iqr_outlier_detection_flags_extreme_value()
    {
        $param = $this->makeParameter();
        $p = $this->makePatient();
        foreach ([10, 11, 12, 13, 14, 100] as $i => $v) {
            $this->makeFinding($p, 'L' . $i, $param, $v);
        }

        $service = new PopulationAnalyticsService();
        $outliers = $service->outliers(5);

        $this->assertTrue($outliers->contains(fn ($o) => $o['value'] == 100));
    }

    public function test_abnormal_rates_per_department()
    {
        $param = $this->makeParameter();
        $p = $this->makePatient();
        $this->makeFinding($p, 'L1', $param, 120, ['flag' => 'High', 'abnormal' => true]);
        $this->makeFinding($p, 'L2', $param, 90);

        $service = new PopulationAnalyticsService();
        $rates = $service->abnormalRates();

        $this->assertNotEmpty($rates);
        $this->assertEquals(50.0, $rates->first()['abnormal_rate']);
    }

    public function test_tat_analysis_computes_average_hours()
    {
        $param = $this->makeParameter();
        $p = $this->makePatient();
        $order = $this->makeOrder($p, 'L1', now()->subDay()->startOfDay());
        $sample = Sample::create([
            'lab_order_id' => $order->id,
            'test_id' => $param->test_id,
            'status' => 'Verified',
            'collected_at' => now()->subDay()->startOfDay()->addHours(2),
        ]);
        Finding::create([
            'sample_id' => $sample->id,
            'test_parameter_id' => $param->id,
            'result_value' => '95',
            'flag' => 'Normal',
            'entered_at' => now()->subDay()->startOfDay()->addHours(4),
            'entered_by' => null,
        ]);

        $service = new PopulationAnalyticsService();
        $tat = $service->tatAnalysis();

        $this->assertNotNull($tat['avg_total_hours']);
        $this->assertEquals(4.0, $tat['avg_total_hours']);
        // bill→collect = 2h, collect→entry = 2h
        $this->assertEquals(2.0, $tat['stage_averages']['bill_to_collect']);
        $this->assertEquals(2.0, $tat['stage_averages']['collect_to_entry']);
    }

    public function test_volume_trend_has_expected_days()
    {
        $service = new PopulationAnalyticsService();
        $trend = $service->volumeTrend(7);

        $this->assertCount(7, $trend);
        $this->assertArrayHasKey('samples', $trend->first());
        $this->assertArrayHasKey('findings', $trend->first());
    }

    public function test_overview_counts()
    {
        $param = $this->makeParameter();
        $p = $this->makePatient();
        $this->makeFinding($p, 'L1', $param, 100, ['flag' => 'Critical', 'abnormal' => true]);

        $service = new PopulationAnalyticsService();
        $overview = $service->overview();

        $this->assertGreaterThanOrEqual(1, $overview['findings']);
        $this->assertGreaterThanOrEqual(1, $overview['critical']);
        $this->assertGreaterThanOrEqual(1, $overview['patients']);
    }
}
