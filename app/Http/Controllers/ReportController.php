<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Report;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        if (! Auth::check()) {
            return redirect('/');
        }

        $cacheKey = 'reports_all';

        $reports = Cache::remember($cacheKey, 180, function () {
            return Report::with('user')
                ->latest('tgl_laporan')
                ->get();
        });

        return view('report', compact('reports'));
    }

    public function generateOkupansi(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $start = $request->start_date;
        $end = $request->end_date;

        $totalKamar = Room::count();

        $totalHari = Carbon::parse($start)->diffInDays(Carbon::parse($end)) + 1;

        $totalKamarHari = $totalKamar * $totalHari;

        $kamarTerisi = Reservation::whereNotIn('status_reservasi', ['cancelled'])
            ->where('tgl_checkin', '<=', $end)
            ->where('tgl_checkout', '>=', $start)
            ->count();

        $okupansi = $totalKamarHari > 0 ? round(($kamarTerisi / $totalKamarHari) * 100, 2) : 0;

        // Per tipe kamar
        $perTipe = Room::select('tipe_kamar', DB::raw('count(*) as total'))
            ->groupBy('tipe_kamar')
            ->get()
            ->map(function ($item) use ($start, $end) {
                $roomIds = Room::where('tipe_kamar', $item->tipe_kamar)->pluck('id');

                $terisi = Reservation::whereIn('room_id', $roomIds)
                    ->whereNotIn('status_reservasi', ['cancelled'])
                    ->where('tgl_checkin', '<=', $end)
                    ->where('tgl_checkout', '>=', $start)
                    ->count();

                $item->terisi = $terisi;

                return $item;
            });

        // Pendapatan
        $totalPendapatan = Transaction::where('status_pembayaran', 'paid')
            ->whereBetween('tgl_transaksi', [$start, $end])
            ->sum('jumlah_bayar');

        $isiLaporan = json_encode([
            'periode' => "{$start} s/d {$end}",
            'total_kamar' => $totalKamar,
            'okupansi_persen' => $okupansi,
            'kamar_terisi' => $kamarTerisi,
            'per_tipe' => $perTipe,
            'total_pendapatan' => $totalPendapatan,
        ]);

        Report::create([
            'user_id' => Auth::id(),
            'tgl_laporan' => now()->toDateString(),
            'tipe_laporan' => 'okupansi',
            'isi_laporan' => $isiLaporan,
        ]);

        $this->logActivity(
            'Generate Report',
            "Membuat laporan okupansi periode {$start} s/d {$end}"
        );

        Cache::forget('reports_all');

        return redirect()->route('report')->with('success', 'Laporan okupansi berhasil dibuat!');
    }

    public function destroy($id)
    {
        $report = Report::findOrFail($id);

        $report->delete();

        $this->logActivity(
            'Delete Report',
            "Menghapus laporan #{$id}"
        );

        Cache::forget('reports_all');

        return redirect()->route('report')->with('success', 'Laporan berhasil dihapus!');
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
