<!DOCTYPE html>
<html lang="id">
<head>
    <title>Kelola Staf — Hotel Louis Kienne</title>
    @include('layout.head')
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-gray-50 min-h-screen">

    @include('layout.sidebar')

    <div class="lg:ml-64 min-h-screen flex flex-col">
        @section('page-title', 'Kelola Staf')
        @section('page-subtitle', 'Manajemen akun karyawan hotel')
        @include('layout.navbar')

        <main class="flex-1 p-4 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Daftar Staf</h3>
                    <p class="text-xs text-gray-400">Total {{ $users->count() ?? 0 }} staf terdaftar</p>
                </div>
                <x-button color="amber" icon="fas fa-plus" onclick="openModal('addModal')">
                    Tambah Staf
                </x-button>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table id="userTable" class="w-full text-sm">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-100">
                                <th class="text-left py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase">Nama</th>
                                <th class="text-left py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase hidden sm:table-cell">Email</th>
                                <th class="text-left py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase">Role</th>
                                <th class="text-left py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase hidden md:table-cell">Telepon</th>
                                <th class="text-left py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase">Status</th>
                                <th class="text-center py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users ?? [] as $user)
                            <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition">
                                <td class="py-3 px-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0" style="background-color: #5D4037;">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <span class="text-xs font-semibold text-gray-800">{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td class="py-3 px-4 text-xs text-gray-500 hidden sm:table-cell">{{ $user->email }}</td>
                                <td class="py-3 px-4">
                                    <span class="px-2 py-0.5 text-[10px] font-semibold rounded-full bg-amber-50 text-amber-700 capitalize">{{ $user->role }}</span>
                                </td>
                                <td class="py-3 px-4 text-xs text-gray-500 hidden md:table-cell">{{ $user->phone ?? '-' }}</td>
                                <td class="py-3 px-4">
                                    @if($user->is_active)
                                    <span class="px-2 py-0.5 text-[10px] font-semibold rounded-full bg-emerald-50 text-emerald-600">Aktif</span>
                                    @else
                                    <span class="px-2 py-0.5 text-[10px] font-semibold rounded-full bg-red-50 text-red-500">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <div class="flex items-center justify-center gap-1">
                                        <button onclick='openEditUser(@json($user))' class="p-1.5 rounded-lg hover:bg-amber-50 text-amber-600 transition" title="Edit">
                                            <i class="fas fa-pen text-xs"></i>
                                        </button>
                                        @if($user->id !== Auth::id())
                                        <button onclick="confirmDelete({{ $user->id }})" class="p-1.5 rounded-lg hover:bg-red-50 text-red-500 transition" title="Hapus">
                                            <i class="fas fa-trash text-xs"></i>
                                        </button>
                                        <form id="delete-form-{{ $user->id }}" action="{{ route('delUser', $user->id) }}" method="POST" class="hidden">
                                            @csrf @method('DELETE')
                                        </form>
                                        @endif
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
                <h3 class="text-base font-bold text-gray-800">Tambah Staf Baru</h3>
                <button onclick="closeModal('addModal')" class="p-1 rounded-lg hover:bg-gray-100 transition"><i class="fas fa-times text-gray-400"></i></button>
            </div>
            <form action="{{ route('postUser') }}" method="POST" onsubmit="showLoading()">
                @csrf
                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Lengkap</label>
                        <input type="text" name="name" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none" placeholder="Nama lengkap">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Email</label>
                        <input type="email" name="email" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none" placeholder="email@louiskienne.com">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Password</label>
                        <input type="password" name="password" required minlength="6" class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none" placeholder="Minimal 6 karakter">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Role</label>
                            <select name="role" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none">
                                <option value="receptionist">Receptionist</option>
                                <option value="reservasi">Reservasi</option>
                                <option value="housekeeping">Housekeeping</option>
                                <option value="finance">Finance</option>
                                <option value="admin">Admin</option>
                                <option value="supervisor">Supervisor</option>
                                <option value="manager">Manager</option>
                                <option value="owner">Owner</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">No. Telepon</label>
                            <input type="text" name="phone" class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none" placeholder="08xxxxxxxxxx">
                        </div>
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
                <h3 class="text-base font-bold text-gray-800">Edit Staf</h3>
                <button onclick="closeModal('editModal')" class="p-1 rounded-lg hover:bg-gray-100 transition"><i class="fas fa-times text-gray-400"></i></button>
            </div>
            <form id="editUserForm" method="POST" onsubmit="showLoading()">
                @csrf @method('PUT')
                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Lengkap</label>
                        <input type="text" name="name" id="edit_user_name" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Email</label>
                        <input type="email" name="email" id="edit_user_email" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Password <span class="text-gray-400 font-normal">(kosongkan jika tidak diubah)</span></label>
                        <input type="password" name="password" minlength="6" class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none" placeholder="••••••">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Role</label>
                            <select name="role" id="edit_user_role" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none">
                                <option value="receptionist">Receptionist</option>
                                <option value="reservasi">Reservasi</option>
                                <option value="housekeeping">Housekeeping</option>
                                <option value="finance">Finance</option>
                                <option value="admin">Admin</option>
                                <option value="supervisor">Supervisor</option>
                                <option value="manager">Manager</option>
                                <option value="owner">Owner</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">No. Telepon</label>
                            <input type="text" name="phone" id="edit_user_phone" class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Status</label>
                        <select name="is_active" id="edit_user_active" class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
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
        $('#userTable').DataTable({
            pageLength: 15,
            language: { search: "Cari:", lengthMenu: "Tampilkan _MENU_ data", info: "Menampilkan _START_ - _END_ dari _TOTAL_ data", paginate: { previous: "←", next: "→" }, emptyTable: "Tidak ada data staf" },
            order: [[0, 'asc']],
            columnDefs: [{ orderable: false, targets: -1 }]
        });
    });

    function openModal(id) { document.getElementById(id).classList.remove('hidden'); document.getElementById(id).classList.add('flex'); }
    function closeModal(id) { document.getElementById(id).classList.add('hidden'); document.getElementById(id).classList.remove('flex'); }

    function openEditUser(user) {
        document.getElementById('editUserForm').action = '/user/' + user.id + '/update';
        document.getElementById('edit_user_name').value = user.name;
        document.getElementById('edit_user_email').value = user.email;
        document.getElementById('edit_user_role').value = user.role;
        document.getElementById('edit_user_phone').value = user.phone || '';
        document.getElementById('edit_user_active').value = user.is_active ? '1' : '0';
        openModal('editModal');
    }

    function confirmDelete(id) {
        Swal.fire({ title: 'Hapus Staf?', text: 'Akun staf yang dihapus tidak dapat dikembalikan!', icon: 'warning', showCancelButton: true, confirmButtonColor: '#D97706', cancelButtonColor: '#6B7280', confirmButtonText: 'Ya, Hapus!', cancelButtonText: 'Batal'
        }).then((result) => { if (result.isConfirmed) { showLoading(); document.getElementById('delete-form-' + id).submit(); } });
    }

    document.querySelectorAll('[id$="Modal"]').forEach(modal => { modal.addEventListener('click', function(e) { if (e.target === this) closeModal(this.id); }); });
    </script>

    @vite('resources/js/app.js')
</body>
</html>
