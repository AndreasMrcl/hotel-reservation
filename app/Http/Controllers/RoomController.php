<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class RoomController extends Controller
{
    public function index()
    {
        if (! Auth::check()) {
            return redirect('/');
        }

        $cacheKey = 'rooms_all';

        $rooms = Cache::remember($cacheKey, 180, function () {
            return Room::orderBy('nomor_kamar')->get();
        });

        return view('room', compact('rooms'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nomor_kamar' => 'required|string|unique:rooms,nomor_kamar',
            'tipe_kamar' => 'required|string',
            'harga_per_malam' => 'required|numeric|min:0',
            'status' => 'required|string',
            'lantai' => 'nullable|integer',
            'keterangan' => 'nullable|string',
        ]);

        $room = Room::create($data);

        $this->logActivity(
            'Create Room',
            "Menambahkan kamar baru: {$room->nomor_kamar} ({$room->tipe_kamar})"
        );

        $this->clearCache();

        return redirect()->route('room')->with('success', 'Kamar berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'nomor_kamar' => 'required|string|unique:rooms,nomor_kamar,' . $id,
            'tipe_kamar' => 'required|string',
            'harga_per_malam' => 'required|numeric|min:0',
            'status' => 'required|string',
            'lantai' => 'nullable|integer',
            'keterangan' => 'nullable|string',
        ]);

        $room = Room::findOrFail($id);

        $oldNomor = $room->nomor_kamar;

        $room->update($data);

        $this->logActivity(
            'Update Room',
            "Mengubah data kamar '{$oldNomor}'"
        );

        $this->clearCache();

        return redirect()->route('room')->with('success', 'Kamar berhasil diperbarui!');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:available,occupied,cleaning,maintenance',
        ]);

        $room = Room::findOrFail($id);

        $oldStatus = $room->status;

        $room->update(['status' => $request->status]);

        $this->logActivity(
            'Update Room Status',
            "Mengubah status kamar {$room->nomor_kamar} dari '{$oldStatus}' menjadi '{$request->status}'"
        );

        $this->clearCache();

        return redirect()->back()->with('success', 'Status kamar berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $room = Room::findOrFail($id);

        $nomor = $room->nomor_kamar;

        $room->delete();

        $this->logActivity(
            'Delete Room',
            "Menghapus kamar: {$nomor}"
        );

        $this->clearCache();

        return redirect()->route('room')->with('success', 'Kamar berhasil dihapus!');
    }

    private function clearCache()
    {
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
