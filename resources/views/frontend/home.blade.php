@extends('layouts.frontend')

@section('title', 'DentaDesk Dental Care — Modern BMDC-Registered Dental Clinic in Dhaka, Bangladesh')

@section('content')

@php
    $clinicPhone = $contactInfo->phone ?? '01638-209228';
    $clinicPhoneDigits = preg_replace('/[^0-9+]/', '', $clinicPhone);
    $clinicWhatsapp = $contactInfo->whatsapp ?? '8801638209228';
    $clinicAddress = $contactInfo->address ?? 'EndowTech, Shyamoli Cinema Hall Building, Level-08, Shyamoli Square, Dhaka';
@endphp

<style>
    @keyframes heroToothFloat {
        0%, 12%, 100% { opacity: 0; transform: translate(32px, 10px) scale(.84); }
        18% { opacity: 1; transform: translate(0, 0) scale(1); }
        34% { opacity: 1; transform: translateY(-8px) scale(1); }
        56% { opacity: 1; transform: translateY(-3px) scale(1); }
        70% { opacity: 1; transform: translateY(0) scale(1); }
        78% { opacity: 1; transform: translateY(0) scale(1); }
        84% { opacity: 0; transform: translate(24px, 8px) scale(.88); }
    }
    @keyframes heroToothWave {
        0%, 22%, 66%, 100% { transform: rotate(0deg); }
        24%, 32%, 40% { transform: rotate(-18deg); }
        28%, 36%, 44% { transform: rotate(12deg); }
        52% { transform: rotate(-10deg); }
        62% { transform: rotate(0deg); }
    }
    @keyframes heroToothHi {
        0%, 22%, 68%, 100% { opacity: 0; transform: translateY(6px) scale(.8); }
        24%, 62% { opacity: 1; transform: translateY(0) scale(1); }
    }
    @keyframes heroToothSparkle {
        0%, 100% { opacity: .35; transform: scale(.75) rotate(0deg); }
        50% { opacity: 1; transform: scale(1.1) rotate(25deg); }
    }
    .hero-tooth-float { animation: heroToothFloat 7s ease-in-out infinite; transform-origin: center; }
    .hero-tooth-wave { animation: heroToothWave 7s ease-in-out infinite; transform-box: view-box; transform-origin: 310px 215px; }
    .hero-tooth-hi { opacity: 0; animation: heroToothHi 7s ease-in-out infinite; transform-box: fill-box; transform-origin: center; }
    .hero-tooth-sparkle { animation: heroToothSparkle 2.8s ease-in-out infinite; transform-origin: center; }
    .hero-tooth-sparkle-delay { animation-delay: 1.2s; }
    .doctor-deck-stage { position: relative; height: 520px; overflow: visible; cursor: grab; touch-action: pan-y; user-select: none; }
    .doctor-deck-stage.is-dragging, .doctor-deck-stage.is-dragging * { cursor: grabbing !important; }
    @media (min-width: 640px) { .doctor-deck-stage { height: 500px; } }
    .doctor-deck-card { position: absolute; left: 50%; top: 0; width: min(82vw, 420px); transition: transform .6s cubic-bezier(.22,.8,.24,1), opacity .45s ease, box-shadow .45s ease; will-change: transform, opacity; cursor: grab; }
    .doctor-deck-card a, .doctor-deck-card button { cursor: pointer; }
    .doctor-deck-card.is-off { pointer-events: none; }
    .doctor-deck-card.is-active { box-shadow: 0 20px 42px rgba(20, 74, 120, .16); }
    .doctor-deck-tint { background: #A9D2FF; opacity: 0; transition: opacity .45s ease; }
    .doctor-deck-card:not(.is-active) .doctor-deck-tint { opacity: .42; }
    .doctor-deck-card.is-off .doctor-deck-tint { opacity: 0; }
    @media (prefers-reduced-motion: reduce) {
        .hero-tooth-float, .hero-tooth-wave, .hero-tooth-hi, .hero-tooth-sparkle { animation: none !important; }
        .hero-tooth-mouth animate { display: none; }
        .doctor-deck-card { transition: none; }
    }
</style>

{{-- Blue clinical hero with a light animated tooth mascot --}}
<section class="relative isolate overflow-hidden bg-gradient-to-br from-[#0756A5] via-[#1674C8] to-[#3997DE] text-white">
    <div class="relative grid w-full grid-cols-1 items-center gap-10 px-6 py-14 sm:px-10 md:py-20 lg:grid-cols-12 lg:gap-6 lg:px-16 lg:py-16 xl:px-24">
        <div class="relative z-10 text-center lg:col-span-8 lg:text-left">
            <div class="inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/10 px-4 py-2 text-[10px] font-semibold uppercase tracking-[0.16em] text-blue-50 backdrop-blur-sm sm:text-xs">
                BMDC Registered Clinical Practice · Dhaka
            </div>

            <h1 class="mt-6 text-4xl font-extrabold leading-tight tracking-tight sm:text-5xl lg:text-[2.75rem] xl:text-5xl">
                Precision Dental Care &
                <span class="mt-1 block text-sky-100">Digital Patient Follow-Up System</span>
            </h1>

            <p class="mx-auto mt-6 max-w-2xl text-base leading-relaxed text-blue-50/90 sm:text-lg lg:mx-0">
                Consult BMDC-certified dental specialists for painless rotary root canals, ultrasonic scaling, orthodontic braces, and implants. Every patient visit, tooth chart, prescription, and follow-up date is tracked digitally for seamless care.
            </p>

            <div class="mt-8 flex flex-wrap items-center justify-center gap-3 lg:justify-start">
                <a href="{{ route('home') }}#appointment"
                   class="inline-flex items-center gap-2 rounded-md bg-[#DC2626] px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-blue-950/20 transition hover:bg-[#B91C1C]">
                    <i class="fas fa-calendar-check"></i>
                    Book an Appointment
                </a>
                <a href="tel:{{ $clinicPhoneDigits }}"
                   class="inline-flex items-center gap-2 rounded-md bg-gradient-to-r from-emerald-400 to-teal-400 px-6 py-3.5 text-sm font-bold text-slate-900 shadow-lg shadow-teal-950/20 transition hover:from-emerald-500 hover:to-teal-500">
                    <i class="fas fa-phone text-xs"></i>
                    Call {{ $clinicPhone }}
                </a>
                <a href="#fee-estimator"
                   class="inline-flex items-center gap-2 rounded-md bg-gradient-to-r from-amber-300 to-orange-400 px-6 py-3.5 text-sm font-bold text-slate-900 shadow-lg shadow-orange-950/20 transition hover:from-amber-400 hover:to-orange-500">
                    View treatment fees <i class="fas fa-arrow-down text-xs"></i>
                </a>
            </div>
        </div>

        <div class="relative mx-auto flex w-full max-w-[25rem] items-center justify-center lg:col-span-4 lg:mx-0 lg:max-w-[23rem] lg:justify-self-end" role="img" aria-label="A smiling tooth mascot appears, waves hello, and fades out every few seconds">
            <svg class="relative z-10 h-auto w-full overflow-visible" viewBox="0 0 400 400" aria-hidden="true">
                <defs>
                    <linearGradient id="heroToothBody" x1="100" y1="70" x2="290" y2="320" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#FFFFFF" />
                        <stop offset="1" stop-color="#DCEEFF" />
                    </linearGradient>
                    <linearGradient id="heroToothShine" x1="108" y1="105" x2="167" y2="213" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#FFFFFF" stop-opacity=".8" />
                        <stop offset="1" stop-color="#FFFFFF" stop-opacity="0" />
                    </linearGradient>
                    <filter id="heroToothShadow" x="46" y="42" width="310" height="332" color-interpolation-filters="sRGB" filterUnits="userSpaceOnUse">
                        <feDropShadow dx="0" dy="10" stdDeviation="12" flood-color="#0B477A" flood-opacity=".14" />
                    </filter>
                </defs>

                <g class="hero-tooth-float" filter="url(#heroToothShadow)">
                    <path d="M200 75C168 75 147 91 124 90C100 89 82 105 82 134C82 168 97 190 109 217C123 250 128 300 151 307C173 314 178 269 190 247C194 239 198 235 203 235C209 235 213 242 218 255C228 282 233 315 255 308C280 300 282 253 294 220C305 190 320 166 319 135C318 106 301 89 277 91C252 93 231 75 200 75Z" fill="url(#heroToothBody)" stroke="#C5E2F8" stroke-width="3" />
                    <path d="M121 111C136 101 153 101 166 107C153 132 151 164 160 185C144 189 128 178 120 161C111 143 112 123 121 111Z" fill="url(#heroToothShine)" />
                    <ellipse cx="160" cy="177" rx="8" ry="11" fill="#0B477A" />
                    <ellipse cx="240" cy="177" rx="8" ry="11" fill="#0B477A" />
                    <circle cx="157" cy="173" r="2.5" fill="#FFFFFF" />
                    <circle cx="237" cy="173" r="2.5" fill="#FFFFFF" />
                    <path class="hero-tooth-mouth" d="M188 214C194 214 206 214 212 214" fill="none" stroke="#0B477A" stroke-width="7" stroke-linecap="round">
                        <animate attributeName="d"
                                 values="M188 214C194 214 206 214 212 214;M188 214C194 214 206 214 212 214;M164 208C184 229 216 229 236 208;M164 208C184 229 216 229 236 208;M188 214C194 214 206 214 212 214;M188 214C194 214 206 214 212 214"
                                 keyTimes="0;0.18;0.22;0.78;0.84;1" dur="7s" calcMode="linear" repeatCount="indefinite" />
                    </path>
                    <ellipse cx="134" cy="202" rx="11" ry="6" fill="#F7A7B8" fill-opacity=".62" />
                    <ellipse cx="266" cy="202" rx="11" ry="6" fill="#F7A7B8" fill-opacity=".62" />
                    <path d="M88 215C72 222 68 235 76 244" fill="none" stroke="#DCEEFF" stroke-width="10" stroke-linecap="round" />
                    <circle cx="77" cy="246" r="8" fill="#FFFFFF" />
                    <g class="hero-tooth-wave">
                        <path d="M307 215C322 203 334 193 340 182" fill="none" stroke="#DCEEFF" stroke-width="10" stroke-linecap="round" />
                        <circle cx="343" cy="179" r="9" fill="#FFFFFF" />
                    </g>
                </g>

                <g class="hero-tooth-hi">
                    <rect x="282" y="78" width="58" height="36" rx="18" fill="#FFFFFF" />
                    <path d="M299 112L294 121L309 113Z" fill="#FFFFFF" />
                    <text x="311" y="102" fill="#1674C8" font-size="17" font-family="DM Sans, sans-serif" font-weight="700" text-anchor="middle">Hi!</text>
                </g>

                <g fill="#C9F0FF" class="hero-tooth-sparkle">
                    <path d="M91 96L96 109L109 114L96 119L91 132L86 119L73 114L86 109Z" />
                    <path d="M306 110L310 120L320 124L310 128L306 138L302 128L292 124L302 120Z" />
                </g>
                <g fill="#FFFFFF" class="hero-tooth-sparkle hero-tooth-sparkle-delay">
                    <path d="M320 276L324 287L335 291L324 295L320 306L316 295L305 291L316 287Z" />
                    <circle cx="104" cy="278" r="5" />
                </g>
                <circle cx="292" cy="83" r="5" fill="#9EE9FF" class="hero-tooth-sparkle hero-tooth-sparkle-delay" />
            </svg>
        </div>
    </div>
</section>

{{-- Quick booking directly after the hero --}}
<section id="appointment" class="scroll-mt-24 bg-[#F4F8FE] py-12 sm:py-14">
    <div class="w-full px-6 sm:px-10 lg:px-16 xl:px-24">
        <div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="mb-2 inline-flex rounded-full border border-blue-100 bg-white px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-[#1674C8]">Quick Booking</span>
                <h2 class="text-2xl font-bold tracking-tight text-[#155D9F] md:text-3xl">Book your dental visit</h2>
                <p class="mt-1 text-sm text-slate-600">Choose a specialist, treatment, and preferred date to get started.</p>
            </div>
            <span class="inline-flex items-center gap-2 text-xs font-medium text-slate-500"><i class="fas fa-clock text-primary-600"></i> Sat–Thu · 10:00 AM–2:00 PM & 4:30–8:30 PM</span>
        </div>

        <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-lg shadow-blue-900/5 sm:p-7">
            <form action="{{ route('appointment.create') }}" method="GET">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                    <div>
                        <label for="home-doctor" class="mb-1.5 flex items-center gap-2 text-xs font-semibold text-slate-700"><span class="flex h-5 w-5 items-center justify-center rounded-full bg-primary-50 text-[10px] font-bold text-primary-700">01</span> Select Specialist</label>
                        <select id="home-doctor" name="doctor" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 focus:border-primary-600 focus:ring-2 focus:ring-primary-500/15">
                            <option value="">Any Available BMDC Specialist</option>
                            @foreach($doctors as $doc)
                                <option value="{{ $doc->id }}">{{ $doc->name }} — {{ $doc->specialization }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="home-service" class="mb-1.5 flex items-center gap-2 text-xs font-semibold text-slate-700"><span class="flex h-5 w-5 items-center justify-center rounded-full bg-primary-50 text-[10px] font-bold text-primary-700">02</span> Treatment Needed</label>
                        <select id="home-service" name="service" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 focus:border-primary-600 focus:ring-2 focus:ring-primary-500/15">
                            <option value="">Choose a dental service</option>
                            @foreach($services as $svc)
                                <option value="{{ $svc->title }}">{{ $svc->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="home-date" class="mb-1.5 flex items-center gap-2 text-xs font-semibold text-slate-700"><span class="flex h-5 w-5 items-center justify-center rounded-full bg-primary-50 text-[10px] font-bold text-primary-700">03</span> Preferred Visit Date</label>
                        <input id="home-date" type="date" name="date" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 focus:border-primary-600 focus:ring-2 focus:ring-primary-500/15">
                    </div>
                </div>
                <div class="mt-5 flex flex-col gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs text-slate-500"><i class="fas fa-shield-heart mr-1 text-primary-600"></i> Our team will confirm your selected appointment details.</p>
                    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#DC2626] px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#B91C1C]">
                        <i class="fas fa-calendar-check"></i> Book an Appointment
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

{{-- Dental Services Grid --}}
@if($services->count() > 0)
<section id="services" class="scroll-mt-24 bg-[#F5F9FD] py-16">
    <div class="w-full px-6 sm:px-10 lg:px-16 xl:px-24">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between mb-8 gap-4">
            <div>
                <span class="mb-2 inline-block rounded-full border border-blue-100 bg-white px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-[#1674C8]">Our Services</span>
                <h2 class="text-2xl font-bold tracking-tight text-[#155D9F] md:text-3xl">Dental Treatments & Procedures</h2>
                <p class="text-slate-500 text-xs sm:text-sm mt-1 max-w-xl">Standardized clinical procedures with transparent BDT fees and Class-B autoclave sterilization.</p>
            </div>
            <a href="{{ route('services.index') }}" class="inline-flex items-center gap-1.5 self-start rounded-md border border-[#1674C8] bg-white px-4 py-2.5 text-xs font-semibold text-[#1674C8] shadow-sm transition hover:bg-[#1674C8] hover:text-white md:self-auto">
                View Complete Catalogue <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            @foreach($services as $service)
                <div class="group flex items-center gap-4 rounded-xl border border-blue-100 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-blue-200 hover:shadow-md">
                    <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-xl bg-[#1674C8] text-white transition group-hover:bg-[#0D5EA8]">
                        <i class="fas fa-tooth text-base"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2">
                            <h3 class="text-sm font-bold text-slate-900 truncate">{{ $service->title }}</h3>
                            <span class="hidden lg:inline text-[10px] font-mono text-slate-400">SVC-{{ str_pad($service->id, 2, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <p class="text-xs text-slate-500 leading-relaxed truncate">{{ Str::limit($service->description, 105) }}</p>
                    </div>
                    <a href="{{ route('appointment.create', ['service' => $service->title]) }}" class="whitespace-nowrap text-xs font-bold text-[#1674C8] hover:text-[#0D5EA8]">
                        Book <i class="fas fa-arrow-right text-[9px]"></i>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Light Minimalistic BDT Treatment Cost Estimator --}}
<section id="fee-estimator" class="border-y border-blue-100 bg-white py-16" x-data="{
    selected: ['scaling'],
    items: [
        { id: 'consult', name: 'Consultation & Digital RVG X-Ray', price: 800, duration: '20 mins', tag: 'DIAG' },
        { id: 'scaling', name: 'Ultrasonic Scaling & Polishing', price: 1800, duration: '35 mins', tag: 'PREV' },
        { id: 'filling', name: 'Tooth-Colored Composite Filling (Per Tooth)', price: 2200, duration: '30 mins', tag: 'REST' },
        { id: 'rct', name: 'Painless Rotary Root Canal (RCT)', price: 6500, duration: '45–60 mins', tag: 'ENDO' },
        { id: 'pfm', name: 'PFM Porcelain Crown (Per Unit)', price: 5500, duration: '2 Visits', tag: 'PROS' },
        { id: 'zirconia', name: 'German Zirconia Crown (Per Unit)', price: 12500, duration: '2 Visits', tag: 'CAD' },
        { id: 'wisdom', name: 'Wisdom Tooth Surgical Extraction', price: 5000, duration: '40 mins', tag: 'SURG' },
        { id: 'whitening', name: 'In-Clinic LED Laser Teeth Whitening', price: 8000, duration: '60 mins', tag: 'COSM' }
    ],
    toggle(id) {
        if (this.selected.includes(id)) {
            this.selected = this.selected.filter(i => i !== id);
        } else {
            this.selected.push(id);
        }
    },
    get selectedItems() {
        return this.items.filter(i => this.selected.includes(i.id));
    },
    get totalCost() {
        return this.selectedItems.reduce((sum, i) => sum + i.price, 0);
    },
    get primaryService() {
        return this.selectedItems.length ? this.selectedItems[0].name : 'Dental Consultation & Digital X-Ray';
    }
}">
    <div class="w-full px-6 sm:px-10 lg:px-16 xl:px-24">
        <div class="mb-8">
            <span class="mb-2 inline-block rounded-full border border-blue-100 bg-[#F5F9FD] px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-[#1674C8]">Transparent Pricing</span>
            <h2 class="text-2xl font-bold tracking-tight text-[#155D9F] md:text-3xl">Standard Treatment Cost Estimator (BDT)</h2>
            <p class="text-slate-500 text-xs sm:text-sm mt-1">Select procedures below to compute an estimated treatment plan cost prior to clinical consultation.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            <div class="lg:col-span-8 grid h-full grid-cols-1 gap-3 sm:grid-cols-2 sm:auto-rows-fr">
                <template x-for="item in items" :key="item.id">
                    <button type="button" @click="toggle(item.id)"
                            class="flex items-start justify-between gap-3 rounded-xl border p-4 text-left transition"
                            :class="selected.includes(item.id) ? 'border-[#1674C8] bg-[#F0F7FE]' : 'border-blue-100 bg-white hover:border-blue-200 hover:bg-[#F8FBFE]'">
                        <div class="flex items-start gap-2.5">
                            <div class="w-4 h-4 rounded border flex items-center justify-center mt-0.5 flex-shrink-0 transition"
                                 :class="selected.includes(item.id) ? 'bg-primary-600 border-primary-600 text-white' : 'border-slate-300 bg-white'">
                                <i class="fas fa-check text-[9px]" x-show="selected.includes(item.id)"></i>
                            </div>
                            <div>
                                <div class="flex items-center gap-1.5">
                                    <span class="text-[10px] font-mono font-semibold text-primary-700 bg-primary-50 px-1.5 py-0.2 rounded" x-text="item.tag"></span>
                                    <span class="text-[11px] text-slate-400 font-mono" x-text="item.duration"></span>
                                </div>
                                <p class="text-xs sm:text-sm font-semibold text-slate-900 mt-1" x-text="item.name"></p>
                            </div>
                        </div>
                        <span class="text-xs sm:text-sm font-mono font-bold text-slate-900 whitespace-nowrap" x-text="'৳ ' + item.price.toLocaleString()"></span>
                    </button>
                </template>
            </div>

            {{-- Light Software Summary Panel --}}
            <div class="flex h-[460px] flex-col overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm lg:col-span-4">
                <div class="flex flex-shrink-0 items-center justify-between bg-gradient-to-r from-[#0756A5] via-[#1674C8] to-[#3997DE] px-5 py-4 text-white">
                    <h3 class="text-sm font-semibold">Your Treatment Plan</h3>
                    <span class="rounded-full bg-white/20 px-2.5 py-1 text-[11px] font-mono font-semibold" x-text="selectedItems.length + ' item(s)'"></span>
                </div>

                <div class="flex min-h-0 flex-1 flex-col p-5">
                    <div class="min-h-0 flex-1 space-y-2 overflow-y-auto pb-4 pr-1">
                        <template x-if="selectedItems.length === 0">
                            <p class="py-6 text-center text-xs text-slate-400">Select procedures on the left to calculate tariff.</p>
                        </template>
                        <template x-for="(item, index) in selectedItems" :key="item.id">
                            <div class="flex items-center justify-between gap-2 rounded-lg px-3 py-2 text-xs"
                                 :class="['bg-sky-50', 'bg-violet-50', 'bg-amber-50', 'bg-emerald-50', 'bg-rose-50'][index % 5]">
                                <span class="flex min-w-0 items-center gap-2">
                                    <span class="h-2 w-2 flex-shrink-0 rounded-full"
                                          :class="['bg-sky-500', 'bg-violet-500', 'bg-amber-500', 'bg-emerald-500', 'bg-rose-500'][index % 5]"></span>
                                    <span class="truncate font-medium text-slate-800" x-text="item.name"></span>
                                </span>
                                <span class="font-mono font-bold whitespace-nowrap text-slate-900" x-text="'৳ ' + item.price.toLocaleString()"></span>
                            </div>
                        </template>
                    </div>

                    <div class="flex-shrink-0 border-t border-slate-100 pt-4">
                        <div class="mb-1 flex items-baseline justify-between">
                            <span class="text-xs font-bold uppercase text-slate-500">Estimated Total</span>
                            <span class="text-2xl font-mono font-bold text-[#1674C8]" x-text="'৳ ' + totalCost.toLocaleString()"></span>
                        </div>
                        <p class="mb-4 text-[11px] text-slate-500">*Exact treatment plan is confirmed after doctor examination & digital RVG X-ray.</p>

                        <a :href="'{{ route('appointment.create') }}?service=' + encodeURIComponent(primaryService)"
                           class="flex w-full items-center justify-center gap-2 rounded-md bg-[#DC2626] px-4 py-3 text-xs font-bold text-white shadow-sm transition hover:bg-[#B91C1C]">
                            <i class="fas fa-calendar-check"></i>
                            Book Appointment for Selected
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Meet Our Specialists --}}
@if($doctors->count() > 0)
<section id="doctors" class="scroll-mt-24 bg-[#F5F9FD] py-16" x-data="{
    activeDoctor: 0,
    doctorCount: {{ $doctors->count() }},
    pausedDoctors: false,
    doctorTimer: null,
    doctorDragging: false,
    doctorMoved: false,
    doctorStartX: 0,
    init() {
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (this.doctorCount > 1 && !reduceMotion) {
            this.doctorTimer = window.setInterval(() => {
                if (!this.pausedDoctors) this.nextDoctor();
            }, 3500);
        }
    },
    destroy() {
        if (this.doctorTimer) window.clearInterval(this.doctorTimer);
    },
    doctorOffset(index) {
        let diff = index - this.activeDoctor;
        const half = this.doctorCount / 2;
        if (diff > half) diff -= this.doctorCount;
        if (diff < -half) diff += this.doctorCount;
        return diff;
    },
    doctorCardStyle(index) {
        const diff = this.doctorOffset(index);
        if (diff === 0) return 'transform: translate(-50%, 0) scale(1); opacity: 1; z-index: 30;';
        if (diff === -1) return 'transform: translate(calc(-50% - 58%), 26px) scale(.84); opacity: .92; z-index: 20;';
        if (diff === 1) return 'transform: translate(calc(-50% + 58%), 26px) scale(.84); opacity: .92; z-index: 20;';
        if (diff < -1) return 'transform: translate(calc(-50% - 86%), 48px) scale(.7); opacity: 0; z-index: 10;';
        return 'transform: translate(calc(-50% + 86%), 48px) scale(.7); opacity: 0; z-index: 10;';
    },
    nextDoctor() {
        this.activeDoctor = (this.activeDoctor + 1) % this.doctorCount;
    },
    prevDoctor() {
        this.activeDoctor = (this.activeDoctor - 1 + this.doctorCount) % this.doctorCount;
    },
    goToDoctor(index) {
        if (this.doctorMoved) return;
        this.activeDoctor = index;
    },
    startDoctorDrag(event) {
        this.doctorDragging = true;
        this.doctorMoved = false;
        this.doctorStartX = event.clientX;
    },
    dragDoctorCards(event) {
        if (!this.doctorDragging) return;
        if (Math.abs(event.clientX - this.doctorStartX) > 8) this.doctorMoved = true;
    },
    endDoctorDrag(event) {
        if (!this.doctorDragging) return;
        this.doctorDragging = false;
        const dx = (event?.clientX ?? this.doctorStartX) - this.doctorStartX;
        if (dx < -45) this.nextDoctor();
        else if (dx > 45) this.prevDoctor();
        window.setTimeout(() => { this.doctorMoved = false; }, 0);
    }
}">
    <div class="w-full px-6 sm:px-10 lg:px-16 xl:px-24">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between mb-8 gap-4">
            <div>
                <span class="mb-2 inline-block rounded-full border border-blue-100 bg-white px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-[#1674C8]">Meet the Team</span>
                <h2 class="text-2xl font-bold tracking-tight text-[#155D9F] md:text-3xl">BMDC-Registered Dental Surgeons</h2>
                <p class="text-slate-500 text-xs sm:text-sm mt-1 max-w-xl">Select your preferred consultant based on your specific dental condition.</p>
            </div>
            <a href="{{ route('doctors.index') }}" class="inline-flex items-center gap-1.5 self-start rounded-lg border border-blue-200 bg-white px-4 py-2.5 text-xs font-semibold text-[#1674C8] shadow-sm transition hover:bg-blue-50 md:self-auto">
                All Consultants <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <div class="relative overflow-hidden py-2" @mouseenter="pausedDoctors = true" @mouseleave="pausedDoctors = false">
            <div class="doctor-deck-stage" :class="doctorDragging ? 'is-dragging' : ''" role="list" aria-label="Dental specialists"
                 @pointerdown="startDoctorDrag($event)" @pointermove.window="dragDoctorCards($event)" @pointerup.window="endDoctorDrag($event)" @pointercancel.window="endDoctorDrag($event)">
                @foreach($doctors as $doctor)
                    <div :class="activeDoctor === {{ $loop->index }} ? 'is-active' : (Math.abs(doctorOffset({{ $loop->index }})) === 1 ? '' : 'is-off')"
                         :style="doctorCardStyle({{ $loop->index }})"
                         @click="if (!$event.target.closest('a, button')) goToDoctor({{ $loop->index }})"
                         class="doctor-deck-card group flex flex-col rounded-2xl border border-blue-100/80 bg-white p-3 shadow-sm" role="listitem">
                        <div class="relative h-52 overflow-hidden rounded-xl bg-slate-100">
                            @if($doctor->photo)
                                <img src="{{ $doctor->photo_url }}" alt="{{ $doctor->name }}" class="h-full w-full object-cover object-top" draggable="false">
                            @else
                                <div class="flex h-full w-full items-center justify-center bg-slate-50">
                                    <i class="fas fa-user-doctor text-4xl text-slate-300"></i>
                                </div>
                            @endif
                            <span class="absolute left-2.5 top-2.5 rounded border border-slate-200 bg-white/95 px-2 py-0.5 font-mono text-[10px] font-semibold text-slate-800 shadow-2xs">
                                BMDC {{ $doctor->registration_number }}
                            </span>
                        </div>
                        <div class="flex flex-1 flex-col px-1 pb-1 pt-4">
                            <div class="flex items-start justify-between gap-2">
                                <h3 class="text-base font-bold leading-snug text-slate-900">{{ $doctor->name }}</h3>
                                <a href="{{ route('doctors.show', $doctor) }}" class="whitespace-nowrap pt-0.5 text-[11px] font-semibold text-[#1674C8] hover:underline">Details</a>
                            </div>
                            <p class="mt-0.5 text-xs font-medium text-slate-500">{{ $doctor->specialization }}</p>
                            <p class="mt-3 line-clamp-3 text-xs leading-relaxed text-slate-600">{{ $doctor->qualification }}</p>
                            <p class="mt-2 flex items-start gap-1.5 text-[11px] text-slate-500">
                                <i class="far fa-clock mt-0.5 text-primary-600"></i>
                                <span>{{ $doctor->visiting_hours }}</span>
                            </p>
                            <a href="{{ route('appointment.create', ['doctor' => $doctor->id]) }}" class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-[#DC2626] px-4 py-3 text-xs font-bold text-white transition hover:bg-[#B91C1C]">
                                Appoint <i class="fas fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>
                        <div class="doctor-deck-tint pointer-events-none absolute inset-0 z-10 rounded-2xl" aria-hidden="true"></div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mt-5 flex justify-center gap-2" role="group" aria-label="Choose a specialist card">
            @foreach($doctors as $index => $doctor)
                <button type="button" @click="goToDoctor({{ $index }})" :aria-label="'Show specialist ' + {{ $index + 1 }}"
                        :aria-current="activeDoctor === {{ $index }} ? 'true' : null"
                        :class="activeDoctor === {{ $index }} ? 'w-6 bg-[#1674C8]' : 'w-2 bg-blue-200 hover:bg-blue-400'"
                        class="h-2 rounded-full transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-blue-300 focus:ring-offset-2"></button>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- About DentaDesk (final landing-page section) --}}
<section id="about" class="scroll-mt-24 bg-[#F4F8FE] py-16">
    <div class="w-full px-6 sm:px-10 lg:px-16 xl:px-24">
        <div class="grid grid-cols-1 items-start gap-10 lg:grid-cols-12 lg:gap-12">
            <div class="lg:col-span-6">
                <span class="mb-2 inline-flex rounded-full border border-blue-100 bg-white px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-[#1674C8]">About DentaDesk</span>
                <h2 class="text-2xl font-bold tracking-tight text-[#155D9F] md:text-3xl">Modern Dental Care, Rooted in Trust</h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                    DentaDesk Dental Care brings specialist-led dentistry to Dhaka with modern diagnostics, careful sterilization, and compassionate patient communication. Our BMDC-registered team provides preventive, restorative, orthodontic, and surgical care, supported by digital records and clear follow-up.
                </p>
                <div class="mt-6 flex flex-wrap gap-3 text-xs font-semibold text-[#155D9F]">
                    <span class="rounded-full border border-blue-100 bg-white px-3 py-2"><i class="fas fa-user-doctor mr-1.5 text-primary-600"></i>BMDC specialists</span>
                    <span class="rounded-full border border-blue-100 bg-white px-3 py-2"><i class="fas fa-file-medical mr-1.5 text-primary-600"></i>Digital follow-up</span>
                    <span class="rounded-full border border-blue-100 bg-white px-3 py-2"><i class="fas fa-shield-virus mr-1.5 text-primary-600"></i>Class-B sterilization</span>
                </div>
            </div>

            <div id="contact" class="scroll-mt-24 lg:col-span-6">
                <div class="mb-4 flex flex-col gap-1">
                    <span class="text-[11px] font-semibold uppercase tracking-[0.12em] text-[#1674C8]">Location & Contact</span>
                    <h2 class="text-2xl font-bold tracking-tight text-[#155D9F]">Visit Our Dhaka Clinic</h2>
                </div>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div class="flex items-start gap-3 rounded-xl border border-blue-100 bg-white p-4">
                        <i class="fas fa-location-dot mt-0.5 text-primary-600"></i>
                        <div><h3 class="text-xs font-bold text-slate-900">Address</h3><p class="mt-1 text-xs leading-relaxed text-slate-600">{{ $clinicAddress }}</p></div>
                    </div>
                    <div class="flex items-start gap-3 rounded-xl border border-blue-100 bg-white p-4">
                        <i class="fas fa-phone mt-0.5 text-primary-600"></i>
                        <div><h3 class="text-xs font-bold text-slate-900">Call the clinic</h3><a href="tel:{{ $clinicPhoneDigits }}" class="mt-1 block text-xs font-semibold text-[#1674C8]">{{ $clinicPhone }}</a></div>
                    </div>
                </div>
                <div class="mt-3 h-56 overflow-hidden rounded-xl border border-blue-100 bg-white sm:h-64">
                    <iframe src="https://www.google.com/maps?q={{ urlencode($clinicAddress) }}&output=embed" class="h-full w-full border-0" title="Map to DentaDesk Dental Care" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
