<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_kamar',
        'tipe_kamar',
        'harga_per_malam',
        'status',
        'lantai',
        'keterangan',
    ];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    // Cek apakah kamar tersedia pada tanggal tertentu
    public function isAvailable($checkin, $checkout, $excludeReservationId = null)
    {
        $query = $this->reservations()
            ->whereNotIn('status_reservasi', ['cancelled', 'checked_out'])
            ->where('tgl_checkin', '<', $checkout)
            ->where('tgl_checkout', '>', $checkin);

        if ($excludeReservationId) {
            $query->where('id', '!=', $excludeReservationId);
        }

        return ! $query->exists();
    }

    // Accessor: format harga
    public function getHargaFormattedAttribute()
    {
        return 'Rp ' . number_format($this->harga_per_malam, 0, ',', '.');
    }

    // Badge warna status
    public function getStatusBadgeAttribute()
    {
        return match ($this->status) {
            'available'   => 'bg-green-100 text-green-700 border-green-200',
            'occupied'    => 'bg-red-100 text-red-700 border-red-200',
            'cleaning'    => 'bg-yellow-100 text-yellow-700 border-yellow-200',
            'maintenance' => 'bg-gray-100 text-gray-700 border-gray-200',
            default       => 'bg-gray-100 text-gray-600 border-gray-200',
        };
    }
}
