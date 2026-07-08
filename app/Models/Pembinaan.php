<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembinaan extends Model
{
    protected $fillable = [
    'user_id',
    'pembina_id',
    'tanggal_setor',
    'juz',
    'nama_surah',
    'rentang_ayat',
    'hafalan',
    'keterangan',
    'keterangan_hafalan',
];

    protected $casts = [
        'tanggal_setor' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function keuangan()
{
    return $this->hasOne(
        \App\Models\KeuanganSantri::class,
        'user_id',
        'user_id'
    );
}
}