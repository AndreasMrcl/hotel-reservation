<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_reservasi',
        'user_id',
        'room_id',
        'nama_tamu',
        'no_telepon',
        'email_tamu',
        'no_identitas',
        'segmen',
        'tgl_checkin',
        'tgl_checkout',
        'jumlah_tamu',
        'total_harga',
        'status_reservasi',
        'permintaan_khusus',
        'catatan_internal',
    ];

    protected $casts = [
        'tgl_checkin' => 'date',
        'tgl_checkout' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    // Hitung durasi menginap
    public function getDurasiMalamAttribute()
    {
        return Carbon::parse($this->tgl_checkin)->diffInDays(Carbon::parse($this->tgl_checkout));
    }

    // Generate kode reservasi unik
    public static function generateKode()
    {
        $prefix = 'RSV';
        $date = now()->format('ymd');
        $random = strtoupper(substr(uniqid(), -4));

        return "{$prefix}-{$date}-{$random}";
    }

    // Hitung total harga otomatis
    public function hitungTotalHarga()
    {
        if ($this->room) {
            return $this->durasi_malam * $this->room->harga_per_malam;
        }

        return 0;
    }

    // Badge warna status
    public function getStatusBadgeAttribute()
    {
        return match ($this->status_reservasi) {
            'pending'     => 'bg-yellow-100 text-yellow-700 border-yellow-200',
            'confirmed'   => 'bg-blue-100 text-blue-700 border-blue-200',
            'in_house'    => 'bg-green-100 text-green-700 border-green-200',
            'checked_out' => 'bg-gray-100 text-gray-600 border-gray-200',
            'cancelled'   => 'bg-red-100 text-red-700 border-red-200',
            default       => 'bg-gray-100 text-gray-600 border-gray-200',
        };
    }
}
