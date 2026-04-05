<!DOCTYPE html>
<html lang="id">
<head>
    <title>Kelola Kamar — Hotel Louis Kienne</title>
    @include('layout.head')
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-gray-50 min-h-screen">

    @include('layout.sidebar')

    <div class="lg:ml-64 min-h-screen flex flex-col">
        @section('page-title', 'Kelola Kamar')
        @section('page-subtitle', 'Manajemen kamar & status ketersediaan')
        @include('layout.navbar')

        <main class="flex-1 p-4 sm:p-6">
            {{-- Header Actions --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Daftar Kamar</h3>
                    <p class="text-xs text-gray-400">Total {{ $rooms->count() ?? 0 }} kamar terdaftar</p>
                </div>
                <x-button color="amber" icon="fas fa-plus" onclick="openModal('addModal')">
                    Tambah Kamar
                </x-button>
            </div>

            {{-- Table --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table id="roomTable" class="w-full text-sm">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-100">
                                <th class="text-left py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase">No. Kamar</th>
                                <th class="text-left py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase">Tipe</th>
                                <th class="text-left py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase">Lantai</th>
                                <th class="text-left py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase">Harga/Malam</th>
                                <th class="text-left py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase">Status</th>
                                <th class="text-center py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rooms ?? [] as $room)
                            <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition">
                                <td class="py-3 px-4">
                                    <span class="text-sm font-semibold text-gray-800">{{ $room->nomor_kamar }}</span>
                                </td>
                                <td class="py-3 px-4 text-xs text-gray-600">{{ $room->tipe_kamar }}</td>
                                <td class="py-3 px-4 text-xs text-gray-500">Lt. {{ $room->lantai }}</td>
                                <td class="py-3 px-4 text-xs font-semibold text-gray-700">{{ $room->harga_formatted }}</td>
                                <td class="py-3 px-4">{!! $room->status_badge !!}</td>
                                <td class="py-3 px-4 text-center">
                                    <div class="flex items-center justify-center gap-1">
                                        <button onclick='openEditModal(@json($room))' class="p-1.5 rounded-lg hover:bg-amber-50 text-amber-600 transition" title="Edit">
                                            <i class="fas fa-pen text-xs"></i>
                                        </button>
                                        <button onclick="confirmDelete({{ $room->id }})" class="p-1.5 rounded-lg hover:bg-red-50 text-red-500 transition" title="Hapus">
                                            <i class="fas fa-trash text-xs"></i>
                                        </button>
                                        <form id="delete-form-{{ $room->id }}" action="{{ route('delRoom', $room->id) }}" method="POST" class="hidden">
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
                <h3 class="text-base font-bold text-gray-800">Tambah Kamar Baru</h3>
                <button onclick="closeModal('addModal')" class="p-1 rounded-lg hover:bg-gray-100 transition">
                    <i class="fas fa-times text-gray-400"></i>
                </button>
            </div>
            <form action="{{ route('postRoom') }}" method="POST" onsubmit="showLoading()">
                @csrf
                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nomor Kamar</label>
                        <input type="text" name="nomor_kamar" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none" placeholder="Contoh: 301">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tipe Kamar</label>
                            <select name="tipe_kamar" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none">
                                <option value="">Pilih Tipe</option>
                                <option value="Deluxe King">Deluxe King</option>
                                <option value="Deluxe Twin">Deluxe Twin</option>
                                <option value="Suite">Suite</option>
                                <option value="Superior">Superior</option>
                                <option value="Standard">Standard</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Lantai</label>
                            <input type="number" name="lantai" min="1" max="30" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none" placeholder="1">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Harga Per Malam (Rp)</label>
                        <input type="number" name="harga_per_malam" min="0" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none" placeholder="500000">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Status</label>
                        <select name="status" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none">
                            <option value="tersedia">Tersedia</option>
                            <option value="terisi">Terisi</option>
                            <option value="maintenance">Maintenance</option>
                            <option value="dibersihkan">Dibersihkan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Deskripsi (Opsional)</label>
                        <textarea name="deskripsi" rows="2" class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none resize-none" placeholder="Deskripsi fasilitas kamar..."></textarea>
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
                <h3 class="text-base font-bold text-gray-800">Edit Kamar</h3>
                <button onclick="closeModal('editModal')" class="p-1 rounded-lg hover:bg-gray-100 transition">
                    <i class="fas fa-times text-gray-400"></i>
                </button>
            </div>
            <form id="editForm" method="POST" onsubmit="showLoading()">
                @csrf @method('PUT')
                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nomor Kamar</label>
                        <input type="text" name="nomor_kamar" id="edit_nomor_kamar" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tipe Kamar</label>
                            <select name="tipe_kamar" id="edit_tipe_kamar" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none">
                                <option value="Deluxe King">Deluxe King</option>
                                <option value="Deluxe Twin">Deluxe Twin</option>
                                <option value="Suite">Suite</option>
                                <option value="Superior">Superior</option>
                                <option value="Standard">Standard</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Lantai</label>
                            <input type="number" name="lantai" id="edit_lantai" min="1" max="30" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Harga Per Malam (Rp)</label>
                        <input type="number" name="harga_per_malam" id="edit_harga_per_malam" min="0" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Status</label>
                        <select name="status" id="edit_status" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none">
                            <option value="tersedia">Tersedia</option>
                            <option value="terisi">Terisi</option>
                            <option value="maintenance">Maintenance</option>
                            <option value="dibersihkan">Dibersihkan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Deskripsi (Opsional)</label>
                        <textarea name="deskripsi" id="edit_deskripsi" rows="2" class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none resize-none"></textarea>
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
        $('#roomTable').DataTable({
            pageLength: 15,
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                paginate: { previous: "←", next: "→" },
                emptyTable: "Tidak ada data kamar",
                zeroRecords: "Data tidak ditemukan"
            },
            order: [[0, 'asc']],
            columnDefs: [{ orderable: false, targets: 5 }]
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

    function openEditModal(room) {
        document.getElementById('editForm').action = '/room/' + room.id + '/update';
        document.getElementById('edit_nomor_kamar').value = room.nomor_kamar;
        document.getElementById('edit_tipe_kamar').value = room.tipe_kamar;
        document.getElementById('edit_lantai').value = room.lantai;
        document.getElementById('edit_harga_per_malam').value = room.harga_per_malam;
        document.getElementById('edit_status').value = room.status;
        document.getElementById('edit_deskripsi').value = room.deskripsi || '';
        openModal('editModal');
    }

    function confirmDelete(id) {
        Swal.fire({
            title: 'Hapus Kamar?',
            text: 'Data kamar yang dihapus tidak dapat dikembalikan!',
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

    // Close modal on overlay click
    document.querySelectorAll('[id$="Modal"]').forEach(modal => {
        modal.addEventListener('click', function(e) {
            if (e.target === this) closeModal(this.id);
        });
    });
    </script>

    @vite('resources/js/app.js')
</body>
</html>
