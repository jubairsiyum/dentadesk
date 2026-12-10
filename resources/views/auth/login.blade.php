<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Staff Portal Login — DentaDesk Dental Care</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0fdfa', 100: '#ccfbf1', 200: '#99f6e4', 300: '#5eead4',
                            400: '#2dd4bf', 500: '#14b8a6', 600: '#0d9488', 700: '#0f766e',
                            800: '#115e59', 900: '#134e4a',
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
</head>
<body class="font-sans antialiased bg-slate-950" x-data="{ showPass: false, email: @js(old('email', '')), password: '' }">
    <div class="min-h-screen flex">
        {{-- Left Panel — Clinical Brand --}}
        <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-primary-800 via-primary-900 to-slate-950"></div>
            <div class="absolute inset-0 opacity-15" style="background-image: url('https://images.unsplash.com/photo-1606811971618-4486d14f3f99?w=1200&q=80'); background-size: cover; background-position: center;"></div>

            <div class="relative z-10 flex flex-col justify-between p-12 w-full">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-white/15 backdrop-blur-md rounded-xl flex items-center justify-center border border-white/15">
                        <i class="fas fa-tooth text-white text-xl"></i>
                    </div>
                    <div class="flex flex-col leading-none gap-1">
                        <span class="text-xl font-extrabold text-white tracking-wide">DENTADESK</span>
                        <span class="text-[10px] font-semibold text-primary-300 uppercase tracking-[0.28em]">Dental Care · BD</span>
                    </div>
                </a>

                <div class="max-w-md">
                    <span class="inline-block text-xs font-bold uppercase tracking-widest text-primary-300 bg-white/10 px-3 py-1 rounded-full mb-4">Clinical Management Portal</span>
                    <h1 class="text-4xl font-display font-bold text-white leading-tight mb-4">
                        Streamlined Care for <span class="text-primary-300">Doctors & Staff</span>
                    </h1>
                    <p class="text-slate-300 text-base leading-relaxed">
                        Access patient tooth charts, rotary RCT records, printable Bangladeshi prescriptions, BDT billing (bKash/Nagad/Cash), and daily appointments from one secure workspace.
                    </p>
                </div>

                <div class="flex items-center gap-6 text-slate-400 text-xs font-medium">
                    <span class="flex items-center gap-2"><i class="fas fa-shield-halved text-primary-400"></i> Encrypted Sessions</span>
                    <span class="flex items-center gap-2"><i class="fas fa-location-dot text-primary-400"></i> Jamalpur, Bangladesh</span>
                </div>
            </div>
        </div>

        {{-- Right Panel — Sign In --}}
        <div class="flex-1 flex items-center justify-center p-6 sm:p-12">
            <div class="w-full max-w-md">
                <div class="lg:hidden flex items-center gap-3 mb-8">
                    <div class="w-11 h-11 bg-primary-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-tooth text-white text-lg"></i>
                    </div>
                    <div class="flex flex-col leading-none gap-1">
                        <span class="text-lg font-extrabold text-white tracking-wide">DENTADESK</span>
                        <span class="text-[9px] font-semibold text-primary-400 uppercase tracking-[0.26em]">Dental Care · BD</span>
                    </div>
                </div>

                <div class="mb-7">
                    <h2 class="text-2xl font-bold text-white mb-1.5">Staff Sign In</h2>
                    <p class="text-slate-400 text-sm">Enter your clinic credentials to open the admin panel.</p>
                </div>

                @if($errors->any())
                    <div class="mb-5 bg-red-500/10 border border-red-500/25 rounded-xl p-4 flex items-center gap-3">
                        <i class="fas fa-circle-exclamation text-red-400"></i>
                        <span class="text-red-300 text-sm">{{ $errors->first() }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-300 mb-1.5">Email Address</label>
                        <div class="relative">
                            <i class="fas fa-envelope text-slate-500 text-xs absolute left-4 top-1/2 -translate-y-1/2"></i>
                            <input type="email" name="email" id="email" x-model="email" required autofocus
                                   class="w-full bg-slate-900 border border-slate-700 text-white rounded-xl pl-11 pr-4 py-3 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition placeholder-slate-500"
                                   placeholder="admin@dentadesk.com">
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold text-slate-300 mb-1.5">Password</label>
                        <div class="relative">
                            <i class="fas fa-lock text-slate-500 text-xs absolute left-4 top-1/2 -translate-y-1/2"></i>
                            <input :type="showPass ? 'text' : 'password'" name="password" id="password" x-model="password" required
                                   class="w-full bg-slate-900 border border-slate-700 text-white rounded-xl pl-11 pr-11 py-3 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition placeholder-slate-500"
                                   placeholder="Enter your password">
                            <button type="button" @click="showPass = !showPass" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white text-xs">
                                <i class="fas" :class="showPass ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
                            <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-600 bg-slate-800 text-primary-500 focus:ring-primary-500">
                            <span class="text-xs text-slate-400">Remember me</span>
                        </label>
                        @if(Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-xs text-primary-400 hover:text-primary-300 font-medium">Forgot password?</a>
                        @endif
                    </div>

                    <button type="submit"
                            class="w-full bg-primary-600 hover:bg-primary-500 text-white font-bold rounded-xl px-6 py-3.5 text-sm transition flex items-center justify-center gap-2 shadow-lg shadow-primary-900/40">
                        <i class="fas fa-right-to-bracket text-xs"></i>
                        Sign In to Dashboard
                    </button>
                </form>

                @if(app()->isLocal())
                    <div class="mt-6 p-4 rounded-xl bg-slate-900/80 border border-slate-800">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2.5">Quick Fill Demo Staff Accounts</p>
                        <div class="grid grid-cols-3 gap-2">
                            <button type="button" @click="email='admin@dentadesk.com'; password='password'" class="text-xs bg-slate-800 hover:bg-primary-600/20 hover:text-primary-300 text-slate-300 py-2 rounded-lg font-semibold transition border border-slate-700">Admin</button>
                            <button type="button" @click="email='doctor@dentadesk.com'; password='password'" class="text-xs bg-slate-800 hover:bg-primary-600/20 hover:text-primary-300 text-slate-300 py-2 rounded-lg font-semibold transition border border-slate-700">Doctor</button>
                            <button type="button" @click="email='reception@dentadesk.com'; password='password'" class="text-xs bg-slate-800 hover:bg-primary-600/20 hover:text-primary-300 text-slate-300 py-2 rounded-lg font-semibold transition border border-slate-700">Reception</button>
                        </div>
                    </div>
                @endif

                <div class="mt-7 text-center">
                    <a href="{{ route('home') }}" class="text-xs text-slate-500 hover:text-slate-300 transition inline-flex items-center gap-1.5">
                        <i class="fas fa-arrow-left text-[10px]"></i> Back to DentaDesk Website
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
