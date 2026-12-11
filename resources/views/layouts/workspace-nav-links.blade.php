@php
    $linkClasses = 'flex min-h-9 items-center gap-2 rounded-md px-2 py-1.5 text-sm font-medium transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600';
    $activeClasses = 'bg-emerald-50 text-emerald-800';
    $inactiveClasses = 'text-slate-600 hover:bg-slate-100 hover:text-slate-900';
    $dashboardActive = request()->routeIs($dashboardRoute);
    $profileActive = request()->routeIs('profile.*');
@endphp

<li>
    <a href="{{ route($dashboardRoute) }}" @if ($dashboardActive) aria-current="page" @endif
       class="{{ $linkClasses }} {{ $dashboardActive ? $activeClasses : $inactiveClasses }}">
        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V10z"/>
        </svg>
        <span>Dashboard</span>
    </a>
</li>

@foreach ($sections as $section)
    @php
        $groupId = $sidebarInstance . '-' . $section['id'];
        $groupActive = collect($section['links'])->contains(fn ($link) => request()->routeIs(...$link['active']));
    @endphp

    <li class="pt-4" x-data="{ open: @js($groupActive) }">
        <p class="px-2 pb-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">{{ $section['heading'] }}</p>
        <button type="button" @click="open = !open" :aria-expanded="open.toString()" aria-controls="{{ $groupId }}"
                class="flex min-h-9 w-full items-center gap-2 rounded-md px-2 py-1.5 text-left text-sm font-semibold hover:bg-slate-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-emerald-600 {{ $groupActive ? 'text-emerald-800' : 'text-slate-700' }}">
            <svg class="h-3.5 w-3.5 shrink-0 text-slate-500 transition-transform" :class="open ? 'rotate-90' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7"/>
            </svg>
            <svg class="h-4 w-4 shrink-0 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 7.5A1.5 1.5 0 0 1 4.5 6H10l2 2h7.5A1.5 1.5 0 0 1 21 9.5v8a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 17.5v-10z"/>
            </svg>
            <span>{{ $section['label'] }}</span>
        </button>

        <ul id="{{ $groupId }}" x-show="open" x-cloak class="ml-3 border-l border-slate-200 pl-2">
            @foreach ($section['links'] as $link)
                @php($active = request()->routeIs(...$link['active']))
                <li>
                    <a href="{{ route($link['route']) }}" @if ($active) aria-current="page" @endif
                       class="{{ $linkClasses }} {{ $active ? $activeClasses : $inactiveClasses }}">
                        <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-slate-400" aria-hidden="true"></span>
                        <span>{{ $link['label'] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </li>
@endforeach

<li class="border-t border-slate-100 pt-3 mt-4">
    <a href="{{ route('profile.edit') }}" @if ($profileActive) aria-current="page" @endif
       class="{{ $linkClasses }} {{ $profileActive ? $activeClasses : $inactiveClasses }}">
        <svg class="h-4 w-4 shrink-0 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m12-12a4 4 0 1 1-8 0 4 4 0 0 1 8 0z"/>
        </svg>
        <span>My Profile</span>
    </a>
</li>
