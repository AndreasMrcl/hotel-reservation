<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservation_id',
        'tgl_transaksi',
        'jumlah_bayar',
        'metode_pembayaran',
        'status_pembayaran',
        'keterangan',
    ];

    protected $casts = [
        'tgl_transaksi' => 'date',
    ];

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    // Badge warna status
    public function getStatusBadgeAttribute()
    {
        return match ($this->status_pembayaran) {
            'paid'     => 'bg-green-100 text-green-700 border-green-200',
            'pending'  => 'bg-yellow-100 text-yellow-700 border-yellow-200',
            'partial'  => 'bg-blue-100 text-blue-700 border-blue-200',
            'refunded' => 'bg-red-100 text-red-700 border-red-200',
            default    => 'bg-gray-100 text-gray-600 border-gray-200',
        };
    }
}
