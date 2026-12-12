@include('layouts.workspace-nav-links', [
    'links' => [
        ['Dashboard', 'teacher.dashboard', 'home', ['teacher.dashboard']],
        ['Discover Workshops', 'teacher.workshops.index', 'search', ['teacher.workshops.index', 'teacher.courses.*']],
        ['My Workshops', 'teacher.workshops.my', 'calendar', ['teacher.workshops.my', 'teacher.workshops.show', 'teacher.learning.*', 'teacher.assessments.*']],
        ['Workshop Packages', 'teacher.packages.index', 'book', ['teacher.packages.*']],
        ['Classroom Implementation', 'teacher.implementations.index', 'clipboard', ['teacher.implementations.*']],
        ['Reports', 'teacher.reports.index', 'chart', ['teacher.reports.*']],
    ],
])
