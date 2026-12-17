<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>@yield('title', 'Clinic Workspace') — DentaDesk Clinical Suite</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500;600&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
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
                        }
                    },
                    fontFamily: {
                        sans: ['DM Sans', 'system-ui', 'sans-serif'],
                        display: ['Manrope', 'DM Sans', 'system-ui', 'sans-serif'],
                        mono: ['IBM Plex Mono', 'monospace'],
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        body {
            font-family: 'DM Sans', system-ui, sans-serif;
            background-color: #edf1f5;
            color: #1e293b;
            font-size: 14px;
        }
        /* Minimalistic JavaFX / FlatLaf Desktop Software Overrides */
        main .rounded-2xl,
        main .rounded-xl {
            border-radius: 0.375rem !important; /* Crisp 6px desktop software corners */
        }
        main .shadow-sm,
        main .shadow-xs {
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04) !important;
            border: 1px solid #d5dce4 !important;
        }
        main table thead {
            background-color: #f1f5f9 !important;
            border-bottom: 1px solid #cbd5e1 !important;
        }
        main table tbody tr:hover {
            background-color: #f8fafc !important;
        }
        .sidebar-link {
            color: #334155;
            border-left: 3px solid transparent;
            min-height: 42px;
            font-size: 0.875rem;
        }
        .sidebar-link:hover {
            background-color: #e4eaf1;
            color: #0f172a;
        }
        .sidebar-link.active {
            background-color: #dbeafe;
            color: #1674c8;
            font-weight: 600;
            border-left-color: #1674c8;
        }
        h1, h2, h3, h4, h5, h6 { font-family: 'Manrope', 'DM Sans', system-ui, sans-serif; letter-spacing: -0.02em; }
        a, button, input, select, textarea { font-family: 'DM Sans', system-ui, sans-serif; }
        .section-label { color: #64748b; font-size: 0.6875rem; font-weight: 700; letter-spacing: 0.09em; text-transform: uppercase; }
.tooth-diagram { background: linear-gradient(150deg, #f7fcff 0%, #eef7fd 100%); border: 1px solid #cfe3ef; border-radius: 12px; padding: 1rem; }
.tooth-diagram-head { display: flex; align-items: flex-start; justify-content: space-between; gap: .75rem; }
.tooth-diagram-kicker { color: #1674c8; font: 600 .65rem 'IBM Plex Mono', monospace; text-transform: uppercase; letter-spacing: .09em; }
.tooth-diagram-title { color: #0f172a; font: 700 1rem 'Manrope', sans-serif; margin-top: .15rem; }
.tooth-diagram-chip { color: #1674c8; background: #fff; border: 1px solid #bfdbfe; border-radius: 999px; padding: .28rem .65rem; font: 600 .68rem 'IBM Plex Mono', monospace; white-space: nowrap; }
.tooth-diagram-help { color: #64748b; font-size: .72rem; margin: .5rem 0 .25rem; }
.tooth-arch-wrap { max-width: 640px; margin: 0 auto; }
.tooth-arch-svg { width: 100%; height: auto; display: block; }
.tooth-arch-caption { fill: #94a3b8; font: 600 9px 'IBM Plex Mono', monospace; letter-spacing: .16em; }
.tooth-side-label { fill: #64748b; font: 600 10px 'IBM Plex Mono', monospace; letter-spacing: .18em; }
.tooth-jaw-label-svg { fill: #94a3b8; font: italic 600 17px 'Manrope', 'DM Sans', sans-serif; }
.tooth-anchor { cursor: pointer; }
.tooth-shape { transform-box: fill-box; transform-origin: center; transition: filter .18s ease, transform .18s ease; }
.tooth-shape .tooth-path { fill: #ffffff; stroke: #475569; stroke-width: 1.5; stroke-linejoin: round; transition: fill .18s ease, stroke .18s ease; }
.tooth-shape:hover .tooth-path { fill: #dbeafe; stroke: #1674c8; }
.tooth-shape:hover { transform: scale(1.08); filter: drop-shadow(0 5px 7px rgba(22,116,200,.28)); z-index: 3; }
.tooth-shape .tooth-label { fill: #1e293b; font: 700 13px 'IBM Plex Mono', monospace; pointer-events: none; user-select: none; }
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
.tooth-selected-all strong { color: #1674c8; font-family: 'IBM Plex Mono', monospace; }
.tooth-clear-link { color: #1674c8; text-decoration: underline; font-weight: 600; }
.tooth-clear-link:hover { color: #0d5ea8; }
@media (max-width: 640px) { .tooth-diagram { padding: .7rem; } .tooth-diagram-head { flex-direction: column; gap: .35rem; } .tooth-shape .tooth-label { font-size: 15px; } }
        .desktop-toolbar-btn {
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
            border: 1px solid #cbd5e1;
            color: #334155;
            border-radius: 0.25rem;
            padding: 0.3rem 0.65rem;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            transition: all 0.12s ease;
        }
        .desktop-toolbar-btn:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
            color: #0f172a;
        }
        .desktop-toolbar-btn-primary {
            background: linear-gradient(180deg, #3b82f6 0%, #1674c8 100%);
            border: 1px solid #0d5ea8;
            color: #ffffff;
            border-radius: 0.25rem;
            padding: 0.3rem 0.75rem;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            transition: all 0.12s ease;
        }
        .desktop-toolbar-btn-primary:hover {
            background: #0d5ea8;
        }
    </style>
</head>
<body class="bg-[#EDF1F5] font-sans antialiased text-slate-800">
    <div class="flex flex-col h-screen overflow-hidden">

        {{-- Top Desktop Application Title & Toolbar --}}
        <header class="h-12 bg-gradient-to-b from-[#FFFFFF] to-[#EBEEF3] border-b border-[#C5CED8] flex items-center justify-between px-3 md:px-4 flex-shrink-0 z-30">
            {{-- Left: App Brand & Active Window Title --}}
            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()" class="md:hidden text-slate-600 p-1.5 rounded border border-slate-300 bg-white hover:bg-slate-50">
                    <i class="fas fa-bars text-xs"></i>
                </button>
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                    <div class="w-7 h-7 bg-primary-600 rounded flex items-center justify-center flex-shrink-0 text-white shadow-2xs">
                        <i class="fas fa-tooth text-xs"></i>
                    </div>
                    <div class="leading-none">
                        <span class="text-xs font-bold text-slate-900 tracking-tight">DENTADESK</span>
                        <span class="hidden sm:inline-block text-[10px] font-mono text-primary-700 bg-primary-50 border border-primary-200 px-1.5 py-0.2 rounded ml-1">Clinical ERP</span>
                    </div>
                </a>

                <span class="hidden md:inline text-slate-300">|</span>

                <div class="hidden md:flex items-center gap-1.5 text-xs text-slate-600 font-medium">
                    <i class="fas fa-window-maximize text-slate-400 text-[11px]"></i>
                    <span>@yield('title', 'Clinic Workspace')</span>
                </div>
            </div>

            {{-- Right: Desktop Action Toolbar & Operator Info --}}
            <div class="flex items-center gap-2">
                <div class="hidden lg:flex items-center gap-1.5">
                    <a href="{{ route('admin.appointments.daily-register') }}" class="desktop-toolbar-btn">
                        <i class="fas fa-clipboard-list text-primary-600 text-[11px]"></i>
                        <span>Daily Register</span>
                    </a>
                    <a href="{{ route('admin.follow-ups.index') }}" class="desktop-toolbar-btn {{ ($adminFollowUpStats['needs_call'] ?? 0) > 0 ? '!bg-amber-50 !border-amber-300 !text-amber-900' : '' }}">
                        <i class="fas fa-phone-volume {{ ($adminFollowUpStats['needs_call'] ?? 0) > 0 ? 'text-amber-600 animate-pulse' : 'text-slate-500' }} text-[11px]"></i>
                        <span>Follow-Up Calls</span>
                        @if(($adminFollowUpStats['needs_call'] ?? 0) > 0)
                            <span class="bg-amber-600 text-white text-[10px] font-mono font-bold px-1.5 rounded">{{ $adminFollowUpStats['needs_call'] }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.prescriptions.create') }}" class="desktop-toolbar-btn">
                        <i class="fas fa-prescription text-primary-600 text-[11px]"></i>
                        <span>Write Rx</span>
                    </a>
                    <a href="{{ route('admin.appointments.create') }}" class="desktop-toolbar-btn-primary">
                        <i class="fas fa-plus text-[10px]"></i>
                        <span>New Booking</span>
                    </a>
                </div>

                <div class="hidden lg:block w-px h-5 bg-slate-300 mx-1"></div>

                {{-- Operator Badge --}}
                <div class="flex items-center gap-2 bg-white border border-slate-300 rounded px-2.5 py-1">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span class="text-xs font-semibold text-slate-700 hidden sm:inline">{{ auth()->user()->name }}</span>
                    <span class="text-[10px] font-mono text-slate-400 hidden xl:inline">[ADMIN]</span>
                </div>
            </div>
        </header>

        {{-- Middle Workspace (Left Light Sidebar + Main Viewport) --}}
        <div class="flex flex-1 overflow-hidden relative">
            {{-- Mobile Backdrop --}}
            <div id="sidebar-backdrop" class="fixed inset-0 z-40 bg-slate-900/30 hidden md:hidden" onclick="toggleSidebar()"></div>

            {{-- Light Minimalistic Java Software Navigation Dock --}}
            <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-[#F5F7FA] border-r border-[#C5CED8] flex flex-col transition-transform duration-200 -translate-x-full md:translate-x-0 md:relative md:z-auto">
                {{-- Mobile Close Header --}}
                <div class="h-10 flex md:hidden items-center justify-between border-b border-slate-200 px-3 bg-white">
                    <span class="text-xs font-bold text-slate-700 uppercase">Navigation</span>
                    <button onclick="toggleSidebar()" class="text-slate-500 hover:text-slate-800 p-1">
                        <i class="fas fa-times text-sm"></i>
                    </button>
                </div>

                {{-- Navigation Tree --}}
                <nav class="flex-1 py-3 overflow-y-auto select-none">
                    <ul class="space-y-0.5 px-2">
                        <li>
                            <a href="{{ route('admin.dashboard') }}" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-r transition {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                                <i class="fas fa-table-columns w-4 text-center text-[11px] text-slate-500"></i>
                                <span>Overview Console</span>
                            </a>
                        </li>

                        <li class="pt-3 pb-1">
                            <span class="px-2.5 text-[10px] font-mono font-bold text-slate-400 uppercase tracking-wider">01. Practice Register</span>
                        </li>
                        <li>
                            <a href="{{ route('admin.appointments.daily-register') }}" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-r transition {{ request()->routeIs('admin.appointments.daily-register') ? 'active' : '' }}">
                                <i class="fas fa-clipboard-list w-4 text-center text-[11px] text-slate-500"></i>
                                <span>Daily Patient Register</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.appointments.index') }}" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-r transition {{ request()->routeIs('admin.appointments.*') && !request()->routeIs('admin.appointments.daily-register') ? 'active' : '' }}">
                                <i class="fas fa-calendar-check w-4 text-center text-[11px] text-slate-500"></i>
                                <span>All Appointments</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.follow-ups.index') }}" class="sidebar-link flex items-center justify-between px-3 py-2 rounded-r transition {{ request()->routeIs('admin.follow-ups.*') ? 'active' : '' }}">
                                <span class="flex items-center gap-2.5">
                                    <i class="fas fa-bell w-4 text-center text-[11px] text-slate-500"></i>
                                    <span>Follow-Up Reminders</span>
                                </span>
                                @if(($adminFollowUpStats['needs_call'] ?? 0) > 0)
                                    <span class="bg-amber-500 text-white text-[10px] font-mono font-bold px-1.5 py-0.2 rounded">
                                        {{ $adminFollowUpStats['needs_call'] }}
                                    </span>
                                @endif
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.patients.index') }}" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-r transition {{ request()->routeIs('admin.patients.*') ? 'active' : '' }}">
                                <i class="fas fa-id-card-clip w-4 text-center text-[11px] text-slate-500"></i>
                                <span>Patient EHR Records</span>
                            </a>
                        </li>

                        <li class="pt-3 pb-1">
                            <span class="px-2.5 text-[10px] font-mono font-bold text-slate-400 uppercase tracking-wider">02. Clinical & Rx</span>
                        </li>
                        <li>
                            <a href="{{ route('admin.prescriptions.index') }}" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-r transition {{ request()->routeIs('admin.prescriptions.*') ? 'active' : '' }}">
                                <i class="fas fa-prescription w-4 text-center text-[11px] text-slate-500"></i>
                                <span>Prescriptions (Rx)</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.treatments.index') }}" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-r transition {{ request()->routeIs('admin.treatments.*') ? 'active' : '' }}">
                                <i class="fas fa-procedures w-4 text-center text-[11px] text-slate-500"></i>
                                <span>Treatment History</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.tooth-chart.index') }}" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-r transition {{ request()->routeIs('admin.tooth-chart.*') ? 'active' : '' }}">
                                <i class="fas fa-tooth w-4 text-center text-[11px] text-slate-500"></i>
                                <span>32-Tooth Chart</span>
                            </a>
                        </li>

                        <li class="pt-3 pb-1">
                            <span class="px-2.5 text-[10px] font-mono font-bold text-slate-400 uppercase tracking-wider">03. Billing</span>
                        </li>
                        <li>
                            <a href="{{ route('admin.invoices.index') }}" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-r transition {{ request()->routeIs('admin.invoices.*') ? 'active' : '' }}">
                                <i class="fas fa-file-invoice-dollar w-4 text-center text-[11px] text-slate-500"></i>
                                <span>Invoices & Billing (৳)</span>
                            </a>
                        </li>
                        <li class="pt-3 pb-1">
                            <details class="group" {{ request()->routeIs('admin.doctors.*', 'admin.services.*', 'admin.contact.*') ? 'open' : '' }}>
                                <summary class="px-2.5 text-[10px] font-mono font-bold uppercase tracking-wider cursor-pointer list-none flex items-center justify-between {{ request()->routeIs('admin.doctors.*', 'admin.services.*', 'admin.contact.*') ? 'text-primary-700' : 'text-slate-400' }}">
                                    <span>More Setup</span><i class="fas fa-chevron-down text-[9px] group-open:rotate-180 transition"></i>
                                </summary>
                                <div class="mt-1 space-y-0.5">
                                    <a href="{{ route('admin.doctors.index') }}" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-r transition {{ request()->routeIs('admin.doctors.*') ? 'active' : '' }}">
                                        <i class="fas fa-user-doctor w-4 text-center text-[11px] text-slate-500"></i><span>Doctors Directory</span>
                                    </a>
                                    <a href="{{ route('admin.services.index') }}" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-r transition {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                                        <i class="fas fa-list-check w-4 text-center text-[11px] text-slate-500"></i><span>Services Catalogue</span>
                                    </a>
                                    <a href="{{ route('admin.contact.index') }}" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-r transition {{ request()->routeIs('admin.contact.*') ? 'active' : '' }}">
                                        <i class="fas fa-inbox w-4 text-center text-[11px] text-slate-500"></i><span>Clinic Settings & Inbox</span>
                                    </a>
                                </div>
                            </details>
                        </li>
                    </ul>
                </nav>

                {{-- Bottom Dock Actions --}}
                <div class="border-t border-[#D5DCE4] bg-[#EBEEF3] p-2 space-y-1">
                    <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-2.5 px-2.5 py-1.5 text-slate-600 hover:text-primary-700 hover:bg-white rounded transition text-xs font-medium">
                        <i class="fas fa-globe w-4 text-center text-[11px]"></i>
                        <span>Public Clinic Website</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center gap-2.5 px-2.5 py-1.5 text-slate-600 hover:text-red-700 hover:bg-red-50 rounded transition text-xs font-medium w-full">
                            <i class="fas fa-power-off w-4 text-center text-[11px]"></i>
                            <span>Log Out</span>
                        </button>
                    </form>
                </div>
            </aside>

            {{-- Main Content Viewport --}}
            <main class="flex-1 overflow-y-auto p-4 md:p-5 bg-[#EDF1F5]">
                @yield('content')
            </main>
        </div>

        {{-- Bottom Desktop Software Status Bar --}}
        <footer class="h-6 bg-[#E4E9F0] border-t border-[#C5CED8] px-3 flex items-center justify-between text-[11px] font-mono text-slate-600 flex-shrink-0 select-none">
            <div class="flex items-center gap-3">
                <span class="inline-flex items-center gap-1.5 text-emerald-700 font-semibold">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                    SYSTEM READY
                </span>
                <span class="hidden sm:inline text-slate-400">|</span>
                <span class="hidden sm:inline">Chamber: Jamalpur Sadar</span>
            </div>
            <div class="flex items-center gap-3">
                <span>Follow-Ups Pending Call: <strong>{{ $adminFollowUpStats['needs_call'] ?? 0 }}</strong></span>
                <span class="hidden sm:inline text-slate-400">|</span>
                <span class="hidden sm:inline">{{ now()->format('d M Y') }}</span>
            </div>
        </footer>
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
            title = title || 'Confirm Action';
            text = text || 'This record change cannot be undone.';
            Swal.fire({
                title: title,
                text: text,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#1674c8',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Confirm',
                cancelButtonText: 'Cancel',
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }

        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Completed',
                text: @json(session('success')),
                timer: 2600,
                showConfirmButton: false,
                toast: true,
                position: 'top-end',
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: @json(session('error')),
                confirmButtonColor: '#1674c8',
            });
        @endif
    </script>
    @stack('scripts')
</body>
</html>


