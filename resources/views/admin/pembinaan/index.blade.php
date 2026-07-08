@extends('layouts.app')

@section('title', 'Pembinaan Anbimm')

@section('content')

<div class="min-h-screen bg-[#F8FAFC] p-4 md:p-8 space-y-6">

    {{-- HEADER SECTION --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-slate-800 tracking-tight">
                Monitoring <span class="text-[#1f4a44]">Pembinaan</span>
            </h1>
            <p class="text-xs md:text-sm text-slate-500 font-medium mt-1">
                Kelola progres dan rekam jejak hafalan Al-Qur'an santri.
            </p>
        </div>

        <div class="flex items-center">
            <a href="{{ route('admin.pembinaan.exportAll', ['bulan' => request('bulan')]) }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 bg-rose-600 text-white text-sm font-semibold rounded-xl hover:bg-rose-700 transition-colors shadow-sm w-full sm:w-auto justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Export PDF
            </a>
        </div>
    </div>

    {{-- FILTER SECTION --}}
    <div class="bg-white p-4 md:p-5 rounded-2xl shadow-sm border border-slate-200/60">
        <form method="GET" class="flex flex-col md:flex-row items-stretch md:items-center gap-3">

            {{-- Search Input --}}
            <div class="relative flex-1">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </span>
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari nama santri..."
                       class="w-full pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1f4a44]/20 focus:border-[#1f4a44] focus:bg-white transition-all">
            </div>

            {{-- Month Input --}}
            <div class="w-full md:w-48">
                <input type="month"
                       name="bulan"
                       value="{{ request('bulan') }}"
                       class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#1f4a44]/20 focus:border-[#1f4a44] focus:bg-white transition-all">
            </div>

            {{-- Action Buttons --}}
            <div class="flex gap-2 w-full md:w-auto">
                <button type="submit"
                        class="flex-1 md:flex-none px-5 py-2.5 bg-[#1f4a44] text-white text-sm font-semibold rounded-xl hover:bg-[#163d38] transition-colors shadow-sm text-center">
                    Terapkan Filter
                </button>

                @if(request('search') || request('bulan'))
                    <a href="{{ route('admin.pembinaan.index') }}"
                       class="flex-1 md:flex-none px-4 py-2.5 bg-slate-100 text-slate-600 text-sm font-semibold rounded-xl hover:bg-slate-200 transition-colors text-center">
                        Reset
                    </a>
                @endif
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
                        <th class="px-6 py-4 font-bold text-slate-500 uppercase tracking-wider text-[11px] text-center whitespace-nowrap">
                            Status
                        </th>
                        <th class="px-6 py-4 font-bold text-slate-500 uppercase tracking-wider text-[11px] text-center whitespace-nowrap">
                            Total Hafalan
                        </th>
                        <th class="px-6 py-4 font-bold text-slate-500 uppercase tracking-wider text-[11px] whitespace-nowrap">
                            Juz / Surah / Keterangan
                        </th>
                        <th class="px-6 py-4 font-bold text-slate-500 uppercase tracking-wider text-[11px] whitespace-nowrap">
                            Tanggal
                        </th>
                        <th class="px-6 py-4 font-bold text-slate-500 uppercase tracking-wider text-[11px] text-right whitespace-nowrap">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $user)
                        @php
                            $hafalan = $user->pembinaans->first();
                            $totalHafalan = $user->total_hafalan ?? 0;
                        @endphp

                        <tr class="hover:bg-slate-50/60 transition-colors duration-150 text-slate-600 group">

                            {{-- Nama Santri --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="font-semibold text-slate-800 text-sm group-hover:text-[#1f4a44] transition-colors">
                                    {{ $user->name }}
                                </span>
                            </td>

                            {{-- Status --}}
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                @if($user->status_anbimm == 'aktif')
                                    <span class="inline-block px-2.5 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200/40 rounded-md text-xs font-bold uppercase">
                                        Aktif
                                    </span>
                                @elseif($user->status_anbimm == 'non_aktif')
                                    <span class="inline-block px-2.5 py-1 bg-rose-50 text-rose-700 border border-rose-200/40 rounded-md text-xs font-bold uppercase">
                                        Non-Aktif
                                    </span>
                                @else
                                    <span class="inline-block px-2.5 py-1 bg-slate-100 text-slate-600 border border-slate-200/40 rounded-md text-xs font-bold uppercase">
                                        Alumni
                                    </span>
                                @endif
                            </td>

                            {{-- Total Hafalan --}}
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 bg-indigo-50 text-indigo-700 rounded-md text-xs font-semibold border border-indigo-100">
                                    {{ $totalHafalan }} Setoran
                                </span>
                            </td>

                            {{-- Juz / Surah / Keterangan --}}
                            <td class="px-6 py-4 min-w-[220px]">
                                @if($hafalan)
                                    <div class="flex flex-col space-y-0.5">
                                        <div class="font-semibold text-slate-800 text-sm">
                                            Juz {{ $hafalan->juz ?? '-' }}
                                        </div>
                                        <div class="text-xs text-emerald-700 font-medium">
                                            {{ $hafalan->nama_surah ?? '-' }}
                                        </div>
                                        @if(!empty($hafalan->ayat_dari) && !empty($hafalan->ayat_sampai))
                                            <div class="text-[11px] text-slate-400">
                                                Ayat {{ $hafalan->ayat_dari }} - {{ $hafalan->ayat_sampai }}
                                            </div>
                                        @endif
                                        @if(!empty($hafalan->keterangan))
                                            <div class="text-[11px] italic text-slate-400 mt-0.5 line-clamp-2">
                                                "{{ $hafalan->keterangan }}"
                                            </div>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-slate-400 text-xs italic">Belum ada data hafalan</span>
                                @endif
                            </td>

                            {{-- Tanggal --}}
                            <td class="px-6 py-4 whitespace-nowrap text-xs md:text-sm">
                                @if($hafalan && $hafalan->created_at)
                                    <span class="font-medium text-slate-600">
                                        {{ \Carbon\Carbon::parse($hafalan->created_at)->translatedFormat('d M Y') }}
                                    </span>
                                @else
                                    <span class="text-slate-400 italic">-</span>
                                @endif
                            </td>

                            {{-- Aksi --}}
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <a href="{{ route('admin.pembinaan.show', $user->id) }}"
                                   class="inline-flex items-center justify-center w-8 h-8 bg-slate-50 text-[#1f4a44] border border-slate-200 rounded-lg hover:bg-[#1f4a44] hover:text-white hover:border-[#1f4a44] transition-colors shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-16 text-center">
                                <div class="flex flex-col items-center space-y-2">
                                    <div class="w-14 h-14 bg-slate-50 rounded-full flex items-center justify-center border border-slate-100">
                                        <svg class="w-7 h-7 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                        </svg>
                                    </div>
                                    <h3 class="text-slate-600 font-semibold text-sm mt-1">Tidak Ada Data Pembinaan</h3>
                                    <p class="text-slate-400 text-xs">Data tidak ditemukan atau filter tidak sesuai.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- PAGINATION --}}
    @if(method_exists($users, 'links'))
        <div class="mt-4 px-1">
            {{ $users->appends(request()->all())->links() }}
        </div>
    @endif
</div>

{{-- SCRIPT JUZ/SURAH DROP-DOWN FILTER (TETAP TERPELIHARA) --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const juzSurah = {
        1: ["Al-Fatihah", "Al-Baqarah"],
        2: ["Al-Baqarah"],
        3: ["Al-Baqarah", "Ali Imran"],
        4: ["Ali Imran", "An-Nisa"],
        5: ["An-Nisa"],
        6: ["An-Nisa", "Al-Ma'idah"],
        7: ["Al-Ma'idah", "Al-An'am"],
        8: ["Al-An'am", "Al-A'raf"],
        9: ["Al-A'raf", "Al-Anfal"],
        10: ["Al-Anfal", "At-Taubah"],
        11: ["At-Taubah", "Yunus", "Hud"],
        12: ["Hud", "Yusuf"],
        13: ["Yusuf", "Ar-Ra'd", "Ibrahim"],
        14: ["Al-Hijr", "An-Nahl"],
        15: ["Al-Isra", "Al-Kahfi"],
        16: ["Al-Kahfi", "Maryam", "Ta-Ha"],
        17: ["Al-Anbiya", "Al-Hajj"],
        18: ["Al-Mu'minun", "An-Nur", "Al-Furqan"],
        19: ["Al-Furqan", "An-Naml", "Al-Qasas"],
        20: ["Al-Qasas", "Al-Ankabut", "Ar-Rum"],
        21: ["Ar-Rum", "Luqman", "As-Sajdah", "Al-Ahzab"],
        22: ["Al-Ahzab", "Yasin", "As-Saffat", "Sad"],
        23: ["Sad", "Az-Zumar", "Ghafir", "Fussilat"],
        24: ["Fussilat", "Ash-Shura", "Az-Zukhruf", "Ad-Dukhan", "Al-Jathiyah"],
        25: ["Al-Jathiyah", "Al-Ahqaf", "Muhammad", "Al-Fath", "Al-Hujurat", "Qaf", "Adh-Dhariyat"],
        26: ["Adh-Dhariyat", "At-Tur", "An-Najm", "Al-Qamar", "Ar-Rahman", "Al-Waqi'ah", "Al-Hadid"],
        27: ["Al-Hadid", "Al-Mujadilah", "Al-Hashr", "Al-Mumtahanah", "As-Saff", "Al-Jumu'ah", "Al-Munafiqun", "At-Taghabun", "At-Talaq", "At-Tahrim"],
        28: ["At-Tahrim", "Al-Mulk", "Al-Qalam", "Al-Haqqah", "Al-Ma'arij", "Nuh", "Al-Jinn", "Al-Muzzammil", "Al-Muddaththir", "Al-Qiyamah", "Al-Insan", "Al-Mursalat"],
        29: ["Al-Mulk", "Al-Qalam", "Al-Haqqah", "Al-Ma'arij", "Nuh", "Al-Jinn", "Al-Muzzammil", "Al-Muddaththir", "Al-Qiyamah", "Al-Insan", "Al-Mursalat"],
        30: [
            "An-Naba'", "An-Nazi'at", "'Abasa", "At-Takwir", "Al-Infitar",
            "Al-Mutaffifin", "Al-Inshiqaq", "Al-Buruj", "At-Tariq",
            "Al-A'la", "Al-Ghashiyah", "Al-Fajr", "Al-Balad",
            "Ash-Shams", "Al-Lail", "Ad-Duha", "Ash-Sharh",
            "At-Tin", "Al-'Alaq", "Al-Qadr", "Al-Bayyinah",
            "Az-Zalzalah", "Al-'Adiyat", "Al-Qari'ah", "At-Takathur",
            "Al-'Asr", "Al-Humazah", "Al-Fil", "Quraisy",
            "Al-Ma'un", "Al-Kawthar", "Al-Kafirun", "An-Nasr",
            "Al-Lahab", "Al-Ikhlas", "Al-Falaq", "An-Nas"
        ]
    };

    const juzSelect = document.getElementById('juzSelect');
    const surahSelect = document.getElementById('surahSelect');

    if (!juzSelect || !surahSelect) {
        return;
    }

    function loadSurah(juz, selectedSurah = null) {
        surahSelect.innerHTML = '<option value="">Pilih Surah</option>';

        if (!juzSurah[juz]) {
            return;
        }

        juzSurah[juz].forEach(function (surah) {
            const option = document.createElement('option');
            option.value = surah;
            option.textContent = surah;

            if (selectedSurah && selectedSurah === surah) {
                option.selected = true;
            }

            surahSelect.appendChild(option);
        });
    }

    juzSelect.addEventListener('change', function () {
        loadSurah(this.value);
    });

    const currentJuz = juzSelect.value;
    const currentSurah = surahSelect.dataset.selected || '';

    if (currentJuz) {
        loadSurah(currentJuz, currentSurah);
    }
});
</script>

@endsection