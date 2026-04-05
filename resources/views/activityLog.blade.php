<!DOCTYPE html>
<html lang="id">
<head>
    <title>Log Aktivitas — Hotel Louis Kienne</title>
    @include('layout.head')
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-gray-50 min-h-screen">

    @include('layout.sidebar')

    <div class="lg:ml-64 min-h-screen flex flex-col">
        @section('page-title', 'Log Aktivitas')
        @section('page-subtitle', 'Riwayat aktivitas pengguna sistem')
        @include('layout.navbar')

        <main class="flex-1 p-4 sm:p-6">
            <div class="mb-5">
                <h3 class="text-lg font-bold text-gray-800">Log Aktivitas</h3>
                <p class="text-xs text-gray-400">Seluruh riwayat aktivitas pengguna di sistem</p>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table id="logTable" class="w-full text-sm">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-100">
                                <th class="text-left py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase">Waktu</th>
                                <th class="text-left py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase">User</th>
                                <th class="text-left py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase">Tipe</th>
                                <th class="text-left py-3 px-4 text-[11px] font-semibold text-gray-400 uppercase">Deskripsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($logs ?? [] as $log)
                            <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition">
                                <td class="py-3 px-4">
                                    <p class="text-xs text-gray-700">{{ $log->created_at_formatted }}</p>
                                    <p class="text-[10px] text-gray-400">{{ $log->created_at_diff }}</p>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-6 h-6 rounded-full flex items-center justify-center text-white text-[10px] font-bold flex-shrink-0" style="background-color: #5D4037;">
                                            {{ strtoupper(substr($log->user->name ?? '?', 0, 1)) }}
                                        </div>
                                        <div>
                                            <p class="text-xs font-semibold text-gray-700">{{ $log->user->name ?? '-' }}</p>
                                            <p class="text-[10px] text-gray-400 capitalize">{{ $log->user->role ?? '-' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    @php
                                        $typeColors = [
                                            'create' => 'bg-emerald-50 text-emerald-600',
                                            'update' => 'bg-blue-50 text-blue-600',
                                            'delete' => 'bg-red-50 text-red-500',
                                            'login'  => 'bg-purple-50 text-purple-600',
                                            'logout' => 'bg-gray-100 text-gray-500',
                                        ];
                                        $color = $typeColors[$log->activity_type] ?? 'bg-gray-100 text-gray-500';
                                    @endphp
                                    <span class="px-2 py-0.5 text-[10px] font-semibold rounded-full capitalize {{ $color }}">{{ $log->activity_type }}</span>
                                </td>
                                <td class="py-3 px-4 text-xs text-gray-600 max-w-md">{{ $log->description }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    @include('layout.loading')
    @include('sweetalert::alert')

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

    <script>
    $(document).ready(function() {
        $('#logTable').DataTable({
            pageLength: 25,
            language: { search: "Cari:", lengthMenu: "Tampilkan _MENU_ data", info: "Menampilkan _START_ - _END_ dari _TOTAL_ data", paginate: { previous: "←", next: "→" }, emptyTable: "Belum ada log aktivitas" },
            order: [[0, 'desc']]
        });
    });
    </script>

    @vite('resources/js/app.js')
</body>
</html>
