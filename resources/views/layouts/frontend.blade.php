<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'DentaDesk Dental Care — Patgram Road, Jamalpur')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=Newsreader:ital,opsz,wght@0,6..72,500;0,6..72,600;1,6..72,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        clinic: {
                            50: '#f2f8f7',
                            100: '#deeeec',
                            200: '#bedcd8',
                            300: '#91c2bc',
                            400: '#5fa19a',
                            500: '#3c837c',
                            600: '#296963',
                            700: '#1f534e',
                            800: '#1a423f',
                            900: '#173735',
                        },
                        warm: {
                            50: '#faf9f7',
                            100: '#f4f1ec',
                            200: '#e7e2da',
                            300: '#d6cfc4',
                        }
                    },
                    fontFamily: {
                        sans: ['DM Sans', 'system-ui', 'sans-serif'],
                        serif: ['Newsreader', 'Georgia', 'serif'],
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'DM Sans', system-ui, sans-serif; color: #1c1917; background-color: #ffffff; }
    </style>
</head>
<body class="bg-white font-sans antialiased text-stone-800 selection:bg-clinic-100 selection:text-clinic-900">

    @php
        $clinicPhone = $contactInfo->phone ?? '01638-209228';
        $clinicPhoneDigits = preg_replace('/[^0-9+]/', '', $clinicPhone);
        $clinicWhatsapp = $contactInfo->whatsapp ?? '8801638209228';
        $clinicEmail = $contactInfo->email ?? 'care@dentadesk.com.bd';
        $clinicAddress = $contactInfo->address ?? 'House 14, Patgram Road, Station Bazar, Jamalpur-2000';
    @endphp

    {{-- Quiet Top Info Strip --}}
    <div class="bg-warm-100 border-b border-warm-200 text-stone-600 text-xs">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap justify-between items-center py-2 gap-2">
                <div class="flex items-center gap-4 flex-wrap">
                    <span class="inline-flex items-center gap-1.5">
                        <i class="far fa-clock text-clinic-700 text-[11px]"></i>
                        Sat–Thu: 10:00 AM – 2:00 PM &amp; 4:30 PM – 8:30 PM <span class="text-stone-400">(Fri Closed)</span>
                    </span>
                    <span class="hidden lg:inline text-stone-300">|</span>
                    <span class="hidden lg:inline text-stone-500">{{ $clinicAddress }}</span>
                </div>
                <div class="flex items-center gap-4">
                    <a href="tel:{{ $clinicPhoneDigits }}" class="font-medium text-stone-800 hover:text-clinic-700 transition">
                        Serial: {{ $clinicPhone }}
                    </a>
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline text-clinic-700 font-medium hover:underline">Admin Panel</a>
                    @else
                        <a href="{{ route('login') }}" class="hidden sm:inline text-stone-500 hover:text-stone-800 transition">Staff Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    {{-- Main Navigation --}}
    <header x-data="{ mobileOpen: false }" class="bg-white/95 backdrop-blur-sm border-b border-stone-200 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-[72px]">
                {{-- Brand --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-clinic-700 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-tooth text-white text-sm"></i>
                    </div>
                    <div class="leading-tight">
                        <span class="block text-[17px] font-bold text-stone-900 tracking-tight">DentaDesk</span>
                        <span class="block text-[11px] text-stone-500">Dental Care · Jamalpur</span>
                    </div>
                </a>

                {{-- Desktop Links --}}
                <nav class="hidden md:flex items-center gap-6">
                    @php
                        $navItems = [
                            ['route' => 'home', 'match' => 'home', 'label' => 'Home'],
                            ['route' => 'services.index', 'match' => 'services.*', 'label' => 'Treatments'],
                            ['route' => 'doctors.index', 'match' => 'doctors.*', 'label' => 'Doctors'],
                            ['route' => 'about', 'match' => 'about', 'label' => 'Our Chamber'],
                            ['route' => 'contact.index', 'match' => 'contact.*', 'label' => 'Contact'],
                        ];
                    @endphp
                    @foreach($navItems as $item)
                        <a href="{{ route($item['route']) }}"
                           class="text-sm font-medium transition {{ request()->routeIs($item['match']) ? 'text-clinic-700 underline underline-offset-8 decoration-2' : 'text-stone-600 hover:text-stone-900' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                <div class="hidden md:flex items-center gap-3">
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $clinicWhatsapp) }}" target="_blank"
                       class="text-stone-600 hover:text-emerald-700 text-sm font-medium px-2.5 py-2 transition" title="WhatsApp">
                        <i class="fab fa-whatsapp text-base"></i>
                    </a>
                    <a href="{{ route('appointment.create') }}"
                       class="bg-clinic-700 hover:bg-clinic-800 text-white px-4 py-2.5 text-sm font-medium rounded-lg transition">
                        Book a Serial
                    </a>
                </div>

                {{-- Mobile Hamburger --}}
                <button @click="mobileOpen = !mobileOpen" type="button"
                        class="md:hidden w-10 h-10 rounded-lg border border-stone-200 flex items-center justify-center text-stone-700"
                        aria-label="Toggle menu">
                    <i class="fas text-sm" :class="mobileOpen ? 'fa-xmark' : 'fa-bars'"></i>
                </button>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="mobileOpen" x-cloak class="md:hidden border-t border-stone-200 bg-white">
            <div class="px-4 py-3 space-y-1">
                @foreach($navItems as $item)
                    <a href="{{ route($item['route']) }}"
                       class="block py-2.5 px-3 text-sm font-medium rounded-lg {{ request()->routeIs($item['match']) ? 'bg-warm-100 text-clinic-800' : 'text-stone-700' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
                <div class="pt-3 mt-2 border-t border-stone-100 grid grid-cols-2 gap-2">
                    <a href="tel:{{ $clinicPhoneDigits }}" class="text-center border border-stone-300 text-stone-700 py-2.5 rounded-lg text-sm font-medium">Call Now</a>
                    <a href="{{ route('appointment.create') }}" class="text-center bg-clinic-700 text-white py-2.5 rounded-lg text-sm font-medium">Book Serial</a>
                </div>
            </div>
        </div>
    </header>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mt-5">
            <div class="bg-clinic-50 border border-clinic-200 text-clinic-900 px-4 py-3 rounded-lg flex items-center justify-between gap-3 text-sm">
                <span><i class="fas fa-check text-clinic-700 mr-2"></i>{{ session('success') }}</span>
                <button @click="show = false" class="text-stone-500 hover:text-stone-800"><i class="fas fa-xmark"></i></button>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div x-data="{ show: true }" x-show="show" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mt-5">
            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg flex items-center justify-between gap-3 text-sm">
                <span><i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}</span>
                <button @click="show = false" class="text-red-500 hover:text-red-800"><i class="fas fa-xmark"></i></button>
            </div>
        </div>
    @endif

    {{-- Page Body --}}
    <main class="pb-16 md:pb-0">
        @yield('content')
    </main>

    {{-- Calm Editorial Footer --}}
    <footer class="bg-warm-50 border-t border-stone-200 text-stone-600">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10">
                <div class="md:col-span-4">
                    <div class="flex items-center gap-2.5 mb-4">
                        <div class="w-8 h-8 bg-clinic-700 rounded-lg flex items-center justify-center">
                            <i class="fas fa-tooth text-white text-xs"></i>
                        </div>
                        <span class="text-base font-bold text-stone-900">DentaDesk Dental Care</span>
                    </div>
                    <p class="text-sm text-stone-600 leading-relaxed mb-4">
                        A family-friendly dental chamber on Patgram Road, Jamalpur. Clean instruments, honest advice, and gentle treatment by BMDC-registered doctors.
                    </p>
                    <p class="text-xs text-stone-500">
                        Payments accepted: Cash (৳), bKash, Nagad &amp; Bank Cards.
                    </p>
                </div>

                <div class="md:col-span-2">
                    <h4 class="text-stone-900 font-semibold text-sm mb-3">Clinic</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('about') }}" class="hover:text-clinic-700 transition">Our Chamber</a></li>
                        <li><a href="{{ route('doctors.index') }}" class="hover:text-clinic-700 transition">Doctors</a></li>
                        <li><a href="{{ route('services.index') }}" class="hover:text-clinic-700 transition">Treatments</a></li>
                        <li><a href="{{ route('appointment.create') }}" class="hover:text-clinic-700 transition">Book a Serial</a></li>
                        <li><a href="{{ route('contact.index') }}" class="hover:text-clinic-700 transition">Contact &amp; Map</a></li>
                    </ul>
                </div>

                <div class="md:col-span-3">
                    <h4 class="text-stone-900 font-semibold text-sm mb-3">Chamber Hours</h4>
                    <ul class="space-y-1.5 text-sm text-stone-600">
                        <li>Saturday – Thursday</li>
                        <li class="text-stone-800 font-medium">Morning: 10:00 AM – 2:00 PM</li>
                        <li class="text-stone-800 font-medium">Evening: 4:30 PM – 8:30 PM</li>
                        <li class="text-stone-500 text-xs pt-1">Friday: Closed (Emergency calls answered)</li>
                    </ul>
                </div>

                <div class="md:col-span-3">
                    <h4 class="text-stone-900 font-semibold text-sm mb-3">Visit or Call</h4>
                    <ul class="space-y-2 text-sm">
                        <li>{{ $clinicAddress }}</li>
                        <li>
                            <a href="tel:{{ $clinicPhoneDigits }}" class="font-semibold text-stone-900 hover:text-clinic-700">{{ $clinicPhone }}</a>
                        </li>
                        <li>
                            <a href="mailto:{{ $clinicEmail }}" class="hover:text-clinic-700">{{ $clinicEmail }}</a>
                        </li>
                        <li class="pt-1 flex items-center gap-3">
                            @if($clinicWhatsapp)
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $clinicWhatsapp) }}" target="_blank" class="text-stone-500 hover:text-emerald-700 text-sm">
                                    <i class="fab fa-whatsapp mr-1"></i>WhatsApp
                                </a>
                            @endif
                            @if($contactInfo->facebook ?? null)
                                <a href="{{ $contactInfo->facebook }}" target="_blank" class="text-stone-500 hover:text-blue-700 text-sm">
                                    <i class="fab fa-facebook mr-1"></i>Facebook
                                </a>
                            @endif
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-stone-200 flex flex-col sm:flex-row justify-between items-center gap-2 text-xs text-stone-500">
                <p>&copy; {{ date('Y') }} DentaDesk Dental Care, Jamalpur.</p>
                <p>BMDC Registered Dental Surgeons · Patgram Road, Station Bazar</p>
            </div>
        </div>
    </footer>

    {{-- Mobile Bottom Action Bar --}}
    <div class="fixed bottom-0 left-0 right-0 z-50 md:hidden bg-white border-t border-stone-200">
        <div class="grid grid-cols-3 divide-x divide-stone-200 text-xs font-medium">
            <a href="tel:{{ $clinicPhoneDigits }}" class="flex items-center justify-center gap-1.5 py-3 text-stone-700">
                <i class="fas fa-phone text-clinic-700"></i> Call
            </a>
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $clinicWhatsapp) }}" target="_blank" class="flex items-center justify-center gap-1.5 py-3 text-emerald-700">
                <i class="fab fa-whatsapp text-sm"></i> WhatsApp
            </a>
            <a href="{{ route('appointment.create') }}" class="flex items-center justify-center gap-1.5 py-3 bg-clinic-700 text-white">
                <i class="fas fa-calendar-check"></i> Book Serial
            </a>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
