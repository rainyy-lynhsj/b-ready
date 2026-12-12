@include('layouts.workspace-nav-links', [
    'dashboardRoute' => 'admin.dashboard',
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
            'id' => 'courses',
            'heading' => 'Training oversight',
            'label' => 'Courses',
            'links' => [
                ['label' => 'Course Management', 'route' => 'admin.courses.index', 'active' => ['admin.courses.*']],
            ],
        ],
        [
            'id' => 'workshops',
            'heading' => '',
            'label' => 'Workshops',
            'links' => [
                ['label' => 'Workshops', 'route' => 'admin.workshops.index', 'active' => ['admin.workshops.*']],
            ],
        ],
        [
            'id' => 'classroom',
            'heading' => 'Classroom implementation',
            'label' => 'Classroom Implementation',
            'links' => [
                ['label' => 'Teacher Implementations', 'route' => 'admin.implementations.index', 'active' => ['admin.implementations.*']],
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
