<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard — Hotel Louis Kienne</title>
    @include('layout.head')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-gray-50 min-h-screen">

    @include('layout.sidebar')

    <div class="lg:ml-64 min-h-screen flex flex-col">
        @include('layout.navbar')

        @section('page-title', 'Dashboard')
        @section('page-subtitle', 'Overview performa hotel hari ini')

        <main class="flex-1 p-4 sm:p-6">
            {{-- KPI Cards --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                {{-- Total Kamar --}}
                <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center">
                            <i class="fas fa-door-open text-blue-500"></i>
                        </div>
                        <span class="text-[10px] font-semibold text-blue-500 bg-blue-50 px-2 py-0.5 rounded-full">Total</span>
                    </div>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalKamar ?? 0 }}</p>
                    <p class="text-[11px] text-gray-400 mt-1">Total Kamar</p>
                </div>

                {{-- Kamar Tersedia --}}
                <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center">
                            <i class="fas fa-check-circle text-emerald-500"></i>
                        </div>
                        <span class="text-[10px] font-semibold text-emerald-500 bg-emerald-50 px-2 py-0.5 rounded-full">Tersedia</span>
                    </div>
                    <p class="text-2xl font-bold text-gray-800">{{ $kamarTersedia ?? 0 }}</p>
                    <p class="text-[11px] text-gray-400 mt-1">Kamar Tersedia</p>
                </div>

                {{-- Check-in Hari Ini --}}
                <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center">
                            <i class="fas fa-sign-in-alt text-amber-500"></i>
                        </div>
                        <span class="text-[10px] font-semibold text-amber-500 bg-amber-50 px-2 py-0.5 rounded-full">Masuk</span>
                    </div>
                    <p class="text-2xl font-bold text-gray-800">{{ $checkinHariIni ?? 0 }}</p>
                    <p class="text-[11px] text-gray-400 mt-1">Check-in Hari Ini</p>
                </div>

                {{-- Check-out Hari Ini --}}
                <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center">
                            <i class="fas fa-sign-out-alt text-red-500"></i>
                        </div>
                        <span class="text-[10px] font-semibold text-red-500 bg-red-50 px-2 py-0.5 rounded-full">Keluar</span>
                    </div>
                    <p class="text-2xl font-bold text-gray-800">{{ $checkoutHariIni ?? 0 }}</p>
                    <p class="text-[11px] text-gray-400 mt-1">Check-out Hari Ini</p>
                </div>
            </div>

            {{-- Charts Row --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
                {{-- Occupancy Rate Donut --}}
                <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
                    <h3 class="text-sm font-semibold text-gray-700 mb-4">Tingkat Okupansi</h3>
                    <div class="relative flex items-center justify-center">
                        <canvas id="occupancyChart" width="200" height="200"></canvas>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <p class="text-3xl font-bold text-gray-800">{{ $occupancyRate ?? 0 }}%</p>
                            <p class="text-[10px] text-gray-400">Terisi</p>
                        </div>
                    </div>
                </div>

                {{-- Room Status Breakdown --}}
                <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm lg:col-span-2">
                    <h3 class="text-sm font-semibold text-gray-700 mb-4">Status Kamar</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div class="bg-emerald-50 rounded-xl p-4 text-center">
                            <p class="text-2xl font-bold text-emerald-600">{{ $statusKamar['tersedia'] ?? 0 }}</p>
                            <p class="text-[11px] text-emerald-600/70 font-medium mt-1">Tersedia</p>
                        </div>
                        <div class="bg-blue-50 rounded-xl p-4 text-center">
                            <p class="text-2xl font-bold text-blue-600">{{ $statusKamar['terisi'] ?? 0 }}</p>
                            <p class="text-[11px] text-blue-600/70 font-medium mt-1">Terisi</p>
                        </div>
                        <div class="bg-amber-50 rounded-xl p-4 text-center">
                            <p class="text-2xl font-bold text-amber-600">{{ $statusKamar['maintenance'] ?? 0 }}</p>
                            <p class="text-[11px] text-amber-600/70 font-medium mt-1">Maintenance</p>
                        </div>
                        <div class="bg-purple-50 rounded-xl p-4 text-center">
                            <p class="text-2xl font-bold text-purple-600">{{ $statusKamar['dibersihkan'] ?? 0 }}</p>
                            <p class="text-[11px] text-purple-600/70 font-medium mt-1">Dibersihkan</p>
                        </div>
                    </div>

                    {{-- Room Type Summary --}}
                    <div class="mt-4 pt-4 border-t border-gray-50">
                        <p class="text-xs font-semibold text-gray-500 mb-2">Per Tipe Kamar</p>
                        <div class="space-y-2">
                            @foreach($tipeKamar ?? [] as $tipe => $jumlah)
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-gray-600">{{ $tipe }}</span>
                                <div class="flex items-center gap-2">
                                    <div class="w-24 h-1.5 bg-gray-100 rounded-full overflow-hidden">
                                        <div class="h-full bg-amber-500 rounded-full" style="width: {{ $totalKamar > 0 ? ($jumlah / $totalKamar * 100) : 0 }}%"></div>
                                    </div>
                                    <span class="text-xs font-semibold text-gray-700 w-8 text-right">{{ $jumlah }}</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- Live Reservations Table --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm mb-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-semibold text-gray-700">Reservasi Terbaru</h3>
                    <a href="{{ route('reservation') }}" class="text-xs text-amber-600 hover:text-amber-700 font-semibold">Lihat Semua →</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-gray-100">
                                <th class="text-left py-2.5 px-3 text-[11px] font-semibold text-gray-400 uppercase">Kode</th>
                                <th class="text-left py-2.5 px-3 text-[11px] font-semibold text-gray-400 uppercase">Tamu</th>
                                <th class="text-left py-2.5 px-3 text-[11px] font-semibold text-gray-400 uppercase hidden sm:table-cell">Kamar</th>
                                <th class="text-left py-2.5 px-3 text-[11px] font-semibold text-gray-400 uppercase hidden md:table-cell">Check-in</th>
                                <th class="text-left py-2.5 px-3 text-[11px] font-semibold text-gray-400 uppercase hidden md:table-cell">Check-out</th>
                                <th class="text-left py-2.5 px-3 text-[11px] font-semibold text-gray-400 uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reservasiTerbaru ?? [] as $rsv)
                            <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition">
                                <td class="py-2.5 px-3 text-xs font-mono font-semibold text-amber-700">{{ $rsv->kode_reservasi }}</td>
                                <td class="py-2.5 px-3 text-xs text-gray-700">{{ $rsv->nama_tamu }}</td>
                                <td class="py-2.5 px-3 text-xs text-gray-500 hidden sm:table-cell">{{ $rsv->room->nomor_kamar ?? '-' }}</td>
                                <td class="py-2.5 px-3 text-xs text-gray-500 hidden md:table-cell">{{ \Carbon\Carbon::parse($rsv->tgl_checkin)->format('d M Y') }}</td>
                                <td class="py-2.5 px-3 text-xs text-gray-500 hidden md:table-cell">{{ \Carbon\Carbon::parse($rsv->tgl_checkout)->format('d M Y') }}</td>
                                <td class="py-2.5 px-3">{!! $rsv->status_badge !!}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-xs text-gray-400">
                                    <i class="fas fa-calendar-xmark text-2xl text-gray-200 mb-2 block"></i>
                                    Belum ada reservasi
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Manager Insight (only for owner/manager/supervisor) --}}
            @if(Auth::user()->hasRole(['owner','manager','supervisor']))
            <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
                <h3 class="text-sm font-semibold text-gray-700 mb-4">
                    <i class="fas fa-chart-line text-amber-500 mr-1"></i> Insight Manajemen
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="bg-gradient-to-br from-amber-50 to-amber-100/50 rounded-xl p-4">
                        <p class="text-[10px] text-amber-600/70 font-semibold uppercase tracking-wide">Pendapatan Bulan Ini</p>
                        <p class="text-xl font-bold text-amber-800 mt-1">Rp {{ number_format($pendapatanBulan ?? 0, 0, ',', '.') }}</p>
                    </div>
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100/50 rounded-xl p-4">
                        <p class="text-[10px] text-blue-600/70 font-semibold uppercase tracking-wide">Total Reservasi Bulan Ini</p>
                        <p class="text-xl font-bold text-blue-800 mt-1">{{ $totalReservasiBulan ?? 0 }}</p>
                    </div>
                    <div class="bg-gradient-to-br from-emerald-50 to-emerald-100/50 rounded-xl p-4">
                        <p class="text-[10px] text-emerald-600/70 font-semibold uppercase tracking-wide">Rata-rata Okupansi</p>
                        <p class="text-xl font-bold text-emerald-800 mt-1">{{ $avgOccupancy ?? 0 }}%</p>
                    </div>
                </div>
            </div>
            @endif
        </main>
    </div>

    @include('layout.loading')
    @include('sweetalert::alert')

    <script>
    // Occupancy Donut Chart
    const ctx = document.getElementById('occupancyChart');
    if (ctx) {
        const rate = {{ $occupancyRate ?? 0 }};
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                datasets: [{
                    data: [rate, 100 - rate],
                    backgroundColor: ['#D97706', '#F3F4F6'],
                    borderWidth: 0,
                    cutout: '78%',
                }]
            },
            options: {
                responsive: false,
                plugins: { legend: { display: false }, tooltip: { enabled: false } },
                animation: { animateRotate: true, duration: 1200 }
            }
        });
    }
    </script>

    @vite('resources/js/app.js')
</body>
</html>
