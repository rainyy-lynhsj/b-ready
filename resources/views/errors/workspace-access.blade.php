<x-guest-layout>
    <h1 class="text-2xl font-bold tracking-tight text-slate-950">This is the {{ $requiredRoles }} workspace</h1>
    <p class="mt-3 text-sm leading-6 text-slate-600">You are signed in as {{ $currentRole }}. Open your dashboard or sign out to use a {{ $requiredRoles }} account.</p>

    <div class="mt-6 flex flex-wrap items-center gap-3">
        <a href="{{ route('dashboard') }}" class="rounded-xl bg-teal-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-teal-900">Go to my dashboard</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Sign out</button>
        </form>
    </div>
</x-guest-layout>
