@include('layouts.workspace-nav-links', [
    'sections' => [
        [
            'id' => 'access',
            'heading' => 'Access management',
            'label' => 'Users and roles',
            'links' => [
                ['label' => 'Users & Roles', 'route' => 'admin.users.index', 'active' => ['admin.users.*']],
            ],
        ],
        [
            'id' => 'training',
            'heading' => 'Training oversight',
            'label' => 'Courses and workshops',
            'links' => [
                ['label' => 'Course Management', 'route' => 'admin.courses.index', 'active' => ['admin.courses.*']],
                ['label' => 'Workshops', 'route' => 'admin.workshops.index', 'active' => ['admin.workshops.*']],
            ],
        ],
        [
            'id' => 'monitoring',
            'heading' => 'Monitoring and reports',
            'label' => 'Monitoring and Reports',
            'links' => [
                ['label' => 'Reports', 'route' => 'admin.reports.index', 'active' => ['admin.reports.*']],
                ['label' => 'Certificates', 'route' => 'admin.certificates.index', 'active' => ['admin.certificates.*']],
            ],
        ],
    ],
])
