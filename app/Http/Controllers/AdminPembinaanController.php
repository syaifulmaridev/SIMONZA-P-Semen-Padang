<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pembinaan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminPembinaanController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DASHBOARD MONITORING PEMBINAAN
    |--------------------------------------------------------------------------
    */
   public function index(Request $request)
{
    $search = $request->search;
    $bulan  = $request->bulan;

    $users = User::query()

        // Hitung total hafalan sesuai bulan
        ->withCount([
            'pembinaans as total_hafalan' => function ($query) use ($bulan) {

                if ($bulan) {

                    $query->whereYear(
                        'tanggal_setor',
                        date('Y', strtotime($bulan))
                    )

                    ->whereMonth(
                        'tanggal_setor',
                        date('m', strtotime($bulan))
                    );
                }
            }
        ])

        // Ambil data pembinaan
        ->with([
            'pembinaans' => function ($query) use ($bulan) {

                if ($bulan) {

                    $query->whereYear(
                        'tanggal_setor',
                        date('Y', strtotime($bulan))
                    )

                    ->whereMonth(
                        'tanggal_setor',
                        date('m', strtotime($bulan)));
                }

                $query->orderBy(
                    'tanggal_setor',
                    'desc'
                );
            }
        ])

        // Search nama
        ->when($search, function ($query) use ($search) {

            $query->where(
                'name',
                'like',
                "%{$search}%"
            );

        })

        ->orderBy('name')

        ->paginate(10)

        ->withQueryString();

    return view(
        'admin.pembinaan.index',
        compact('users')
    );
}

    /*
    |--------------------------------------------------------------------------
    | DETAIL USER
    |--------------------------------------------------------------------------
    */
    public function show(User $user, Request $request)
    {
        $query = $user->pembinaans();

        if ($request->bulan) {
            $query->whereYear('tanggal_setor', date('Y', strtotime($request->bulan)))
                  ->whereMonth('tanggal_setor', date('m', strtotime($request->bulan)));
        }

        $data = $query
            ->orderBy('tanggal_setor', 'desc')
            ->paginate(10)
            ->withQueryString();

        $totalHafalan = $user->pembinaans()->count();

        $totalHadir = 0;
        $totalIzin  = 0;
        $totalSakit = 0;
        $totalAlpa  = 0;

        return view('admin.pembinaan.detail', compact(
            'user',
            'data',
            'totalHafalan',
            'totalHadir',
            'totalIzin',
            'totalSakit',
            'totalAlpa'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN DATA PEMBINAAN
    |--------------------------------------------------------------------------
    */
    public function store(Request $request, User $user)
    {
        $request->validate([
            'tanggal_setor' => 'required|date',
            'juz'           => 'required|integer|min:1|max:30',
            'nama_surah'    => 'required|string|max:255',
            'rentang_ayat'  => 'required|string|max:255',
            'keterangan'    => 'nullable|string',
        ]);

        $hafalan = 'Juz ' . $request->juz .
                   ' - ' . $request->nama_surah .
                   ' - Ayat ' . $request->rentang_ayat;

        Pembinaan::create([
            'user_id'            => $user->id,
            'pembina_id'         => auth()->id(),
            'tanggal_setor'      => $request->tanggal_setor,
            'juz'                => $request->juz,
            'nama_surah'         => $request->nama_surah,
            'rentang_ayat'       => $request->rentang_ayat,
            'hafalan'            => $hafalan,
            'keterangan'         => $request->keterangan,
            'keterangan_hafalan' => $request->keterangan,
        ]);

        return back()->with('success', 'Data pembinaan berhasil ditambahkan.');
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE STATUS ANBIMM
    |--------------------------------------------------------------------------
    */
    public function updateStatus(Request $request, User $user)
    {
        $request->validate([
            'status_anbimm' => 'required|in:aktif,non_aktif,alumni',
        ]);

        $user->update([
            'status_anbimm' => $request->status_anbimm,
        ]);

        return back()->with('success', 'Status berhasil diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS DATA
    |--------------------------------------------------------------------------
    */
    public function destroy(Pembinaan $pembinaan)
    {
        $pembinaan->delete();

        return back()->with('success', 'Data berhasil dihapus.');
    }

    /*
    |--------------------------------------------------------------------------
    | EXPORT PDF PER USER
    |--------------------------------------------------------------------------
    */
    public function export(User $user, Request $request)
    {
        $bulanInput = $request->bulan;

        $query = $user->pembinaans();

        if ($bulanInput) {
            $query->whereYear('tanggal_setor', date('Y', strtotime($bulanInput)))
                  ->whereMonth('tanggal_setor', date('m', strtotime($bulanInput)));
        }

        $data = $query
            ->orderBy('tanggal_setor', 'asc')
            ->get();

        $totalHafalan = $data->count();

        $totalHadir = 0;
        $totalIzin  = 0;
        $totalSakit = 0;
        $totalAlpa  = 0;

        $pdf = Pdf::loadView(
            'admin.pembinaan.pdf',
            compact(
                'user',
                'data',
                'totalHafalan',
                'totalHadir',
                'totalIzin',
                'totalSakit',
                'totalAlpa',
                'bulanInput'
            )
        );

        return $pdf->download('laporan-' . $user->name . '.pdf');
    }

    /*
    |--------------------------------------------------------------------------
    | EXPORT PDF SEMUA USER
    |--------------------------------------------------------------------------
    */
    public function exportAll(Request $request)
    {
        $bulanInput = $request->bulan ?? now()->format('Y-m');

        $bulan = date('m', strtotime($bulanInput));
        $tahun = date('Y', strtotime($bulanInput));

        $users = User::whereHas('pembinaans', function ($query) use ($bulan, $tahun) {

        $query->whereMonth('tanggal_setor', $bulan)
              ->whereYear('tanggal_setor', $tahun);

    })

    ->with([

        'pembinaans' => function ($query) use ($bulan, $tahun) {

            $query->whereMonth('tanggal_setor', $bulan)
                  ->whereYear('tanggal_setor', $tahun)
                  ->orderBy('tanggal_setor', 'asc');

        },

        'keuanganTerakhir'

    ])

    ->orderBy('name')

    ->get();

        $pdf = Pdf::loadView(
            'admin.pembinaan.pdf_all',
            compact('users', 'bulanInput')
        );

        return $pdf->download('laporan-pembinaan-' . $bulanInput . '.pdf');
    }

public function generatePdf(Request $request)
{
    $data = collect($request->all());

    $pdf = Pdf::loadView(
        'admin.pembinaan.pdf_all',
        [
            'users' => [],
            'bulanInput' => now()->format('Y-m')
        ]
    );

    $fileName = 'laporan_' . time() . '.pdf';

    $pdf->save(
        public_path('pdf/' . $fileName)
    );

    return response()->json([
        'status' => 'success',
        'url' => asset('pdf/' . $fileName)
    ]);
}
}