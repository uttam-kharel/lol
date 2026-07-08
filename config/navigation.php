<?php

return [
    'modules' => [
        [
            'id' => 'investigation',
            'name' => 'Investigation',
            'icon' => 'M19.428 15.428a2 2 0 0 0-1.022-.547l-2.387-.477a6 6 0 0 0-3.86.517l-.318.158a6 6 0 0 1-3.86.517L6.05 15.21a2 2 0 0 0-1.806.547M8 4h8l-1 1v5.172a2 2 0 0 0 .586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 0 0 9 10.172V5L8 4z',
            'color' => 'secondary',
            'description' => 'Dashboard · Pathology · Setup',
            'menus' => [
                ['label' => 'Dashboard', 'href' => '/modules/investigation'],
                ['label' => 'Pathology', 'href' => '/modules/investigation/pathology'],
                ['label' => 'Setup', 'href' => '/modules/settings/test-setup'],
            ]
        ],
        [
            'id' => 'patient-administration',
            'name' => 'Patient Administration',
            'icon' => 'M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2M9 7a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75',
            'color' => 'accent',
            'description' => 'Dashboard · Patient',
            'menus' => [
                ['label' => 'Dashboard', 'href' => '/modules/patient-administration'],
                ['label' => 'Patient', 'href' => '/modules/patient-administration/list'],
            ]
        ],
        [
            'id' => 'user-management',
            'name' => 'User Management',
            'icon' => 'M12 4.354a4 4 0 1 1 0 5.292M15 21H3v-1a6 6 0 0 1 12 0v1zm0 0h6v-1a6 6 0 0 0-9-5.197L15 21z',
            'color' => 'warning',
            'description' => 'User Setup · Setup · Audit Logs',
            'menus' => [
                ['label' => 'User Setup', 'href' => '/modules/user-management/user-setup'],
                ['label' => 'Setup', 'href' => '/modules/user-management/setup'],
                ['label' => 'Audit Logs', 'href' => '/modules/user-management/audit-logs'],
            ]
        ],
        [
            'id' => 'reports',
            'name' => 'Reports',
            'icon' => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2z',
            'color' => 'info',
            'description' => 'Lab Reports · Summary · Export',
            'menus' => [
                ['label' => 'Lab Reports', 'href' => '/modules/reports'],
            ]
        ],
        [
            'id' => 'billing',
            'name' => 'Billing',
            'icon' => 'M1 4h22v16H1V4zm0 6h22',
            'color' => 'success',
            'description' => 'Invoices · Payments · Receipts',
            'menus' => [
                ['label' => 'Invoices', 'href' => '/modules/billing/invoices'],
            ]
        ],
        [
            'id' => 'settings',
            'name' => 'Settings',
            'icon' => 'M12 12a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm0 0v.01',
            'color' => 'neutral',
            'description' => 'System · Configuration · Preferences',
            'menus' => [
                ['label' => 'Modules', 'href' => '/modules/settings'],
                ['label' => 'Test Setup', 'href' => '/modules/settings/test-setup'],
                ['label' => 'User Setup', 'href' => '/modules/settings/user-setup'],
                ['label' => 'Role Setup', 'href' => '/modules/settings/role-setup'],
            ]
        ],
    ]
];
