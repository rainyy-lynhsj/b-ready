<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-800 antialiased">
        <div class="min-h-screen lg:grid lg:grid-cols-2">
            <main class="flex min-h-screen min-w-0 items-center justify-center bg-gradient-to-br from-emerald-50 via-white to-teal-50 px-4 py-8 sm:px-8 lg:px-12">
                <div class="w-full max-w-md">
                    <div class="mb-6 flex justify-center lg:hidden">
                        <a href="/" aria-label="{{ __('B-READY home') }}"><x-application-logo class="h-24 w-auto max-w-[280px]" /></a>
                    </div>
                    <div class="rounded-3xl border border-emerald-100 bg-white p-6 shadow-[0_24px_64px_-32px_rgba(6,78,59,.32)] sm:p-8">
                        {{ $slot }}
                    </div>
                </div>
            </main>

            <aside class="relative hidden min-w-0 overflow-hidden bg-teal-950 text-white lg:flex lg:flex-col lg:justify-between lg:gap-12 lg:p-12 xl:p-16">
                <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_rgba(45,212,191,.24),_transparent_55%),linear-gradient(145deg,_#042f2e,_#115e59)]"></div>
                <div class="relative flex items-center gap-4">
                    <div class="rounded-2xl bg-white p-2 shadow-sm">
                        <x-application-logo class="h-[4.5rem] w-auto" />
                    </div>
                    <div>
                        <p class="text-base font-extrabold tracking-wide">B-READY</p>
                        <p class="text-sm text-teal-100">Disaster Preparedness</p>
                    </div>
                </div>
                <div class="relative max-w-xl">
                    <p class="text-4xl font-extrabold leading-[1.1] tracking-tight xl:text-5xl">Prepare today.<br><span class="text-emerald-300">Protect tomorrow.</span></p>
                    <p class="mt-5 max-w-md text-base leading-7 text-teal-50">A unified platform for disaster preparedness knowledge, training coordination, and classroom implementation.</p>
                </div>
                <p class="relative text-sm text-teal-100">B-READY Disaster Preparedness Learning and Training Platform</p>
            </aside>
        </div>
    </body>
</html>
