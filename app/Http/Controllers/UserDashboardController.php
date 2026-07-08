<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KeuanganSantri;
use App\Models\Pembinaan;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class UserDashboardController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DASHBOARD USER
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        // Ambil user yang sedang login
        $user = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | STATISTIK KEHADIRAN (DARI TABEL keuangan_santris)
        |--------------------------------------------------------------------------
        */
        $hadir = KeuanganSantri::where('user_id', $user->id)
            ->where('status_kehadiran', 'hadir')
            ->count();

        $alpa = KeuanganSantri::where('user_id', $user->id)
            ->where('status_kehadiran', 'alpa')
            ->count();

        $izin = KeuanganSantri::where('user_id', $user->id)
            ->where('status_kehadiran', 'izin')
            ->count();

        $sakit = KeuanganSantri::where('user_id', $user->id)
            ->where('status_kehadiran', 'sakit')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | TOTAL HAFALAN
        |--------------------------------------------------------------------------
        */
        $totalHafalan = Pembinaan::where('user_id', $user->id)
            ->count();

        /*
        |--------------------------------------------------------------------------
        | JUMLAH PENERIMAAN DANA
        | Diambil dari tabel keuangan_santris
        |--------------------------------------------------------------------------
        */
        $jumlahPenerimaan = KeuanganSantri::where('user_id', $user->id)
            ->where('status_pencairan', 'sudah')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | SUDAH SETORAN BULAN INI?
        |--------------------------------------------------------------------------
        */
        $setoranBulanIni = Pembinaan::where('user_id', $user->id)
            ->whereMonth('tanggal_setor', now()->month)
            ->whereYear('tanggal_setor', now()->year)
            ->exists();

        /*
        |--------------------------------------------------------------------------
        | DATA GRAFIK HAFALAN PER BULAN
        |--------------------------------------------------------------------------
        */
        $chartData = Pembinaan::where('user_id', $user->id)
            ->select(
                DB::raw('MONTH(tanggal_setor) as bulan'),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('total', 'bulan');

        $labels = [];
        $dataChart = [];

        for ($i = 1; $i <= 12; $i++) {
            $labels[] = Carbon::create()
                ->month($i)
                ->translatedFormat('M');

            $dataChart[] = $chartData[$i] ?? 0;
        }

        /*
        |--------------------------------------------------------------------------
        | PERIODE SETORAN
        |--------------------------------------------------------------------------
        */
        $setting = Setting::first();

        $tanggalMulai = $setting?->setoran_mulai
            ? Carbon::parse($setting->setoran_mulai)
            : null;

        $tanggalSelesai = $setting?->setoran_selesai
            ? Carbon::parse($setting->setoran_selesai)
            : null;

        $periodeAktif = false;

        if ($tanggalMulai && $tanggalSelesai) {
            $periodeAktif = now()->between(
                $tanggalMulai,
                $tanggalSelesai
            );
        }

        /*
        |--------------------------------------------------------------------------
        | STATUS ALUMNI
        |--------------------------------------------------------------------------
        */
        $isAlumni = $user->status_anbimm === 'alumni';

        /*
        |--------------------------------------------------------------------------
        | RETURN VIEW
        |--------------------------------------------------------------------------
        */
        return view('user.dashboard', compact(
            'hadir',
            'alpa',
            'izin',
            'sakit',
            'totalHafalan',
            'jumlahPenerimaan',
            'setoranBulanIni',
            'labels',
            'dataChart',
            'tanggalMulai',
            'tanggalSelesai',
            'periodeAktif',
            'isAlumni'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | PEMBINAAN USER
    |--------------------------------------------------------------------------
    */
    public function pembinaan()
    {
        $user = auth()->user();

        if ($user->status_anbimm === 'alumni') {
            return redirect()
                ->route('user.dashboard')
                ->with(
                    'error',
                    'Akun alumni tidak dapat melakukan setoran hafalan.'
                );
        }

$data = Pembinaan::where('user_id', $user->id)
    ->with('keuangan')
    ->orderBy('tanggal_setor', 'desc')
    ->get();

        $setting = Setting::first();

        $tanggalMulai = $setting?->setoran_mulai
            ? Carbon::parse($setting->setoran_mulai)
            : null;

        $tanggalSelesai = $setting?->setoran_selesai
            ? Carbon::parse($setting->setoran_selesai)
            : null;

        $periodeAktif = false;

        if ($tanggalMulai && $tanggalSelesai) {
            $periodeAktif = now()->between(
                $tanggalMulai,
                $tanggalSelesai
            );
        }

        return view('user.pembinaan', compact(
            'data',
            'periodeAktif',
            'tanggalMulai',
            'tanggalSelesai'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN ALUMNI
    |--------------------------------------------------------------------------
    */
    public function alumni()
    {
        $user = auth()->user();

        return view('user.alumni', compact('user'));
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN DATA ALUMNI
    |--------------------------------------------------------------------------
    */
    public function storeAlumni(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'tahun_tamat' => 'required',
            'status_setelah_lulus' => 'required',
            'instansi' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $user->update([
            'status_anbimm' => 'alumni'
        ]);

        return redirect()
            ->route('user.dashboard')
            ->with(
                'success',
                'Data alumni berhasil dikirim.'
            );
    }
}