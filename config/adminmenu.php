<?php

return [

    [
        'title'   => 'Dashboard',
        'icon'    => 'fas fa-fw fa-tachometer-alt',
        'route'   => 'support.dashboard',
        'children' => [],
        'allowed' => ['superadmin', 'admin', 'user'],
    ],

    [
        'title'   => 'Settings',
        'icon'    => 'fas fa-fw fa-wrench',
        'route'   => '#',
        'allowed' => ['superadmin', 'admin', 'user'], // restrict parent
        'children' => [
            ['title' => 'Subjects',     'route' => 'support.subjects.index', 'allowed' => ['admin', 'user']],
            ['title' => 'Admin Users',  'route' => 'support.users.index',    'allowed' => ['superadmin', 'admin']], // only superadmin
            ['title' => 'Classes',      'route' => 'support.classes.index',  'allowed' => ['admin', 'user']],
            ['title' => 'Import School', 'route' => 'support.imports',        'allowed' => ['superadmin']],
            ['title' => 'Import Students',    'route' => 'support.importstudents', 'allowed' => ['admin']],
        ],
    ],

    [
        'title'   => 'Students',
        'icon'    => 'fas fa-fw fa-users',
        'route'   => '#',
        'allowed' => ['admin', 'user'],
        'children' => [
            ['title' => 'All Students',        'route' => 'support.students.index',],
            ['title' => 'Bulk Upload Students', 'route' => 'support.uploadstudents',],
        ],
    ],

    [
        'title'   => 'Question Bank',
        'icon'    => 'fas fa-fw fa-question',
        'route'   => '#',
        'allowed' => ['user', 'admin'],
        'children' => [
            ['title' => 'All Questions',     'route' => 'support.questions.index',],
            ['title' => 'Add Question',      'route' => 'support.addquestion',],
            ['title' => 'Upload Questions',  'route' => 'support.uploadquestions',],
            ['title' => 'Remove Questions',  'route' => 'support.subjectquestions',],
        ],
    ],

    [
        'title'   => 'Exams',
        'icon'    => 'fas fa-fw fa-laptop',
        'route'   => '#',
        'allowed' => ['user', 'admin'],
        'children' => [
            ['title' => 'All Exams',        'route' => 'support.exams.index',],
            ['title' => 'Add New',          'route' => 'support.addexam',],
            ['title' => 'Assign Student(s)', 'route' => 'support.examstudents',],
        ],
    ],

    [
        'title'   => 'Result',
        'icon'    => 'fas fa-fw fa-table',
        'route'   => '#',
        'allowed' => ['admin', 'user'],
        'children' => [
            ['title' => 'Exam Result', 'route' => 'support.examsresults',],
        ],
    ],

    [
        'title'   => 'Logout',
        'icon'    => 'fas fa-fw fa-power-off',
        'route'   => 'support.logout',
        'children' => [],
        'allowed' => ['superadmin', 'admin', 'user'],
    ],

];
