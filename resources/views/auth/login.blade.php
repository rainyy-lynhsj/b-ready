<x-guest-layout>
    <div class="mb-6 text-center">
        <span class="inline-flex rounded-full border border-emerald-200/70 bg-emerald-50 px-2.5 py-1 text-[9px] font-bold uppercase tracking-[0.16em] text-emerald-800">
            B-READY Account
        </span>
        <h1 class="mt-3 text-xl font-bold tracking-tight text-slate-900">
            Welcome back
            <span class="sr-only">Log in</span>
        </h1>
        <p class="mt-1.5 text-xs leading-5 text-slate-500">Sign in to continue to your workspace.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" id="login-form" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" class="text-[11px] font-medium text-slate-700" :value="__('Email address')" />
            <x-text-input id="email" class="mt-1 block w-full text-sm" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="name@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between">
                <x-input-label for="password" class="text-[11px] font-medium text-slate-700" :value="__('Password')" />
                @if (Route::has('password.request'))
                    <a class="text-[10px] font-semibold text-emerald-800 hover:text-emerald-900" href="{{ route('password.request') }}">Forgot password?</a>
                @endif
            </div>
            <x-text-input id="password" class="mt-1 block w-full text-sm" type="password" name="password" required autocomplete="current-password" placeholder="Enter your password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <label for="remember_me" class="inline-flex items-center">
            <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-emerald-600 shadow-sm focus:ring-emerald-500" name="remember">
            <span class="ml-2 text-[11px] text-slate-600">Remember me</span>
        </label>

        <button type="submit" class="inline-flex w-full items-center justify-center rounded-md bg-slate-800 px-6 py-3 text-[10px] font-bold uppercase tracking-[0.12em] text-white transition-colors hover:bg-slate-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-700 active:bg-slate-950">
            {{ __('Sign in') }}
        </button>

        <div class="border-t border-slate-100 pt-4 text-center">
            <p class="mb-2 text-[10px] text-slate-500">Need access to B-READY?</p>
            <a href="{{ route('account.request.create') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-xs font-bold text-emerald-800 transition hover:border-emerald-300 hover:bg-emerald-100">
                Request an account
            </a>
        </div>
    </form>
</x-guest-layout>
