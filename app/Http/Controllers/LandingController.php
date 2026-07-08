<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\User;
use App\Models\KeuanganSantri;

class LandingController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN LANDING
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | TOTAL PENERIMA BEASISWA
        |--------------------------------------------------------------------------
        | Karena tabel pendaftarans sudah dihapus, kita gunakan jumlah user
        | yang status akunnya sudah approved.
        */
        $penerima = User::where('status', 'approved')->count();

        /*
        |--------------------------------------------------------------------------
        | TOTAL ALUMNI
        |--------------------------------------------------------------------------
        | Menghitung user yang status ANBIMM-nya alumni.
        */
        $alumni = User::where('status_anbimm', 'alumni')->count();

        /*
        |--------------------------------------------------------------------------
        | DANA SUDAH CAIR
        |--------------------------------------------------------------------------
        | Diambil dari tabel keuangan_santris.
        */
        $sudahCair = KeuanganSantri::where('status_pencairan', 'sudah')->count();

        /*
        |--------------------------------------------------------------------------
        | DANA BELUM CAIR
        |--------------------------------------------------------------------------
        */
        $belumCair = KeuanganSantri::where('status_pencairan', 'belum')->count();

        return view('landing.index', compact(
            'penerima',
            'alumni',
            'sudahCair',
            'belumCair'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN STATISTIK
    |--------------------------------------------------------------------------
    */
    public function statistik()
    {
        /*
        |--------------------------------------------------------------------------
        | TOTAL PENERIMA
        |--------------------------------------------------------------------------
        */
        $penerima = User::where('status', 'approved')->count();

        /*
        |--------------------------------------------------------------------------
        | TOTAL ALUMNI YANG SUDAH DISETUJUI
        |--------------------------------------------------------------------------
        */
        $alumni = Alumni::where('status', 'approved')->count();

        /*
        |--------------------------------------------------------------------------
        | TOTAL DANA SUDAH CAIR
        |--------------------------------------------------------------------------
        | Jika nanti ada nominal dana pada tabel keuangan_santris,
        | ganti count() menjadi sum('nominal').
        */
        $totalDana = KeuanganSantri::where('status_pencairan', 'sudah')->count();

        return view('landing.statistik', compact(
            'penerima',
            'alumni',
            'totalDana'
        ));
    }
}