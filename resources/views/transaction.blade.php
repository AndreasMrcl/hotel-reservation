<!DOCTYPE html>
<html lang="id">
<head>
    <title>Transaksi — Hotel Louis Kienne</title>
    @include('layout.head')
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-gray-50 min-h-screen">

    @include('layout.sidebar')

    <div class="lg:ml-64 min-h-screen flex flex-col">
        @section('page-title', 'Kelola Transaksi')
        @section('page-subtitle', 'Manajemen pembayaran & transaksi tamu')
        @include('layout.navbar')

        <main class="flex-1 p-4 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Daftar Transaksi</h3>
                    <p class="text-xs text-gray-400">Kelola semua transaksi pembayaran</p>
                </div>
                <x-button color="amber" icon="fas fa-plus" onclick="openModal('addModal')">
                    Tambah Transaksi
                </x-button>
            </div>

            {{-- Table --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table id="transactionTable" class="w-full text-sm">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-100">
                                <th class="text-left py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase">ID</th>
                                <th class="text-left py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase">Reservasi</th>
                                <th class="text-left py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase hidden sm:table-cell">Tamu</th>
                                <th class="text-left py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase">Jumlah</th>
                                <th class="text-left py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase hidden md:table-cell">Metode</th>
                                <th class="text-left py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase hidden md:table-cell">Tanggal</th>
                                <th class="text-left py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase">Status</th>
                                <th class="text-center py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transactions ?? [] as $trx)
                            <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition">
                                <td class="py-3 px-4 text-xs font-mono text-gray-500">#{{ $trx->id }}</td>
                                <td class="py-3 px-4 text-xs font-mono font-semibold text-amber-700">{{ $trx->reservation->kode_reservasi ?? '-' }}</td>
                                <td class="py-3 px-4 text-xs text-gray-600 hidden sm:table-cell">{{ $trx->reservation->nama_tamu ?? '-' }}</td>
                                <td class="py-3 px-4 text-xs font-semibold text-gray-800">Rp {{ number_format($trx->jumlah_bayar, 0, ',', '.') }}</td>
                                <td class="py-3 px-4 text-xs text-gray-500 capitalize hidden md:table-cell">{{ str_replace('_', ' ', $trx->metode_pembayaran) }}</td>
                                <td class="py-3 px-4 text-xs text-gray-500 hidden md:table-cell">{{ \Carbon\Carbon::parse($trx->tgl_transaksi)->format('d M Y') }}</td>
                                <td class="py-3 px-4">{!! $trx->status_badge !!}</td>
                                <td class="py-3 px-4 text-center">
                                    <div class="flex items-center justify-center gap-1">
                                        <button onclick='openEditTransaction(@json($trx))' class="p-1.5 rounded-lg hover:bg-amber-50 text-amber-600 transition" title="Edit">
                                            <i class="fas fa-pen text-xs"></i>
                                        </button>
                                        <button onclick="confirmDelete({{ $trx->id }})" class="p-1.5 rounded-lg hover:bg-red-50 text-red-500 transition" title="Hapus">
                                            <i class="fas fa-trash text-xs"></i>
                                        </button>
                                        <form id="delete-form-{{ $trx->id }}" action="{{ route('delTransaction', $trx->id) }}" method="POST" class="hidden">
                                            @csrf @method('DELETE')
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    {{-- Add Modal --}}
    <div id="addModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 backdrop-blur-sm p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between p-5 border-b border-gray-100">
                <h3 class="text-base font-bold text-gray-800">Tambah Transaksi</h3>
                <button onclick="closeModal('addModal')" class="p-1 rounded-lg hover:bg-gray-100 transition"><i class="fas fa-times text-gray-400"></i></button>
            </div>
            <form action="{{ route('postTransaction') }}" method="POST" onsubmit="showLoading()">
                @csrf
                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Reservasi</label>
                        <select name="reservation_id" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none">
                            <option value="">Pilih Reservasi</option>
                            @foreach($reservations ?? [] as $rsv)
                            <option value="{{ $rsv->id }}">{{ $rsv->kode_reservasi }} — {{ $rsv->nama_tamu }} (Rp {{ number_format($rsv->total_harga, 0, ',', '.') }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jumlah Bayar (Rp)</label>
                        <input type="number" name="jumlah_bayar" min="0" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none" placeholder="500000">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Metode Pembayaran</label>
                            <select name="metode_pembayaran" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none">
                                <option value="cash">Cash</option>
                                <option value="transfer_bank">Transfer Bank</option>
                                <option value="kartu_kredit">Kartu Kredit</option>
                                <option value="kartu_debit">Kartu Debit</option>
                                <option value="e_wallet">E-Wallet</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal Transaksi</label>
                            <input type="date" name="tgl_transaksi" value="{{ date('Y-m-d') }}" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Status Pembayaran</label>
                        <select name="status_pembayaran" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none">
                            <option value="pending">Pending</option>
                            <option value="lunas">Lunas</option>
                            <option value="dp">Down Payment (DP)</option>
                            <option value="refund">Refund</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Keterangan (Opsional)</label>
                        <textarea name="keterangan" rows="2" class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none resize-none" placeholder="Catatan transaksi..."></textarea>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-2 p-5 border-t border-gray-100">
                    <x-button type="button" color="gray" onclick="closeModal('addModal')">Batal</x-button>
                    <x-button type="submit" color="amber" icon="fas fa-save">Simpan</x-button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit Modal --}}
    <div id="editModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 backdrop-blur-sm p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between p-5 border-b border-gray-100">
                <h3 class="text-base font-bold text-gray-800">Edit Transaksi</h3>
                <button onclick="closeModal('editModal')" class="p-1 rounded-lg hover:bg-gray-100 transition"><i class="fas fa-times text-gray-400"></i></button>
            </div>
            <form id="editTransactionForm" method="POST" onsubmit="showLoading()">
                @csrf @method('PUT')
                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Reservasi</label>
                        <select name="reservation_id" id="edit_trx_reservation_id" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none">
                            @foreach($reservations ?? [] as $rsv)
                            <option value="{{ $rsv->id }}">{{ $rsv->kode_reservasi }} — {{ $rsv->nama_tamu }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jumlah Bayar (Rp)</label>
                        <input type="number" name="jumlah_bayar" id="edit_trx_jumlah_bayar" min="0" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Metode Pembayaran</label>
                            <select name="metode_pembayaran" id="edit_trx_metode" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none">
                                <option value="cash">Cash</option>
                                <option value="transfer_bank">Transfer Bank</option>
                                <option value="kartu_kredit">Kartu Kredit</option>
                                <option value="kartu_debit">Kartu Debit</option>
                                <option value="e_wallet">E-Wallet</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal</label>
                            <input type="date" name="tgl_transaksi" id="edit_trx_tgl" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Status Pembayaran</label>
                        <select name="status_pembayaran" id="edit_trx_status" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none">
                            <option value="pending">Pending</option>
                            <option value="lunas">Lunas</option>
                            <option value="dp">Down Payment (DP)</option>
                            <option value="refund">Refund</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Keterangan</label>
                        <textarea name="keterangan" id="edit_trx_keterangan" rows="2" class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none resize-none"></textarea>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-2 p-5 border-t border-gray-100">
                    <x-button type="button" color="gray" onclick="closeModal('editModal')">Batal</x-button>
                    <x-button type="submit" color="amber" icon="fas fa-save">Update</x-button>
                </div>
            </form>
        </div>
    </div>

    @include('layout.loading')
    @include('sweetalert::alert')

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
    $(document).ready(function() {
        $('#transactionTable').DataTable({
            pageLength: 15,
            language: { search: "Cari:", lengthMenu: "Tampilkan _MENU_ data", info: "Menampilkan _START_ - _END_ dari _TOTAL_ data", paginate: { previous: "←", next: "→" }, emptyTable: "Tidak ada data transaksi" },
            order: [[0, 'desc']],
            columnDefs: [{ orderable: false, targets: -1 }]
        });
    });

    function openModal(id) { const el = document.getElementById(id); el.classList.remove('hidden'); el.classList.add('flex'); }
    function closeModal(id) { const el = document.getElementById(id); el.classList.add('hidden'); el.classList.remove('flex'); }

    function openEditTransaction(trx) {
        document.getElementById('editTransactionForm').action = '/transaction/' + trx.id + '/update';
        document.getElementById('edit_trx_reservation_id').value = trx.reservation_id;
        document.getElementById('edit_trx_jumlah_bayar').value = trx.jumlah_bayar;
        document.getElementById('edit_trx_metode').value = trx.metode_pembayaran;
        document.getElementById('edit_trx_tgl').value = trx.tgl_transaksi;
        document.getElementById('edit_trx_status').value = trx.status_pembayaran;
        document.getElementById('edit_trx_keterangan').value = trx.keterangan || '';
        openModal('editModal');
    }

    function confirmDelete(id) {
        Swal.fire({ title: 'Hapus Transaksi?', text: 'Data yang dihapus tidak dapat dikembalikan!', icon: 'warning', showCancelButton: true, confirmButtonColor: '#D97706', cancelButtonColor: '#6B7280', confirmButtonText: 'Ya, Hapus!', cancelButtonText: 'Batal'
        }).then((result) => { if (result.isConfirmed) { showLoading(); document.getElementById('delete-form-' + id).submit(); } });
    }

    document.querySelectorAll('[id$="Modal"]').forEach(modal => { modal.addEventListener('click', function(e) { if (e.target === this) closeModal(this.id); }); });
    </script>

    @vite('resources/js/app.js')
</body>
</html>
