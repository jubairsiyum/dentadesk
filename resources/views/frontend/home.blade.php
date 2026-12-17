@extends('layouts.frontend')

@section('title', 'DentaDesk Dental Care — Modern BMDC-Registered Dental Clinic in Jamalpur, Bangladesh')

@section('content')

@php
    $clinicPhone = $contactInfo->phone ?? '01638-209228';
    $clinicPhoneDigits = preg_replace('/[^0-9+]/', '', $clinicPhone);
    $clinicWhatsapp = $contactInfo->whatsapp ?? '8801638209228';
    $clinicAddress = $contactInfo->address ?? 'House 14, Patgram Road, Station Bazar, Jamalpur-2000, Bangladesh';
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
    @media (prefers-reduced-motion: reduce) {
        .hero-tooth-float, .hero-tooth-wave, .hero-tooth-hi, .hero-tooth-sparkle { animation: none !important; }
        .hero-tooth-mouth animate { display: none; }
    }
</style>

{{-- Blue clinical hero with a light animated tooth mascot --}}
<section class="relative isolate overflow-hidden bg-gradient-to-br from-[#0756A5] via-[#1674C8] to-[#3997DE] text-white">
    <div class="relative mx-auto grid max-w-7xl grid-cols-1 items-center gap-10 px-4 py-14 sm:px-6 md:py-20 lg:grid-cols-12 lg:gap-6 lg:px-8 lg:py-16">
        <div class="relative z-10 text-center lg:col-span-7 lg:text-left">
            <div class="inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/10 px-4 py-2 text-[10px] font-semibold uppercase tracking-[0.16em] text-blue-50 backdrop-blur-sm sm:text-xs">
                <span class="h-2 w-2 rounded-full bg-emerald-300"></span>
                BMDC Registered Clinical Practice · Jamalpur
            </div>

            <h1 class="mt-6 text-4xl font-extrabold leading-tight tracking-tight sm:text-5xl lg:text-5xl xl:text-6xl">
                Precision Dental Care &
                <span class="mt-1 block text-sky-100">Digital Patient Follow-Up System</span>
            </h1>

            <p class="mx-auto mt-6 max-w-2xl text-base leading-relaxed text-blue-50/90 sm:text-lg lg:mx-0">
                Consult BMDC-certified dental specialists for painless rotary root canals, ultrasonic scaling, orthodontic braces, and implants. Every patient visit, tooth chart, prescription, and follow-up date is tracked digitally for seamless care.
            </p>

            <div class="mt-8 flex flex-wrap items-center justify-center gap-3 lg:justify-start">
                <a href="{{ route('appointment.create') }}"
                   class="inline-flex items-center gap-2 rounded-md bg-white px-6 py-3.5 text-sm font-bold text-[#1674C8] shadow-lg shadow-blue-950/20 transition hover:bg-blue-50">
                    <i class="fas fa-calendar-check"></i>
                    Book an Appointment
                </a>
                <a href="tel:{{ $clinicPhoneDigits }}"
                   class="inline-flex items-center gap-2 rounded-md border border-white/70 bg-white/5 px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-white/10">
                    <i class="fas fa-phone text-xs"></i>
                    Call {{ $clinicPhone }}
                </a>
                <a href="#fee-estimator"
                   class="inline-flex items-center gap-2 px-3 py-3.5 text-sm font-semibold text-white/90 transition hover:text-white">
                    View treatment fees <i class="fas fa-arrow-down text-xs"></i>
                </a>
            </div>
        </div>

        <div class="relative mx-auto flex w-full max-w-[25rem] items-center justify-center lg:col-span-5 lg:max-w-none" role="img" aria-label="A smiling tooth mascot appears, waves hello, and fades out every few seconds">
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
                                 keyTimes="0;0.24;0.44;0.78;0.84;1" dur="7s" calcMode="linear" repeatCount="indefinite" />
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

