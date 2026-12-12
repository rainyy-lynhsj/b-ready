@include('layouts.workspace-nav-links', [
    'dashboardRoute' => 'teacher.dashboard',
    'sections' => [
        [
            'id' => 'training',
            'heading' => 'Training',
            'label' => 'Workshops',
            'links' => [
                ['label' => 'Discover Workshops', 'route' => 'teacher.workshops.index', 'active' => ['teacher.workshops.index', 'teacher.workshops.show', 'teacher.courses.*']],
                ['label' => 'My Workshops', 'route' => 'teacher.workshops.my', 'active' => ['teacher.workshops.my', 'teacher.learning.*', 'teacher.assessments.*']],
            ],
        ],
        [
            'id' => 'classroom',
            'heading' => 'Classroom implementation',
            'label' => 'Classroom Implementation',
            'links' => [
                ['label' => 'Workshop Packages', 'route' => 'teacher.packages.index', 'active' => ['teacher.packages.*']],
                ['label' => 'Implementations', 'route' => 'teacher.implementations.index', 'active' => ['teacher.implementations.*']],
            ],
        ],
        [
            'id' => 'monitoring',
            'heading' => 'Monitoring and reports',
            'label' => 'Monitoring and Reports',
            'links' => [
                ['label' => 'Personal Reports', 'route' => 'teacher.reports.index', 'active' => ['teacher.reports.*']],
            ],
        ],
    ],
])
