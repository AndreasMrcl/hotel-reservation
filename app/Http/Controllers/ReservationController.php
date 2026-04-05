<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Reservation;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class ReservationController extends Controller
{
    public function index()
    {
        if (! Auth::check()) {
            return redirect('/');
        }

        $cacheKey = 'reservations_all';

        $reservations = Cache::remember($cacheKey, 180, function () {
            return Reservation::with(['room', 'user'])
                ->latest()
                ->get();
        });

        $rooms = Room::orderBy('nomor_kamar')->get();

        return view('reservation', compact('reservations', 'rooms'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'nama_tamu' => 'required|string|max:255',
            'no_telepon' => 'nullable|string|max:20',
            'email_tamu' => 'nullable|email',
            'no_identitas' => 'nullable|string',
            'segmen' => 'required|string',
            'tgl_checkin' => 'required|date',
            'tgl_checkout' => 'required|date|after:tgl_checkin',
            'jumlah_tamu' => 'required|integer|min:1',
            'permintaan_khusus' => 'nullable|string',
            'catatan_internal' => 'nullable|string',
        ]);

        // Cek double booking
        $room = Room::findOrFail($data['room_id']);

        if (! $room->isAvailable($data['tgl_checkin'], $data['tgl_checkout'])) {
            return back()->withErrors(['room_id' => 'Kamar tidak tersedia pada tanggal tersebut. Silakan pilih kamar atau tanggal lain.'])->withInput();
        }

        $data['user_id'] = Auth::id();
        $data['kode_reservasi'] = Reservation::generateKode();
        $data['status_reservasi'] = 'pending';

        // Hitung total harga
        $durasi = \Carbon\Carbon::parse($data['tgl_checkin'])->diffInDays(\Carbon\Carbon::parse($data['tgl_checkout']));
        $data['total_harga'] = $durasi * $room->harga_per_malam;

        $reservation = Reservation::create($data);

        $this->logActivity(
            'Create Reservation',
            "Membuat reservasi baru: {$reservation->kode_reservasi} untuk tamu '{$reservation->nama_tamu}'"
        );

        $this->clearCache();

        return redirect()->route('reservation')->with('success', 'Reservasi berhasil dibuat!');
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'nama_tamu' => 'required|string|max:255',
            'no_telepon' => 'nullable|string|max:20',
            'email_tamu' => 'nullable|email',
            'no_identitas' => 'nullable|string',
            'segmen' => 'required|string',
            'tgl_checkin' => 'required|date',
            'tgl_checkout' => 'required|date|after:tgl_checkin',
            'jumlah_tamu' => 'required|integer|min:1',
            'status_reservasi' => 'required|string',
            'permintaan_khusus' => 'nullable|string',
            'catatan_internal' => 'nullable|string',
        ]);

        $reservation = Reservation::findOrFail($id);

        // Cek double booking (exclude reservasi ini sendiri)
        $room = Room::findOrFail($data['room_id']);

        if (! $room->isAvailable($data['tgl_checkin'], $data['tgl_checkout'], $id)) {
            return back()->withErrors(['room_id' => 'Kamar tidak tersedia pada tanggal tersebut.'])->withInput();
        }

        // Recalculate total
        $durasi = \Carbon\Carbon::parse($data['tgl_checkin'])->diffInDays(\Carbon\Carbon::parse($data['tgl_checkout']));
        $data['total_harga'] = $durasi * $room->harga_per_malam;

        $oldStatus = $reservation->status_reservasi;

        $reservation->update($data);

        // Auto update status kamar saat check-in / check-out
        if ($data['status_reservasi'] === 'in_house' && $oldStatus !== 'in_house') {
            $room->update(['status' => 'occupied']);
        }

        if ($data['status_reservasi'] === 'checked_out' && $oldStatus !== 'checked_out') {
            $room->update(['status' => 'cleaning']);
        }

        $this->logActivity(
            'Update Reservation',
            "Mengubah reservasi {$reservation->kode_reservasi} status: {$oldStatus} -> {$data['status_reservasi']}"
        );

        $this->clearCache();

        return redirect()->route('reservation')->with('success', 'Reservasi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $reservation = Reservation::findOrFail($id);

        $kode = $reservation->kode_reservasi;

        $reservation->delete();

        $this->logActivity(
            'Delete Reservation',
            "Menghapus reservasi: {$kode}"
        );

        $this->clearCache();

        return redirect()->route('reservation')->with('success', 'Reservasi berhasil dihapus!');
    }

    private function clearCache()
    {
        Cache::forget('reservations_all');
        Cache::forget('rooms_all');
    }

    private function logActivity($type, $description)
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'activity_type' => $type,
            'description' => $description,
            'created_at' => now(),
        ]);
    }
}
