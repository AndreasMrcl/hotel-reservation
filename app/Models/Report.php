<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tgl_laporan',
        'tipe_laporan',
        'isi_laporan',
    ];

    protected $casts = [
        'tgl_laporan' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
