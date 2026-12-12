@include('layouts.workspace-nav-links', [
    'links' => [
        ['Dashboard', 'admin.dashboard', 'home', ['admin.dashboard']],
        ['Users & Roles', 'admin.users.index', 'users', ['admin.users.*', 'admin.permissions.*']],
        ['Courses', 'admin.courses.index', 'book', ['admin.courses.*']],
        ['Workshops', 'admin.workshops.index', 'calendar', ['admin.workshops.*']],
        ['Classroom Implementation', 'admin.implementations.index', 'clipboard', ['admin.implementations.*']],
        ['Reports', 'admin.reports.index', 'chart', ['admin.reports.*', 'admin.certificates.*']],
    ],
])
