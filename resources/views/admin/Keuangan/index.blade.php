@extends('layouts.app')

@section('title', 'Keuangan')

@section('content')
<div class="min-h-screen bg-[#F8FAFC] p-4 md:p-8 space-y-6">

    {{-- HEADER SECTION --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-slate-800 tracking-tight">
                Monitoring <span class="text-[#1f4a44]">Keuangan</span>
            </h1>
            <p class="text-xs md:text-sm text-slate-500 font-medium mt-1">
                Kelola kehadiran, pencairan dana, dan bukti pembayaran santri.
            </p>
        </div>
    </div>

    {{-- SEARCH & FILTER BULAN --}}
    <div class="bg-white rounded-2xl p-4 md:p-5 shadow-sm border border-slate-200/60">
        <form method="GET">
            <div class="flex flex-col md:flex-row gap-3">

                {{-- Search Nama --}}
                <div class="flex-1 relative">
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari nama santri..."
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1f4a44]/20 focus:border-[#1f4a44] focus:bg-white transition-all">
                </div>

                {{-- Filter Bulan --}}
                <div class="w-full md:w-48">
                    <input type="month"
                           name="bulan"
                           value="{{ request('bulan') }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#1f4a44]/20 focus:border-[#1f4a44] focus:bg-white transition-all">
                </div>

                {{-- Tombol Aksi --}}
                <div class="flex gap-2 w-full md:w-auto">
                    <button type="submit"
                            class="flex-1 md:flex-none px-5 py-2.5 bg-[#1f4a44] text-white rounded-xl text-sm font-semibold hover:bg-[#163d38] transition-colors shadow-sm">
                        Terapkan
                    </button>

                    @if(request('search') || request('bulan'))
                        <a href="{{ route('admin.keuangan.index') }}"
                           class="flex-1 md:flex-none px-5 py-2.5 bg-slate-100 text-slate-600 rounded-xl text-sm font-semibold hover:bg-slate-200 transition-colors text-center">
                            Reset
                        </a>
                    @endif
                </div>

            </div>
        </form>
    </div>

    {{-- DATA TABLE CARD --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200/60">
                        <th class="px-6 py-4 font-bold text-slate-500 uppercase tracking-wider text-[11px] whitespace-nowrap">
                            Nama Santri
                        </th>
                        <th class="px-6 py-4 text-center font-bold text-slate-500 uppercase tracking-wider text-[11px] whitespace-nowrap">
                            Tanggal Terakhir
                        </th>
                        <th class="px-6 py-4 text-center font-bold text-slate-500 uppercase tracking-wider text-[11px] whitespace-nowrap">
                            Kehadiran
                        </th>
                        <th class="px-6 py-4 text-center font-bold text-slate-500 uppercase tracking-wider text-[11px] whitespace-nowrap">
                            Status Pencairan
                        </th>
                        <th class="px-6 py-4 text-center font-bold text-slate-500 uppercase tracking-wider text-[11px] whitespace-nowrap">
                            Bukti
                        </th>
                        <th class="px-6 py-4 text-center font-bold text-slate-500 uppercase tracking-wider text-[11px] whitespace-nowrap">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $user)
                        @php
                            $last = $user->keuanganTerakhir;
                        @endphp

                        <tr class="hover:bg-slate-50/60 transition-colors duration-150 text-slate-600">
                            
                            {{-- Nama --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="font-semibold text-slate-800 text-sm">
                                    {{ $user->name }}
                                </span>
                            </td>

                            {{-- Tanggal --}}
                            <td class="px-6 py-4 text-center text-xs md:text-sm whitespace-nowrap">
                                @if($last)
                                    <span class="font-medium text-slate-700">
                                        {{ \Carbon\Carbon::parse($last->tanggal)->translatedFormat('d M Y') }}
                                    </span>
                                @else
                                    <span class="text-slate-400 italic">Belum absen</span>
                                @endif
                            </td>

                            {{-- Kehadiran --}}
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                @if($last)
                                    @php
                                        $badgeKehadiran = [
                                            'hadir' => 'bg-emerald-50 text-emerald-700 border-emerald-200/40',
                                            'izin'  => 'bg-amber-50 text-amber-700 border-amber-200/40',
                                            'sakit' => 'bg-blue-50 text-blue-700 border-blue-200/40',
                                            'alpa'  => 'bg-rose-50 text-rose-700 border-rose-200/40',
                                        ];
                                    @endphp

                                    <span class="inline-block px-2.5 py-1 rounded-md text-xs font-bold uppercase border {{ $badgeKehadiran[$last->status_kehadiran] ?? 'bg-slate-100 text-slate-600' }}">
                                        {{ $last->status_kehadiran }}
                                    </span>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>

                            {{-- Status Pencairan --}}
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                @if($last)
                                    @if($last->status_pencairan === 'sudah')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/40">
                                            <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span> Dicairkan
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200/40">
                                            <span class="w-1.5 h-1.5 bg-amber-500 rounded-full"></span> Belum Cair
                                        </span>
                                    @endif
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>

                            {{-- Bukti --}}
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                @if($last && $last->bukti_pembayaran)
                                    <a href="{{ asset('storage/' . $last->bukti_pembayaran) }}"
                                       target="_blank"
                                       class="inline-flex items-center justify-center px-2.5 py-1 bg-indigo-50 text-indigo-600 rounded-md text-xs font-semibold hover:bg-indigo-600 hover:text-white transition-colors">
                                        Lihat Bukti
                                    </a>
                                @else
                                    <span class="text-xs text-slate-400 italic">Belum diunggah</span>
                                @endif
                            </td>

                            {{-- Aksi --}}
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                <a href="{{ route('admin.keuangan.show', $user->id) }}"
                                   class="inline-flex items-center px-3 py-1.5 bg-[#1f4a44] text-white rounded-lg text-xs font-semibold hover:bg-[#163d38] transition-colors shadow-sm">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-16 text-center">
                                <div class="flex flex-col items-center space-y-2">
                                    <div class="w-14 h-14 bg-slate-50 rounded-full flex items-center justify-center border border-slate-100">
                                        <svg class="w-7 h-7 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                    <h3 class="text-slate-600 font-semibold text-sm mt-1">Tidak Ada Data Santri</h3>
                                    <p class="text-slate-400 text-xs">Data keuangan tidak ditemukan atau belum dimasukkan.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if(method_exists($users, 'links'))
            <div class="p-4 bg-slate-50 border-t border-slate-200/60">
                {{ $users->appends(request()->all())->links() }}
            </div>
        @endif
    </div>
</div>
@endsection