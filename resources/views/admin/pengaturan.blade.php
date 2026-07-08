@extends('layouts.app')

@section('title','Pengaturan Periode')

@section('content')

<div class="max-w-5xl mx-auto pb-10 space-y-6">

    {{-- HEADER --}}
    <div class="text-center md:text-left">
        <h1 class="text-2xl md:text-3xl font-bold text-slate-800 tracking-tight">
            Pengaturan <span class="text-emerald-600 font-extrabold">Periode</span>
        </h1>
        <p class="text-sm text-slate-500 font-medium mt-1">
            Atur dan konfigurasi jendela waktu periode setoran hafalan santri.
        </p>
    </div>

    {{-- ALERT SUCCESS --}}
    @if(session('success'))
        <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-100/80 text-emerald-800 px-5 py-4 rounded-xl shadow-sm">
            <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                      d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                      clip-rule="evenodd"/>
            </svg>
            <span class="font-semibold text-sm">{{ session('success') }}</span>
        </div>
    @endif

    {{-- INFORMASI --}}
    <div class="bg-white border border-slate-200/60 rounded-2xl p-5 shadow-sm flex gap-4 items-start">
        <div class="w-10 h-10 bg-slate-50 border border-slate-100 rounded-xl flex items-center justify-center text-slate-600 flex-shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
            </svg>
        </div>
        <div>
            <h3 class="font-bold text-slate-800 text-sm mb-0.5">
                Pilihan Pengaturan
            </h3>
            <p class="text-xs md:text-sm text-slate-500 leading-relaxed font-medium">
                Anda dapat menggunakan rekomendasi periode otomatis berdasarkan periode sebelumnya, atau mengatur tanggal mulai dan selesai secara manual sesuai kebutuhan operasional.
            </p>
        </div>
    </div>

    {{-- REKOMENDASI PERIODE --}}
    @if($rekomMulai && $rekomSelesai)
        <div class="bg-indigo-50/60 border border-indigo-100 rounded-2xl p-5 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 bg-indigo-600 rounded-xl flex items-center justify-center text-white flex-shrink-0 shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-indigo-900 text-sm">
                            Rekomendasi Periode Berikutnya
                        </h3>
                        <p class="text-xs md:text-sm text-indigo-700 font-semibold mt-0.5">
                            {{ $rekomMulai->translatedFormat('d F Y') }} 
                            <span class="text-indigo-400 mx-1">s/d</span> 
                            {{ $rekomSelesai->translatedFormat('d F Y') }}
                        </p>
                    </div>
                </div>

                <button type="button"
                        onclick="
                            document.getElementById('setoran_mulai').value='{{ $rekomMulai->format('Y-m-d') }}';
                            document.getElementById('setoran_selesai').value='{{ $rekomSelesai->format('Y-m-d') }}';
                        "
                        class="w-full sm:w-auto text-center px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-bold text-xs uppercase tracking-wider transition shadow-sm duration-150">
                    Gunakan Rekomendasi
                </button>
            </div>
        </div>
    @endif

    {{-- FORM PENGATURAN --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">

        {{-- HEADER CARD --}}
        <div class="px-6 py-5 bg-slate-50 border-b border-slate-100 flex items-center gap-3.5">
            <div class="w-11 h-11 bg-slate-800 rounded-xl flex items-center justify-center text-white flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <div>
                <h2 class="font-bold text-slate-800 text-sm tracking-wide">
                    Periode Aktif Saat Ini
                </h2>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-0.5">
                    Konfigurasi Jendela Waktu
                </p>
            </div>
        </div>

        <div class="p-6 md:p-8">
            <form action="{{ route('admin.pengaturan.update') }}"
                  method="POST"
                  class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    {{-- TANGGAL MULAI --}}
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2.5">
                            Tanggal Pembukaan Periode
                        </label>
                        <div class="relative">
                            <input type="date"
                                   id="setoran_mulai"
                                   name="setoran_mulai"
                                   value="{{ old('setoran_mulai', optional($setting->setoran_mulai)->format('Y-m-d')) }}"
                                   required
                                   class="w-full bg-slate-50 border border-slate-200/70 rounded-xl p-3.5 text-sm font-semibold text-slate-700 focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all">
                        </div>
                    </div>

                    {{-- TANGGAL SELESAI --}}
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2.5">
                            Tanggal Penutupan Periode
                        </label>
                        <div class="relative">
                            <input type="date"
                                   id="setoran_selesai"
                                   name="setoran_selesai"
                                   value="{{ old('setoran_selesai', optional($setting->setoran_selesai)->format('Y-m-d')) }}"
                                   required
                                   class="w-full bg-slate-50 border border-slate-200/70 rounded-xl p-3.5 text-sm font-semibold text-slate-700 focus:bg-white focus:border-rose-500 focus:ring-4 focus:ring-rose-500/10 transition-all">
                        </div>
                    </div>
                </div>

                {{-- INFO BOX --}}
                <div class="bg-amber-50/70 rounded-xl p-4 border border-amber-200/60 flex gap-3 items-start">
                    <div class="text-amber-600 mt-0.5 flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="text-xs text-amber-800 font-semibold leading-relaxed">
                        Perhatian: Perubahan eksekusi tanggal periode ini akan langsung mengunci atau membuka hak akses seluruh santri/user untuk menginput rekaman data setoran hafalan baru.
                    </p>
                </div>

                {{-- BUTTON --}}
                <button type="submit"
                        class="w-full flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white py-3.5 rounded-xl font-bold text-xs uppercase tracking-widest shadow-md hover:shadow-lg shadow-emerald-600/10 transition duration-150">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    Simpan Konfigurasi Baru
                </button>
            </form>
        </div>
    </div>

    {{-- RIWAYAT PERIODE --}}
    @if($riwayat->count())
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                <h3 class="text-base font-bold text-slate-800 tracking-tight">
                    Riwayat Pencatatan Periode
                </h3>
            </div>

            <div class="divide-y divide-slate-100">
                @foreach($riwayat as $item)
                    <div class="px-6 py-4 flex items-center justify-between hover:bg-slate-50/50 transition-colors">
                        <div class="flex items-center gap-4">
                            <div class="w-9 h-9 bg-slate-100 rounded-lg flex items-center justify-center text-slate-500 hidden sm:flex">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold text-sm text-slate-700">
                                    {{ $item->setoran_mulai->translatedFormat('d F Y') }} 
                                    <span class="text-slate-400 font-normal px-0.5"> sampai </span> 
                                    {{ $item->setoran_selesai->translatedFormat('d F Y') }}
                                </p>
                                <p class="text-[11px] text-slate-400 mt-0.5 font-medium">
                                    Arsip disimpan • {{ $item->created_at->diffForHumans() }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- FOOTER --}}
    <p class="text-center text-slate-400 text-[10px] font-bold uppercase tracking-widest pt-2">
        Sistem Terakhir Diperbarui: {{ $setting->updated_at?->diffForHumans() ?? '-' }}
    </p>

</div>

@endsection