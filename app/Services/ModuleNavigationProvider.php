<?php

namespace App\Services;

class ModuleNavigationProvider
{
    public static function getNavForModule(string $module, ?string $submodule = null)
    {
        $nav = [];

        switch ($module) {
            case 'investigation':
                $nav = self::getInvestigationNav($submodule);
                break;
            case 'patient-administration':
                $nav = self::getPatientAdminNav($submodule);
                break;
            case 'user-management':
                $nav = self::getUserManagementNav($submodule);
                break;
            case 'reports':
                $nav = self::getReportsNav($submodule);
                break;
            case 'billing':
                $nav = self::getBillingNav($submodule);
                break;
            case 'settings':
                $nav = self::getSettingsNav($submodule);
                break;
            default:
                $nav = [];
        }

        return $nav;
    }

    private static function getInvestigationNav(?string $submodule)
    {
        return [
            [
                'label' => 'Dashboard',
                'href' => route('module.show', ['module' => 'investigation']),
                'active' => !$submodule,
                'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 0 0 1 1h3m10-11l2 2m-2-2v10a1 1 0 0 1-1 1h-3m-6 0a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1m-6 0h6'
            ],
            [
                'label' => 'Pathology',
                'href' => route('module.show', ['module' => 'investigation', 'submodule' => 'pathology']),
                'active' => $submodule === 'pathology',
                'icon' => 'M19.428 15.428a2 2 0 0 0-1.022-.547l-2.387-.477a6 6 0 0 0-3.86.517l-.318.158a6 6 0 0 1-3.86.517L6.05 15.21a2 2 0 0 0-1.806.547M8 4h8l-1 1v5.172a2 2 0 0 0 .586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 0 0 9 10.172V5L8 4z'
            ],
            [
                'label' => 'Setup',
                'href' => '#',
                'active' => false,
                'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 0 0-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 0 0-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 0 0-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 0 0-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 0 0 1.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0z',
                'submenu' => [
                    ['label' => 'Allergy', 'href' => '#', 'active' => false],
                    ['label' => 'Allergy Group', 'href' => '#', 'active' => false],
                    ['label' => 'Analyte Code', 'href' => '#', 'active' => false],
                    ['label' => 'Analyzer', 'href' => '#', 'active' => false],
                    ['label' => 'Analyzer Configuration', 'href' => '#', 'active' => false],
                    ['label' => 'Analyzer Mapping', 'href' => '#', 'active' => false],
                    ['label' => 'Antibiotic', 'href' => '#', 'active' => false],
                    ['label' => 'Antibiotic Group', 'href' => '#', 'active' => false],
                    ['label' => 'Category', 'href' => '#', 'active' => false],
                    ['label' => 'Comment', 'href' => '#', 'active' => false],
                    ['label' => 'Container', 'href' => '#', 'active' => false],
                    ['label' => 'Department', 'href' => '#', 'active' => false],
                    ['label' => 'Dynamic Sticker', 'href' => '#', 'active' => false],
                    ['label' => 'Employee', 'href' => '#', 'active' => false],
                    ['label' => 'Endnote', 'href' => '#', 'active' => false],
                    ['label' => 'Finding Title', 'href' => '#', 'active' => false],
                    ['label' => 'Investigation Report', 'href' => '#', 'active' => false],
                    ['label' => 'Lab Template', 'href' => '#', 'active' => false],
                    ['label' => 'Master Department', 'href' => '#', 'active' => false],
                    ['label' => 'Method', 'href' => '#', 'active' => false],
                    ['label' => 'Organism', 'href' => '#', 'active' => false],
                    ['label' => 'Pick List Result', 'href' => '#', 'active' => false],
                    ['label' => 'Pre-defined Result', 'href' => '#', 'active' => false],
                    ['label' => 'Profile', 'href' => '#', 'active' => false],
                    ['label' => 'Profile Group', 'href' => '#', 'active' => false],
                    ['label' => 'Rack', 'href' => '#', 'active' => false],
                    ['label' => 'Reference Range', 'href' => '#', 'active' => false],
                    ['label' => 'Sample Type', 'href' => '#', 'active' => false],
                    ['label' => 'Section', 'href' => '#', 'active' => false],
                    ['label' => 'Sensitivity Result', 'href' => '#', 'active' => false],
                    ['label' => 'Site Group', 'href' => '#', 'active' => false],
                    ['label' => 'Specimen', 'href' => '#', 'active' => false],
                    ['label' => 'Stat Color Configuration', 'href' => '#', 'active' => false],
                    ['label' => 'Test', 'href' => '#', 'active' => false],
                    ['label' => 'Unit', 'href' => '#', 'active' => false],
                    ['label' => 'Quality Control Master', 'href' => '#', 'active' => false],
                    ['label' => 'Reagent', 'href' => '#', 'active' => false],
                    ['label' => 'Reagent Mapping', 'href' => '#', 'active' => false],
                    ['label' => 'Remarks', 'href' => '#', 'active' => false],
                    ['label' => 'Report Footer', 'href' => '#', 'active' => false],
                    ['label' => 'Report Format', 'href' => '#', 'active' => false],
                    ['label' => 'Sequence Definition', 'href' => '#', 'active' => false],
                    ['label' => 'TAT', 'href' => '#', 'active' => false],
                ]
            ],
            ['label' => 'Display Screen', 'href' => '#', 'active' => false, 'icon' => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2z'],
            [
                'label' => 'Audit Log',
                'href' => '#',
                'active' => false,
                'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01',
                'submenu' => [
                    ['label' => 'Analyzer Result Audit Log', 'href' => '#', 'active' => false],
                    ['label' => 'Lab Template Audit Log', 'href' => '#', 'active' => false],
                    ['label' => 'Reject Cancel Audit Log', 'href' => '#', 'active' => false],
                    ['label' => 'Result Entry Audit Log', 'href' => '#', 'active' => false],
                    ['label' => 'Sample Collection Log', 'href' => '#', 'active' => false],
                ]
            ],
            [
                'label' => 'Report',
                'href' => '#',
                'active' => false,
                'icon' => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2z',
                'submenu' => [
                    ['label' => 'Collection Log', 'href' => '#', 'active' => false],
                    ['label' => 'Dispatch Log', 'href' => '#', 'active' => false],
                    ['label' => 'Lab History', 'href' => '#', 'active' => false],
                    ['label' => 'Lab Order Status Report', 'href' => '#', 'active' => false],
                    ['label' => 'Lab Report', 'href' => '#', 'active' => false],
                    ['label' => 'Lab Result Sheet Report', 'href' => '#', 'active' => false],
                    ['label' => 'Lab Statistics Report', 'href' => '#', 'active' => false],
                    ['label' => 'Patient Report Dispatch Log', 'href' => '#', 'active' => false],
                    ['label' => 'Sample Receiving Log', 'href' => '#', 'active' => false],
                ]
            ],
        ];
    }

    private static function getPatientAdminNav(?string $submodule)
    {
        return [
            ['label' => 'Dashboard', 'href' => route('module.show', ['module' => 'patient-administration']), 'active' => !$submodule, 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 0 0 1 1h3m10-11l2 2m-2-2v10a1 1 0 0 1-1 1h-3m-6 0a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1m-6 0h6'],
            ['label' => 'Search Patient', 'href' => '#', 'active' => false, 'icon' => 'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'],
            ['label' => 'Registration', 'href' => '#', 'active' => false, 'icon' => 'M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z'],
            ['label' => 'Appointment', 'href' => '#', 'active' => false, 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
            ['label' => 'Queue Management', 'href' => '#', 'active' => false, 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z'],
        ];
    }

    private static function getUserManagementNav(?string $submodule)
    {
        return [
            ['label' => 'User Setup', 'href' => route('module.show', ['module' => 'user-management']), 'active' => !$submodule, 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
            ['label' => 'Role Management', 'href' => '#', 'active' => false, 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
            ['label' => 'Permissions', 'href' => '#', 'active' => false, 'icon' => 'M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z'],
            ['label' => 'Audit Logs', 'href' => '#', 'active' => false, 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
        ];
    }

    private static function getReportsNav(?string $submodule)
    {
        return [
            ['label' => 'All Reports', 'href' => route('module.show', ['module' => 'reports']), 'active' => !$submodule, 'icon' => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2z'],
            ['label' => 'Summary Reports', 'href' => '#', 'active' => false, 'icon' => 'M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z'],
            ['label' => 'Detailed Reports', 'href' => '#', 'active' => false, 'icon' => 'M8 13v-1m4 1v-3m4 3V8M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z'],
        ];
    }

    private static function getBillingNav(?string $submodule)
    {
        return [
            ['label' => 'Billing Dashboard', 'href' => route('module.show', ['module' => 'billing']), 'active' => !$submodule, 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
            ['label' => 'Invoices', 'href' => '#', 'active' => false, 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
            ['label' => 'Payments', 'href' => '#', 'active' => false, 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.407 2.67 1L12 1.764M12 22.236l-2.67-2.764c.59-.593 1.56-1 2.67-1m0-8c-1.11 0-2.08-.407-2.67-1L12 14.236'],
        ];
    }

    private static function getSettingsNav(?string $submodule)
    {
        return [
            ['label' => 'System Settings', 'href' => route('module.show', ['module' => 'settings']), 'active' => !$submodule, 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 0 0-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 0 0-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 0 0-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 0 0-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 0 0 1.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0z'],
            ['label' => 'Module Setup', 'href' => route('module.show', ['module' => 'settings', 'submodule' => 'module-setup']), 'active' => $submodule === 'module-setup', 'icon' => 'M4 5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v4a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V5zm10 0a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v4a1 1 0 0 1-1 1h-4a1 1 0 0 1-1-1V5zM4 15a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v4a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-4zm10 0a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v4a1 1 0 0 1-1 1h-4a1 1 0 0 1-1-1v-4z'],
            ['label' => 'User Setup', 'href' => route('module.show', ['module' => 'settings', 'submodule' => 'user-setup']), 'active' => $submodule === 'user-setup', 'icon' => 'M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0zM12 14a7 7 0 0 0-7 7h14a7 7 0 0 0-7-7z'],
            ['label' => 'Test Setup', 'href' => route('module.show', ['module' => 'settings', 'submodule' => 'test-setup']), 'active' => $submodule === 'test-setup', 'icon' => 'M19.428 15.428a2 2 0 0 0-1.022-.547l-2.387-.477a6 6 0 0 0-3.86.517l-.318.158a6 6 0 0 1-3.86.517L6.05 15.21a2 2 0 0 0-1.806.547M8 4h8l-1 1v5.172a2 2 0 0 0 .586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 0 0 9 10.172V5L8 4z'],
            ['label' => 'Role Setup', 'href' => route('module.show', ['module' => 'settings', 'submodule' => 'role-setup']), 'active' => $submodule === 'role-setup', 'icon' => 'M15 7a2 2 0 0 1 2 2m4 0a6 6 0 0 1-7.743 5.743L11 17H9v2H7v2H4a1 1 0 0 1-1-1v-2.586a1 1 0 0 1 .293-.707l5.964-5.964A6 6 0 1 1 21 9z'],
        ];
    }
}
