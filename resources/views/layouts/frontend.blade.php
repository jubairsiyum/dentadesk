<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'DentaDesk Dental Care — Modern Dental Clinic in Bangladesh')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0fdfa',
                            100: '#ccfbf1',
                            200: '#99f6e4',
                            300: '#5eead4',
                            400: '#2dd4bf',
                            500: '#14b8a6',
                            600: '#0d9488',
                            700: '#0f766e',
                            800: '#115e59',
                            900: '#134e4a',
                            950: '#042f2e',
                        }
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'system-ui', 'sans-serif'],
                        display: ['Playfair Display', 'Georgia', 'serif'],
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
        .glass-nav {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
        }
    </style>
</head>
<body class="bg-slate-50/40 font-sans antialiased text-slate-800 selection:bg-primary-100 selection:text-primary-900">

    @php
        $clinicPhone = $contactInfo->phone ?? '01638-209228';
        $clinicPhoneDigits = preg_replace('/[^0-9+]/', '', $clinicPhone);
        $clinicWhatsapp = $contactInfo->whatsapp ?? '8801638209228';
        $clinicEmail = $contactInfo->email ?? 'care@dentadesk.com.bd';
        $clinicAddress = $contactInfo->address ?? 'House 14, Patgram Road, Station Bazar, Jamalpur-2000, Bangladesh';
    @endphp

    {{-- Top Utility Bar --}}
    <div class="bg-slate-900 text-slate-300 text-xs border-b border-slate-800" x-data="{
        isOpen: false,
        statusText: 'Checking hours...',
        init() {
            const now = new Date();
            const utc = now.getTime() + (now.getTimezoneOffset() * 60000);
            const dhaka = new Date(utc + (6 * 3600000));
            const day = dhaka.getDay(); // 5 = Friday
            const mins = dhaka.getHours() * 60 + dhaka.getMinutes();
            const morning = mins >= 600 && mins < 840; // 10:00 - 14:00
            const evening = mins >= 990 && mins < 1230; // 16:30 - 20:30
            this.isOpen = day !== 5 && (morning || evening);
            if (day === 5) {
                this.statusText = 'Closed Today (Friday) · Opens Sat 10:00 AM';
            } else if (this.isOpen) {
                this.statusText = 'Open Now · Sat–Thu 10 AM–2 PM & 4:30–8:30 PM';
            } else {
                this.statusText = 'Closed Now · Sat–Thu 10 AM–2 PM & 4:30–8:30 PM';
            }
        }
    }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap justify-between items-center py-2 gap-2">
                <div class="flex items-center gap-4 flex-wrap">
                    <span class="inline-flex items-center gap-1.5 font-medium">
                        <span class="w-2 h-2 rounded-full" :class="isOpen ? 'bg-emerald-400 animate-pulse' : 'bg-amber-400'"></span>
                        <span x-text="statusText" class="text-slate-200"></span>
                    </span>
                    <span class="hidden lg:inline text-slate-600">|</span>
                    <span class="hidden lg:inline-flex items-center gap-1.5 text-slate-400">
                        <i class="fas fa-location-dot text-primary-400 text-[11px]"></i>
                        {{ Str::limit($clinicAddress, 48) }}
                    </span>
                </div>
                <div class="flex items-center gap-4">
                    <a href="tel:{{ $clinicPhoneDigits }}" class="inline-flex items-center gap-1.5 text-slate-200 hover:text-primary-300 transition font-medium">
                        <i class="fas fa-phone text-[10px] text-primary-400"></i>
                        {{ $clinicPhone }}
                    </a>
                    @if($clinicWhatsapp)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $clinicWhatsapp) }}" target="_blank" class="hidden sm:inline-flex items-center gap-1.5 text-emerald-400 hover:text-emerald-300 transition font-medium">
                            <i class="fab fa-whatsapp text-xs"></i>
                            WhatsApp
                        </a>
                    @endif
                    <span class="hidden sm:inline text-slate-700">|</span>
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-flex items-center gap-1.5 text-primary-300 hover:text-white transition font-medium">
                            <i class="fas fa-gauge-high text-[10px]"></i>
                            Admin Panel
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center gap-1.5 text-slate-400 hover:text-white transition">
                            <i class="fas fa-lock text-[10px]"></i>
                            Staff Portal
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    {{-- Main Sticky Navigation --}}
    <nav x-data="{ mobileOpen: false }" class="glass-nav border-b border-slate-200/80 sticky top-0 z-50 transition-shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-[76px]">
                {{-- Brand Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="w-11 h-11 bg-gradient-to-br from-primary-500 to-primary-700 rounded-xl flex items-center justify-center flex-shrink-0 shadow-md shadow-primary-600/20 group-hover:scale-105 transition">
                        <i class="fas fa-tooth text-white text-lg"></i>
                    </div>
                    <div class="inline-flex flex-col leading-none gap-1">
                        <span class="text-[19px] font-extrabold text-slate-900 tracking-[0.03em]">DENTADESK</span>
                        <span class="text-[9.5px] font-semibold text-primary-600 uppercase tracking-[0.26em]">Dental Care · BD</span>
                    </div>
                </a>

                {{-- Desktop Links --}}
                <div class="hidden md:flex items-center gap-1">
                    @php
                        $navItems = [
                            ['route' => 'home', 'match' => 'home', 'label' => 'Home'],
                            ['route' => 'services.index', 'match' => 'services.*', 'label' => 'Services'],
                            ['route' => 'doctors.index', 'match' => 'doctors.*', 'label' => 'Specialists'],
                            ['route' => 'about', 'match' => 'about', 'label' => 'About Clinic'],
                            ['route' => 'contact.index', 'match' => 'contact.*', 'label' => 'Contact'],
                        ];
                    @endphp
                    @foreach($navItems as $item)
                        <a href="{{ route($item['route']) }}"
                           class="relative px-3.5 py-2 text-sm font-semibold rounded-lg transition {{ request()->routeIs($item['match']) ? 'text-primary-700 bg-primary-50' : 'text-slate-600 hover:text-primary-700 hover:bg-slate-100/70' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach

                    <div class="w-px h-6 bg-slate-200 mx-2.5"></div>

                    <a href="{{ route('appointment.create') }}"
                       class="bg-primary-600 text-white px-5 py-2.5 text-sm font-semibold rounded-xl hover:bg-primary-700 transition inline-flex items-center gap-2 shadow-sm shadow-primary-600/25">
                        <i class="fas fa-calendar-check text-xs"></i>
                        Book Appointment
                    </a>
                </div>

                {{-- Mobile Hamburger --}}
                <button @click="mobileOpen = !mobileOpen" type="button"
                        class="md:hidden w-10 h-10 rounded-xl border border-slate-200 flex items-center justify-center text-slate-700 hover:bg-slate-100 transition"
                        aria-label="Toggle menu">
                    <i class="fas text-base" :class="mobileOpen ? 'fa-xmark' : 'fa-bars'"></i>
                </button>
            </div>
        </div>

        {{-- Mobile Drawer --}}
        <div x-show="mobileOpen" x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="md:hidden border-t border-slate-200 bg-white shadow-xl">
            <div class="px-4 py-4 space-y-1.5">
                @foreach($navItems as $item)
                    <a href="{{ route($item['route']) }}"
                       class="block py-2.5 px-3.5 text-sm font-semibold rounded-xl transition {{ request()->routeIs($item['match']) ? 'bg-primary-50 text-primary-700' : 'text-slate-700 hover:bg-slate-50' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
                <div class="pt-3 mt-2 border-t border-slate-100 grid grid-cols-2 gap-2.5">
                    <a href="tel:{{ $clinicPhoneDigits }}" class="flex items-center justify-center gap-2 border border-slate-200 text-slate-700 py-2.5 rounded-xl text-sm font-semibold">
                        <i class="fas fa-phone text-primary-600 text-xs"></i> Call Clinic
                    </a>
                    <a href="{{ route('appointment.create') }}" class="flex items-center justify-center gap-2 bg-primary-600 text-white py-2.5 rounded-xl text-sm font-semibold">
                        <i class="fas fa-calendar-check text-xs"></i> Book Now
                    </a>
                </div>
            </div>
        </div>
    </nav>

    {{-- Flash Notifications --}}
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-3.5 rounded-xl flex items-center justify-between gap-3 text-sm shadow-sm">
                <div class="flex items-center gap-3">
                    <i class="fas fa-circle-check text-emerald-600 text-base"></i>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
                <button @click="show = false" class="text-emerald-600 hover:text-emerald-800"><i class="fas fa-xmark"></i></button>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div x-data="{ show: true }" x-show="show" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-red-50 border border-red-200 text-red-800 px-5 py-3.5 rounded-xl flex items-center justify-between gap-3 text-sm shadow-sm">
                <div class="flex items-center gap-3">
                    <i class="fas fa-circle-exclamation text-red-600 text-base"></i>
                    <span class="font-medium">{{ session('error') }}</span>
                </div>
                <button @click="show = false" class="text-red-600 hover:text-red-800"><i class="fas fa-xmark"></i></button>
            </div>
        </div>
    @endif

    {{-- Main Content --}}
    <main class="pb-16 md:pb-0">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-slate-950 text-slate-300 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10">
                {{-- Brand Column --}}
                <div class="lg:col-span-4">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 mb-5">
                        <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-primary-700 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-tooth text-white text-base"></i>
                        </div>
                        <div class="flex flex-col leading-none gap-1">
                            <span class="text-lg font-extrabold text-white tracking-[0.04em]">DENTADESK</span>
                            <span class="text-[9px] font-semibold text-primary-400 uppercase tracking-[0.26em]">Dental Care · Bangladesh</span>
                        </div>
                    </a>
                    <p class="text-sm text-slate-400 leading-relaxed mb-5 max-w-sm">
                        Trusted BMDC-registered dental care center in Jamalpur delivering painless rotary endodontics, orthodontics, dental implants, and family oral healthcare with Class-B autoclave sterilization.
                    </p>
                    <div class="flex items-center gap-2.5">
                        @if($clinicWhatsapp)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $clinicWhatsapp) }}" target="_blank"
                               class="w-9 h-9 rounded-lg bg-slate-800 hover:bg-emerald-600 text-slate-300 hover:text-white flex items-center justify-center transition" title="WhatsApp">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        @endif
                        @if($contactInfo->facebook ?? null)
                            <a href="{{ $contactInfo->facebook }}" target="_blank"
                               class="w-9 h-9 rounded-lg bg-slate-800 hover:bg-blue-600 text-slate-300 hover:text-white flex items-center justify-center transition" title="Facebook">
                                <i class="fab fa-facebook-f text-sm"></i>
                            </a>
                        @endif
                        <a href="tel:{{ $clinicPhoneDigits }}"
                           class="w-9 h-9 rounded-lg bg-slate-800 hover:bg-primary-600 text-slate-300 hover:text-white flex items-center justify-center transition" title="Call Clinic">
                            <i class="fas fa-phone text-xs"></i>
                        </a>
                        <a href="mailto:{{ $clinicEmail }}"
                           class="w-9 h-9 rounded-lg bg-slate-800 hover:bg-primary-600 text-slate-300 hover:text-white flex items-center justify-center transition" title="Email">
                            <i class="fas fa-envelope text-xs"></i>
                        </a>
                    </div>
                </div>

                {{-- Quick Links --}}
                <div class="lg:col-span-2">
                    <h4 class="text-white font-semibold text-sm mb-4">Quick Links</h4>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('home') }}" class="text-slate-400 hover:text-primary-400 transition">Home</a></li>
                        <li><a href="{{ route('about') }}" class="text-slate-400 hover:text-primary-400 transition">About Clinic</a></li>
                        <li><a href="{{ route('services.index') }}" class="text-slate-400 hover:text-primary-400 transition">Dental Services</a></li>
                        <li><a href="{{ route('doctors.index') }}" class="text-slate-400 hover:text-primary-400 transition">Our Specialists</a></li>
                        <li><a href="{{ route('appointment.create') }}" class="text-slate-400 hover:text-primary-400 transition">Book Appointment</a></li>
                        <li><a href="{{ route('contact.index') }}" class="text-slate-400 hover:text-primary-400 transition">Contact & Map</a></li>
                    </ul>
                </div>

                {{-- Treatments --}}
                <div class="lg:col-span-3">
                    <h4 class="text-white font-semibold text-sm mb-4">Popular Treatments</h4>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('services.index') }}" class="text-slate-400 hover:text-primary-400 transition">Painless Root Canal (RCT)</a></li>
                        <li><a href="{{ route('services.index') }}" class="text-slate-400 hover:text-primary-400 transition">Ultrasonic Scaling & Polishing</a></li>
                        <li><a href="{{ route('services.index') }}" class="text-slate-400 hover:text-primary-400 transition">Zirconia & PFM Crowns</a></li>
                        <li><a href="{{ route('services.index') }}" class="text-slate-400 hover:text-primary-400 transition">Braces & Clear Aligners</a></li>
                        <li><a href="{{ route('services.index') }}" class="text-slate-400 hover:text-primary-400 transition">Wisdom Tooth Surgery</a></li>
                        <li><a href="{{ route('services.index') }}" class="text-slate-400 hover:text-primary-400 transition">Dental Implants & Whitening</a></li>
                    </ul>
                </div>

                {{-- Contact & Payment --}}
                <div class="lg:col-span-3">
                    <h4 class="text-white font-semibold text-sm mb-4">Clinic Information</h4>
                    <ul class="space-y-3 text-sm mb-5">
                        <li class="flex items-start gap-2.5 text-slate-400">
                            <i class="fas fa-location-dot mt-1 text-primary-400 text-xs"></i>
                            <span>{{ $clinicAddress }}</span>
                        </li>
                        <li class="flex items-center gap-2.5 text-slate-400">
                            <i class="fas fa-phone text-primary-400 text-xs"></i>
                            <a href="tel:{{ $clinicPhoneDigits }}" class="hover:text-white transition font-medium">{{ $clinicPhone }}</a>
                        </li>
                        <li class="flex items-center gap-2.5 text-slate-400">
                            <i class="fas fa-envelope text-primary-400 text-xs"></i>
                            <a href="mailto:{{ $clinicEmail }}" class="hover:text-white transition">{{ $clinicEmail }}</a>
                        </li>
                        <li class="flex items-start gap-2.5 text-slate-400">
                            <i class="fas fa-clock mt-1 text-primary-400 text-xs"></i>
                            <span>Sat–Thu: 10 AM – 2 PM & 4:30 – 8:30 PM<br><span class="text-amber-400/90 text-xs">Friday: Closed (Emergency on call)</span></span>
                        </li>
                    </ul>
                    <div>
                        <p class="text-[11px] uppercase tracking-wider text-slate-500 font-semibold mb-2">Payments Accepted</p>
                        <div class="flex flex-wrap gap-1.5 text-[11px] font-semibold">
                            <span class="px-2.5 py-1 rounded-md bg-slate-900 border border-slate-800 text-slate-300">Cash (৳)</span>
                            <span class="px-2.5 py-1 rounded-md bg-pink-950/60 border border-pink-800/50 text-pink-300">bKash</span>
                            <span class="px-2.5 py-1 rounded-md bg-orange-950/60 border border-orange-800/50 text-orange-300">Nagad</span>
                            <span class="px-2.5 py-1 rounded-md bg-slate-900 border border-slate-800 text-slate-300">Card</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="border-t border-slate-900 bg-slate-950">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5">
                <div class="flex flex-col sm:flex-row justify-between items-center gap-3 text-xs text-slate-500">
                    <p>&copy; {{ date('Y') }} DentaDesk Dental Care, Bangladesh. All rights reserved.</p>
                    <p>BMDC Registered Specialists · Digital Dental Records & Sterile Care</p>
                </div>
            </div>
        </div>
    </footer>

    {{-- Mobile Sticky Action Bar --}}
    <div class="fixed bottom-0 left-0 right-0 z-50 md:hidden bg-white/95 backdrop-blur-md border-t border-slate-200 shadow-2xl">
        <div class="grid grid-cols-3 divide-x divide-slate-200">
            <a href="tel:{{ $clinicPhoneDigits }}" class="flex items-center justify-center gap-1.5 py-3.5 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
                <i class="fas fa-phone text-primary-600"></i>
                Call
            </a>
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $clinicWhatsapp) }}" target="_blank" class="flex items-center justify-center gap-1.5 py-3.5 text-xs font-bold text-emerald-700 hover:bg-emerald-50 transition">
                <i class="fab fa-whatsapp text-sm text-emerald-600"></i>
                WhatsApp
            </a>
            <a href="{{ route('appointment.create') }}" class="flex items-center justify-center gap-1.5 py-3.5 text-xs font-bold text-white bg-primary-600 hover:bg-primary-700 transition">
                <i class="fas fa-calendar-check"></i>
                Book
            </a>
        </div>
    </div>

    {{-- Desktop Floating Action Dock --}}
    <div class="hidden md:flex fixed bottom-6 right-6 z-50 flex-col items-end gap-2.5">
        @if($clinicWhatsapp)
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $clinicWhatsapp) }}?text={{ urlencode('Assalamu Alaikum, I would like to book a dental appointment at DentaDesk Dental Care.') }}"
               target="_blank"
               class="w-12 h-12 bg-emerald-500 text-white rounded-full shadow-lg shadow-emerald-500/30 flex items-center justify-center hover:bg-emerald-600 hover:scale-105 transition"
               title="Chat on WhatsApp">
                <i class="fab fa-whatsapp text-xl"></i>
            </a>
        @endif
        <a href="tel:{{ $clinicPhoneDigits }}"
           class="w-12 h-12 bg-white text-primary-600 border border-slate-200 rounded-full shadow-lg flex items-center justify-center hover:bg-primary-50 hover:scale-105 transition"
           title="Call {{ $clinicPhone }}">
            <i class="fas fa-phone text-base"></i>
        </a>
        <a href="{{ route('appointment.create') }}"
           class="bg-primary-600 text-white px-5 py-3 rounded-full shadow-xl shadow-primary-600/30 text-sm font-semibold hover:bg-primary-700 hover:scale-[1.02] transition inline-flex items-center gap-2">
            <i class="fas fa-calendar-check text-xs"></i>
            Book Appointment
        </a>
    </div>

    @stack('scripts')
</body>
</html>
