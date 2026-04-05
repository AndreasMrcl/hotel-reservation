<!DOCTYPE html>
<html lang="id">
<head>
    <title>Reservasi — Hotel Louis Kienne</title>
    @include('layout.head')
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-gray-50 min-h-screen">

    @include('layout.sidebar')

    <div class="lg:ml-64 min-h-screen flex flex-col">
        @section('page-title', 'Kelola Reservasi')
        @section('page-subtitle', 'Manajemen reservasi & booking tamu')
        @include('layout.navbar')

        <main class="flex-1 p-4 sm:p-6">
            {{-- Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Daftar Reservasi</h3>
                    <p class="text-xs text-gray-400">Kelola semua reservasi tamu hotel</p>
                </div>
                <x-button color="amber" icon="fas fa-plus" onclick="openModal('addModal')">
                    Buat Reservasi
                </x-button>
            </div>

            {{-- Filter Tabs --}}
            <div class="flex items-center gap-2 mb-4 overflow-x-auto pb-1">
                <a href="{{ route('reservation') }}" class="px-3 py-1.5 text-xs font-semibold rounded-lg transition {{ !request('status') ? 'bg-amber-600 text-white' : 'bg-white text-gray-500 hover:bg-gray-100 border border-gray-200' }}">Semua</a>
                @foreach(['pending','confirmed','checkin','checkout','cancelled'] as $s)
                <a href="{{ route('reservation', ['status' => $s]) }}" class="px-3 py-1.5 text-xs font-semibold rounded-lg transition capitalize {{ request('status') === $s ? 'bg-amber-600 text-white' : 'bg-white text-gray-500 hover:bg-gray-100 border border-gray-200' }}">{{ $s }}</a>
                @endforeach
            </div>

            {{-- Table --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table id="reservationTable" class="w-full text-sm">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-100">
                                <th class="text-left py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase">Kode</th>
                                <th class="text-left py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase">Tamu</th>
                                <th class="text-left py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase hidden sm:table-cell">Kamar</th>
                                <th class="text-left py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase hidden md:table-cell">Segmen</th>
                                <th class="text-left py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase">Check-in</th>
                                <th class="text-left py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase hidden md:table-cell">Check-out</th>
                                <th class="text-left py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase hidden lg:table-cell">Total</th>
                                <th class="text-left py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase">Status</th>
                                <th class="text-center py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reservations ?? [] as $rsv)
                            <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition">
                                <td class="py-3 px-4 text-xs font-mono font-semibold text-amber-700">{{ $rsv->kode_reservasi }}</td>
                                <td class="py-3 px-4">
                                    <p class="text-xs font-semibold text-gray-800">{{ $rsv->nama_tamu }}</p>
                                    <p class="text-[10px] text-gray-400">{{ $rsv->no_telepon_tamu }}</p>
                                </td>
                                <td class="py-3 px-4 text-xs text-gray-600 hidden sm:table-cell">{{ $rsv->room->nomor_kamar ?? '-' }}</td>
                                <td class="py-3 px-4 text-xs text-gray-500 hidden md:table-cell capitalize">{{ $rsv->segmen }}</td>
                                <td class="py-3 px-4 text-xs text-gray-600">{{ \Carbon\Carbon::parse($rsv->tgl_checkin)->format('d M Y') }}</td>
                                <td class="py-3 px-4 text-xs text-gray-500 hidden md:table-cell">{{ \Carbon\Carbon::parse($rsv->tgl_checkout)->format('d M Y') }}</td>
                                <td class="py-3 px-4 text-xs font-semibold text-gray-700 hidden lg:table-cell">Rp {{ number_format($rsv->total_harga, 0, ',', '.') }}</td>
                                <td class="py-3 px-4">{!! $rsv->status_badge !!}</td>
                                <td class="py-3 px-4 text-center">
                                    <div class="flex items-center justify-center gap-1">
                                        <button onclick='openEditReservation(@json($rsv))' class="p-1.5 rounded-lg hover:bg-amber-50 text-amber-600 transition" title="Edit">
                                            <i class="fas fa-pen text-xs"></i>
                                        </button>
                                        <button onclick="confirmDelete({{ $rsv->id }})" class="p-1.5 rounded-lg hover:bg-red-50 text-red-500 transition" title="Hapus">
                                            <i class="fas fa-trash text-xs"></i>
                                        </button>
                                        <form id="delete-form-{{ $rsv->id }}" action="{{ route('delReservation', $rsv->id) }}" method="POST" class="hidden">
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
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between p-5 border-b border-gray-100">
                <h3 class="text-base font-bold text-gray-800">Buat Reservasi Baru</h3>
                <button onclick="closeModal('addModal')" class="p-1 rounded-lg hover:bg-gray-100 transition">
                    <i class="fas fa-times text-gray-400"></i>
                </button>
            </div>
            <form action="{{ route('postReservation') }}" method="POST" onsubmit="showLoading()">
                @csrf
                <div class="p-5 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Tamu</label>
                            <input type="text" name="nama_tamu" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none" placeholder="Nama lengkap tamu">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">No. Telepon</label>
                            <input type="text" name="no_telepon_tamu" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none" placeholder="08xxxxxxxxxx">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Email Tamu (Opsional)</label>
                        <input type="email" name="email_tamu" class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none" placeholder="email@contoh.com">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kamar</label>
                            <select name="room_id" id="add_room_id" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none">
                                <option value="">Pilih Kamar</option>
                                @foreach($rooms ?? [] as $room)
                                <option value="{{ $room->id }}" data-harga="{{ $room->harga_per_malam }}">
                                    {{ $room->nomor_kamar }} — {{ $room->tipe_kamar }} ({{ $room->status }})
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Segmen</label>
                            <select name="segmen" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none">
                                <option value="walk-in">Walk-in</option>
                                <option value="online">Online</option>
                                <option value="corporate">Corporate</option>
                                <option value="travel-agent">Travel Agent</option>
                                <option value="government">Government</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal Check-in</label>
                            <input type="date" name="tgl_checkin" id="add_tgl_checkin" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal Check-out</label>
                            <input type="date" name="tgl_checkout" id="add_tgl_checkout" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jumlah Tamu</label>
                        <input type="number" name="jumlah_tamu" min="1" value="1" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none">
                    </div>
                    <div class="bg-amber-50 rounded-xl p-4">
                        <p class="text-xs text-amber-700 font-semibold">Estimasi Total Harga</p>
                        <p id="add_estimasi_harga" class="text-lg font-bold text-amber-800 mt-1">Rp 0</p>
                        <p id="add_detail_harga" class="text-[10px] text-amber-600/70 mt-0.5"></p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Catatan (Opsional)</label>
                        <textarea name="catatan" rows="2" class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none resize-none" placeholder="Permintaan khusus tamu..."></textarea>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-2 p-5 border-t border-gray-100">
                    <x-button type="button" color="gray" onclick="closeModal('addModal')">Batal</x-button>
                    <x-button type="submit" color="amber" icon="fas fa-save">Simpan Reservasi</x-button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit Modal --}}
    <div id="editModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 backdrop-blur-sm p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between p-5 border-b border-gray-100">
                <h3 class="text-base font-bold text-gray-800">Edit Reservasi</h3>
                <button onclick="closeModal('editModal')" class="p-1 rounded-lg hover:bg-gray-100 transition">
                    <i class="fas fa-times text-gray-400"></i>
                </button>
            </div>
            <form id="editReservationForm" method="POST" onsubmit="showLoading()">
                @csrf @method('PUT')
                <div class="p-5 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Tamu</label>
                            <input type="text" name="nama_tamu" id="edit_nama_tamu" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">No. Telepon</label>
                            <input type="text" name="no_telepon_tamu" id="edit_no_telepon_tamu" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Email Tamu</label>
                        <input type="email" name="email_tamu" id="edit_email_tamu" class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kamar</label>
                            <select name="room_id" id="edit_room_id" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none">
                                @foreach($rooms ?? [] as $room)
                                <option value="{{ $room->id }}" data-harga="{{ $room->harga_per_malam }}">
                                    {{ $room->nomor_kamar }} — {{ $room->tipe_kamar }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Segmen</label>
                            <select name="segmen" id="edit_segmen" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none">
                                <option value="walk-in">Walk-in</option>
                                <option value="online">Online</option>
                                <option value="corporate">Corporate</option>
                                <option value="travel-agent">Travel Agent</option>
                                <option value="government">Government</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Check-in</label>
                            <input type="date" name="tgl_checkin" id="edit_tgl_checkin" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Check-out</label>
                            <input type="date" name="tgl_checkout" id="edit_tgl_checkout" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jumlah Tamu</label>
                        <input type="number" name="jumlah_tamu" id="edit_jumlah_tamu" min="1" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Status Reservasi</label>
                        <select name="status_reservasi" id="edit_status_reservasi" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none">
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="checkin">Check-in</option>
                            <option value="checkout">Check-out</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Catatan</label>
                        <textarea name="catatan" id="edit_catatan" rows="2" class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none resize-none"></textarea>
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
        $('#reservationTable').DataTable({
            pageLength: 15,
            language: {
                search: "Cari:", lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                paginate: { previous: "←", next: "→" },
                emptyTable: "Tidak ada data reservasi", zeroRecords: "Data tidak ditemukan"
            },
            order: [[0, 'desc']],
            columnDefs: [{ orderable: false, targets: -1 }]
        });

        // Auto calc total harga
        function calcHarga(prefix) {
            const roomSelect = document.getElementById(prefix + '_room_id');
            const checkin = document.getElementById(prefix + '_tgl_checkin');
            const checkout = document.getElementById(prefix + '_tgl_checkout');

            if (roomSelect && checkin && checkout && roomSelect.value && checkin.value && checkout.value) {
                const harga = roomSelect.selectedOptions[0]?.dataset?.harga || 0;
                const days = Math.ceil((new Date(checkout.value) - new Date(checkin.value)) / (1000 * 60 * 60 * 24));
                if (days > 0) {
                    const total = harga * days;
                    const est = document.getElementById(prefix + '_estimasi_harga');
                    const det = document.getElementById(prefix + '_detail_harga');
                    if (est) est.textContent = 'Rp ' + total.toLocaleString('id-ID');
                    if (det) det.textContent = days + ' malam × Rp ' + parseInt(harga).toLocaleString('id-ID');
                }
            }
        }
        ['add_room_id','add_tgl_checkin','add_tgl_checkout'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.addEventListener('change', () => calcHarga('add'));
        });
    });

    function openModal(id) {
        const el = document.getElementById(id);
        el.classList.remove('hidden');
        el.classList.add('flex');
    }
    function closeModal(id) {
        const el = document.getElementById(id);
        el.classList.add('hidden');
        el.classList.remove('flex');
    }

    function openEditReservation(rsv) {
        document.getElementById('editReservationForm').action = '/reservation/' + rsv.id + '/update';
        document.getElementById('edit_nama_tamu').value = rsv.nama_tamu;
        document.getElementById('edit_no_telepon_tamu').value = rsv.no_telepon_tamu;
        document.getElementById('edit_email_tamu').value = rsv.email_tamu || '';
        document.getElementById('edit_room_id').value = rsv.room_id;
        document.getElementById('edit_segmen').value = rsv.segmen;
        document.getElementById('edit_tgl_checkin').value = rsv.tgl_checkin;
        document.getElementById('edit_tgl_checkout').value = rsv.tgl_checkout;
        document.getElementById('edit_jumlah_tamu').value = rsv.jumlah_tamu;
        document.getElementById('edit_status_reservasi').value = rsv.status_reservasi;
        document.getElementById('edit_catatan').value = rsv.catatan || '';
        openModal('editModal');
    }

    function confirmDelete(id) {
        Swal.fire({
            title: 'Hapus Reservasi?',
            text: 'Data reservasi yang dihapus tidak dapat dikembalikan!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#D97706',
            cancelButtonColor: '#6B7280',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                showLoading();
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }

    document.querySelectorAll('[id$="Modal"]').forEach(modal => {
        modal.addEventListener('click', function(e) { if (e.target === this) closeModal(this.id); });
    });
    </script>

    @vite('resources/js/app.js')
</body>
</html>
