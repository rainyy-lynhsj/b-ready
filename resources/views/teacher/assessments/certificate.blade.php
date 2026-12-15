<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Certificate — {{ $teacher->name }} &bull; {{ $certification->certificate_number }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @media print {
            body {
                background: #063b39 !important;
                padding: 0 !important;
                print-color-adjust: exact !important;
                -webkit-print-color-adjust: exact !important;
            }
            .no-print {
                display: none !important;
            }
            .certificate-container {
                border-color: rgba(110, 231, 183, .65) !important;
                box-shadow: none !important;
                page-break-inside: avoid;
            }
            @page {
                size: landscape;
                margin: 12mm;
            }
        }
        .font-serif-title {
            font-family: 'Figtree', sans-serif;
        }
        .font-sans-body {
            font-family: 'Figtree', sans-serif;
        }
        .certificate-page {
            background:
                radial-gradient(circle at 72% 20%, rgba(45, 212, 191, .20), transparent 36%),
                linear-gradient(145deg, #06272b, #063b39 72%, #06443c);
        }
    </style>
</head>
<body class="certificate-page relative min-h-screen overflow-hidden py-8 px-4 flex flex-col items-center justify-center font-sans-body text-white sm:py-10">
    <div aria-hidden="true" class="pointer-events-none fixed -left-24 bottom-[-12rem] h-[30rem] w-[30rem] rounded-full border border-teal-100/10"></div>
    <div aria-hidden="true" class="pointer-events-none fixed -left-10 bottom-[-9rem] h-[24rem] w-[24rem] rounded-full border border-teal-100/10"></div>

    <!-- Print / Action Toolbar -->
    <div class="no-print mb-6 flex items-center gap-4">
        <button type="button" 
                onclick="window.print()" 
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
            </svg>
            Print / Save as PDF
        </button>

        <a href="{{ route('teacher.workshops.show', $workshop) }}" 
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-white/20 bg-white/10 text-white font-semibold text-xs hover:bg-white/15 transition-colors shadow-xs">
            &larr; Back to Workshop
        </a>
    </div>

    <!-- The Certificate Canvas -->
    <div class="certificate-container relative w-full max-w-5xl overflow-hidden rounded-3xl border-4 border-double border-emerald-200/50 bg-[#063b39] p-7 text-center shadow-2xl sm:p-10 lg:p-12">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_72%_20%,_rgba(45,212,191,.18),_transparent_36%),linear-gradient(145deg,_#06272b,_#063b39_72%,_#06443c)]"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -left-16 bottom-[-10rem] h-80 w-80 rounded-full border border-teal-100/10"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -left-8 bottom-[-7rem] h-64 w-64 rounded-full border border-teal-100/10"></div>

        <!-- Inner Decorative Golden Border -->
        <div class="pointer-events-none absolute inset-3 rounded-2xl border border-emerald-100/20"></div>

        <!-- Watermark Shield Icon -->
        <div class="pointer-events-none absolute inset-0 flex items-center justify-center opacity-[0.04]">
            <svg class="h-96 w-96 text-white" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 2.18l7 3.12v4.7c0 4.67-3.13 9.04-7 10.18-3.87-1.14-7-5.51-7-10.18V6.3l7-3.12z"/>
            </svg>
        </div>

        <!-- B-READY brand lockup from the sign-in design -->
        <div class="relative z-10 mb-8 flex flex-col items-center justify-between gap-5 text-center sm:flex-row sm:text-left">
            <div class="flex items-center gap-4">
                <div class="rounded-2xl bg-white p-2.5 shadow-[0_18px_45px_-18px_rgba(0,0,0,.45)] ring-1 ring-white/20">
                    <x-application-logo class="h-16 w-auto sm:h-[4.5rem]" />
                </div>
                <div>
                    <p class="text-base font-extrabold tracking-wide text-white">B-READY</p>
                    <p class="mt-1 text-sm text-teal-100">Disaster Preparedness</p>
                </div>
            </div>
            <p class="text-sm font-bold tracking-wide text-teal-100 sm:text-right">
                Prepare today.<br><span class="text-emerald-300">Protect tomorrow.</span>
            </p>
        </div>

        <!-- Top Header Organization -->
        <div class="relative z-10 space-y-2 border-t border-white/15 pt-7">
            <div class="inline-flex items-center gap-2 rounded-full border border-emerald-200/20 bg-emerald-200/10 px-4 py-1.5 text-[11px] font-bold uppercase tracking-[0.18em] text-emerald-100 backdrop-blur-sm">
                Certificate <span class="text-emerald-300/70">&middot;</span> Learning <span class="text-emerald-300/70">&middot;</span> Readiness
            </div>
            <h1 class="font-serif-title pt-4 text-3xl font-black tracking-tight text-white sm:text-5xl">
                Certificate of Completion
            </h1>
            <p class="pt-1 text-xs font-semibold uppercase tracking-widest text-emerald-300 sm:text-sm">
                DISASTER RISK REDUCTION & MANAGEMENT ACCREDITATION
            </p>
            <span class="inline-flex rounded-full px-3 py-1 text-[10px] font-bold uppercase tracking-wider {{ $certification->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                {{ $certification->status === 'approved' ? 'Approved & Signed' : 'Pending Verification' }}
            </span>
        </div>

        <!-- Awarded to -->
        <div class="relative z-10 my-8 space-y-2">
            <p class="text-xs italic text-teal-100/75">This is proudly presented to</p>
            <h2 class="font-serif-title text-3xl font-extrabold text-white underline decoration-emerald-300/70 decoration-2 underline-offset-8 sm:text-4xl">
                {{ $teacher->name }}
            </h2>
            <p class="pt-2 text-xs font-semibold uppercase tracking-wide text-teal-100/75">
                Certified Teacher / School Disaster Coordinator
            </p>
        </div>

        <!-- Workshop details -->
        <div class="relative z-10 mx-auto max-w-2xl space-y-3 text-xs leading-relaxed text-teal-50/85 sm:text-sm">
            <p>
                For successfully fulfilling all requirements, passing the rigorous competence examination, and mastering instructional methodologies in:
            </p>
            <h3 class="font-serif-title text-lg font-bold text-white sm:text-xl">
                "{{ $workshop->title }}"
            </h3>
            <p class="text-xs text-teal-100/70">
                Workshop: {{ $workshop->title }} &bull; Completed on {{ $certification->certified_at->format('F d, Y') }}
            </p>
        </div>

        <!-- Certificate Badge & Seal Section -->
        <div class="relative z-10 mt-10 grid grid-cols-1 items-end gap-6 border-t border-white/15 pt-8 sm:grid-cols-3">
            <!-- Left: Lead Trainer Signature -->
            <div class="text-center sm:text-left space-y-1">
                @if ($certification->status === 'approved')
                    <div class="mx-auto flex h-10 max-w-[200px] items-end justify-center border-b border-white/40 pb-1 sm:mx-0 sm:justify-start">
                        <span class="font-serif-title text-base font-semibold italic text-emerald-200">{{ $certification->approver?->name ?? ($workshop->trainer?->name ?? 'DRR Master Trainer') }}</span>
                    </div>
                    <div class="text-[11px] font-bold uppercase tracking-wider text-white">Digitally signed by {{ $certification->approver?->name ?? ($workshop->trainer?->name ?? 'DRR Master Trainer') }}</div>
                    <div class="text-[10px] text-teal-100/60">Approved {{ $certification->certified_at?->format('F d, Y') ?? now()->format('F d, Y') }}</div>
                @else
                    <div class="rounded-xl border border-amber-200 bg-amber-50 p-3 text-xs font-semibold leading-relaxed text-amber-900 sm:max-w-[240px]">
                        Naghihintay pa ng beripikasyon at lagda mula sa DRR Trainer.
                    </div>
                @endif
            </div>

            <!-- Center: Gold Badge / Seal -->
            <div class="flex flex-col items-center justify-center">
                <div class="h-20 w-20 rounded-full bg-gradient-to-tr from-amber-600 via-amber-400 to-yellow-200 p-1 shadow-lg border-4 border-amber-600/30 flex items-center justify-center">
                    <div class="h-full w-full rounded-full bg-slate-900 text-amber-300 flex flex-col items-center justify-center text-center p-1">
                        <span class="text-[8px] font-extrabold tracking-widest uppercase">CERTIFIED</span>
                        <svg class="w-5 h-5 text-amber-400 my-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span class="text-[7px] font-bold text-slate-300 tracking-wider">B-READY</span>
                    </div>
                </div>
                <div class="text-[10px] font-extrabold text-amber-800 tracking-widest uppercase mt-2">
                    {{ $certification->badge_name }}
                </div>
            </div>

            <!-- Right: Platform Director Signature -->
            <div class="space-y-1 text-center sm:text-right">
                <div class="mx-auto flex h-10 max-w-[200px] items-end justify-center border-b border-white/40 pb-1 sm:ml-auto sm:justify-end">
                    <span class="font-serif-title text-base font-semibold italic text-white">Dr. A. Valenzuela</span>
                </div>
                <div class="text-[11px] font-bold uppercase tracking-wider text-white">Program Director</div>
                <div class="text-[10px] text-teal-100/60">National DRR Council Partner</div>
            </div>
        </div>

        <!-- Bottom Metadata: Certificate Number & Verification QR placeholder -->
        <div class="relative z-10 mt-8 flex flex-col items-center justify-between gap-2 border-t border-white/15 pt-4 text-[11px] text-teal-100/60 sm:flex-row">
            <div>
                Verification ID: <span class="font-mono font-bold text-white">{{ $certification->certificate_number }}</span>
            </div>
            <div>
                Authenticity verifiable at: <span class="font-mono font-semibold text-emerald-300">https://bready.org/verify/{{ $certification->certificate_number }}</span>
            </div>
        </div>
    </div>
</body>
</html>
