<?php

return [
    'modules' => [
        [
            'id' => 'investigation',
            'name' => 'Investigation',
            'icon' => 'M19.428 15.428a2 2 0 0 0-1.022-.547l-2.387-.477a6 6 0 0 0-3.86.517l-.318.158a6 6 0 0 1-3.86.517L6.05 15.21a2 2 0 0 0-1.806.547M8 4h8l-1 1v5.172a2 2 0 0 0 .586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 0 0 9 10.172V5L8 4z',
            'color' => 'secondary',
            'description' => 'Dashboard · Pathology · Setup · Display · Billing · Reports',
            'menus' => [
                ['label' => 'Dashboard', 'href' => '/modules/investigation'],
                ['label' => 'Pathology', 'href' => '/modules/investigation/pathology'],
                ['label' => 'Setup', 'href' => '#'],
                ['label' => 'Display', 'href' => '#'],
                ['label' => 'Billing', 'href' => '#'],
                ['label' => 'Reports', 'href' => '#'],
            ]
        ],
        [
            'id' => 'patient-administration',
            'name' => 'Patient Administration',
            'icon' => 'M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2M9 3a4 4 0 1 1 0 8a4 4 0 1 1 0-8M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75',
            'color' => 'accent',
            'description' => 'Dashboard · Patient',
            'menus' => [
                ['label' => 'Dashboard', 'href' => '/modules/patient-administration'],
                ['label' => 'Patient', 'href' => '#'],
            ]
        ],
        [
            'id' => 'user-management',
            'name' => 'User Management',
            'icon' => 'M12 4.354a4 4 0 1 1 0 5.292M15 21H3v-1a6 6 0 0 1 12 0v1zm0 0h6v-1a6 6 0 0 0-9-5.197L15 21z',
            'color' => 'warning',
            'description' => 'User Setup · Setup · Audit Logs',
            'menus' => [
                ['label' => 'User Setup', 'href' => '/modules/user-management'],
                ['label' => 'Setup', 'href' => '#'],
                ['label' => 'Audit Logs', 'href' => '#'],
            ]
        ],
        [
            'id' => 'reports',
            'name' => 'Reports',
            'icon' => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2z',
            'color' => 'info',
            'description' => 'Lab Reports · Summary · Export',
            'menus' => [
                ['label' => 'Lab Reports', 'href' => '#'],
                ['label' => 'Summary', 'href' => '#'],
                ['label' => 'Export', 'href' => '#'],
            ]
        ],
        [
            'id' => 'billing',
            'name' => 'Billing',
            'icon' => 'M1 4h22v16H1V4zm0 6h22',
            'color' => 'success',
            'description' => 'Invoices · Payments · Receipts',
            'menus' => [
                ['label' => 'Invoices', 'href' => '#'],
                ['label' => 'Payments', 'href' => '#'],
                ['label' => 'Receipts', 'href' => '#'],
            ]
        ],
        [
            'id' => 'opd',
            'name' => 'OPD / Appointments',
            'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
            'color' => 'primary',
            'description' => 'Appointments · Queue · Follow-ups · Doctors',
            'menus' => [
                ['label' => 'Dashboard', 'href' => '/modules/opd'],
                ['label' => 'Appointments', 'href' => '/modules/opd/appointments'],
                ['label' => 'Follow-ups', 'href' => '/modules/opd/follow-ups'],
                ['label' => 'Doctors', 'href' => '/modules/opd/doctors'],
            ]
        ],
        [
            'id' => 'settings',
            'name' => 'Settings',
            'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 0 0-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 0 0-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 0 0-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 0 0-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 0 0 1.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0z',
            'color' => 'neutral',
            'description' => 'System · Configuration · Preferences',
            'menus' => [
                ['label' => 'System Settings', 'href' => '/modules/settings'],
                ['label' => 'Module Setup', 'href' => '/modules/settings/module-setup'],
                ['label' => 'User Setup', 'href' => '/modules/settings/user-setup'],
                ['label' => 'Test Setup', 'href' => '/modules/settings/test-setup'],
                ['label' => 'Role Setup', 'href' => '/modules/settings/role-setup'],
            ]
        ],
    ]
];
