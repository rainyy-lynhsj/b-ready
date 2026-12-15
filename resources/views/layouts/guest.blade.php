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
    <body class="min-h-screen bg-[#063b39] font-sans text-slate-800 antialiased">
        <main class="relative flex min-h-screen items-center justify-center overflow-hidden bg-[radial-gradient(circle_at_72%_20%,_rgba(45,212,191,.20),_transparent_36%),linear-gradient(145deg,_#06272b,_#063b39_72%,_#06443c)] px-4 py-8 sm:px-6 sm:py-12">
            <div aria-hidden="true" class="pointer-events-none absolute -left-24 bottom-[-12rem] h-[30rem] w-[30rem] rounded-full border border-teal-100/10"></div>
            <div aria-hidden="true" class="pointer-events-none absolute -left-10 bottom-[-9rem] h-[24rem] w-[24rem] rounded-full border border-teal-100/10"></div>

            <div aria-hidden="true" class="pointer-events-none absolute inset-0 flex items-center justify-center overflow-hidden">
                <img src="{{ asset('images/b-ready-logo.png') }}" alt="" class="h-[82vh] w-auto max-w-[94vw] object-contain opacity-30 mix-blend-multiply drop-shadow-[0_24px_40px_rgba(0,0,0,.28)] sm:h-[88vh]">
            </div>

            <section class="relative z-10 my-auto w-full {{ request()->routeIs('register') ? 'max-w-3xl' : 'max-w-xl' }}">
                <div class="rounded-3xl border border-white/75 bg-white/90 p-6 shadow-[0_24px_70px_-28px_rgba(0,0,0,.5)] backdrop-blur-xl sm:p-8">
                    <x-flash-notifications />
                    {{ $slot }}
                </div>
                <p class="mt-5 text-center text-xs text-teal-100/70">B-READY Disaster Preparedness Learning and Training Platform</p>
            </section>
        </main>
    </body>
</html>
