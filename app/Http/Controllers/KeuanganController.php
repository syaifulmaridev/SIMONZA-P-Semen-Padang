<?php

namespace App\Http\Controllers;

use App\Models\KeuanganSantri;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KeuanganController extends Controller
{
    public function index(Request $request)
{
    $users = User::query()
        ->whereHas('pembinaan')
        ->with([
            'pembinaan',
            'keuanganTerakhir'
        ])
        ->when($request->search, function ($query, $search) {
            $query->where('name', 'like', "%{$search}%");
        })
        ->paginate(10);

    return view('admin.keuangan.index', compact('users'));
}

    public function show($id)
    {
        $user = User::findOrFail($id);

        $data = KeuanganSantri::where('user_id', $id)
            ->latest('tanggal')
            ->paginate(10);

        return view('admin.keuangan.show', compact('user', 'data'));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'status_kehadiran' => 'required|in:hadir,izin,sakit,alpa',
            'status_pencairan' => 'required|in:belum,sudah',
            'bukti_pembayaran' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'catatan' => 'nullable|string',
        ]);

        $path = null;

        if ($request->hasFile('bukti_pembayaran')) {
            $path = $request->file('bukti_pembayaran')
                ->store('bukti_pembayaran', 'public');
        }

        KeuanganSantri::create([
            'user_id' => $id,
            'tanggal' => $request->tanggal,
            'status_kehadiran' => $request->status_kehadiran,
            'status_pencairan' => $request->status_pencairan,
            'bukti_pembayaran' => $path,
            'catatan' => $request->catatan,
        ]);

        return redirect()
            ->route('admin.keuangan.show', $id)
            ->with('success', 'Data keuangan berhasil disimpan.');
    }

    public function destroy($id)
    {
        $item = KeuanganSantri::findOrFail($id);

        if (
            $item->bukti_pembayaran &&
            Storage::disk('public')->exists($item->bukti_pembayaran)
        ) {
            Storage::disk('public')->delete($item->bukti_pembayaran);
        }

        $userId = $item->user_id;

        $item->delete();

        return redirect()
            ->route('admin.keuangan.show', $userId)
            ->with('success', 'Data berhasil dihapus.');
    }
}