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
            background: linear-gradient(135deg, #0756A5 0%, #1674C8 55%, #3997DE 100%);
            min-height: 100vh;
        }
        .login-brand { background: linear-gradient(135deg, #EAF4FD 0%, #F0FBFF 50%, #E0E7FF 100%); }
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
        @keyframes heroToothWaveLeft {
            0%, 22%, 66%, 100% { transform: rotate(0deg); }
            24%, 32%, 40% { transform: rotate(18deg); }
            28%, 36%, 44% { transform: rotate(-12deg); }
            52% { transform: rotate(10deg); }
            62% { transform: rotate(0deg); }
        }
        .hero-tooth-float { animation: heroToothFloat 7s ease-in-out infinite; transform-origin: center; }
        .hero-tooth-wave-left { animation: heroToothWaveLeft 7s ease-in-out infinite; transform-box: view-box; transform-origin: 90px 215px; }
        .hero-tooth-hi { opacity: 0; animation: heroToothHi 7s ease-in-out infinite; transform-box: fill-box; transform-origin: center; }
        .hero-tooth-sparkle { animation: heroToothSparkle 2.8s ease-in-out infinite; transform-origin: center; }
        .hero-tooth-sparkle-delay { animation-delay: 1.2s; }
        @media (prefers-reduced-motion: reduce) {
            .hero-tooth-float, .hero-tooth-wave-left, .hero-tooth-hi, .hero-tooth-sparkle { animation: none !important; }
            .hero-tooth-mouth animate { display: none; }
        }
    </style>
</head>
<body class="font-sans antialiased text-slate-800 min-h-screen flex items-center justify-center p-6 lg:p-12" x-data="{ showPass: false, email: @js(old('email', '')), password: '' }">
    @include('components.tooth-loader')

    <div class="w-full max-w-6xl grid grid-cols-1 lg:grid-cols-2 items-center gap-10 lg:gap-16">
        {{-- Left: hero tooth mascot --}}
        <div class="hidden lg:flex items-center justify-center" role="img" aria-label="A smiling tooth mascot appears, waves hello, and fades out every few seconds">
            <svg class="relative z-10 h-auto w-full max-w-lg overflow-visible" viewBox="0 0 400 400" aria-hidden="true">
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
                    <g class="hero-tooth-wave-left">
                        <path d="M92 215C78 203 66 193 60 182" fill="none" stroke="#DCEEFF" stroke-width="10" stroke-linecap="round" />
                        <circle cx="57" cy="179" r="9" fill="#FFFFFF" />
                    </g>
                    <path d="M312 215C328 222 332 235 324 244" fill="none" stroke="#DCEEFF" stroke-width="10" stroke-linecap="round" />
                    <circle cx="323" cy="246" r="8" fill="#FFFFFF" />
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

        {{-- Right: login card --}}
        <div class="w-full max-w-lg mx-auto bg-white rounded-2xl shadow-2xl shadow-blue-900/15 overflow-hidden">
            {{-- Brand Header --}}
            <div class="login-brand relative px-8 pt-6 pb-6 text-center text-slate-900 border-b border-blue-100">
                <div class="relative z-10 mx-auto w-12 h-12 bg-[#1674C8] text-white flex items-center justify-center shadow-lg">
                    <i class="fas fa-tooth text-xl"></i>
                </div>
                <p class="relative z-10 mt-3 text-sm font-extrabold tracking-[0.2em] text-[#155D9F]">DENTADESK</p>
                <p class="relative z-10 text-[10px] font-mono uppercase tracking-widest text-slate-500 mt-0.5">Clinical Suite</p>
                <h1 class="relative z-10 mt-4 text-2xl font-extrabold tracking-tight text-slate-900">Clinic Portal Sign In</h1>
                <div class="relative z-10 mt-2 flex flex-wrap justify-center gap-x-3 gap-y-1 text-[11px] text-slate-600">
                    <span>Daily Register</span>
                    <span>Tooth Chart</span>
                    <span>Prescriptions</span>
                    <span>Follow-Ups</span>
                </div>
            </div>

            <div class="p-8">
                @if($errors->any())
                    <div class="mb-4 bg-red-50 border border-red-300 border-l-4 p-3 flex items-center gap-2.5 text-xs text-red-700 font-medium">
                        <i class="fas fa-circle-exclamation text-red-600"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-bold text-slate-800 mb-2">Username / Email</label>
                        <div class="flex border-2 border-slate-300 focus-within:border-[#1674C8] focus-within:ring-4 focus-within:ring-blue-500/20 transition">
                            <span class="w-12 flex-shrink-0 bg-[#1674C8] flex items-center justify-center text-white">
                                <i class="fas fa-user text-sm"></i>
                            </span>
                            <input type="email" name="email" id="email" x-model="email" required autofocus
                                   class="w-full bg-white text-slate-900 px-4 py-3.5 text-base outline-none"
                                   placeholder="admin@dentadesk.com">
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-bold text-slate-800 mb-2">Password</label>
                        <div class="flex border-2 border-slate-300 focus-within:border-[#1674C8] focus-within:ring-4 focus-within:ring-blue-500/20 transition">
                            <span class="w-12 flex-shrink-0 bg-[#1674C8] flex items-center justify-center text-white">
                                <i class="fas fa-key text-sm"></i>
                            </span>
                            <input :type="showPass ? 'text' : 'password'" name="password" id="password" x-model="password" required
                                   class="w-full bg-white text-slate-900 px-4 py-3.5 text-base outline-none"
                                   placeholder="Enter password">
                            <button type="button" @click="showPass = !showPass" class="px-3 flex-shrink-0 text-slate-400 hover:text-[#1674C8] transition" aria-label="Toggle password visibility">
                                <i class="fas" :class="showPass ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
                            <input id="remember_me" type="checkbox" name="remember" class="w-3.5 h-3.5 border-slate-300 text-[#1674C8] focus:ring-[#1674C8]">
                            <span class="text-xs text-slate-600">Keep session active</span>
                        </label>
                        @if(Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-xs text-[#1674C8] hover:underline font-semibold">Reset Password</a>
                        @endif
                    </div>

                    <button type="submit"
                            class="w-full bg-gradient-to-r from-[#0756A5] to-[#3997DE] hover:from-[#064A8F] hover:to-[#1674C8] text-white font-bold px-5 py-3 text-sm transition flex items-center justify-center gap-2 shadow-lg shadow-blue-900/20">
                        Login
                    </button>
                </form>

                @if(app()->isLocal())
                    <div class="mt-6 pt-4 border-t border-slate-200">
                        <p class="text-[10px] font-mono font-bold uppercase tracking-wider text-slate-500 mb-2 text-center">Quick Fill Demo Credentials</p>
                        <div class="grid grid-cols-3 gap-2">
                            <button type="button" @click="email='admin@dentadesk.com'; password='password'" class="text-xs bg-violet-600 hover:bg-violet-700 text-white py-2 font-semibold transition shadow-sm">Admin</button>
                            <button type="button" @click="email='doctor@dentadesk.com'; password='password'" class="text-xs bg-emerald-600 hover:bg-emerald-700 text-white py-2 font-semibold transition shadow-sm">Doctor</button>
                            <button type="button" @click="email='reception@dentadesk.com'; password='password'" class="text-xs bg-amber-400 hover:bg-amber-500 text-slate-900 py-2 font-semibold transition shadow-sm">Reception</button>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Status Bar --}}
            <div class="bg-gradient-to-r from-sky-100 via-cyan-50 to-indigo-100 border-t border-blue-200 px-6 py-2.5 flex items-center justify-center text-[11px]">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1 font-semibold text-[#1674C8] hover:text-[#0D5EA8]">
                    <i class="fas fa-arrow-left text-[9px]"></i> Public Clinic Website
                </a>
            </div>
        </div>
    </div>

</body>
</html>
