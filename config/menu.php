<?php

return [
    'menu' => [
        [
            'header' => 'Main Menu',
            'items' => [
                [
                    'title' => 'Dashboard',
                    'route' => 'dashboard',
                    'icon' => 'bi-grid-1x2',
                ],
            ],
        ],
        [
            'header' => 'Manage',
            'permissions' => ['machine_viewAny', 'cluster_viewAny'],
            'items' => [
                [
                    'title' => 'Machines',
                    'route' => 'machines.index',
                    'active' => 'machines.*',
                    'icon' => 'bi-pc-display',
                    'permissions' => ['machine_viewAny'],
                ],
                [
                    'title' => 'Clusters',
                    'route' => 'clusters.index',
                    'active' => 'clusters.*',
                    'icon' => 'bi-diagram-3',
                    'permissions' => ['cluster_viewAny'],
                ],
            ],
        ],
        [
            'header' => 'Administration',
            'roles' => ['Super Admin'],
            'items' => [
                [
                    'title' => 'Users',
                    'route' => 'users.index',
                    'active' => 'users.*',
                    'icon' => 'bi-people',
                ],
                [
                    'title' => 'Roles & Permissions',
                    'route' => 'roles.index',
                    'active' => 'roles.*',
                    'icon' => 'bi-shield-check',
                ],
            ],
        ],
    ],
];
