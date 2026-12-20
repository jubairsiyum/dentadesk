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
            background-color: #f4f8fe;
            color: #1e293b;
            font-size: 14px;
        }
        /* Softer, modern corners sync'd with the public site */
        main .rounded-2xl { border-radius: 0.75rem !important; }
        main .rounded-xl { border-radius: 0.625rem !important; }
        main .shadow-sm,
        main .shadow-xs {
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05) !important;
            border: 1px solid #dbeafe !important;
        }
        /* Blue-tinted neutral overrides for all admin pages */
        main .bg-white { border-color: #dbeafe; }
        main .bg-gray-50,
        main .hover\:bg-gray-50:hover { background-color: #f4f8fe !important; }
        main .bg-gray-100 { background-color: #eaf4fd !important; }
        main .text-gray-900 { color: #0f172a !important; }
        main .text-gray-800 { color: #1e293b !important; }
        main .text-gray-700 { color: #334155 !important; }
        main .text-gray-600 { color: #475569 !important; }
        main .text-gray-500 { color: #64748b !important; }
        main .border-gray-100,
        main .border-gray-200,
        main .border-gray-300 { border-color: #dbeafe !important; }
        main input:not([type="checkbox"]):not([type="radio"]),
        main select,
        main textarea { border-color: #c9dff4; background-color: #fff; }
        main input:focus,
        main select:focus,
        main textarea:focus {
            border-color: #1674c8 !important;
            box-shadow: 0 0 0 3px rgba(22, 116, 200, 0.12) !important;
            outline: none;
        }
        main table thead {
            background-color: #eaf4fd !important;
            border-bottom: 1px solid #c6d9ee !important;
        }
        main table tbody tr:hover {
            background-color: #f5f9fe !important;
        }
        .sidebar-link {
            color: #475569;
            border-left: 3px solid transparent;
            border-radius: 0 0.5rem 0.5rem 0;
            margin-right: 0.25rem;
            min-height: 42px;
            font-size: 0.875rem;
            transition: background-color .15s ease, color .15s ease, border-color .15s ease;
        }
        .sidebar-link i { color: #7c9bb8; transition: color .15s ease; }
        .sidebar-link:hover { background-color: #eaf4fd; color: #155d9f; }
        .sidebar-link:hover i { color: #1674c8; }
        .sidebar-link.active {
            background-color: #eaf4fd;
            color: #1674c8;
            font-weight: 600;
            border-left-color: #1674c8;
        }
        .sidebar-link.active i { color: #1674c8; }
        #sidebar nav .text-slate-400 { color: #6b97c2 !important; }
        #sidebar, #sidebar *:not(i) { font-family: 'DM Sans', system-ui, sans-serif !important; }
        #sidebar i { font-family: 'Font Awesome 6 Free' !important; font-weight: 900 !important; font-size: 0.6875rem !important; }
        #sidebar .sidebar-link, #sidebar .sidebar-link span, #sidebar summary, #sidebar summary span, #sidebar li > span, #sidebar a, #sidebar button { font-size: 0.875rem !important; font-weight: 500 !important; line-height: 1.25rem !important; }
        #sidebar .sidebar-link.active { font-weight: 500 !important; }
        #sidebar .sidebar-link.active i { color: #1674c8; }
        #sidebar li > span, #sidebar summary { text-transform: uppercase; letter-spacing: .02em; font-weight: 600 !important; color: #6b97c2; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Manrope', 'DM Sans', system-ui, sans-serif; letter-spacing: -0.02em; }
        a, button, input, select, textarea { font-family: 'DM Sans', system-ui, sans-serif; }
        .font-mono, .tooth-shape .tooth-label, .tooth-selected-all strong { font-variant-numeric: tabular-nums; }
        .section-label { color: #64748b; font-size: 0.6875rem; font-weight: 700; letter-spacing: 0.09em; text-transform: uppercase; }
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
        .desktop-toolbar-btn {
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.28);
            color: #ffffff;
            border-radius: 0.5rem;
            padding: 0.35rem 0.7rem;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            transition: all 0.12s ease;
        }
        .desktop-toolbar-btn:hover {
            background: rgba(255, 255, 255, 0.22);
            border-color: rgba(255, 255, 255, 0.5);
            color: #ffffff;
        }
        .desktop-toolbar-btn-primary {
            background: #dc2626;
            border: 1px solid #b91c1c;
            color: #ffffff;
            border-radius: 0.5rem;
            padding: 0.35rem 0.8rem;
            font-size: 0.75rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            transition: all 0.12s ease;
        }
        .desktop-toolbar-btn-primary:hover {
            background: #b91c1c;
        }
        :is(a, button):has(> i.fa-eye) { background-color: #0ea5e9 !important; }
        :is(a, button):has(> i.fa-pen), :is(a, button):has(> i.fa-edit) { background-color: #f59e0b !important; }
        :is(a, button):has(> i.fa-trash) { background-color: #e11d48 !important; }
        :is(a, button):has(> i.fa-print) { background-color: #7c3aed !important; }
        :is(a, button):has(> i.fa-check, > i.fa-check-circle, > i.fa-check-double) { background-color: #059669 !important; }
        :is(a, button):has(> i.fa-eye, > i.fa-pen, > i.fa-edit, > i.fa-trash, > i.fa-print, > i.fa-check, > i.fa-check-circle, > i.fa-check-double) { color: #ffffff !important; border-color: transparent !important; border-radius: 0.5rem; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.12); }
        :is(a, button) > i.fa-eye, :is(a, button) > i.fa-pen, :is(a, button) > i.fa-edit, :is(a, button) > i.fa-trash, :is(a, button) > i.fa-print, :is(a, button) > i.fa-check, :is(a, button) > i.fa-check-circle, :is(a, button) > i.fa-check-double { color: #ffffff !important; }
        :is(a, button):has(> i.fa-eye, > i.fa-pen, > i.fa-edit, > i.fa-trash, > i.fa-print, > i.fa-check):not(:has(> i:only-child)):not(.w-full) { padding: 0.375rem 0.75rem; display: inline-flex; align-items: center; gap: 0.375rem; }
        :is(a, button):has(> i.fa-eye, > i.fa-pen, > i.fa-edit, > i.fa-trash, > i.fa-print, > i.fa-check):has(> i:only-child):not(.w-full) { display: inline-flex; align-items: center; justify-content: center; gap: 0.375rem; white-space: nowrap; min-width: 2.25rem; height: 2.25rem; padding: 0 0.45rem !important; }
        :is(a, button).w-full:has(> i.fa-eye, > i.fa-pen, > i.fa-edit, > i.fa-trash, > i.fa-print, > i.fa-check) { width: 100% !important; padding: 0.625rem 1rem !important; display: flex !important; align-items: center; justify-content: center; gap: 0.5rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; box-sizing: border-box; }
        :is(a, button):has(> i.fa-eye, > i.fa-pen, > i.fa-edit, > i.fa-trash, > i.fa-print, > i.fa-check):hover { filter: brightness(0.92); }
        .sb-ico { width: 1.75rem; height: 1.75rem; display: inline-flex; align-items: center; justify-content: center; border-radius: 0.5rem; font-size: 12px; flex-shrink: 0; background: var(--c); color: #ffffff !important; }
        :is(a, button):has(.sb-ico) { color: var(--c); }
        .sb-head-blue { color: #1d4ed8; }
        .sb-head-emerald { color: #047857; }
        .sb-head-amber { color: #b45309; }
        .sb-head-violet { color: #6d28d9; }

    </style>
</head>
<body class="bg-[#F1F7FE] font-sans antialiased text-slate-800">
    @include('components.tooth-loader')
    <div class="flex flex-col h-screen overflow-hidden">

        {{-- Top Application Bar (synced with public site blue navbar) --}}
        <header class="h-14 bg-[#1674C8] text-white border-b border-blue-800/30 flex items-center justify-between px-3 md:px-4 flex-shrink-0 z-30 shadow-sm">
            {{-- Left: App Brand & Active Window Title --}}
            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()" class="md:hidden text-white p-1.5 rounded-md border border-white/35 bg-white/10 hover:bg-white/20">
                    <i class="fas fa-bars text-xs"></i>
                </button>
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-white rounded-lg flex items-center justify-center flex-shrink-0 text-[#1674C8] shadow-xs">
                        <i class="fas fa-tooth text-xs"></i>
                    </div>
                    <div class="leading-none">
                        <span class="text-sm font-bold text-white tracking-tight">DENTADESK</span>
                    </div>
                </a>

                <span class="hidden md:inline text-white/30">|</span>

                <div class="hidden md:flex items-center gap-1.5 text-xs text-blue-50 font-medium">
                    <i class="fas fa-window-maximize text-blue-100/80 text-[11px]"></i>
                    <span>@yield('title', 'Clinic Workspace')</span>
                </div>
            </div>

            {{-- Right: Desktop Action Toolbar & Operator Info --}}
            <div class="flex items-center gap-2">
                <div class="hidden lg:flex items-center gap-1.5">
                    <a href="{{ route('admin.appointments.daily-register') }}" class="desktop-toolbar-btn">
                        <i class="fas fa-clipboard-list text-sky-100 text-[11px]"></i>
                        <span>Daily Register</span>
                    </a>
                    <a href="{{ route('admin.follow-ups.index') }}" class="desktop-toolbar-btn {{ ($adminFollowUpStats['needs_call'] ?? 0) > 0 ? '!bg-amber-300 !border-amber-200 !text-amber-950' : '' }}">
                        <i class="fas fa-phone-volume {{ ($adminFollowUpStats['needs_call'] ?? 0) > 0 ? 'text-amber-900 animate-pulse' : 'text-sky-100' }} text-[11px]"></i>
                        <span>Follow-Up Calls</span>
                        @if(($adminFollowUpStats['needs_call'] ?? 0) > 0)
                            <span class="bg-amber-800 text-white text-[10px] font-mono font-bold px-1.5 rounded">{{ $adminFollowUpStats['needs_call'] }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.prescriptions.create') }}" class="desktop-toolbar-btn">
                        <i class="fas fa-prescription text-sky-100 text-[11px]"></i>
                        <span>Write Rx</span>
                    </a>
                    <a href="{{ route('admin.appointments.create') }}" class="desktop-toolbar-btn-primary">
                        <i class="fas fa-plus text-[10px]"></i>
                        <span>New Booking</span>
                    </a>
                </div>

                <div class="hidden lg:block w-px h-5 bg-white/25 mx-1"></div>

                {{-- Operator Badge --}}
                <div class="flex items-center gap-2 bg-white/95 border border-white/60 rounded-lg px-2.5 py-1 shadow-xs">
                    <span class="text-xs font-semibold text-slate-800 hidden sm:inline">{{ auth()->user()->name }}</span>
                </div>
            </div>
        </header>

        {{-- Middle Workspace (Left Light Sidebar + Main Viewport) --}}
        <div class="flex flex-1 overflow-hidden relative">
            {{-- Mobile Backdrop --}}
            <div id="sidebar-backdrop" class="fixed inset-0 z-40 bg-slate-900/30 hidden md:hidden" onclick="toggleSidebar()"></div>

            {{-- Clean Blue-Accented Navigation Dock --}}
            <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-blue-100 flex flex-col overflow-hidden transition-transform duration-200 -translate-x-full md:translate-x-0 md:relative md:z-auto md:my-4 md:ml-4 md:rounded-2xl md:border md:border-blue-100 md:shadow-xl md:shadow-blue-900/10">
                {{-- Mobile Close Header --}}
                <div class="h-11 flex md:hidden items-center justify-between border-b border-blue-100 px-3 bg-[#EAF4FD]">
                    <span class="text-xs font-bold text-[#155D9F] uppercase">Navigation</span>
                    <button onclick="toggleSidebar()" class="text-slate-500 hover:text-primary-700 p-1">
                        <i class="fas fa-times text-sm"></i>
                    </button>
                </div>

                {{-- Navigation Tree --}}
                <nav class="flex-1 py-3 overflow-y-auto select-none">
                    @php $can = fn (string $permission) => auth()->user()->hasPermission($permission); @endphp
                    <ul class="space-y-0.5 px-2">
                        @if($can('dashboard.view'))
                            <li>
                                <a href="{{ route('admin.dashboard') }}" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-r transition {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                                    <i class="fas fa-table-columns sb-ico" style="--c: #0ea5e9"></i>
                                    <span>Overview</span>
                                </a>
                            </li>
                        @endif

                        @if($can('appointments.view'))
                            <li class="pt-3 pb-1">
                                <span class="px-2.5 text-[10px] font-mono font-bold sb-head-blue uppercase tracking-wider">01. Practice Register</span>
                            </li>
                            <li>
                                <a href="{{ route('admin.appointments.daily-register') }}" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-r transition {{ request()->routeIs('admin.appointments.daily-register') ? 'active' : '' }}">
                                    <i class="fas fa-clipboard-list sb-ico" style="--c: #2563eb"></i>
                                    <span>Daily Patient Register</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.appointments.index') }}" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-r transition {{ request()->routeIs('admin.appointments.*') && !request()->routeIs('admin.appointments.daily-register') ? 'active' : '' }}">
                                    <i class="fas fa-calendar-check sb-ico" style="--c: #4f46e5"></i>
                                    <span>All Appointments</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.follow-ups.index') }}" class="sidebar-link flex items-center justify-between px-3 py-2 rounded-r transition {{ request()->routeIs('admin.follow-ups.*') ? 'active' : '' }}">
                                    <span class="flex items-center gap-2.5">
                                        <i class="fas fa-bell sb-ico" style="--c: #f59e0b"></i>
                                        <span>Follow-Up Reminders</span>
                                    </span>
                                    @if(($adminFollowUpStats['needs_call'] ?? 0) > 0)
                                        <span class="bg-amber-500 text-white text-[10px] font-mono font-bold px-1.5 py-0.2 rounded">
                                            {{ $adminFollowUpStats['needs_call'] }}
                                        </span>
                                    @endif
                                </a>
                            </li>
                        @endif

                        @if($can('patients.view'))
                            <li>
                                <a href="{{ route('admin.patients.index') }}" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-r transition {{ request()->routeIs('admin.patients.*') ? 'active' : '' }}">
                                    <i class="fas fa-id-card-clip sb-ico" style="--c: #14b8a6"></i>
                                    <span>Patient EHR Records</span>
                                </a>
                            </li>
                        @endif

                        @if($can('prescriptions.view') || $can('treatments.view') || $can('tooth_chart.view'))
                            <li class="pt-3 pb-1">
                                <span class="px-2.5 text-[10px] font-mono font-bold sb-head-emerald uppercase tracking-wider">02. Clinical & Rx</span>
                            </li>
                            @if($can('prescriptions.view'))
                                <li>
                                    <a href="{{ route('admin.prescriptions.index') }}" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-r transition {{ request()->routeIs('admin.prescriptions.*') ? 'active' : '' }}">
                                        <i class="fas fa-prescription sb-ico" style="--c: #10b981"></i>
                                        <span>Prescriptions (Rx)</span>
                                    </a>
                                </li>
                            @endif
                            @if($can('treatments.view'))
                                <li>
                                    <a href="{{ route('admin.treatments.index') }}" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-r transition {{ request()->routeIs('admin.treatments.*') ? 'active' : '' }}">
                                        <i class="fas fa-procedures sb-ico" style="--c: #ec4899"></i>
                                        <span>Treatment History</span>
                                    </a>
                                </li>
                            @endif
                            @if($can('tooth_chart.view'))
                                <li>
                                    <a href="{{ route('admin.tooth-chart.index') }}" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-r transition {{ request()->routeIs('admin.tooth-chart.*') ? 'active' : '' }}">
                                        <i class="fas fa-tooth sb-ico" style="--c: #06b6d4"></i>
                                        <span>32-Tooth Chart</span>
                                    </a>
                                </li>
                            @endif
                        @endif

                        @if($can('invoices.view'))
                            <li class="pt-3 pb-1">
                                <span class="px-2.5 text-[10px] font-mono font-bold sb-head-amber uppercase tracking-wider">03. Billing</span>
                            </li>
                            <li>
                                <a href="{{ route('admin.invoices.index') }}" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-r transition {{ request()->routeIs('admin.invoices.*') ? 'active' : '' }}">
                                    <i class="fas fa-file-invoice-dollar sb-ico" style="--c: #84cc16"></i>
                                    <span>Invoices & Billing (৳)</span>
                                </a>
                            </li>
                        @endif

                        @if($can('doctors.view') || $can('services.view') || $can('contact.view') || $can('users.view') || $can('roles.view'))
                            <li class="pt-3 pb-1">
                                <details class="group" {{ request()->routeIs('admin.doctors.*', 'admin.services.*', 'admin.contact.*', 'admin.users.*', 'admin.roles.*') ? 'open' : '' }}>
                                    <summary class="px-2.5 text-[10px] font-mono font-bold uppercase tracking-wider cursor-pointer list-none flex items-center justify-between {{ request()->routeIs('admin.doctors.*', 'admin.services.*', 'admin.contact.*', 'admin.users.*', 'admin.roles.*') ? 'sb-head-violet' : 'sb-head-violet' }}">
                                        <span>More Setup</span><i class="fas fa-chevron-down text-[9px] group-open:rotate-180 transition"></i>
                                    </summary>
                                    <div class="mt-1 space-y-0.5">
                                        @if($can('doctors.view'))
                                            <a href="{{ route('admin.doctors.index') }}" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-r transition {{ request()->routeIs('admin.doctors.*') ? 'active' : '' }}">
                                                <i class="fas fa-user-doctor sb-ico" style="--c: #8b5cf6"></i><span>Doctors Directory</span>
                                            </a>
                                        @endif
                                        @if($can('services.view'))
                                            <a href="{{ route('admin.services.index') }}" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-r transition {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                                                <i class="fas fa-list-check sb-ico" style="--c: #a855f7"></i><span>Services Catalogue</span>
                                            </a>
                                        @endif
                                        @if($can('contact.view'))
                                            <a href="{{ route('admin.contact.index') }}" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-r transition {{ request()->routeIs('admin.contact.*') ? 'active' : '' }}">
                                                <i class="fas fa-inbox sb-ico" style="--c: #d946ef"></i><span>Clinic Settings & Inbox</span>
                                            </a>
                                        @endif
                                        @if($can('users.view'))
                                            <a href="{{ route('admin.users.index') }}" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-r transition {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                                                <i class="fas fa-users sb-ico" style="--c: #f97316"></i><span>Users</span>
                                            </a>
                                        @endif
                                        @if($can('roles.view'))
                                            <a href="{{ route('admin.roles.index') }}" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-r transition {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
                                                <i class="fas fa-user-shield sb-ico" style="--c: #ef4444"></i><span>Roles & Permissions</span>
                                            </a>
                                        @endif
                                    </div>
                                </details>
                            </li>
                        @endif
                    </ul>
                </nav>

                {{-- Bottom Dock Actions --}}
                <div class="border-t border-blue-100 bg-[#F4F8FE] p-2 space-y-1">
                    <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-2.5 px-2.5 py-1.5 text-slate-600 hover:text-primary-700 hover:bg-white rounded-lg transition text-xs font-medium">
                        <i class="fas fa-globe sb-ico" style="--c: #0ea5e9"></i>
                        <span>Public Clinic Website</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center gap-2.5 px-2.5 py-1.5 text-slate-600 hover:text-red-700 hover:bg-red-50 rounded-lg transition text-xs font-medium w-full">
                            <i class="fas fa-power-off sb-ico" style="--c: #ef4444"></i>
                            <span>Log Out</span>
                        </button>
                    </form>
                </div>
            </aside>

            {{-- Main Content Viewport --}}
            <main class="flex-1 overflow-y-auto p-5 md:p-7 bg-[#F4F8FE]">
                @yield('content')
                <div class="mt-8 pt-4 border-t border-slate-200 flex items-center justify-center">
                    <a href="https://endowtech.net/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-[11px] font-semibold text-slate-500 hover:text-primary-700 transition">
                        <img src="{{ asset('images/endow-tech-logo.avif') }}" alt="Endow Tech logo" class="h-9 w-9 object-contain">
                        <span>Developed by <strong class="text-slate-700">Endow Tech</strong></span>
                    </a>
                </div>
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
