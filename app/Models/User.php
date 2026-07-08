<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Pembinaan;
use App\Models\KeuanganSantri;
use App\Models\Pendaftaran;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    /*
    |--------------------------------------------------------------------------
    | FILLABLE
    |--------------------------------------------------------------------------
    */
    protected $fillable = [
        'name',
        'nik',
        'email',
        'no_hp',
        'password',
        'status',
        'status_anbimm',
        'status_pencairan',
    ];

    /*
    |--------------------------------------------------------------------------
    | HIDDEN
    |--------------------------------------------------------------------------
    */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /*
    |--------------------------------------------------------------------------
    | CASTS
    |--------------------------------------------------------------------------
    */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    // Relasi ke tabel pembinaan
    public function pembinaan()
    {
        return $this->hasMany(Pembinaan::class, 'user_id');
    }

    // (Opsional) alias jika masih dipakai di bagian lain
    public function pembinaans()
    {
        return $this->pembinaan();
    }

    // Relasi ke tabel pendaftaran
    public function pendaftaran()
    {
        return $this->hasOne(Pendaftaran::class, 'user_id');
    }

    // Relasi ke tabel keuangan
    public function keuanganSantris()
    {
        return $this->hasMany(KeuanganSantri::class, 'user_id');
    }

    // Data keuangan terakhir
    public function keuanganTerakhir()
    {
        return $this->hasOne(KeuanganSantri::class, 'user_id')
                    ->latestOfMany('tanggal');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSOR ROLE NAME
    |--------------------------------------------------------------------------
    */
    public function getRoleNameAttribute()
    {
        return $this->getRoleNames()->first();
    }

    public function keuangans()
{
    return $this->hasMany(KeuanganSantri::class, 'user_id');
}
}