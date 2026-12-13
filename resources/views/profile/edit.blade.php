@php
    if (auth()->user()->role === 'admin') {
        $portalLayout = 'layouts.admin';
    } elseif (auth()->user()->role === 'trainer') {
        $portalLayout = 'layouts.trainer';
    } else {
        $portalLayout = 'layouts.teacher';
    }
@endphp

<x-dynamic-component :component="$portalLayout">
    <x-slot name="title">Profile &amp; Change Password — B-READY</x-slot>

    <!-- Header Banner -->
    <div class="bg-white border-b border-slate-200/80">
        <div class="w-full px-4 py-7 sm:px-6 lg:px-8">
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                @if(auth()->user()->role === 'admin')
                    Super Admin Portal
                @else
                    Account Security
                @endif
            </span>

            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2 tracking-tight">
                Profile &amp; Change Password
            </h1>

            <p class="text-slate-500 text-sm mt-1">
                Manage your account details, email address, password credentials, and active login session.
            </p>
        </div>
    </div>

    <!-- Profile Settings -->
    <div class="w-full px-4 sm:px-6 lg:px-8 mt-6 space-y-6">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">

            <!-- Profile Information -->
            <div class="p-6 sm:p-7 bg-white border border-slate-200/80 shadow-xs rounded-2xl">
                @include('profile.partials.update-profile-information-form')
            </div>

            <!-- Update Password -->
            <div class="p-6 sm:p-7 bg-white border border-slate-200/80 shadow-xs rounded-2xl">
                @include('profile.partials.update-password-form')
            </div>

        </div>

        <!-- Delete Account -->
        <div class="p-6 sm:p-7 bg-white border border-rose-200/80 shadow-xs rounded-2xl">
            <div class="max-w-2xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>

    </div>
</x-dynamic-component>
