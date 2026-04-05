<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Reservation;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class TransactionController extends Controller
{
    public function index()
    {
        if (! Auth::check()) {
            return redirect('/');
        }

        $cacheKey = 'transactions_all';

        $transactions = Cache::remember($cacheKey, 180, function () {
            return Transaction::with(['reservation.room', 'reservation.user'])
                ->latest('tgl_transaksi')
                ->get();
        });

        $reservations = Reservation::whereIn('status_reservasi', ['confirmed', 'in_house'])
            ->with('room')
            ->orderBy('kode_reservasi')
            ->get();

        return view('transaction', compact('transactions', 'reservations'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'reservation_id' => 'required|exists:reservations,id',
            'tgl_transaksi' => 'required|date',
            'jumlah_bayar' => 'required|numeric|min:0',
            'metode_pembayaran' => 'required|string',
            'status_pembayaran' => 'required|string',
            'keterangan' => 'nullable|string',
        ]);

        $transaction = Transaction::create($data);

        $reservation = Reservation::find($data['reservation_id']);

        $this->logActivity(
            'Create Transaction',
            "Mencatat transaksi Rp " . number_format($data['jumlah_bayar'], 0, ',', '.') . " untuk reservasi {$reservation->kode_reservasi}"
        );

        $this->clearCache();

        return redirect()->route('transaction')->with('success', 'Transaksi berhasil dicatat!');
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'tgl_transaksi' => 'required|date',
            'jumlah_bayar' => 'required|numeric|min:0',
            'metode_pembayaran' => 'required|string',
            'status_pembayaran' => 'required|string',
            'keterangan' => 'nullable|string',
        ]);

        $transaction = Transaction::findOrFail($id);

        $oldStatus = $transaction->status_pembayaran;

        $transaction->update($data);

        $this->logActivity(
            'Update Transaction',
            "Mengubah transaksi #{$id} status: {$oldStatus} -> {$data['status_pembayaran']}"
        );

        $this->clearCache();

        return redirect()->route('transaction')->with('success', 'Transaksi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $transaction = Transaction::findOrFail($id);

        $transaction->delete();

        $this->logActivity(
            'Delete Transaction',
            "Menghapus transaksi #{$id}"
        );

        $this->clearCache();

        return redirect()->route('transaction')->with('success', 'Transaksi berhasil dihapus!');
    }

    private function clearCache()
    {
        Cache::forget('transactions_all');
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
