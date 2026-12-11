<x-guest-layout>
    <div class="mb-7">
        <h1 class="text-3xl font-extrabold tracking-tight text-teal-950">Welcome back</h1>
        <p class="mt-2 text-sm leading-6 text-slate-600">Sign in to continue to your workspace.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" id="login-form" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email address')" />
            <x-text-input id="email" class="mt-1.5 block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="name@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between">
                <x-input-label for="password" :value="__('Password')" />
                @if (Route::has('password.request'))
                    <a class="text-xs font-semibold text-emerald-700 hover:text-emerald-800" href="{{ route('password.request') }}">Forgot password?</a>
                @endif
            </div>
            <x-text-input id="password" class="mt-1.5 block w-full" type="password" name="password" required autocomplete="current-password" placeholder="Enter your password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <label for="remember_me" class="inline-flex items-center">
            <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-emerald-600 shadow-sm focus:ring-emerald-500" name="remember">
            <span class="ml-2 text-sm text-slate-600">Remember me</span>
        </label>

        <button type="submit" class="inline-flex w-full items-center justify-center rounded-xl bg-teal-800 px-6 py-3 text-sm font-bold text-white transition-colors hover:bg-teal-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-teal-700 active:bg-teal-950">
            {{ __('Sign in') }}
        </button>

        <div class="border-t border-emerald-100 pt-5 text-center">
            <p class="mb-2.5 text-xs text-slate-600">Need access to B-READY?</p>
            <a href="{{ route('account.request.create') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-800 transition hover:border-emerald-300 hover:bg-emerald-100">
                Request an account
            </a>
        </div>
    </form>
</x-guest-layout>
