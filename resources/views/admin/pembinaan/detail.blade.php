@extends('layouts.app')

@section('title', 'Detail Pembinaan')

@section('content')

<div class="min-h-screen bg-[#F8FAFC] p-4 md:p-8 space-y-10">

    {{-- Header Profile --}}
    <div class="relative overflow-hidden bg-[#1f4a44] rounded-[2.5rem] p-8 md:p-10 text-white shadow-2xl">
        <div class="absolute top-[-20%] right-[-10%] w-80 h-80 bg-emerald-500/10 rounded-full blur-3xl"></div>

        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-10">
            <div>
                <div class="inline-flex items-center gap-2 bg-white/10 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest mb-4 border border-white/10">
                    <span class="w-2 h-2 bg-emerald-400 rounded-full animate-pulse"></span>
                    Monitoring Profile
                </div>

                <h2 class="text-4xl font-black tracking-tight">
                    {{ $user->name }}
                </h2>

                <p class="text-emerald-100/70 mt-2 font-medium">
                    NIK: {{ $user->nik }}
                </p>
            </div>

            <div class="bg-white/10 backdrop-blur-md border border-white/10 p-6 rounded-[1.5rem] text-center min-w-[180px]">
                <p class="text-[10px] font-black uppercase tracking-widest opacity-60 mb-1">
                    Total Hafalan
                </p>
                <p class="text-4xl font-black text-white">
                    {{ $totalHafalan ?? 0 }}
                </p>
            </div>
        </div>
    </div>

    {{-- Form Input --}}
    <div class="bg-white rounded-[2.5rem] p-8 md:p-10 shadow-sm border border-slate-100">

        <div class="flex items-center gap-4 mb-10">
            <div class="w-12 h-12 bg-emerald-100 text-[#1f4a44] rounded-2xl flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
            </div>
            <div>
                <h3 class="text-xl font-black text-slate-800">Input Setoran Hafalan</h3>
                <p class="text-sm text-slate-400 font-medium italic">
                    Tambahkan data hafalan terbaru santri.
                </p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.pembinaan.store', $user->id) }}" class="space-y-8">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Tanggal Setor --}}
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">
                        Tanggal Setor
                    </label>
                    <input type="date"
                           name="tanggal_setor"
                           value="{{ old('tanggal_setor', date('Y-m-d')) }}"
                           required
                           class="w-full bg-slate-50 border-none rounded-2xl px-5 py-4 font-semibold text-slate-700 focus:ring-4 focus:ring-emerald-500/10">
                </div>

                {{-- Juz --}}
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">
                        Juz
                    </label>
                    <select id="juzSelect"
                            name="juz"
                            required
                            class="w-full bg-slate-50 border-none rounded-2xl px-5 py-4 font-semibold text-slate-700 focus:ring-4 focus:ring-emerald-500/10">
                        <option value="">Pilih Juz</option>
                        @for($i = 1; $i <= 30; $i++)
                            <option value="{{ $i }}" {{ old('juz') == $i ? 'selected' : '' }}>
                                Juz {{ $i }}
                            </option>
                        @endfor
                    </select>
                </div>

                {{-- Surah --}}
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">
                        Surah
                    </label>
                    <select id="surahSelect"
                            name="nama_surah"
                            data-selected="{{ old('nama_surah') }}"
                            required
                            class="w-full bg-slate-50 border-none rounded-2xl px-5 py-4 font-semibold text-slate-700 focus:ring-4 focus:ring-emerald-500/10">
                        <option value="">Pilih Surah</option>
                    </select>
                </div>

                {{-- Rentang Ayat --}}
                    <div class="md:col-span-2">
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">
                            Rentang Ayat
                        </label>
                        <input type="text"
                            name="rentang_ayat"
                            value="{{ old('rentang_ayat') }}"
                            placeholder="Contoh: Ayat 1-10 atau Ayat 25"
                            required
                            class="w-full bg-slate-50 border-none rounded-2xl px-5 py-4 font-semibold text-slate-700 focus:ring-4 focus:ring-emerald-500/10">
                    </div>
            </div>

            {{-- Keterangan --}}
            <div>
                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">
                    Keterangan
                </label>
                <textarea name="keterangan"
                          rows="3"
                          placeholder="Contoh: Hafalan lancar dan tajwid sudah baik"
                          class="w-full bg-slate-50 border-none rounded-2xl px-5 py-4 font-semibold text-slate-700 focus:ring-4 focus:ring-emerald-500/10">{{ old('keterangan') }}</textarea>
            </div>

            <div>
                <button type="submit"
                        class="w-full md:w-auto px-12 py-4 bg-[#1f4a44] text-white rounded-2xl font-black shadow-xl shadow-emerald-900/20 hover:scale-[1.02] active:scale-95 transition-all">
                    Simpan Data Pembinaan
                </button>
            </div>
        </form>
    </div>

    {{-- Riwayat Setoran --}}
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
        <div class="p-8 border-b border-slate-50">
            <h3 class="text-xl font-black text-slate-800">Riwayat Setoran</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="bg-slate-50 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">
                        <th class="px-8 py-5">Tanggal</th>
                        <th class="px-8 py-5">Juz</th>
                        <th class="px-8 py-5">Surah</th>
                        <th class="px-8 py-5">Ayat</th>
                        <th class="px-8 py-5">Keterangan</th>
                        <th class="px-8 py-5 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-50 text-slate-600">
                    @forelse($data as $item)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-8 py-5 font-bold text-slate-800">
                                {{ \Carbon\Carbon::parse($item->tanggal_setor)->translatedFormat('d F Y') }}
                            </td>

                            <td class="px-8 py-5">
                                <span class="font-semibold text-slate-700">
                                    Juz {{ $item->juz }}
                                </span>
                            </td>

                            <td class="px-8 py-5">
                                <span class="font-semibold text-emerald-600">
                                    {{ $item->nama_surah }}
                                </span>
                            </td>

                            <td class="px-8 py-5">
                                Ayat {{ $item->ayat_dari }} - {{ $item->ayat_sampai }}
                            </td>

                            <td class="px-8 py-5">
                                <span class="text-slate-500 italic">
                                    {{ $item->keterangan ?? '-' }}
                                </span>
                            </td>

                            <td class="px-8 py-5 text-right">
                                <form method="POST"
                                      action="{{ route('admin.pembinaan.destroy', $item->id) }}"
                                      onsubmit="return confirm('Hapus riwayat ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="text-slate-300 hover:text-rose-600 transition-colors p-2 rounded-xl hover:bg-rose-50">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-8 py-12 text-center text-slate-400 font-medium italic">
                                Belum ada riwayat setoran untuk santri ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-8 bg-slate-50/50">
            {{ $data->links() }}
        </div>
    </div>
