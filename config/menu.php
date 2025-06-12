<?php

return [
    [
        'name' => 'Dashboard',
        'url' => '/dashboard',
        'icon' => 'home',
        'permission' => 'view_dashboard'
    ],
    [
        'name' => 'Master Data',
        'url' => '#',
        'icon' => 'database',
        'children' => [
            [
                'name' => 'Satuan',
                'url' => '/satuan',
                'permission' => 'view_satuan'
            ],
            [
                'name' => 'Supplier',
                'url' => '/supplier',
                'permission' => 'view_supplier'
            ],
            [
                'name' => 'Posisi Barang',
                'url' => '/posisi-barang',
                'permission' => 'view_posisi_barang'
            ],
            [
                'name' => 'Status Order List',
                'url' => '/status-order',
                'permission' => 'view_status_order'
            ]
        ]
    ],
    [
        'name' => 'User Management',
        'url' => '#',
        'icon' => 'users',
        'children' => [
            [
                'name' => 'Users',
                'url' => '/users',
                'permission' => 'view_users'
            ],
            [
                'name' => 'Roles',
                'url' => '/roles',
                'permission' => 'view_roles'
            ],
            [
                'name' => 'Permissions',
                'url' => '/permissions',
                'permission' => 'view_permissions'
            ]
        ]
    ],
    [
        'name' => 'Settings',
        'url' => '/configs',
        'icon' => 'settings',
        'permission' => 'view_settings'
    ]
]; 