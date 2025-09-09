<?php
return [

    [
        'title' => 'Dashboard',
        'icon'  => 'fas fa-fw fa-tachometer-alt',
        'route' => 'dashboard',
        'children' => [],
    ],

    [
        'title' => 'My Profile',
        'icon'  => 'fas fa-fw fa-user',
        'route' => 'profile',
        'children' => [],
    ],

    [
        'title' => 'My Exams',
        'icon'  => 'fas fa-fw fa-laptop',
        'route' => '#',
        'children' => [
            [
                'title'  => 'Current Exam(s)',
                'route'  => 'exam',
                'params' => ['examstatus' => 'active'],
            ],
            [
                'title'  => 'All Exams',
                'route'  => 'exam',
                'params' => [],
            ],
        ],
    ],

    [
        'title' => 'Result',
        'icon'  => 'fas fa-fw fa-file',
        'route' => 'result',
        'children' => [],
    ],

    [
        'title' => 'Logout',
        'icon'  => 'fas fa-fw fa-power-off',
        'route' => 'logout',
        'children' => [],
    ],

];
