<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KeuanganSantri extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tanggal',
        'status_kehadiran',
        'status_pencairan',
        'bukti_pembayaran',
        'Keterangan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}