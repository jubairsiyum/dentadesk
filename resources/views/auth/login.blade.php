<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>Operator Sign In — DentaDesk Clinical Suite</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff', 100: '#dbeafe', 200: '#bfdbfe', 300: '#93c5fd',
                            400: '#60a5fa', 500: '#3b82f6', 600: '#1674c8', 700: '#0d5ea8',
                            800: '#084c87', 900: '#073b68',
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
        body {
            background-color: #eff6fd;
            background-image: radial-gradient(#bfdbfe 0.8px, transparent 0.8px);
            background-size: 18px 18px;
        }
    </style>
</head>
<body class="font-sans antialiased text-slate-800 min-h-screen flex flex-col justify-center items-center p-4" x-data="{ showPass: false, email: @js(old('email', '')), password: '' }">
    @include('components.tooth-loader')

    {{-- Desktop Software Dialog Window --}}
    <div class="w-full max-w-md bg-white border border-slate-300 rounded-md shadow-lg overflow-hidden">
        {{-- Window Title Bar --}}
        <div class="bg-gradient-to-b from-[#F8FAFC] to-[#E6ECF2] border-b border-slate-300 px-4 py-2.5 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-5 h-5 bg-primary-600 rounded flex items-center justify-center text-white text-[10px]">
                    <i class="fas fa-tooth"></i>
                </div>
                <span class="text-xs font-bold text-slate-800 tracking-tight">DentaDesk Clinical Suite — Operator Authentication</span>
            </div>
            <span class="text-[10px] font-mono text-slate-500">v2.4</span>
        </div>

        {{-- Clinic Brand Banner --}}
        <div class="bg-[#F4F8FB] border-b border-slate-200 px-6 py-4 flex items-center justify-between">
            <div>
                <h1 class="text-base font-bold text-slate-900">Clinic Portal Sign In</h1>
                <p class="text-xs text-slate-500 mt-0.5">Daily Register · Tooth Chart · Prescriptions · Follow-Ups</p>
            </div>
            <div class="w-10 h-10 rounded-md bg-white border border-slate-200 flex items-center justify-center text-primary-600 shadow-2xs">
                <i class="fas fa-user-shield"></i>
            </div>
        </div>

        <div class="p-6">
            @if($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 rounded-md p-3 flex items-center gap-2.5 text-xs text-red-700 font-medium">
                    <i class="fas fa-circle-exclamation text-red-600"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">Operator Email / ID</label>
                    <div class="relative">
                        <i class="fas fa-user text-slate-400 text-xs absolute left-3 top-1/2 -translate-y-1/2"></i>
                        <input type="email" name="email" id="email" x-model="email" required autofocus
                               class="w-full bg-white border border-slate-300 text-slate-900 rounded-md pl-9 pr-3 py-2 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-600 outline-none transition"
                               placeholder="admin@dentadesk.com">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">Password</label>
                    <div class="relative">
                        <i class="fas fa-key text-slate-400 text-xs absolute left-3 top-1/2 -translate-y-1/2"></i>
                        <input :type="showPass ? 'text' : 'password'" name="password" id="password" x-model="password" required
                               class="w-full bg-white border border-slate-300 text-slate-900 rounded-md pl-9 pr-9 py-2 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-600 outline-none transition"
                               placeholder="Enter password">
                        <button type="button" @click="showPass = !showPass" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-xs">
                            <i class="fas" :class="showPass ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
                        <input id="remember_me" type="checkbox" name="remember" class="w-3.5 h-3.5 rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                        <span class="text-xs text-slate-600">Keep session active</span>
                    </label>
                    @if(Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-xs text-primary-600 hover:underline font-medium">Reset Password</a>
                    @endif
                </div>

                <button type="submit"
                        class="w-full bg-primary-600 hover:bg-primary-700 text-white font-semibold rounded-md px-5 py-2.5 text-xs sm:text-sm transition flex items-center justify-center gap-2 shadow-xs">
                    <i class="fas fa-right-to-bracket text-xs"></i>
                    Open Clinic Workspace
                </button>
            </form>

            @if(app()->isLocal())
                <div class="mt-5 pt-4 border-t border-slate-200">
                    <p class="text-[10px] font-mono font-semibold uppercase tracking-wider text-slate-500 mb-2">Quick Fill Demo Credentials</p>
                    <div class="grid grid-cols-3 gap-2">
                        <button type="button" @click="email='admin@dentadesk.com'; password='password'" class="text-xs bg-slate-100 hover:bg-primary-50 hover:text-primary-700 hover:border-primary-300 text-slate-700 py-1.5 rounded font-medium transition border border-slate-200">Admin</button>
                        <button type="button" @click="email='doctor@dentadesk.com'; password='password'" class="text-xs bg-slate-100 hover:bg-primary-50 hover:text-primary-700 hover:border-primary-300 text-slate-700 py-1.5 rounded font-medium transition border border-slate-200">Doctor</button>
                        <button type="button" @click="email='reception@dentadesk.com'; password='password'" class="text-xs bg-slate-100 hover:bg-primary-50 hover:text-primary-700 hover:border-primary-300 text-slate-700 py-1.5 rounded font-medium transition border border-slate-200">Reception</button>
                    </div>
                </div>
            @endif
        </div>

        {{-- Dialog Status Bar --}}
        <div class="bg-[#F1F5F9] border-t border-slate-200 px-6 py-2.5 flex items-center justify-between text-[11px] text-slate-500">
            <a href="{{ route('home') }}" class="hover:text-primary-700 font-medium inline-flex items-center gap-1">
                <i class="fas fa-arrow-left text-[9px]"></i> Public Clinic Website
            </a>
            <span class="font-mono">Dhaka Chamber</span>
        </div>
    </div>

</body>
</html>
