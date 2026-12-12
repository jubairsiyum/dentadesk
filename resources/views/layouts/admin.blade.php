<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') — DentaDesk Dental Care</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
                        }
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
        .sidebar-link { color: #94a3b8; }
        .sidebar-link:hover { background-color: rgba(255, 255, 255, 0.06); color: #f8fafc; }
        .sidebar-link.active {
            background: linear-gradient(90deg, rgba(20, 184, 166, 0.22), rgba(20, 184, 166, 0.06));
            color: #5eead4;
            font-weight: 600;
            box-shadow: inset 3px 0 0 0 #14b8a6;
        }
    </style>
</head>
<body class="bg-slate-100/90 font-sans antialiased text-slate-800">
    <div class="flex h-screen overflow-hidden">

        {{-- Mobile Sidebar Backdrop --}}
        <div id="sidebar-backdrop" class="fixed inset-0 z-40 bg-slate-950/60 backdrop-blur-xs hidden md:hidden" onclick="toggleSidebar()"></div>

        {{-- Dark Slate Sidebar --}}
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-slate-900 text-slate-300 shadow-2xl flex flex-col transition-transform duration-300 -translate-x-full md:translate-x-0 md:relative md:z-auto">
            {{-- Brand --}}
            <div class="h-16 flex items-center justify-between border-b border-slate-800 px-4">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                    <div class="w-9 h-9 bg-gradient-to-br from-primary-400 to-primary-600 rounded-xl flex items-center justify-center flex-shrink-0 shadow-md shadow-primary-900/40">
                        <i class="fas fa-tooth text-white text-sm"></i>
                    </div>
                    <div class="leading-tight">
                        <span class="text-sm font-extrabold text-white tracking-wide">DENTADESK</span>
                        <span class="block text-[10px] text-primary-400 font-semibold uppercase tracking-widest">Clinic Portal</span>
                    </div>
                </a>
                <button onclick="toggleSidebar()" class="md:hidden text-slate-400 hover:text-white p-1">
                    <i class="fas fa-times text-lg"></i>
                </button>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 py-4 overflow-y-auto">
                <ul class="space-y-1 px-3">
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="sidebar-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-sm {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="fas fa-chart-pie w-5 text-center text-xs"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <li class="pt-4 pb-1">
                        <span class="px-3.5 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Practice & Register</span>
                    </li>
                    <li>
                        <a href="{{ route('admin.appointments.daily-register') }}" class="sidebar-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-sm {{ request()->routeIs('admin.appointments.daily-register') ? 'active' : '' }}">
                            <i class="fas fa-clipboard-list w-5 text-center text-xs"></i>
                            <span>Daily Register</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.appointments.index') }}" class="sidebar-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-sm {{ request()->routeIs('admin.appointments.*') && !request()->routeIs('admin.appointments.daily-register') ? 'active' : '' }}">
                            <i class="fas fa-calendar-check w-5 text-center text-xs"></i>
                            <span>All Appointments</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.follow-ups.index') }}" class="sidebar-link flex items-center justify-between px-3.5 py-2.5 rounded-xl transition text-sm {{ request()->routeIs('admin.follow-ups.*') ? 'active' : '' }}">
                            <span class="flex items-center gap-3">
                                <i class="fas fa-bell w-5 text-center text-xs"></i>
                                <span>Follow-Up Calls</span>
                            </span>
                            @if(($adminFollowUpStats['needs_call'] ?? 0) > 0)
                                <span class="bg-amber-500 text-slate-950 text-[10px] font-extrabold px-2 py-0.5 rounded-full">
                                    {{ $adminFollowUpStats['needs_call'] }}
                                </span>
                            @endif
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.patients.index') }}" class="sidebar-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-sm {{ request()->routeIs('admin.patients.*') ? 'active' : '' }}">
                            <i class="fas fa-users w-5 text-center text-xs"></i>
                            <span>Patients & History</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.doctors.index') }}" class="sidebar-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-sm {{ request()->routeIs('admin.doctors.*') ? 'active' : '' }}">
                            <i class="fas fa-user-doctor w-5 text-center text-xs"></i>
                            <span>Doctors</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.services.index') }}" class="sidebar-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-sm {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                            <i class="fas fa-stethoscope w-5 text-center text-xs"></i>
                            <span>Services</span>
                        </a>
                    </li>

                    <li class="pt-4 pb-1">
                        <span class="px-3.5 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Clinical</span>
                    </li>
                    <li>
                        <a href="{{ route('admin.treatments.index') }}" class="sidebar-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-sm {{ request()->routeIs('admin.treatments.*') ? 'active' : '' }}">
                            <i class="fas fa-procedures w-5 text-center text-xs"></i>
                            <span>Treatments</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.prescriptions.index') }}" class="sidebar-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-sm {{ request()->routeIs('admin.prescriptions.*') ? 'active' : '' }}">
                            <i class="fas fa-prescription w-5 text-center text-xs"></i>
                            <span>Prescriptions</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.tooth-chart.index') }}" class="sidebar-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-sm {{ request()->routeIs('admin.tooth-chart.*') ? 'active' : '' }}">
                            <i class="fas fa-tooth w-5 text-center text-xs"></i>
                            <span>Dental Chart</span>
                        </a>
                    </li>

                    <li class="pt-4 pb-1">
                        <span class="px-3.5 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Billing & Desk</span>
                    </li>
                    <li>
                        <a href="{{ route('admin.invoices.index') }}" class="sidebar-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-sm {{ request()->routeIs('admin.invoices.*') ? 'active' : '' }}">
                            <i class="fas fa-file-invoice-dollar w-5 text-center text-xs"></i>
                            <span>Invoices (৳)</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.contact.index') }}" class="sidebar-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-sm {{ request()->routeIs('admin.contact.*') ? 'active' : '' }}">
                            <i class="fas fa-envelope-open-text w-5 text-center text-xs"></i>
                            <span>Contact & Inbox</span>
                        </a>
                    </li>
                </ul>
            </nav>

            {{-- Footer --}}
            <div class="border-t border-slate-800 p-3 space-y-1">
                <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-3 px-3.5 py-2 text-slate-400 hover:text-primary-300 transition text-xs font-medium rounded-xl hover:bg-white/5">
                    <i class="fas fa-external-link-alt w-5 text-center"></i>
                    <span>View Public Website</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center gap-3 px-3.5 py-2 text-slate-400 hover:text-red-400 transition text-xs font-medium rounded-xl hover:bg-red-500/10 w-full">
                        <i class="fas fa-sign-out-alt w-5 text-center"></i>
                        <span>Sign Out</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content Shell --}}
        <div class="flex-1 flex flex-col overflow-hidden min-w-0">
            {{-- Top Header --}}
            <header class="h-16 bg-white border-b border-slate-200/80 flex items-center justify-between px-4 md:px-6 flex-shrink-0">
                <div class="flex items-center gap-3">
                    <button onclick="toggleSidebar()" class="md:hidden text-slate-600 p-2 -ml-1.5 rounded-xl hover:bg-slate-100">
                        <i class="fas fa-bars text-lg"></i>
                    </button>
                    <div class="hidden sm:flex items-center gap-2 text-xs text-slate-500 bg-slate-100 px-3 py-1.5 rounded-full font-medium">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span>Jamalpur Chamber · {{ now()->format('D, d M Y') }}</span>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    {{-- Quick Actions --}}
                    <div class="hidden lg:flex items-center gap-2">
                        <a href="{{ route('admin.follow-ups.index') }}" class="text-xs font-semibold {{ ($adminFollowUpStats['needs_call'] ?? 0) > 0 ? 'bg-amber-100 text-amber-800 hover:bg-amber-200' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }} px-3 py-2 rounded-lg transition inline-flex items-center gap-1.5">
                            <i class="fas fa-phone-volume text-[10px] {{ ($adminFollowUpStats['needs_call'] ?? 0) > 0 ? 'text-amber-600 animate-pulse' : '' }}"></i>
                            <span>Follow-Up Reminders</span>
                            @if(($adminFollowUpStats['needs_call'] ?? 0) > 0)
                                <span class="bg-amber-600 text-white text-[10px] font-bold px-1.5 py-0.2 rounded-full">{{ $adminFollowUpStats['needs_call'] }}</span>
                            @endif
                        </a>
                        <a href="{{ route('admin.appointments.daily-register') }}" class="text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 px-3 py-2 rounded-lg transition inline-flex items-center gap-1.5">
                            <i class="fas fa-clipboard-list text-[10px]"></i> Daily Register
                        </a>
                        <a href="{{ route('admin.appointments.create') }}" class="text-xs font-semibold bg-primary-50 text-primary-700 hover:bg-primary-100 px-3 py-2 rounded-lg transition inline-flex items-center gap-1.5">
                            <i class="fas fa-plus text-[10px]"></i> New Booking
                        </a>
                    </div>

                    <div class="hidden lg:block w-px h-6 bg-slate-200 mx-1"></div>

                    {{-- Profile Badge --}}
                    <div class="flex items-center gap-2.5">
                        <div class="text-right hidden sm:block">
                            <p class="text-xs font-bold text-slate-800">{{ auth()->user()->name }}</p>
                            <p class="text-[11px] text-slate-500">Clinic Administrator</p>
                        </div>
                        <div class="w-9 h-9 bg-gradient-to-br from-primary-500 to-primary-700 text-white rounded-xl flex items-center justify-center flex-shrink-0 font-bold text-xs shadow-sm">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </div>
                    </div>
                </div>
            </header>

            {{-- Page Content --}}
            <main class="flex-1 overflow-y-auto p-4 md:p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }

        function swalConfirm(form, title, text) {
            title = title || 'Are you sure?';
            text = text || 'This action cannot be undone.';
            Swal.fire({
                title: title,
                text: text,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#0d9488',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Yes, proceed',
                cancelButtonText: 'Cancel',
                reverseButtons: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }

        function swalSuccess(title, text) {
            Swal.fire({
                icon: 'success',
                title: title || 'Success',
                text: text || '',
                confirmButtonColor: '#0d9488',
                timer: 3000,
                timerProgressBar: true,
            });
        }

        function swalError(title, text) {
            Swal.fire({
                icon: 'error',
                title: title || 'Error',
                text: text || 'Something went wrong.',
                confirmButtonColor: '#0d9488',
            });
        }
    </script>
    @if(session('success'))
        <script>swalSuccess('Success', '{{ session('success') }}');</script>
    @endif
    @if(session('error'))
        <script>swalError('Error', '{{ session('error') }}');</script>
    @endif
    @stack('scripts')
</body>
</html>
