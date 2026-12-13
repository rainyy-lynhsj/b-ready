@php
    $icons = [
        'home' => 'm3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V10z',
        'book' => 'M12 6.5C9 4.5 5.5 4.5 3 6v13c2.5-1.5 6-1.5 9 .5 3-2 6.5-2 9-.5V6c-2.5-1.5-6-1.5-9 .5zm0 0v13',
        'calendar' => 'M8 7V3m8 4V3M4 10h16M5 5h14a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1z',
        'users' => 'M16 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2m14-6a4 4 0 0 1 4 4v2M13 7a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0zm4-3a3.5 3.5 0 0 1 0 7',
        'clipboard' => 'M9 5H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-3M9 5a3 3 0 1 1 6 0v2H9V5zm0 7h6m-6 4h6',
        'chart' => 'M4 20h16M7 16v-4m5 4V8m5 8V4',
        'search' => 'm21 21-5-5m2-5a7 7 0 1 1-14 0 7 7 0 0 1 14 0z',
    ];
@endphp

@foreach ($links as [$label, $destination, $icon, $matches])
    @php($active = request()->routeIs(...$matches))
    <li>
        <a href="{{ route($destination) }}" @if ($active)aria-current="page"@endif
           class="group flex min-h-10 items-center gap-3 rounded-xl border border-transparent px-3 py-2 text-sm font-semibold transition-all duration-150 focus-visible:outline focus-visible:outline-2 focus-visible:outline-emerald-600 {{ $active ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-700 hover:border-emerald-200 hover:bg-emerald-50 hover:text-emerald-800 hover:shadow-sm' }}">
            <svg class="h-5 w-5 shrink-0 {{ $active ? 'text-white' : 'text-slate-400 group-hover:text-emerald-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="{{ $icons[$icon] }}"/>
            </svg>
            <span>{{ $label }}</span>
        </a>
    </li>
@endforeach
