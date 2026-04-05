<!DOCTYPE html>
<html lang="id">
<head>
    <title>Login — Hotel Louis Kienne</title>
    @include('layout.head')
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="min-h-screen flex">

    {{-- Left: Hero Image --}}
    <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden" style="background: linear-gradient(135deg, #3E2723 0%, #5D4037 50%, #795548 100%);">
        <div class="absolute inset-0 flex flex-col items-center justify-center p-12 text-center">
            <div class="w-20 h-20 rounded-2xl bg-amber-500/20 flex items-center justify-center mb-6">
                <i class="fas fa-hotel text-amber-400 text-4xl"></i>
            </div>
            <h1 class="text-white text-3xl font-bold mb-3">Hotel Louis Kienne</h1>
            <p class="text-amber-400 text-sm font-medium tracking-widest uppercase mb-6">Pandanaran Semarang</p>
            <p class="text-white/60 text-sm max-w-sm leading-relaxed">
                Sistem Informasi Reservasi All-in-One untuk mendukung proses bisnis hotel secara terintegrasi.
            </p>
            <div class="mt-10 flex items-center gap-6 text-white/40 text-xs">
                <div class="flex items-center gap-2"><i class="fas fa-bed"></i><span>164 Kamar</span></div>
                <div class="w-1 h-1 rounded-full bg-white/20"></div>
                <div class="flex items-center gap-2"><i class="fas fa-star"></i><span>Bintang 4</span></div>
                <div class="w-1 h-1 rounded-full bg-white/20"></div>
                <div class="flex items-center gap-2"><i class="fas fa-map-marker-alt"></i><span>Semarang</span></div>
            </div>
        </div>
        {{-- Decorative circles --}}
        <div class="absolute -bottom-20 -left-20 w-64 h-64 rounded-full bg-amber-500/5"></div>
        <div class="absolute -top-10 -right-10 w-48 h-48 rounded-full bg-amber-500/5"></div>
    </div>

    {{-- Right: Login Form --}}
    <div class="w-full lg:w-1/2 flex items-center justify-center p-6 sm:p-12 bg-gray-50">
        <div class="w-full max-w-md">
            {{-- Mobile Logo --}}
            <div class="lg:hidden text-center mb-8">
                <div class="w-14 h-14 rounded-xl bg-amber-600 flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-hotel text-white text-2xl"></i>
                </div>
                <h1 class="text-xl font-bold text-gray-800">Louis Kienne</h1>
                <p class="text-amber-600 text-[10px] tracking-widest uppercase">Pandanaran</p>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                <div class="mb-6">
                    <h2 class="text-xl font-bold text-gray-800">Selamat Datang</h2>
                    <p class="text-sm text-gray-400 mt-1">Masuk ke sistem reservasi hotel</p>
                </div>

                @if(session('error'))
                <div class="mb-4 bg-red-50 border border-red-200 text-red-600 text-xs rounded-xl px-4 py-3 flex items-center gap-2">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>{{ session('error') }}</span>
                </div>
                @endif

                <form method="POST" action="{{ route('signin') }}" onsubmit="showLoading()">
                    @csrf

                    {{-- Email --}}
                    <div class="mb-4">
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Email</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-300">
                                <i class="fas fa-envelope text-sm"></i>
                            </span>
                            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                                class="w-full pl-10 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none transition"
                                placeholder="email@louiskienne.com">
                        </div>
                        @error('email')
                        <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="mb-5">
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Password</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-300">
                                <i class="fas fa-lock text-sm"></i>
                            </span>
                            <input type="password" name="password" id="passwordInput" required
                                class="w-full pl-10 pr-10 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none transition"
                                placeholder="Masukkan password">
                            <button type="button" onclick="togglePassword()" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-300 hover:text-gray-500">
                                <i id="eyeIcon" class="fas fa-eye text-sm"></i>
                            </button>
                        </div>
                        @error('password')
                        <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Submit --}}
                    <button type="submit"
                        class="w-full py-2.5 bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold rounded-xl shadow-sm shadow-amber-200 transition-all duration-200">
                        <i class="fas fa-sign-in-alt mr-2"></i>Masuk
                    </button>
                </form>
            </div>

            <p class="text-center text-[11px] text-gray-300 mt-6">&copy; {{ date('Y') }} Hotel Louis Kienne Pandanaran. All rights reserved.</p>
        </div>
    </div>

    @include('layout.loading')

    <script>
    function togglePassword() {
        const input = document.getElementById('passwordInput');
        const icon = document.getElementById('eyeIcon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }
    </script>

    @vite('resources/js/app.js')
</body>
</html>
