<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>@yield('title', 'DentaDesk Dental Care — Modern Dental Clinic in Bangladesh')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#1674c8',
                            700: '#0d5ea8',
                            800: '#084c87',
                            900: '#073b68',
                            950: '#052646',
                        }
                    },
                    fontFamily: {
                        sans: ['DM Sans', 'system-ui', 'sans-serif'],
                        display: ['Manrope', 'DM Sans', 'system-ui', 'sans-serif'],
                        mono: ['Inter', 'monospace'],
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        body {
            font-family: 'DM Sans', system-ui, sans-serif;
            background-color: #f2f7fd;
            color: #1e293b;
            font-size: 15px;
        }
        .clinical-grid-bg {
            background-color: #f2f7fd;
            background-image: radial-gradient(#bfdbfe 0.75px, transparent 0.75px);
            background-size: 20px 20px;
        }
        .software-panel {
            background: #ffffff;
            border: 1px solid #dbe3ec;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }
        h1, h2, h3, h4, h5, h6 { font-family: 'Manrope', 'DM Sans', system-ui, sans-serif; letter-spacing: -0.02em; }
        a, button, input, select, textarea { font-family: 'DM Sans', system-ui, sans-serif; }
        .font-mono, .tooth-shape .tooth-label, .tooth-selected-all strong { font-variant-numeric: tabular-nums; }
        .hero-orb { position: absolute; border-radius: 9999px; filter: blur(1px); pointer-events: none; }
        main { background-color: #f2f7fd; }
        main > section[class*="bg-"] { background-color: #f2f7fd; }
        main > section[class*="bg-white"] { background-color: #fbfdff; }
.tooth-diagram { background: linear-gradient(150deg, #f7fcff 0%, #eef7fd 100%); border: 1px solid #cfe3ef; border-radius: 12px; padding: 1rem; }
.tooth-diagram-head { display: flex; align-items: flex-start; justify-content: space-between; gap: .75rem; }
.tooth-diagram-kicker { color: #1674c8; font: 600 .65rem 'Inter', monospace; text-transform: uppercase; letter-spacing: .09em; }
.tooth-diagram-title { color: #0f172a; font: 700 1rem 'Manrope', sans-serif; margin-top: .15rem; }
.tooth-diagram-chip { color: #1674c8; background: #fff; border: 1px solid #bfdbfe; border-radius: 999px; padding: .28rem .65rem; font: 600 .68rem 'Inter', monospace; white-space: nowrap; }
.tooth-diagram-help { color: #64748b; font-size: .72rem; margin: .5rem 0 .25rem; }
.tooth-arch-wrap { max-width: 640px; margin: 0 auto; }
.tooth-arch-svg { width: 100%; height: auto; display: block; }
.tooth-arch-caption { fill: #94a3b8; font: 600 9px 'Inter', monospace; letter-spacing: .16em; }
.tooth-side-label { fill: #64748b; font: 600 10px 'Inter', monospace; letter-spacing: .18em; }
.tooth-jaw-label-svg { fill: #94a3b8; font: italic 600 17px 'Manrope', 'DM Sans', sans-serif; }
.tooth-anchor { cursor: pointer; }
.tooth-shape { transform-box: fill-box; transform-origin: center; transition: filter .18s ease, transform .18s ease; }
.tooth-shape .tooth-path { fill: #ffffff; stroke: #475569; stroke-width: 1.5; stroke-linejoin: round; transition: fill .18s ease, stroke .18s ease; }
.tooth-shape:hover .tooth-path { fill: #dbeafe; stroke: #1674c8; }
.tooth-shape:hover { transform: scale(1.08); filter: drop-shadow(0 5px 7px rgba(22,116,200,.28)); z-index: 3; }
.tooth-shape .tooth-label { fill: #1e293b; font: 700 13px 'Inter', monospace; pointer-events: none; user-select: none; }
.tooth-shape-selected .tooth-path, .tooth-shape-selected:hover .tooth-path { fill: #bfdbfe; stroke: #1674c8; stroke-width: 2.6; }
.tooth-shape-selected .tooth-label { fill: #0d5ea8; }
.tooth-shape-selected { filter: drop-shadow(0 0 6px rgba(22,116,200,.5)); }
.tooth-tone-cavity .tooth-path { fill: #fef3c7; stroke: #d97706; }
.tooth-tone-filled .tooth-path { fill: #dbeafe; stroke: #1674c8; }
.tooth-tone-crown .tooth-path { fill: #ede9fe; stroke: #7c3aed; }
.tooth-tone-missing .tooth-path { fill: #ffe4e6; stroke: #e11d48; stroke-dasharray: 4 3; }
.tooth-static { cursor: default; }
.tooth-static:hover { transform: none; filter: none; }
.tooth-static:hover .tooth-path { fill: #ffffff; stroke: #475569; }
.tooth-static.tooth-tone-cavity:hover .tooth-path { fill: #fef3c7; stroke: #d97706; }
.tooth-static.tooth-tone-filled:hover .tooth-path { fill: #dbeafe; stroke: #1674c8; }
.tooth-static.tooth-tone-crown:hover .tooth-path { fill: #ede9fe; stroke: #7c3aed; }
.tooth-static.tooth-tone-missing:hover .tooth-path { fill: #ffe4e6; stroke: #e11d48; }
.tooth-diagram-legend { display: flex; flex-wrap: wrap; gap: .7rem; margin-top: .8rem; padding-top: .7rem; border-top: 1px dashed #d5e6f0; color: #64748b; font-size: .65rem; }
.legend-dot { display: inline-block; width: .65rem; height: .65rem; border-radius: 999px; vertical-align: -1px; margin-right: .2rem; border: 1px solid rgba(15,23,42,.14); }
.legend-healthy { background: #fff; }
.legend-cavity { background: #fef3c7; border-color: #f59e0b; }
.legend-filled { background: #e0f2fe; border-color: #38bdf8; }
.legend-crown { background: #ede9fe; border-color: #a78bfa; }
.legend-missing { background: #ffe4e6; border-color: #fb7185; }
.tooth-arch-divider { stroke: #dbe7f0; stroke-width: 1; stroke-dasharray: 5 5; }
.tooth-selected-detail { display: flex; align-items: center; gap: .7rem; margin-top: .6rem; padding: .65rem .75rem; background: #fff; border: 1px solid #bfdbfe; border-left: 3px solid #1674c8; border-radius: 8px; }
.tooth-selected-badge { flex-shrink: 0; width: 2.2rem; height: 2.2rem; display: flex; align-items: center; justify-content: center; background: #1674c8; color: #fff; border-radius: 7px; font: 800 1.1rem 'Manrope', sans-serif; font-style: italic; }
.tooth-selected-copy h4 { margin: 0; color: #0f172a; font: 700 .85rem 'Manrope', sans-serif; }
.tooth-selected-copy p { margin: .15rem 0 0; color: #64748b; font-size: .68rem; }
.tooth-dot-sep { color: #cbd5e1; margin: 0 .3rem; }
.tooth-selected-all { margin: .25rem 0 0; color: #475569; font-size: .65rem; }
.tooth-selected-all strong { color: #1674c8; font-family: 'Inter', monospace; }
.tooth-clear-link { color: #1674c8; text-decoration: underline; font-weight: 600; }
.tooth-clear-link:hover { color: #0d5ea8; }
@media (max-width: 640px) { .tooth-diagram { padding: .7rem; } .tooth-diagram-head { flex-direction: column; gap: .35rem; } .tooth-shape .tooth-label { font-size: 15px; } }
/* Hero teeth video: fade in on page load (jaws open & doctor emerges inside the video) */
.hero-teeth-stage { user-select: none; }
.hero-jaws-video { opacity: 0; animation: heroJawsVideoIn 1.1s cubic-bezier(.22,1,.36,1) .15s forwards; }
@keyframes heroJawsVideoIn { from { opacity: 0; transform: translateY(24px) scale(.97); } to { opacity: 1; transform: none; } }
@media (prefers-reduced-motion: reduce) {
    .hero-jaws-video { animation: none; opacity: 1; transform: none; }
}
    </style>
</head>
<body id="top" class="bg-[#F8FAFC] font-sans antialiased text-slate-800 selection:bg-primary-100 selection:text-primary-900">
    @include('components.tooth-loader')

    @php
        $clinicPhone = $contactInfo->phone ?? '01638-209228';
        $clinicPhoneDigits = preg_replace('/[^0-9+]/', '', $clinicPhone);
        $clinicWhatsapp = $contactInfo->whatsapp ?? '8801638209228';
        $clinicEmail = $contactInfo->email ?? 'care@dentadesk.com.bd';
        $clinicAddress = $contactInfo->address ?? 'EndowTech, Shyamoli Cinema Hall Building, Level-08, Shyamoli Square, Dhaka';
    @endphp

    {{-- Light Minimalist Clinical Top Status Bar --}}
    <div class="bg-[#EAF4FD] text-slate-600 text-xs border-b border-blue-100" x-data="{
        isOpen: false,
        statusText: 'Checking hours...',
        init() {
            const now = new Date();
            const utc = now.getTime() + (now.getTimezoneOffset() * 60000);
            const dhaka = new Date(utc + (6 * 3600000));
            const day = dhaka.getDay();
            const mins = dhaka.getHours() * 60 + dhaka.getMinutes();
            const morning = mins >= 600 && mins < 840;
            const evening = mins >= 990 && mins < 1230;
            this.isOpen = day !== 5 && (morning || evening);
            if (day === 5) {
                this.statusText = 'Chamber Closed Today (Friday) · Opens Saturday 10:00 AM';
            } else if (this.isOpen) {
                this.statusText = 'Chamber Open · Sat–Thu 10:00 AM–2:00 PM & 4:30–8:30 PM';
            } else {
                this.statusText = 'Outside Chamber Hours · Sat–Thu 10:00 AM–2:00 PM & 4:30–8:30 PM';
            }
        }
    }">
        <div class="w-full px-6 sm:px-10 lg:px-16 xl:px-24">
            <div class="flex flex-wrap justify-between items-center py-1.5 gap-2">
                <div class="flex items-center gap-3 flex-wrap">
                    <span class="inline-flex items-center gap-1.5 font-medium text-slate-700 bg-white border border-slate-200/90 px-2.5 py-0.5 rounded">
                        <span x-text="statusText" class="text-[11px]"></span>
                    </span>
                    <span class="hidden lg:inline-flex items-center gap-1.5 text-slate-500 text-[11px]">
                        <i class="fas fa-location-dot text-primary-600"></i>
                        {{ Str::limit($clinicAddress, 55) }}
                    </span>
                </div>
                <div class="flex items-center gap-3 text-[11px]">
                    <a href="tel:{{ $clinicPhoneDigits }}" class="inline-flex items-center gap-1.5 text-slate-700 hover:text-primary-600 transition font-mono font-medium">
                        <i class="fas fa-phone text-[10px] text-primary-600"></i>
                        {{ $clinicPhone }}
                    </a>
                    @if($clinicWhatsapp)
                        <span class="text-slate-300">|</span>
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $clinicWhatsapp) }}" target="_blank" class="hidden sm:inline-flex items-center gap-1 text-emerald-700 hover:text-emerald-800 transition font-medium">
                            <i class="fab fa-whatsapp text-xs"></i>
                            WhatsApp Desk
                        </a>
                    @endif
                    <span class="hidden sm:inline text-slate-300">|</span>
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 bg-primary-50 text-primary-700 border border-primary-200 px-2 py-0.5 rounded hover:bg-primary-100 transition font-semibold">
                            <i class="fas fa-desktop text-[10px]"></i>
                            Clinic Portal
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-1 text-slate-600 hover:text-primary-700 transition font-medium">
                            <i class="fas fa-lock text-[10px] text-slate-400"></i>
                            Staff Login
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    {{-- Clean Minimalistic Navigation Bar --}}
    <nav x-data="{ mobileOpen: false }" class="sticky top-0 z-50 border-b border-blue-800/30 bg-[#1674C8] backdrop-blur-md">
        <div class="w-full px-6 sm:px-10 lg:px-16 xl:px-24">
            <div class="flex justify-between items-center h-16">
                {{-- Brand Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                    <div class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-lg bg-white text-[#1674C8] shadow-xs">
                        <i class="fas fa-tooth text-sm"></i>
                    </div>
                    <div class="inline-flex flex-col leading-none">
                        <span class="text-base font-bold tracking-tight text-white">DENTADESK</span>
                        <span class="mt-0.5 text-[10px] font-mono font-medium uppercase tracking-wider text-blue-100">Clinical Dental System</span>
                    </div>
                </a>

                {{-- Desktop Links --}}
                <div class="hidden md:flex items-center gap-1">
                    @php
                        $navItems = [
                            ['url' => route('home') . '#top', 'match' => 'home', 'label' => 'Overview'],
                            ['url' => route('home') . '#services', 'match' => 'services.*', 'label' => 'Treatments & Fees'],
                            ['url' => route('home') . '#doctors', 'match' => 'doctors.*', 'label' => 'BMDC Specialists'],
                            ['url' => route('home') . '#about', 'match' => 'about', 'label' => 'Clinic Profile'],
                            ['url' => route('home') . '#contact', 'match' => 'contact.*', 'label' => 'Location & Contact'],
                        ];
                    @endphp
                    @foreach($navItems as $item)
                        <a href="{{ $item['url'] }}"
                           class="rounded-md px-3 py-1.5 text-xs font-semibold transition {{ request()->routeIs($item['match']) ? 'bg-white/15 text-white' : 'text-blue-50 hover:bg-white/10 hover:text-white' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach

                    <div class="mx-2 h-5 w-px bg-white/30"></div>

                    <a href="{{ route('home') }}#appointment"
                       class="inline-flex items-center gap-1.5 rounded-md bg-[#DC2626] px-4 py-2 text-xs font-bold text-white shadow-xs transition hover:bg-[#B91C1C]">
                        <i class="fas fa-calendar-plus text-[11px]"></i>
                        Book Appointment
                    </a>
                </div>

                {{-- Mobile Hamburger --}}
                <button @click="mobileOpen = !mobileOpen" type="button"
                        class="md:hidden flex h-9 w-9 items-center justify-center rounded-md border border-white/40 text-white transition hover:bg-white/10"
                        aria-label="Toggle menu">
                    <i class="fas text-sm" :class="mobileOpen ? 'fa-xmark' : 'fa-bars'"></i>
                </button>
            </div>
        </div>

        {{-- Mobile Drawer --}}
        <div x-show="mobileOpen" x-cloak class="border-t border-blue-700 bg-[#1269B7] md:hidden">
            <div class="px-4 py-3 space-y-1">
                @foreach($navItems as $item)
                    <a href="{{ $item['url'] }}"
                       class="block rounded-md px-3 py-2 text-xs font-semibold text-blue-50 transition {{ request()->routeIs($item['match']) ? 'bg-white/15 text-white' : 'hover:bg-white/10' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
                <div class="mt-2 grid grid-cols-2 gap-2 border-t border-white/20 pt-2">
                    <a href="tel:{{ $clinicPhoneDigits }}" class="flex items-center justify-center gap-1.5 rounded-md border border-white/40 py-2 text-xs font-semibold text-white">
                        <i class="fas fa-phone text-primary-600 text-[10px]"></i> Call Desk
                    </a>
                    <a href="{{ route('home') }}#appointment" class="flex items-center justify-center gap-1.5 rounded-md bg-[#DC2626] py-2 text-xs font-semibold text-white">
                        <i class="fas fa-calendar-check text-[10px]"></i> Book Online
                    </a>
                </div>
            </div>
        </div>
    </nav>

    {{-- Flash Notifications --}}
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)" class="w-full px-6 sm:px-10 lg:px-16 xl:px-24 mt-4">
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-md flex items-center justify-between gap-3 text-xs font-medium shadow-2xs">
                <div class="flex items-center gap-2.5">
                    <i class="fas fa-circle-check text-emerald-600 text-sm"></i>
                    <span>{{ session('success') }}</span>
                </div>
                <button @click="show = false" class="text-emerald-600 hover:text-emerald-800"><i class="fas fa-xmark"></i></button>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div x-data="{ show: true }" x-show="show" class="w-full px-6 sm:px-10 lg:px-16 xl:px-24 mt-4">
            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-md flex items-center justify-between gap-3 text-xs font-medium shadow-2xs">
                <div class="flex items-center gap-2.5">
                    <i class="fas fa-circle-exclamation text-red-600 text-sm"></i>
                    <span>{{ session('error') }}</span>
                </div>
                <button @click="show = false" class="text-red-600 hover:text-red-800"><i class="fas fa-xmark"></i></button>
            </div>
        </div>
    @endif

    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Light Minimalistic Clinical Footer --}}
    <footer class="bg-[#EAF4FD] text-slate-600 border-t border-blue-100">
        <div class="w-full px-6 sm:px-10 lg:px-16 xl:px-24 py-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                {{-- Brand Column --}}
                <div>
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 mb-3">
                        <div class="w-8 h-8 bg-primary-600 rounded-md flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-tooth text-white text-xs"></i>
                        </div>
                        <div class="flex flex-col leading-none">
                            <span class="text-base font-bold text-slate-900 tracking-tight">DENTADESK</span>
                            <span class="text-[9px] font-mono text-primary-700 uppercase tracking-widest mt-0.5">Dental Practice & EHR</span>
                        </div>
                    </a>
                    <p class="text-xs text-slate-600 leading-relaxed mb-4 max-w-sm">
                        Modern, specialist-led dental care in Dhaka with digital patient records and follow-up support.
                    </p>
                    <div class="flex items-center gap-2">
                        @if($clinicWhatsapp)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $clinicWhatsapp) }}" target="_blank"
                               class="w-8 h-8 rounded-md bg-white border border-slate-200 hover:border-[#25D366] text-[#25D366] hover:text-[#128C7E] flex items-center justify-center transition text-xs" title="WhatsApp">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        @endif
                        @if($contactInfo->facebook ?? null)
                            <a href="{{ $contactInfo->facebook }}" target="_blank"
                               class="w-8 h-8 rounded-md bg-white border border-slate-200 hover:border-[#1877F2] text-[#1877F2] hover:text-[#145DBF] flex items-center justify-center transition text-xs" title="Facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                        @endif
                        <a href="tel:{{ $clinicPhoneDigits }}"
                           class="w-8 h-8 rounded-md bg-white border border-slate-200 hover:border-[#1674C8] text-[#1674C8] hover:text-[#0D5EA8] flex items-center justify-center transition text-xs" title="Call Clinic">
                            <i class="fas fa-phone"></i>
                        </a>
                        <a href="mailto:{{ $clinicEmail }}"
                           class="w-8 h-8 rounded-md bg-white border border-slate-200 hover:border-[#EA4335] text-[#EA4335] hover:text-[#C5221F] flex items-center justify-center transition text-xs" title="Email">
                            <i class="fas fa-envelope"></i>
                        </a>
                    </div>
                </div>

                {{-- Navigation --}}
                <div>
                    <h4 class="text-slate-900 font-bold text-xs uppercase tracking-wider mb-3">Explore</h4>
                    <ul class="space-y-2 text-xs">
                        <li><a href="{{ route('services.index') }}" class="text-slate-600 hover:text-primary-700 transition">Treatments & Fees</a></li>
                        <li><a href="{{ route('doctors.index') }}" class="text-slate-600 hover:text-primary-700 transition">Our Specialists</a></li>
                        <li><a href="{{ route('appointment.create') }}" class="text-slate-600 hover:text-primary-700 transition">Book Appointment</a></li>
                        <li><a href="{{ route('about') }}" class="text-slate-600 hover:text-primary-700 transition">About Clinic</a></li>
                        <li><a href="{{ route('contact.index') }}" class="text-slate-600 hover:text-primary-700 transition">Contact & Location</a></li>
                    </ul>
                </div>

                {{-- Chamber Details --}}
                <div>
                    <h4 class="text-slate-900 font-bold text-xs uppercase tracking-wider mb-3">Chamber Information</h4>
                    <ul class="space-y-2.5 text-xs">
                        <li class="flex items-start gap-2 text-slate-600">
                            <i class="fas fa-location-dot mt-0.5 text-primary-600"></i>
                            <span>{{ $clinicAddress }}</span>
                        </li>
                        <li class="flex items-center gap-2 text-slate-600">
                            <i class="fas fa-phone text-primary-600"></i>
                            <a href="tel:{{ $clinicPhoneDigits }}" class="hover:text-primary-700 font-mono font-semibold">{{ $clinicPhone }}</a>
                        </li>
                        <li class="flex items-center gap-2 text-slate-600">
                            <i class="fas fa-envelope text-primary-600"></i>
                            <a href="mailto:{{ $clinicEmail }}" class="hover:text-primary-700">{{ $clinicEmail }}</a>
                        </li>
                        <li class="flex items-start gap-2 text-slate-600">
                            <i class="fas fa-clock mt-0.5 text-primary-600"></i>
                            <span>Sat–Thu: 10:00 AM – 2:00 PM & 4:30 – 8:30 PM<br><span class="text-amber-700 font-medium">Friday: Closed (Emergency on call)</span></span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-8 pt-6 border-t border-slate-200/90 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-3">
                <p>&copy; {{ date('Y') }} DentaDesk Dental Care, Dhaka. All rights reserved.</p>
                <div class="flex items-center gap-3 font-mono text-[11px]">
                    <span class="bg-white border border-slate-200 px-2 py-0.5 rounded text-slate-600">BMDC Reg: D-10448</span>
                    <span class="bg-white border border-slate-200 px-2 py-0.5 rounded text-slate-600">Cash · bKash · Nagad</span>
                </div>
            </div>
        </div>
    </footer>

    <a href="#top" x-data="{ visible: false }" @scroll.window="visible = window.scrollY > 360" x-show="visible" x-cloak
       x-transition.opacity.duration.200ms
       class="fixed bottom-5 right-5 z-40 flex h-11 w-11 items-center justify-center rounded-full bg-[#1674C8] text-white shadow-lg shadow-blue-900/20 transition hover:bg-[#0D5EA8] focus:outline-none focus:ring-2 focus:ring-blue-300 focus:ring-offset-2 sm:right-8 lg:right-12 xl:right-16"
       aria-label="Back to top" title="Back to top">
        <i class="fas fa-arrow-up text-sm"></i>
    </a>

    @stack('scripts')
</body>
</html>