</div>

{{-- Script Dropdown Juz -> Surah --}}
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
        30: ["An-Naba'", "An-Nazi'at", "'Abasa", "At-Takwir", "Al-Infitar", "Al-Mutaffifin", "Al-Inshiqaq", "Al-Buruj", "At-Tariq", "Al-A'la", "Al-Ghashiyah", "Al-Fajr", "Al-Balad", "Ash-Shams", "Al-Lail", "Ad-Duha", "Ash-Sharh", "At-Tin", "Al-'Alaq", "Al-Qadr", "Al-Bayyinah", "Az-Zalzalah", "Al-'Adiyat", "Al-Qari'ah", "At-Takathur", "Al-'Asr", "Al-Humazah", "Al-Fil", "Quraisy", "Al-Ma'un", "Al-Kawthar", "Al-Kafirun", "An-Nasr", "Al-Lahab", "Al-Ikhlas", "Al-Falaq", "An-Nas"]
    };

    const juzSelect = document.getElementById('juzSelect');
    const surahSelect = document.getElementById('surahSelect');

    if (!juzSelect || !surahSelect) return;

    function loadSurah(juz, selected = null) {
        surahSelect.innerHTML = '<option value="">Pilih Surah</option>';

        if (!juzSurah[juz]) return;

        juzSurah[juz].forEach(function (surah) {
            const option = document.createElement('option');
            option.value = surah;
            option.textContent = surah;

            if (selected && selected === surah) {
                option.selected = true;
            }

            surahSelect.appendChild(option);
        });
    }

    juzSelect.addEventListener('change', function () {
        loadSurah(this.value);
    });

    const currentJuz = juzSelect.value;
    const selectedSurah = surahSelect.dataset.selected || '';

    if (currentJuz) {
        loadSurah(currentJuz, selectedSurah);
    }
});
</script>

@endsection