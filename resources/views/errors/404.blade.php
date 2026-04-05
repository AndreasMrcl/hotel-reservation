<!DOCTYPE html>
<html lang="id">
<head>
    <title>404 — Halaman Tidak Ditemukan</title>
    @include('layout.head')
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-6">
    <div class="text-center max-w-md">
        <div class="w-20 h-20 rounded-2xl mx-auto mb-6 flex items-center justify-center" style="background: linear-gradient(135deg, #3E2723, #5D4037);">
            <i class="fas fa-door-closed text-amber-400 text-3xl"></i>
        </div>
        <h1 class="text-6xl font-bold text-gray-800 mb-2">404</h1>
        <p class="text-lg font-semibold text-gray-600 mb-2">Kamar Tidak Ditemukan</p>
        <p class="text-sm text-gray-400 mb-8">Maaf, halaman yang Anda cari tidak tersedia atau sudah dipindahkan.</p>
        <a href="{{ route('dashboard') }}"
            class="inline-flex items-center gap-2 px-6 py-2.5 bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold rounded-xl shadow-sm shadow-amber-200 transition-all duration-200">
            <i class="fas fa-arrow-left text-xs"></i>
            Kembali ke Dashboard
        </a>
    </div>
</body>
</html>
