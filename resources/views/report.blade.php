<!DOCTYPE html>
<html lang="id">
<head>
    <title>Laporan — Hotel Louis Kienne</title>
    @include('layout.head')
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-gray-50 min-h-screen">

    @include('layout.sidebar')

    <div class="lg:ml-64 min-h-screen flex flex-col">
        @section('page-title', 'Laporan')
        @section('page-subtitle', 'Lihat & generate laporan hotel')
        @include('layout.navbar')

        <main class="flex-1 p-4 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Daftar Laporan</h3>
                    <p class="text-xs text-gray-400">Laporan otomatis & manual</p>
                </div>
                <div class="flex gap-2">
                    <x-button color="green" icon="fas fa-chart-bar" onclick="openModal('okupansiModal')">
                        Generate Okupansi
                    </x-button>
                </div>
            </div>

            {{-- Quick Report Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
                <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center">
                            <i class="fas fa-calendar-alt text-blue-500"></i>
                        </div>
                        <div>
                            <p class="text-[10px] text-gray-400 uppercase font-semibold">Reservasi Bulan Ini</p>
                            <p class="text-xl font-bold text-gray-800">{{ $reservasiBulanIni ?? 0 }}</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center">
                            <i class="fas fa-money-bill-wave text-emerald-500"></i>
                        </div>
                        <div>
                            <p class="text-[10px] text-gray-400 uppercase font-semibold">Pendapatan Bulan Ini</p>
                            <p class="text-xl font-bold text-gray-800">Rp {{ number_format($pendapatanBulanIni ?? 0, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center">
                            <i class="fas fa-percentage text-amber-500"></i>
                        </div>
                        <div>
                            <p class="text-[10px] text-gray-400 uppercase font-semibold">Okupansi Rata-rata</p>
                            <p class="text-xl font-bold text-gray-800">{{ $avgOkupansi ?? 0 }}%</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Reports Table --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table id="reportTable" class="w-full text-sm">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-100">
                                <th class="text-left py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase">ID</th>
                                <th class="text-left py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase">Tipe</th>
                                <th class="text-left py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase hidden sm:table-cell">Dibuat Oleh</th>
                                <th class="text-left py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase">Tanggal</th>
                                <th class="text-left py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase hidden md:table-cell">Isi</th>
                                <th class="text-center py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reports ?? [] as $report)
                            <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition">
                                <td class="py-3 px-4 text-xs font-mono text-gray-500">#{{ $report->id }}</td>
                                <td class="py-3 px-4">
                                    <span class="px-2 py-0.5 text-[10px] font-semibold rounded-full capitalize
                                        {{ $report->tipe_laporan === 'okupansi' ? 'bg-blue-50 text-blue-600' : '' }}
                                        {{ $report->tipe_laporan === 'pendapatan' ? 'bg-emerald-50 text-emerald-600' : '' }}
                                        {{ $report->tipe_laporan === 'reservasi' ? 'bg-amber-50 text-amber-600' : '' }}
                                        {{ $report->tipe_laporan === 'umum' ? 'bg-gray-100 text-gray-600' : '' }}
                                    ">{{ $report->tipe_laporan }}</span>
                                </td>
                                <td class="py-3 px-4 text-xs text-gray-600 hidden sm:table-cell">{{ $report->user->name ?? '-' }}</td>
                                <td class="py-3 px-4 text-xs text-gray-500">{{ \Carbon\Carbon::parse($report->tgl_laporan)->format('d M Y') }}</td>
                                <td class="py-3 px-4 text-xs text-gray-500 hidden md:table-cell max-w-xs truncate">{{ Str::limit($report->isi_laporan, 80) }}</td>
                                <td class="py-3 px-4 text-center">
                                    <button onclick='viewReport(@json($report))' class="p-1.5 rounded-lg hover:bg-blue-50 text-blue-600 transition" title="Lihat Detail">
                                        <i class="fas fa-eye text-xs"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    {{-- Generate Okupansi Modal --}}
    <div id="okupansiModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 backdrop-blur-sm p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md">
            <div class="flex items-center justify-between p-5 border-b border-gray-100">
                <h3 class="text-base font-bold text-gray-800">Generate Laporan Okupansi</h3>
                <button onclick="closeModal('okupansiModal')" class="p-1 rounded-lg hover:bg-gray-100 transition"><i class="fas fa-times text-gray-400"></i></button>
            </div>
            <form action="{{ route('generateOkupansi') }}" method="POST" onsubmit="showLoading()">
                @csrf
                <div class="p-5 space-y-4">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Bulan</label>
                            <select name="bulan" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none">
                                @for($i = 1; $i <= 12; $i++)
                                <option value="{{ $i }}" {{ $i == date('m') ? 'selected' : '' }}>{{ DateTime::createFromFormat('!m', $i)->format('F') }}</option>
                                @endfor
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tahun</label>
                            <input type="number" name="tahun" value="{{ date('Y') }}" min="2020" max="2030" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none">
                        </div>
                    </div>
                    <div class="bg-blue-50 rounded-xl p-3">
                        <p class="text-[11px] text-blue-600"><i class="fas fa-info-circle mr-1"></i> Laporan okupansi akan dihitung berdasarkan jumlah kamar terisi dibandingkan total kamar pada bulan yang dipilih.</p>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-2 p-5 border-t border-gray-100">
                    <x-button type="button" color="gray" onclick="closeModal('okupansiModal')">Batal</x-button>
                    <x-button type="submit" color="green" icon="fas fa-chart-bar">Generate</x-button>
                </div>
            </form>
        </div>
    </div>

    {{-- View Report Modal --}}
    <div id="viewReportModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 backdrop-blur-sm p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg max-h-[80vh] overflow-y-auto">
            <div class="flex items-center justify-between p-5 border-b border-gray-100">
                <h3 class="text-base font-bold text-gray-800">Detail Laporan</h3>
                <button onclick="closeModal('viewReportModal')" class="p-1 rounded-lg hover:bg-gray-100 transition"><i class="fas fa-times text-gray-400"></i></button>
            </div>
            <div class="p-5">
                <div class="space-y-3">
                    <div>
                        <p class="text-[10px] text-gray-400 uppercase font-semibold">Tipe Laporan</p>
                        <p id="view_tipe" class="text-sm text-gray-800 font-semibold capitalize"></p>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-400 uppercase font-semibold">Tanggal</p>
                        <p id="view_tanggal" class="text-sm text-gray-800"></p>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-400 uppercase font-semibold">Isi Laporan</p>
                        <div id="view_isi" class="text-sm text-gray-700 bg-gray-50 rounded-xl p-4 mt-1 whitespace-pre-wrap"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('layout.loading')
    @include('sweetalert::alert')

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
    $(document).ready(function() {
        $('#reportTable').DataTable({
            pageLength: 15,
            language: { search: "Cari:", lengthMenu: "Tampilkan _MENU_ data", info: "Menampilkan _START_ - _END_ dari _TOTAL_ data", paginate: { previous: "←", next: "→" }, emptyTable: "Belum ada laporan" },
            order: [[0, 'desc']],
            columnDefs: [{ orderable: false, targets: -1 }]
        });
    });

    function openModal(id) { document.getElementById(id).classList.remove('hidden'); document.getElementById(id).classList.add('flex'); }
    function closeModal(id) { document.getElementById(id).classList.add('hidden'); document.getElementById(id).classList.remove('flex'); }

    function viewReport(report) {
        document.getElementById('view_tipe').textContent = report.tipe_laporan;
        document.getElementById('view_tanggal').textContent = report.tgl_laporan;
        document.getElementById('view_isi').textContent = report.isi_laporan;
        openModal('viewReportModal');
    }

    document.querySelectorAll('[id$="Modal"]').forEach(modal => { modal.addEventListener('click', function(e) { if (e.target === this) closeModal(this.id); }); });
    </script>

    @vite('resources/js/app.js')
</body>
</html>
