<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Certificate of Participation — {{ $teacher->name }} &bull; {{ $certification->certificate_number }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=EB+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet" />

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --cert-maroon: #540a0a;
            --cert-maroon-soft: #641b1b;
            --cert-gold: #a58009;
        }

        body.certificate-page {
            background: #e9ecef;
            font-family: 'Figtree', sans-serif;
        }

        .certificate-sheet {
            position: relative;
            width: 100%;
            max-width: 1024px;
            aspect-ratio: 1024 / 720;
            container-type: inline-size;
            background: linear-gradient(135deg, #fdfdfd 0%, #f5f5f5 52%, #efefef 100%);
            overflow: hidden;
            box-shadow: 0 24px 60px -18px rgba(15, 23, 42, 0.28);
            border: 1px solid #d4d4d8;
        }

        .cert-serif {
            font-family: 'EB Garamond', 'Times New Roman', Georgia, serif;
        }

        .cert-display {
            font-family: 'Times New Roman', 'EB Garamond', Georgia, serif;
        }

        .cert-sans {
            font-family: 'Figtree', Arial, sans-serif;
        }

        .gold-recipient-name {
            font-family: 'Times New Roman', 'EB Garamond', Georgia, serif;
            color: #a47e07;
            background: linear-gradient(180deg, #b89112 0%, #987105 55%, #b89012 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 1px 0 rgba(255, 255, 255, 0.35);
        }

        .cert-toolbar {
            width: 100%;
            max-width: 1024px;
        }

        .cert-signatures-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            align-items: end;
            width: 100%;
        }

        @media print {
            @page {
                size: landscape;
                margin: 6mm;
            }
            html, body.certificate-page {
                background: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
                min-height: 0 !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                print-color-adjust: exact !important;
                -webkit-print-color-adjust: exact !important;
            }
            .no-print {
                display: none !important;
            }
            .certificate-sheet {
                width: 278mm !important;
                max-width: none !important;
                height: 195.5mm !important;
                box-shadow: none !important;
                border: none !important;
                page-break-inside: avoid;
                break-inside: avoid;
            }
            .gold-recipient-name {
                background: none !important;
                -webkit-background-clip: initial !important;
                background-clip: initial !important;
                -webkit-text-fill-color: #a47e07 !important;
                color: #a47e07 !important;
            }
        }
    </style>
</head>
<body class="certificate-page min-h-screen py-6 px-3 sm:px-6 flex flex-col items-center justify-center">
    @php
        $certifiedDate = $certification->certified_at ?? now();

        if ($workshop->start_date && $workshop->end_date) {
            if ($workshop->start_date->isSameDay($workshop->end_date)) {
                $workshopDateClause = 'held on ' . $workshop->start_date->format('F j, Y');
            } elseif ($workshop->start_date->isSameMonth($workshop->end_date)) {
                $workshopDateClause = 'held on ' . $workshop->start_date->format('F j') . '-' . $workshop->end_date->format('j, Y');
            } else {
                $workshopDateClause = 'held on ' . $workshop->start_date->format('F j, Y') . ' - ' . $workshop->end_date->format('F j, Y');
            }
        } else {
            $workshopDateClause = 'completed on ' . $certifiedDate->format('F j, Y');
        }

        $nameLength = mb_strlen($teacher->name ?? '');
        $nameFontSize = $nameLength > 34 ? '3.4cqw' : ($nameLength > 26 ? '4.0cqw' : '4.65cqw');
    @endphp

    <!-- Print / Action & Verification Bar (Hidden on Print) -->
    <div class="no-print cert-toolbar mb-4 flex flex-col gap-3">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3">
                <button type="button"
                        onclick="window.print()"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md transition-colors cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    Print / Save as PDF
                </button>

                <a href="{{ route('teacher.workshops.show', $workshop) }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-slate-700 font-semibold text-xs hover:bg-slate-50 transition-colors shadow-xs">
                    &larr; Back to Workshop
                </a>
            </div>

            @if ($certification->status !== 'approved')
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <span class="inline-flex items-center rounded-full px-3 py-1 text-[11px] font-bold uppercase tracking-wider bg-amber-100 text-amber-800 border border-amber-200">
                        Pending Verification
                    </span>
                </div>
            @endif
        </div>

        @if ($certification->status !== 'approved')
            <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-2.5 text-xs font-semibold text-amber-900">
                Naghihintay pa ng beripikasyon at lagda mula sa DRR Trainer.
            </div>
        @endif
    </div>

    <!-- Certificate Canvas (Matches Municipality of Bantayan / MDRRMO Certificate of Participation) -->
    <div class="certificate-sheet">
        <!-- Subtle Curved Background Waves & Metallic Gold Side Bars -->
        <svg aria-hidden="true" viewBox="0 0 1024 720" preserveAspectRatio="none" class="pointer-events-none absolute inset-0 h-full w-full">
            <defs>
                <linearGradient id="bgWaveA" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#ffffff" stop-opacity="0.92" />
                    <stop offset="100%" stop-color="#ececec" stop-opacity="0.35" />
                </linearGradient>
                <linearGradient id="bgWaveB" x1="100%" y1="0%" x2="0%" y2="100%">
                    <stop offset="0%" stop-color="#e5e7eb" stop-opacity="0.45" />
                    <stop offset="100%" stop-color="#ffffff" stop-opacity="0.85" />
                </linearGradient>
                <linearGradient id="goldBarLeft" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#f5df86" />
                    <stop offset="32%" stop-color="#dfb744" />
                    <stop offset="70%" stop-color="#bf9222" />
                    <stop offset="100%" stop-color="#a57814" />
                </linearGradient>
                <linearGradient id="goldBarRight" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#b98a19" />
                    <stop offset="28%" stop-color="#d7ae3b" />
                    <stop offset="65%" stop-color="#efd273" />
                    <stop offset="100%" stop-color="#c39625" />
                </linearGradient>
                <filter id="goldShadow" x="-15%" y="-10%" width="130%" height="120%">
                    <feDropShadow dx="-2" dy="4" stdDeviation="6" flood-color="#000000" flood-opacity="0.16" />
                </filter>
            </defs>

            <!-- Soft flowing wave shapes across background -->
            <path d="M 0,160 C 230,45 480,220 760,90 C 885,32 965,12 1024,25 L 1024,0 L 0,0 Z" fill="url(#bgWaveA)" />
            <path d="M 0,430 C 260,310 510,560 820,390 C 920,335 980,290 1024,260 L 1024,720 L 0,720 Z" fill="url(#bgWaveB)" />
            <path d="M 0,305 C 240,190 470,380 730,275 C 865,220 960,180 1024,140" fill="none" stroke="#ffffff" stroke-width="2.5" stroke-opacity="0.7" />
            <path d="M 0,322 C 250,205 480,395 745,292 C 875,240 965,200 1024,160" fill="none" stroke="#e5e7eb" stroke-width="1.5" stroke-opacity="0.7" />
            <path d="M 80,720 C 310,595 570,695 850,535 C 935,485 985,450 1024,420" fill="none" stroke="#ffffff" stroke-width="3" stroke-opacity="0.75" />

            <!-- Left Angled Gold Ribbon -->
            <polygon points="0,195 108,575 0,605" fill="url(#goldBarLeft)" filter="url(#goldShadow)" />

            <!-- Right Angled Gold Ribbon -->
            <polygon points="912,138 1024,108 1024,592 1006,596" fill="url(#goldBarRight)" filter="url(#goldShadow)" />
        </svg>

        <!-- Top-Right Official Logos -->
        <div class="absolute z-10 flex items-center" style="top: 1.8%; right: 3.4%; gap: 0.7cqw;">
            <img src="{{ asset('images/certificate/bagong-pilipinas.png') }}"
                 alt="Bagong Pilipinas"
                 class="object-contain"
                 style="height: 6.2cqw; width: auto;">
            <img src="{{ asset('images/certificate/bantayan-seal.png') }}"
                 alt="Municipality of Bantayan Seal"
                 class="object-contain"
                 style="height: 6.4cqw; width: auto;">
            <img src="{{ asset('images/certificate/mdrrmo-seal.png') }}"
                 alt="MDRRMO Bantayan Seal"
                 class="object-contain"
                 style="height: 6.4cqw; width: auto;">
        </div>

        <!-- Main Certificate Content Layer -->
        <div class="relative z-10 flex h-full w-full flex-col items-center justify-between text-center"
             style="padding: 2.4cqw 8.5cqw 3.2cqw 8.5cqw;">

            <!-- Top Header: Republic / Province / Municipality -->
            <div class="cert-serif leading-snug" style="color: var(--cert-maroon); font-size: 1.68cqw; line-height: 1.32;">
                <div>Republic of the Philippines</div>
                <div>Province of Cebu</div>
                <div>Municipality of Bantayan</div>
            </div>

            <!-- Main Heading -->
            <div style="margin-top: 0.8cqw;">
                <h1 class="cert-display font-bold uppercase"
                    style="color: var(--cert-maroon); font-size: 6.1cqw; line-height: 1; letter-spacing: 0.04em;">
                    CERTIFICATE
                </h1>
                <div class="cert-display font-bold uppercase"
                     style="color: var(--cert-maroon); font-size: 2.95cqw; line-height: 1.25; margin-top: 0.25cqw; letter-spacing: 0.04em;">
                    OF PARTICIPATION
                </div>
            </div>

            <!-- Presentation Subtitle + Teacher Name -->
            <div class="w-full flex flex-col items-center" style="margin-top: 0.7cqw;">
                <p class="cert-serif uppercase"
                   style="color: var(--cert-maroon-soft); font-size: 1.48cqw; letter-spacing: 0.06em;">
                    THIS CERTIFICATE IS PRESENTED TO
                </p>

                <div class="gold-recipient-name font-bold leading-tight px-4"
                     style="font-size: {{ $nameFontSize }}; margin-top: 0.35cqw; margin-bottom: 0.45cqw;">
                    {{ $teacher->name }}
                </div>

                <!-- Maroon Divider Under Recipient Name -->
                <div style="width: 84%; height: 1.5px; background-color: #702626;"></div>
            </div>

            <!-- Participation / Workshop Details -->
            <div class="cert-sans mx-auto" style="width: 88%; color: var(--cert-maroon-soft); margin-top: 0.45cqw;">
                <p class="font-medium" style="font-size: 1.28cqw; line-height: 1.72;">
                    for having actively participated in the
                    <span class="font-bold" style="color: var(--cert-maroon);">{{ $workshop->title }}</span>
                    conducted by the Municipal Disaster Risk Reduction and Management Office (MDRRMO), Bantayan LGU
                    {{ $workshopDateClause }} at Covered Court, Barangay Baod, Bantayan, Cebu
                </p>

                <p class="italic font-medium" style="font-size: 1.22cqw; margin-top: 0.65cqw; color: var(--cert-maroon-soft);">
                    Given this {{ $certifiedDate->format('j') }}<sup>{{ $certifiedDate->format('S') }}</sup> day of {{ $certifiedDate->format('F, Y') }} at Covered Court, Barangay Baod, Bantayan, Cebu
                </p>
            </div>

            <!-- Signatures & Center Gold Seal Row -->
            <div class="cert-signatures-grid" style="padding: 0 3.5cqw; margin-top: 0.3cqw;">
                <!-- Left Signatory -->
                <div class="flex flex-col items-center justify-end" style="padding-bottom: 1.8cqw;">
                    <div style="width: 78%; height: 1.2px; background-color: #6b2424; margin-bottom: 0.5cqw;"></div>
                    <div class="cert-sans font-medium uppercase tracking-wide"
                         style="color: var(--cert-maroon); font-size: 1.38cqw;">
                        MARIO MARLON S. PACA&Ntilde;A
                    </div>
                    <div class="cert-sans font-extrabold uppercase tracking-wider"
                         style="color: #3d0909; font-size: 1.1cqw; margin-top: 0.1cqw;">
                        LDRRM OFFICER III
                    </div>
                </div>

                <!-- Center Gold Rosette Seal -->
                <div class="flex items-center justify-center">
                    <img src="{{ asset('images/certificate/gold-seal.png') }}"
                         alt="Official Gold Seal"
                         class="object-contain"
                         style="height: 13.8cqw; width: auto;">
                </div>

                <!-- Right Signatory -->
                <div class="flex flex-col items-center justify-end" style="padding-bottom: 1.8cqw;">
                    <div style="width: 78%; height: 1.2px; background-color: #6b2424; margin-bottom: 0.5cqw;"></div>
                    <div class="cert-sans font-medium uppercase tracking-wide"
                         style="color: var(--cert-maroon); font-size: 1.38cqw;">
                        HON. ORLANDO F. LAYESE
                    </div>
                    <div class="cert-sans font-extrabold uppercase tracking-wider"
                         style="color: #3d0909; font-size: 1.1cqw; margin-top: 0.1cqw;">
                        MUNICIPAL MAYOR
                    </div>
                </div>
            </div>

            <!-- Bottom Maroon Rule -->
            <div style="width: 64%; height: 1.5px; background-color: #702626; margin-top: 0.2cqw;"></div>
        </div>
    </div>
</body>
</html>
