<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — DentaDesk</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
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
                        }
                    },
                    fontFamily: {
                        sans: ['DM Sans', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'DM Sans', system-ui, sans-serif; }
        .sidebar-link { color: #57534e; }
        .sidebar-link:hover { background-color: #f4f1ec; color: #1c1917; }
        .sidebar-link.active {
            background-color: #deeeec;
            color: #1f534e;
            font-weight: 600;
        }
    </style>
</head>
<body class="bg-[#f8f7f4] font-sans antialiased text-stone-800">
    <div class="flex h-screen overflow-hidden">

        {{-- Mobile Sidebar Backdrop --}}
        <div id="sidebar-backdrop" class="fixed inset-0 z-40 bg-stone-900/40 hidden md:hidden" onclick="toggleSidebar()"></div>

        {{-- Calm Light Clinical Sidebar --}}
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-60 bg-white border-r border-stone-200 flex flex-col transition-transform duration-200 -translate-x-full md:translate-x-0 md:relative md:z-auto">
            <div class="h-16 flex items-center justify-between border-b border-stone-200 px-4">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                    <div class="w-8 h-8 bg-primary-700 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-tooth text-white text-xs"></i>
                    </div>
                    <div class="leading-tight">
                        <span class="text-sm font-bold text-stone-900">DentaDesk</span>
                        <span class="block text-[10px] text-stone-500">Jamalpur Chamber</span>
                    </div>
                </a>
                <button onclick="toggleSidebar()" class="md:hidden text-stone-400 hover:text-stone-700 p-1">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <nav class="flex-1 py-4 overflow-y-auto">
                <ul class="space-y-0.5 px-2.5">
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="sidebar-link flex items-center gap-2.5 px-3 py-2 rounded-lg transition text-sm {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="fas fa-chart-pie w-4 text-center text-xs"></i>
                            <span>Overview</span>
                        </a>
                    </li>

                    <li class="pt-4 pb-1 px-3 text-[10px] font-semibold text-stone-400 uppercase tracking-wider">Front Desk</li>
                    <li>
                        <a href="{{ route('admin.appointments.index') }}" class="sidebar-link flex items-center gap-2.5 px-3 py-2 rounded-lg transition text-sm {{ request()->routeIs('admin.appointments.*') ? 'active' : '' }}">
                            <i class="fas fa-calendar-check w-4 text-center text-xs"></i>
                            <span>Appointments</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.patients.index') }}" class="sidebar-link flex items-center gap-2.5 px-3 py-2 rounded-lg transition text-sm {{ request()->routeIs('admin.patients.*') ? 'active' : '' }}">
                            <i class="fas fa-users w-4 text-center text-xs"></i>
                            <span>Patients</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.doctors.index') }}" class="sidebar-link flex items-center gap-2.5 px-3 py-2 rounded-lg transition text-sm {{ request()->routeIs('admin.doctors.*') ? 'active' : '' }}">
                            <i class="fas fa-user-doctor w-4 text-center text-xs"></i>
                            <span>Doctors</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.services.index') }}" class="sidebar-link flex items-center gap-2.5 px-3 py-2 rounded-lg transition text-sm {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                            <i class="fas fa-stethoscope w-4 text-center text-xs"></i>
                            <span>Treatments</span>
                        </a>
                    </li>

                    <li class="pt-4 pb-1 px-3 text-[10px] font-semibold text-stone-400 uppercase tracking-wider">Clinical</li>
                    <li>
                        <a href="{{ route('admin.treatments.index') }}" class="sidebar-link flex items-center gap-2.5 px-3 py-2 rounded-lg transition text-sm {{ request()->routeIs('admin.treatments.*') ? 'active' : '' }}">
                            <i class="fas fa-procedures w-4 text-center text-xs"></i>
                            <span>Treatment Log</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.prescriptions.index') }}" class="sidebar-link flex items-center gap-2.5 px-3 py-2 rounded-lg transition text-sm {{ request()->routeIs('admin.prescriptions.*') ? 'active' : '' }}">
                            <i class="fas fa-prescription w-4 text-center text-xs"></i>
                            <span>Prescriptions</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.tooth-chart.index') }}" class="sidebar-link flex items-center gap-2.5 px-3 py-2 rounded-lg transition text-sm {{ request()->routeIs('admin.tooth-chart.*') ? 'active' : '' }}">
                            <i class="fas fa-tooth w-4 text-center text-xs"></i>
                            <span>Dental Chart</span>
                        </a>
                    </li>

                    <li class="pt-4 pb-1 px-3 text-[10px] font-semibold text-stone-400 uppercase tracking-wider">Accounts</li>
                    <li>
                        <a href="{{ route('admin.invoices.index') }}" class="sidebar-link flex items-center gap-2.5 px-3 py-2 rounded-lg transition text-sm {{ request()->routeIs('admin.invoices.*') ? 'active' : '' }}">
                            <i class="fas fa-file-invoice-dollar w-4 text-center text-xs"></i>
                            <span>Invoices (৳)</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.contact.index') }}" class="sidebar-link flex items-center gap-2.5 px-3 py-2 rounded-lg transition text-sm {{ request()->routeIs('admin.contact.*') ? 'active' : '' }}">
                            <i class="fas fa-envelope w-4 text-center text-xs"></i>
                            <span>Messages &amp; Info</span>
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="border-t border-stone-200 p-2.5 space-y-0.5">
                <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-2.5 px-3 py-2 text-stone-600 hover:bg-stone-100 transition text-xs font-medium rounded-lg">
                    <i class="fas fa-arrow-up-right-from-square w-4 text-center"></i>
                    <span>Public Website</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center gap-2.5 px-3 py-2 text-stone-600 hover:text-red-700 hover:bg-red-50 transition text-xs font-medium rounded-lg w-full">
                        <i class="fas fa-sign-out-alt w-4 text-center"></i>
                        <span>Sign Out</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 flex flex-col overflow-hidden min-w-0">
            <header class="h-16 bg-white border-b border-stone-200 flex items-center justify-between px-4 md:px-6 flex-shrink-0">
                <div class="flex items-center gap-3">
                    <button onclick="toggleSidebar()" class="md:hidden text-stone-600 p-1.5 -ml-1 rounded-lg hover:bg-stone-100">
                        <i class="fas fa-bars"></i>
                    </button>
                    <span class="hidden sm:inline text-xs text-stone-500">{{ now()->format('l, d F Y') }}</span>
                </div>

                <div class="flex items-center gap-2.5">
                    <div class="hidden lg:flex items-center gap-2">
                        <a href="{{ route('admin.appointments.create') }}" class="text-xs font-medium bg-primary-700 text-white hover:bg-primary-800 px-3 py-1.5 rounded-lg transition">+ New Serial</a>
                        <a href="{{ route('admin.patients.create') }}" class="text-xs font-medium border border-stone-300 text-stone-700 hover:bg-stone-50 px-3 py-1.5 rounded-lg transition">+ Patient</a>
                        <a href="{{ route('admin.invoices.create') }}" class="text-xs font-medium border border-stone-300 text-stone-700 hover:bg-stone-50 px-3 py-1.5 rounded-lg transition">+ Invoice</a>
                    </div>
                    <div class="hidden lg:block w-px h-5 bg-stone-200 mx-1"></div>
                    <div class="flex items-center gap-2">
                        <div class="text-right hidden sm:block">
                            <p class="text-xs font-semibold text-stone-800">{{ auth()->user()->name }}</p>
                            <p class="text-[11px] text-stone-500">Staff</p>
                        </div>
                        <div class="w-8 h-8 bg-primary-100 text-primary-800 rounded-full flex items-center justify-center font-semibold text-xs">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-4 md:p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('-translate-x-full');
            document.getElementById('sidebar-backdrop').classList.toggle('hidden');
        }
        function swalConfirm(form, title, text) {
            Swal.fire({
                title: title || 'Are you sure?',
                text: text || 'This action cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#1f534e',
                cancelButtonColor: '#78716c',
                confirmButtonText: 'Yes, proceed',
                cancelButtonText: 'Cancel',
                reverseButtons: true,
            }).then((result) => { if (result.isConfirmed) form.submit(); });
        }
        function swalSuccess(title, text) {
            Swal.fire({ icon: 'success', title: title || 'Saved', text: text || '', confirmButtonColor: '#1f534e', timer: 2800, timerProgressBar: true });
        }
        function swalError(title, text) {
            Swal.fire({ icon: 'error', title: title || 'Error', text: text || 'Something went wrong.', confirmButtonColor: '#1f534e' });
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