{{-- Dental Services Grid --}}
@if($services->count() > 0)
<section class="bg-[#F5F9FD] py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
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
                        <i class="{{ $service->icon ?? 'fas fa-tooth' }} text-base"></i>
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
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <span class="mb-2 inline-block rounded-full border border-blue-100 bg-[#F5F9FD] px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-[#1674C8]">Transparent Pricing</span>
            <h2 class="text-2xl font-bold tracking-tight text-[#155D9F] md:text-3xl">Standard Treatment Cost Estimator (BDT)</h2>
            <p class="text-slate-500 text-xs sm:text-sm mt-1">Select procedures below to compute an estimated treatment plan cost prior to clinical consultation.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-3">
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
                        <span class="text-xs sm:text-sm font-mono font-bold text-slate-900 whitespace-nowrap" x-text="'৳' + item.price.toLocaleString()"></span>
                    </button>
                </template>
            </div>

            {{-- Light Software Summary Panel --}}
            <div class="overflow-hidden rounded-2xl border border-blue-100 bg-[#F5F9FD] shadow-sm lg:col-span-4">
                <div class="flex items-center justify-between border-b border-blue-100 bg-[#EAF4FD] px-4 py-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-[#155D9F]">Estimated Tariff Summary</h3>
                    <span class="rounded-full border border-blue-100 bg-white px-2.5 py-1 text-[11px] font-mono font-semibold text-[#1674C8]" x-text="selectedItems.length + ' item(s)'"></span>
                </div>

                <div class="p-5">
                    <div class="space-y-2 min-h-[100px] pb-4 border-b border-slate-200">
                        <template x-if="selectedItems.length === 0">
                            <p class="text-xs text-slate-400 py-6 text-center">Select procedures on the left to calculate tariff.</p>
                        </template>
                        <template x-for="item in selectedItems" :key="item.id">
                            <div class="flex items-center justify-between text-xs gap-2">
                                <span class="text-slate-700 truncate" x-text="item.name"></span>
                                <span class="font-mono font-semibold text-slate-900 whitespace-nowrap" x-text="'৳' + item.price.toLocaleString()"></span>
                            </div>
                        </template>
                    </div>

                    <div class="pt-4">
                        <div class="flex items-baseline justify-between mb-1">
                            <span class="text-xs font-bold uppercase text-slate-600">Approximate Total</span>
                            <span class="text-2xl font-mono font-bold text-primary-700" x-text="'৳' + totalCost.toLocaleString()"></span>
                        </div>
                        <p class="text-[11px] text-slate-500 mb-4">*Exact treatment plan is confirmed after doctor examination & digital RVG X-ray.</p>

                        <a :href="'{{ route('appointment.create') }}?service=' + encodeURIComponent(primaryService)"
                           class="flex w-full items-center justify-center gap-2 rounded-md bg-[#1674C8] px-4 py-3 text-xs font-bold text-white shadow-sm transition hover:bg-[#0D5EA8]">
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
<section class="bg-[#F5F9FD] py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between mb-8 gap-4">
            <div>
                <span class="mb-2 inline-block rounded-full border border-blue-100 bg-white px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-[#1674C8]">Meet the Team</span>
                <h2 class="text-2xl font-bold tracking-tight text-[#155D9F] md:text-3xl">BMDC-Registered Dental Surgeons</h2>
                <p class="text-slate-500 text-xs sm:text-sm mt-1 max-w-xl">Select your preferred consultant based on your specific dental condition.</p>
            </div>
            <a href="{{ route('doctors.index') }}" class="text-slate-700 hover:text-primary-700 text-xs font-semibold inline-flex items-center gap-1.5 bg-white border border-slate-300 px-3.5 py-2 rounded-md shadow-2xs transition self-start md:self-auto">
                All Consultants <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($doctors as $doctor)
                    <div class="flex flex-col overflow-hidden rounded-xl border border-blue-100 bg-white shadow-sm transition hover:-translate-y-0.5 hover:border-blue-200 hover:shadow-md">
                    <div class="relative h-52 bg-slate-100 overflow-hidden border-b border-slate-200">
                        @if($doctor->photo)
                            <img src="{{ $doctor->photo_url }}" alt="{{ $doctor->name }}" class="w-full h-full object-cover object-top">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-slate-50">
                                <i class="fas fa-user-doctor text-slate-300 text-4xl"></i>
                            </div>
                        @endif
                        <span class="absolute top-2.5 left-2.5 bg-white/95 border border-slate-200 text-slate-800 text-[10px] font-mono font-semibold px-2 py-0.5 rounded shadow-2xs">
                            BMDC {{ $doctor->registration_number }}
                        </span>
                    </div>
                    <div class="p-4 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="font-bold text-slate-900 text-sm">{{ $doctor->name }}</h3>
                            <p class="text-xs font-semibold text-primary-600 mt-0.5">{{ $doctor->specialization }}</p>
                            <p class="text-[11px] text-slate-500 mt-1.5 line-clamp-2">{{ $doctor->qualification }}</p>
                            <p class="text-[11px] text-slate-500 font-mono mt-2 pt-2 border-t border-slate-100 flex items-start gap-1.5">
                                <i class="far fa-clock text-primary-600 mt-0.5"></i>
                                <span>{{ $doctor->visiting_hours }}</span>
                            </p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center gap-2">
                            <a href="{{ route('doctors.show', $doctor) }}" class="flex-1 rounded-md border border-blue-200 bg-white py-2 text-center text-xs font-semibold text-[#1674C8] transition hover:bg-blue-50">Details</a>
                            <a href="{{ route('appointment.create', ['doctor' => $doctor->id]) }}" class="flex-1 rounded-md bg-[#1674C8] py-2 text-center text-xs font-semibold text-white transition hover:bg-[#0D5EA8]">Appoint</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- CTA + Quick Appointment Registration Panel --}}
