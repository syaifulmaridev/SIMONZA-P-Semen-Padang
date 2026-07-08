@extends('layouts.app')

@section('title', 'Detail Keuangan')

@section('content')

<div class="min-h-screen bg-[#F8FAFC] p-4 md:p-8 space-y-8">

    {{-- Header --}}
    <div class="bg-[#1f4a44] text-white rounded-[2.5rem] p-8 md:p-10 shadow-2xl">
        <h1 class="text-3xl md:text-4xl font-black">
            {{ $user->name }}
        </h1>
        <p class="text-emerald-100 mt-2">
            Kelola kehadiran, pencairan dana, dan bukti pembayaran.
        </p>
    </div>

    {{-- Form Input --}}
    <div class="bg-white rounded-[2rem] p-8 shadow-sm border border-slate-100">
        <h3 class="text-xl font-black text-slate-800 mb-6">
            Input Data Keuangan
        </h3>

        <form method="POST"
              action="{{ route('admin.keuangan.store', $user->id) }}"
              enctype="multipart/form-data"
              class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Tanggal --}}
                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Tanggal
                    </label>
                    <input type="date"
                           name="tanggal"
                           value="{{ old('tanggal', date('Y-m-d')) }}"
                           required
                           class="w-full bg-slate-50 border-none rounded-xl px-4 py-3">
                </div>

                {{-- Status Kehadiran --}}
                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Status Kehadiran
                    </label>
                    <select name="status_kehadiran"
                            required
                            class="w-full bg-slate-50 border-none rounded-xl px-4 py-3">
                        <option value="hadir">Hadir</option>
                        <option value="izin">Izin</option>
                        <option value="sakit">Sakit</option>
                        <option value="alpa">Alpa</option>
                    </select>
                </div>

                {{-- Status Pencairan --}}
                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Status Pencairan
                    </label>
                    <select name="status_pencairan"
                            required
                            class="w-full bg-slate-50 border-none rounded-xl px-4 py-3">
                        <option value="belum">Belum Cair</option>
                        <option value="sudah">Sudah Cair</option>
                    </select>
                </div>

                {{-- Bukti Pembayaran --}}
                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Bukti Pembayaran
                    </label>
                    <input type="file"
                           name="bukti_pembayaran"
                           accept="image/*"
                           class="w-full bg-slate-50 rounded-xl px-4 py-3">
                </div>
            </div>

            {{-- Catatan --}}
            <div>
                <label class="block text-sm font-semibold mb-2">
                    Catatan
                </label>
                <textarea name="catatan"
                          rows="3"
                          class="w-full bg-slate-50 border-none rounded-xl px-4 py-3"
                          placeholder="Tambahkan catatan jika diperlukan...">{{ old('catatan') }}</textarea>
            </div>

            {{-- Tombol Simpan --}}
            <button type="submit"
                    class="px-8 py-3 bg-[#1f4a44] text-white rounded-xl font-bold hover:bg-[#163d38] transition">
                Simpan Data
            </button>
        </form>
    </div>

    {{-- Riwayat Keuangan --}}
    <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
        <div class="p-6 border-b border-slate-100">
            <h3 class="text-xl font-black text-slate-800">
                Riwayat Keuangan
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100">
                        <th class="px-6 py-4 font-black text-slate-400 uppercase tracking-widest text-[10px]">
                            Tanggal
                        </th>
                        <th class="px-6 py-4 font-black text-slate-400 uppercase tracking-widest text-[10px] text-center">
                            Kehadiran
                        </th>
                        <th class="px-6 py-4 font-black text-slate-400 uppercase tracking-widest text-[10px] text-center">
                            Status Dana
                        </th>
                        <th class="px-6 py-4 font-black text-slate-400 uppercase tracking-widest text-[10px] text-center">
                            Bukti
                        </th>
                        <th class="px-6 py-4 font-black text-slate-400 uppercase tracking-widest text-[10px]">
                            Catatan
                        </th>
                        <th class="px-6 py-4 font-black text-slate-400 uppercase tracking-widest text-[10px] text-right">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-50">
                    @forelse($data as $item)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-6 py-4 font-semibold text-slate-800">
                                {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}
                            </td>

                            <td class="px-6 py-4 text-center">
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700 uppercase">
                                    {{ $item->status_kehadiran }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-center">
                                @if($item->status_pencairan === 'sudah')
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-600">
                                        Dicairkan
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-600">
                                        Belum Cair
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-center">
                                @if($item->bukti_pembayaran)
                                    <a href="{{ asset('storage/' . $item->bukti_pembayaran) }}"
                                       target="_blank"
                                       class="text-blue-600 font-semibold hover:underline">
                                        Lihat
                                    </a>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-slate-500">
                                {{ $item->catatan ?? '-' }}
                            </td>

                            <td class="px-6 py-4 text-right">
                                <form method="POST"
                                      action="{{ route('admin.keuangan.destroy', $item->id) }}"
                                      onsubmit="return confirm('Hapus data ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="text-rose-600 hover:text-rose-700 font-semibold">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6"
                                class="px-6 py-12 text-center text-slate-400 italic">
                                Belum ada data keuangan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-6 bg-slate-50/50">
            {{ $data->links() }}
        </div>
    </div>
</div>

@endsection