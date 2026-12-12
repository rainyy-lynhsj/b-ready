@include('layouts.workspace-nav-links', [
    'links' => [
        ['Dashboard', 'trainer.dashboard', 'home', ['trainer.dashboard']],
        ['Courses', 'trainer.courses.index', 'book', ['trainer.courses.*', 'trainer.modules.*', 'trainer.materials.*']],
        ['Workshops', 'trainer.workshops.index', 'calendar', ['trainer.workshops.*']],
        ['Classroom Implementation', 'trainer.implementations.index', 'clipboard', ['trainer.implementations.*']],
        ['Reports', 'trainer.reports', 'chart', ['trainer.reports*', 'trainer.certificates.*', 'trainer.assessments.*']],
    ],
])