<section class="border-t border-blue-100 bg-gradient-to-br from-[#EAF4FD] via-white to-[#F4F9FE]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
            {{-- Left: Clinic CTA Copy --}}
            <div class="lg:col-span-6">
                <span class="text-[11px] font-semibold uppercase tracking-[0.12em] text-[#1674C8]">Patient Appointment Desk</span>
                <h2 class="mt-1 mb-2 text-xl font-bold text-[#155D9F] sm:text-2xl">Need a Dental Check-Up or Follow-Up Sitting?</h2>
                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed max-w-lg mb-5">
                    Visit us at {{ $clinicAddress }} or register your appointment online in under a minute. Returning patients are automatically linked to their previous prescriptions, tooth charts and treatment records.
                </p>
                <div class="flex flex-wrap gap-2.5">
                    <a href="tel:{{ $clinicPhoneDigits }}" class="bg-white hover:bg-slate-50 text-slate-800 border border-slate-300 px-5 py-2.5 text-xs sm:text-sm font-mono font-semibold rounded-md transition inline-flex items-center gap-2 shadow-2xs">
                        <i class="fas fa-phone text-primary-600 text-xs"></i> {{ $clinicPhone }}
                    </a>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $clinicWhatsapp) }}" target="_blank" class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 text-xs sm:text-sm font-semibold rounded-md transition inline-flex items-center gap-2 shadow-xs">
                        <i class="fab fa-whatsapp"></i> WhatsApp Desk
                    </a>
                </div>
            </div>

            {{-- Right: Software-Style Quick Appointment Registration Panel --}}
            <div class="lg:col-span-6 relative">
                <div class="absolute -inset-3 bg-gradient-to-br from-sky-200/50 via-white/0 to-emerald-100/60 rounded-2xl -z-0"></div>
                <div class="relative overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-xl shadow-blue-900/10">
                    {{-- Window Header Bar --}}
                    <div class="flex items-center justify-between border-b border-blue-100 bg-[#EAF4FD] px-5 py-3">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-calendar-plus text-primary-600 text-xs"></i>
                            <span class="text-xs font-bold text-slate-800 uppercase tracking-wider">Quick Appointment Registration</span>
                        </div>
                        <span class="text-[10px] font-mono bg-white border border-slate-200 text-slate-600 px-2 py-0.5 rounded">Online Queue</span>
                    </div>

                    <div class="p-5 sm:p-6">
                        <form action="{{ route('appointment.create') }}" method="GET" class="space-y-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">1. Select Specialist Doctor</label>
                                <select name="doctor" class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-xs sm:text-sm text-slate-800 focus:border-primary-600 focus:ring-2 focus:ring-primary-500/15 outline-none transition">
                                    <option value="">Any Available BMDC Specialist</option>
                                    @foreach($doctors as $doc)
                                        <option value="{{ $doc->id }}">{{ $doc->name }} — {{ $doc->specialization }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">2. Teeth Problem / Treatment Needed</label>
                                <select name="service" class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-xs sm:text-sm text-slate-800 focus:border-primary-600 focus:ring-2 focus:ring-primary-500/15 outline-none transition">
                                    <option value="">Select Dental Problem / Service</option>
                                    @foreach($services as $svc)
                                        <option value="{{ $svc->title }}">{{ $svc->title }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">3. Preferred Visit Date</label>
                                <input type="date" name="date" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}"
                                       class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-xs sm:text-sm font-mono text-slate-800 focus:border-primary-600 focus:ring-2 focus:ring-primary-500/15 outline-none transition">
                            </div>

                            <button type="submit"
                                    class="flex w-full items-center justify-center gap-2 rounded-md bg-[#1674C8] px-4 py-3 text-xs font-bold text-white shadow-sm transition hover:bg-[#0D5EA8] sm:text-sm">
                                Proceed to Patient & Tooth Details
                                <i class="fas fa-arrow-right text-xs"></i>
                            </button>
                        </form>

                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
                            <span class="flex items-center gap-1"><i class="fas fa-rotate text-primary-600"></i> Auto-links past Rx history</span>
                            <span class="flex items-center gap-1"><i class="fas fa-bell text-emerald-600"></i> Follow-up call reminder</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
