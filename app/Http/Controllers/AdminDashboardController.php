<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Setting;
use App\Models\Pembinaan;
use App\Models\LogAktivitas;
use App\Models\KeuanganSantri;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | FILTER BULAN
        |--------------------------------------------------------------------------
        */
        $month = $request->month ?? now()->format('m');
        $year  = now()->year;

        /*
        |--------------------------------------------------------------------------
        | STATISTIK USER
        |--------------------------------------------------------------------------
        */
        $totalUser = User::where('status', 'approved')->count();

        $totalPending = User::where('status', 'pending')->count();

        $totalRejected = User::where('status', 'rejected')->count();

        $approvedThisMonth = User::where('status', 'approved')
            ->whereYear('updated_at', $year)
            ->whereMonth('updated_at', $month)
            ->count();

        /*
        |--------------------------------------------------------------------------
        | STATISTIK PEMBINAAN
        |--------------------------------------------------------------------------
        */

        // Total seluruh setoran hafalan
        $totalHafalan = Pembinaan::count();

        // Total dana sudah cair (diambil dari tabel keuangan_santris)
        $totalSudahCair = KeuanganSantri::where('status_pencairan', 'sudah')
            ->count();

        // Total dana belum cair
        $totalBelumCair = KeuanganSantri::where(function ($query) {
            $query->where('status_pencairan', 'belum')
                  ->orWhereNull('status_pencairan');
        })->count();

        /*
        |--------------------------------------------------------------------------
        | BELUM SETORAN BULAN INI
        |--------------------------------------------------------------------------
        | User role "user" yang belum punya data pembinaan pada bulan ini
        */
        $belumSetoranBulanIni = User::role('user')
            ->whereDoesntHave('pembinaans', function ($query) use ($month, $year) {
                $query->whereYear('tanggal_setor', $year)
                      ->whereMonth('tanggal_setor', $month);
            })
            ->count();

        /*
        |--------------------------------------------------------------------------
        | GRAFIK TOTAL HAFALAN PER BULAN
        |--------------------------------------------------------------------------
        */
        $monthlyHafalan = collect(range(1, 12))->map(function ($bulan) use ($year) {
            return Pembinaan::whereYear('tanggal_setor', $year)
                ->whereMonth('tanggal_setor', $bulan)
                ->count();
        });

        /*
        |--------------------------------------------------------------------------
        | GRAFIK USER APPROVED PER BULAN
        |--------------------------------------------------------------------------
        | Tetap disediakan kalau view lama masih memakainya
        */
        $monthlyData = collect(range(1, 12))->map(function ($bulan) use ($year) {
            return User::where('status', 'approved')
                ->whereYear('updated_at', $year)
                ->whereMonth('updated_at', $bulan)
                ->count();
        });

        /*
        |--------------------------------------------------------------------------
        | AKTIVITAS TERBARU
        |--------------------------------------------------------------------------
        */
        $recentLogs = LogAktivitas::latest()
            ->take(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | CEK PERIODE SETORAN
        |--------------------------------------------------------------------------
        */
        $setting = Setting::first();
        $periodeAktif = false;

        if (
            $setting &&
            $setting->setoran_mulai &&
            $setting->setoran_selesai
        ) {
            $periodeAktif = now()->between(
                $setting->setoran_mulai,
                $setting->setoran_selesai
            );
        }

        /*
        |--------------------------------------------------------------------------
        | RETURN VIEW
        |--------------------------------------------------------------------------
        */
        return view('admin.dashboard', [
            // Statistik user
            'totalUser'            => $totalUser,
            'totalPending'         => $totalPending,
            'totalRejected'        => $totalRejected,
            'approvedThisMonth'    => $approvedThisMonth,

            // Statistik dashboard utama
            'totalHafalan'         => $totalHafalan,
            'totalSudahCair'       => $totalSudahCair,
            'totalBelumCair'       => $totalBelumCair,
            'belumSetoranBulanIni' => $belumSetoranBulanIni,

            // Grafik
            'monthlyData'          => $monthlyData,
            'monthlyHafalan'       => $monthlyHafalan,

            // Aktivitas & pengaturan
            'recentLogs'           => $recentLogs,
            'month'                => $month,
            'periodeAktif'         => $periodeAktif,
            'setting'              => $setting,
        ]);
    }
}