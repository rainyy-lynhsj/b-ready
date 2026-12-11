<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'B-READY Trainer' }} — B-READY Disaster Preparedness</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="h-full font-sans antialiased text-slate-800"
      x-data="{ sidebarOpen: false, profileDropdown: false }">

    <div class="min-h-full flex">

        @include('layouts.workspace-sidebar', ['dashboardRoute' => 'trainer.dashboard', 'navView' => 'layouts.trainer-nav-links'])

        <!-- Main Content Container -->
        <div class="flex flex-1 flex-col lg:pl-72 min-w-0">

            <!-- Top Navigation Bar (Mobile & Desktop) -->
            <header class="sticky top-0 z-30 flex h-16 lg:h-20 shrink-0 items-center justify-between gap-x-4 border-b border-slate-200/80 bg-white/90 backdrop-blur-md px-4 sm:px-6 lg:px-8">

                <div class="flex items-center gap-3">

                    <button type="button"
                            class="-m-2.5 p-2.5 text-slate-700 lg:hidden"
                            @click="sidebarOpen = true">

                        <span class="sr-only">Open sidebar</span>

                        <svg class="h-6 w-6"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke-width="1.5"
                             stroke="currentColor">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>

                    <div class="flex items-center gap-2.5">
                        <span class="text-base sm:text-lg font-extrabold text-slate-900 tracking-tight">
                            B-READY Trainer Workspace
                        </span>
                    </div>

                </div>

                <!-- Profile Dropdown -->
                <div class="flex items-center gap-3">

                    <div class="relative"
                         x-data="{ open: false }"
                         @click.outside="open = false"
                         @close.stop="open = false">

                        <button type="button"
                                @click="open = !open"
                                class="group flex items-center gap-2 p-1 pl-1 pr-2.5 rounded-full border border-slate-200/90 bg-white hover:bg-slate-50 hover:border-slate-300 transition shadow-2xs cursor-pointer focus:outline-none">

                            <span class="h-8 w-8 rounded-full bg-slate-100 group-hover:bg-slate-200 text-slate-800 font-extrabold flex items-center justify-center text-xs shrink-0 border border-slate-200">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>

                            <span class="text-xs font-bold text-slate-800 capitalize hidden sm:inline">
                                {{ ucwords(auth()->user()->name) }}
                            </span>

                            <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-slate-600 transition-transform duration-200 shrink-0"
                                 :class="open ? 'rotate-180' : ''"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <!-- Dropdown Menu -->
                        <div x-show="open"
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             style="display: none;"
                             class="absolute right-0 mt-2 w-56 rounded-2xl bg-white p-2 shadow-xl border border-slate-200/90 z-50">

                            <div class="px-3.5 py-2.5 border-b border-slate-100">

                                <p class="text-sm font-bold text-slate-900 leading-tight truncate">
                                    {{ auth()->user()->name }}
                                </p>

                                <p class="text-xs text-slate-500 mt-0.5 capitalize font-medium">
                                    {{ auth()->user()->role === 'admin' ? 'Admin' : (auth()->user()->role === 'trainer' ? 'Trainer' : 'Teacher') }}
                                </p>

                            </div>

                            <div class="pt-1.5 space-y-1">

                                <!-- Profile Information -->
                                <a href="{{ route('profile.edit') }}"
                                   class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-sm font-semibold text-slate-700 hover:bg-slate-50 hover:text-slate-900 transition">

                                    <svg class="w-4 h-4 text-slate-700 shrink-0"
                                         fill="currentColor"
                                         viewBox="0 0 20 20">

                                        <path fill-rule="evenodd"
                                              d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-6-3a2 2 0 11-4 0 2 2 0 014 0zm-2 4a5 5 0 00-4.546 2.916A5.986 5.986 0 0010 16a5.986 5.986 0 004.546-2.084A5 5 0 0010 11z"
                                              clip-rule="evenodd"/>
                                    </svg>

                                    <span>Profile Information</span>
                                </a>

                                <!-- Sign Out -->
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf

                                    <button type="submit"
                                            class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-sm font-semibold text-rose-600 hover:bg-rose-50 transition cursor-pointer text-left">

                                        <svg class="w-4 h-4 text-rose-600 shrink-0"
                                             fill="none"
                                             stroke="currentColor"
                                             viewBox="0 0 24 24">

                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="2"
                                                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                        </svg>

                                        <span>Sign Out</span>
                                    </button>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 pb-16">

                @isset($header)
                    <div class="bg-white border-b border-slate-200/80">
                        <div class="w-full px-4 py-7 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </div>
                @endisset

                <!-- Success Notifications -->
                @if (session('success'))
                    <div class="w-full px-4 sm:px-6 lg:px-8 mt-6">
                        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between shadow-xs">

                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-emerald-600 shrink-0"
                                     fill="currentColor"
                                     viewBox="0 0 20 20">

                                    <path fill-rule="evenodd"
                                          d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                          clip-rule="evenodd"/>
                                </svg>

                                <span class="text-sm font-medium">
                                    {{ session('success') }}
                                </span>
                            </div>

                        </div>
                    </div>
                @endif

                <!-- Error Notifications -->
                @if (session('error'))
                    <div class="w-full px-4 sm:px-6 lg:px-8 mt-6">
                        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 flex items-center justify-between shadow-xs">

                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-red-600 shrink-0"
                                     fill="currentColor"
                                     viewBox="0 0 20 20">

                                    <path fill-rule="evenodd"
                                          d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 101.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                          clip-rule="evenodd"/>
                                </svg>

                                <span class="text-sm font-medium">
                                    {{ session('error') }}
                                </span>
                            </div>

                        </div>
                    </div>
                @endif

                {{ $slot }}

            </main>
        </div>
    </div>
</body>
</html>
