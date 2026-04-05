<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PageController extends Controller
{
    public function dashboard()
    {
        if (! Auth::check()) {
            return redirect('/');
        }

        // CARD STATS
        $totalKamar = Room::count();
        $kamarAvailable = Room::where('status', 'available')->count();
        $kamarOccupied = Room::where('status', 'occupied')->count();

        $todayBookings = Reservation::whereDate('created_at', Carbon::today())->count();

        $todayCheckin = Reservation::where('status_reservasi', 'in_house')
            ->whereDate('tgl_checkin', Carbon::today())
            ->count();

        $todayCheckout = Reservation::where('status_reservasi', 'checked_out')
            ->whereDate('tgl_checkout', Carbon::today())
            ->count();

        $pendingReservations = Reservation::where('status_reservasi', 'pending')->count();

        // OCCUPANCY RATE
        $occupancyRate = $totalKamar > 0 ? round(($kamarOccupied / $totalKamar) * 100) : 0;

        // PENDAPATAN BULAN INI
        $pendapatanBulanIni = Transaction::where('status_pembayaran', 'paid')
            ->whereMonth('tgl_transaksi', Carbon::now()->month)
            ->whereYear('tgl_transaksi', Carbon::now()->year)
            ->sum('jumlah_bayar');

        // RESERVASI LIVE DATA (terbaru)
        $reservasiTerbaru = Reservation::with(['room', 'user'])
            ->latest()
            ->take(10)
            ->get();

        // CHART: Okupansi per tipe kamar
        $okupansiPerTipe = Room::select('tipe_kamar', DB::raw('count(*) as total'), DB::raw("SUM(CASE WHEN status = 'occupied' THEN 1 ELSE 0 END) as occupied"))
            ->groupBy('tipe_kamar')
            ->get();

        return view('dashboard', compact(
            'totalKamar',
            'kamarAvailable',
            'kamarOccupied',
            'todayBookings',
            'todayCheckin',
            'todayCheckout',
            'pendingReservations',
            'occupancyRate',
            'pendapatanBulanIni',
            'reservasiTerbaru',
            'okupansiPerTipe',
        ));
    }
}
