<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Module;
use App\Models\NavigationItem;
use App\Models\Doctor;

/**
 * Seeds the OPD module: module record, navigation items and demo doctors.
 * Idempotent — safe to re-run.
 */
class OpdSeeder extends Seeder
{
    public function run(): void
    {
        $module = Module::updateOrCreate(
            ['id' => 'opd'],
            [
                'name' => 'OPD / Appointments',
                'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
                'color' => 'primary',
                'description' => 'Appointments · Queue · Follow-ups · Doctors',
                'order_index' => 10,
            ]
        );

        // Clear + reseed nav so ordering stays deterministic
        NavigationItem::where('module_id', 'opd')->delete();

        $items = [
            ['label' => 'Dashboard', 'href' => '/modules/opd', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6', 'order' => 0],
            ['label' => 'Appointments', 'href' => '/modules/opd/appointments', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', 'order' => 1],
            ['label' => 'Follow-ups', 'href' => '/modules/opd/follow-ups', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4', 'order' => 2],
            ['label' => 'Doctors', 'href' => '/modules/opd/doctors', 'icon' => 'M19 21v-2a4 4 0 00-4-4H9a4 4 0 00-4 4v2M12 11a4 4 0 100-8 4 4 0 000 8zM5 21h14M12 7v.01', 'order' => 3],
        ];

        foreach ($items as $item) {
            NavigationItem::create([
                'module_id' => $module->id,
                'label' => $item['label'],
                'href' => $item['href'],
                'icon' => $item['icon'],
                'order_index' => $item['order'],
            ]);
        }

        $this->seedDoctors();
    }

    private function seedDoctors(): void
    {
        $doctors = [
            ['Dr. Sujan Sharma', 'General Physician', 'General Medicine', 500, [1, 2, 3, 4, 5]],
            ['Dr. Reeta KC', 'Cardiologist', 'Cardiology', 800, [1, 3, 5]],
            ['Dr. Ramesh Thapa', 'Pediatrician', 'Pediatrics', 600, [2, 4, 6]],
            ['Dr. Anita Gupta', 'Gynecologist', 'Gynecology', 700, [1, 2, 4, 6]],
            ['Dr. Sunil Mahato', 'Orthopedic Surgeon', 'Orthopedics', 900, [3, 5, 7]],
        ];

        foreach ($doctors as [$name, $specialization, $department, $fee, $days]) {
            Doctor::updateOrCreate(
                ['name' => $name],
                [
                    'specialization' => $specialization,
                    'department' => $department,
                    'consultation_fee' => $fee,
                    'slot_minutes' => 15,
                    'work_start' => '09:00',
                    'work_end' => '17:00',
                    'work_days' => $days,
                    'active' => true,
                ]
            );
        }
    }
}
