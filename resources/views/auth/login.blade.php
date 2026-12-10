<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Staff Login — DentaDesk Dental Care</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&family=Newsreader:opsz,wght@6..72,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        clinic: { 600: '#296963', 700: '#1f534e', 800: '#1a423f' }
                    },
                    fontFamily: {
                        sans: ['DM Sans', 'system-ui', 'sans-serif'],
                        serif: ['Newsreader', 'Georgia', 'serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#f8f7f4] font-sans antialiased text-stone-800 min-h-screen flex items-center justify-center p-4" x-data="{ showPass: false, email: @js(old('email', '')), password: '' }">
    <div class="w-full max-w-sm">
        <div class="text-center mb-6">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 mb-3">
                <div class="w-9 h-9 bg-clinic-700 rounded-lg flex items-center justify-center">
                    <i class="fas fa-tooth text-white text-sm"></i>
                </div>
                <span class="text-lg font-bold text-stone-900">DentaDesk</span>
            </a>
            <h1 class="font-serif text-2xl text-stone-900">Chamber Staff Sign In</h1>
            <p class="text-xs text-stone-500 mt-1">Patgram Road, Station Bazar, Jamalpur</p>
        </div>

        <div class="bg-white border border-stone-200 rounded-xl p-6 shadow-xs">
            @if($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 rounded-lg px-3.5 py-2.5 text-xs">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-medium text-stone-600 mb-1.5">Email</label>
                    <input type="email" name="email" id="email" x-model="email" required autofocus
                           placeholder="admin@dentadesk.com"
                           class="w-full border border-stone-300 rounded-lg px-3.5 py-2.5 text-sm focus:border-clinic-600 focus:ring-1 focus:ring-clinic-600 outline-none">
                </div>

                <div>
                    <label for="password" class="block text-xs font-medium text-stone-600 mb-1.5">Password</label>
                    <div class="relative">
                        <input :type="showPass ? 'text' : 'password'" name="password" id="password" x-model="password" required
                               placeholder="••••••••"
                               class="w-full border border-stone-300 rounded-lg px-3.5 py-2.5 pr-10 text-sm focus:border-clinic-600 focus:ring-1 focus:ring-clinic-600 outline-none">
                        <button type="button" @click="showPass = !showPass" class="absolute right-3 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-700 text-xs">
                            <i class="fas" :class="showPass ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs">
                    <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer text-stone-600">
                        <input id="remember_me" type="checkbox" name="remember" class="rounded border-stone-300 text-clinic-700 focus:ring-clinic-600">
                        Remember me
                    </label>
                    @if(Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-clinic-700 hover:underline">Forgot password?</a>
                    @endif
                </div>

                <button type="submit" class="w-full bg-clinic-700 hover:bg-clinic-800 text-white font-semibold py-2.5 rounded-lg text-sm transition">
                    Sign In
                </button>
            </form>

            @if(app()->isLocal())
                <div class="mt-5 pt-4 border-t border-stone-200">
                    <p class="text-[11px] text-stone-500 mb-2">Local demo accounts (password: <code class="text-stone-700">password</code>):</p>
                    <div class="grid grid-cols-3 gap-2">
                        <button type="button" @click="email='admin@dentadesk.com'; password='password'" class="text-xs border border-stone-200 hover:bg-stone-50 text-stone-700 py-1.5 rounded-md font-medium">Admin</button>
                        <button type="button" @click="email='doctor@dentadesk.com'; password='password'" class="text-xs border border-stone-200 hover:bg-stone-50 text-stone-700 py-1.5 rounded-md font-medium">Doctor</button>
                        <button type="button" @click="email='reception@dentadesk.com'; password='password'" class="text-xs border border-stone-200 hover:bg-stone-50 text-stone-700 py-1.5 rounded-md font-medium">Reception</button>
                    </div>
                </div>
            @endif
        </div>

        <p class="text-center mt-5">
            <a href="{{ route('home') }}" class="text-xs text-stone-500 hover:text-stone-800">&larr; Back to DentaDesk website</a>
        </p>
    </div>
</body>
</html>
