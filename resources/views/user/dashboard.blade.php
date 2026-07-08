@extends('layouts.app-user')

@section('title', 'Dashboard Overview')

@section('content')
<div class="min-h-screen bg-[#F8FAFC] p-4 md:p-8 space-y-8 animate-fade-in">

    {{-- HERO BANNER CARD - VERSI RINGKAS & MINIMALIS --}}
    <div class="relative overflow-hidden bg-gradient-to-br from-emerald-900 via-emerald-850 to-teal-950 rounded-2xl p-5 md:p-8 shadow-lg shadow-emerald-950/10 group">
        {{-- Decorative Background Blurs --}}
        <div class="absolute top-[-20%] right-[-5%] w-48 h-48 bg-emerald-600/20 rounded-full blur-2xl transition-transform duration-700 group-hover:scale-110"></div>
        <div class="absolute bottom-[-30%] left-[5%] w-36 h-36 bg-yellow-500/5 rounded-full blur-2xl"></div>

        <div class="relative z-10 flex flex-col sm:flex-row items-center justify-between gap-6">
            <div class="flex-1 text-center sm:text-left space-y-2.5">
                <h2 class="text-xl md:text-2xl font-black text-white leading-tight tracking-tight">
                    Selamat Datang, 
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 via-amber-300 to-yellow-400 font-extrabold drop-shadow-sm">
                        {{ Auth::user()->name ?? 'User' }}
                    </span>
                </h2>

                <p class="text-emerald-100/70 text-xs md:text-sm max-w-xl leading-relaxed font-medium">
                    Pantau progres pembinaan, setoran hafalan, dan administrasi beasiswa Anda dalam satu dashboard.
                </p>
            </div>

            {{-- Ukuran gambar disusutkan menjadi maksimal w-40 (160px) agar seimbang --}}
            <div class="hidden sm:block relative flex-shrink-0">
                <div class="absolute inset-0 bg-gradient-to-tr from-yellow-400 to-emerald-400 rounded-full blur-[40px] opacity-10"></div>
                <img src="{{ asset('images/dsuser.png') }}" class="w-32 md:w-40 relative z-10 drop-shadow-xl transform hover:scale-105 transition-all duration-500 ease-out">
            </div>
        </div>
    </div>

    {{-- STATS GRID AREA - SEKARANG FULL 3 KOLOM MEMENUHI LAYAR --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        {{-- CARD 1: KEHADIRAN --}}
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200/50 group hover:border-emerald-300 hover:shadow-md transition-all duration-300 flex flex-col justify-between">
            <div class="flex items-center justify-between mb-6">
                <h4 class="text-[11px] font-bold uppercase tracking-widest text-slate-400">
                    Kehadiran Pembinaan
                </h4>
                <div class="p-2.5 bg-slate-50 rounded-xl group-hover:bg-emerald-50 transition-colors border border-slate-100 group-hover:border-emerald-100">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-2 text-center bg-slate-50/50 p-3 rounded-2xl border border-slate-100">
                <div>
                    <p class="text-[9px] uppercase font-extrabold tracking-wider text-slate-400 mb-1">Hadir</p>
                    <h3 class="text-2xl font-black text-emerald-600 tracking-tight">{{ $hadir ?? 0 }}</h3>
                </div>
                <div class="border-x border-slate-200/60">
                    <p class="text-[9px] uppercase font-extrabold tracking-wider text-slate-400 mb-1">Alpa</p>
                    <h3 class="text-2xl font-black text-rose-500 tracking-tight">{{ $alpa ?? 0 }}</h3>
                </div>
                <div>
                    <p class="text-[9px] uppercase font-extrabold tracking-wider text-slate-400 mb-1">Izin/Skt</p>
                    <h3 class="text-2xl font-black text-amber-500 tracking-tight">{{ ($izin ?? 0) + ($sakit ?? 0) }}</h3>
                </div>
            </div>
        </div>

        {{-- CARD 2: TOTAL HAFALAN --}}
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200/50 group hover:border-emerald-300 hover:shadow-md transition-all duration-300 flex flex-col justify-between">
            <div>
                <h4 class="text-[11px] font-bold uppercase tracking-widest text-slate-400 mb-6">Total Hafalan</h4>
                <div class="flex items-baseline gap-2">
                    <span class="text-5xl font-black text-slate-800 tracking-tight group-hover:text-emerald-700 transition-colors">{{ $totalHafalan ?? 0 }}</span>
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Setoran</span>
                </div>
            </div>
            <div class="mt-5">
                <div class="h-2 w-full bg-slate-100 rounded-full overflow-hidden p-[2px] border border-slate-200/30">
                    <div class="h-full bg-gradient-to-r from-emerald-400 to-emerald-500 rounded-full transition-all duration-500" style="width: 70%"></div>
                </div>
            </div>
        </div>

        {{-- CARD 3: PENCAIRAN --}}
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200/50 group hover:border-amber-300 hover:shadow-md transition-all duration-300 flex flex-col justify-between">
            <div>
                <h4 class="text-[11px] font-bold uppercase tracking-widest text-slate-400 mb-6">Pencairan</h4>
                <div class="flex items-baseline gap-2">
                    <span class="text-5xl font-black text-slate-800 tracking-tight group-hover:text-amber-600 transition-colors">{{ $jumlahPenerimaan ?? 0 }}</span>
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Kali</span>
                </div>
            </div>
            <p class="mt-5 text-xs text-slate-400 font-semibold bg-slate-50 px-3 py-1.5 rounded-xl border border-slate-100 w-fit">
                Riwayat penerimaan beasiswa
            </p>
        </div>
    </div>

    {{-- CHART AND DETAILS AREA --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        {{-- GRAPH CHART COLUMN --}}
        <div class="lg:col-span-2 bg-white rounded-[2rem] p-6 md:p-8 shadow-sm border border-slate-200/50">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                <div>
                    <h3 class="text-lg md:text-xl font-bold text-slate-800 tracking-tight">Progres Hafalan</h3>
                    <p class="text-xs text-slate-400 font-medium">Visualisasi aktivitas setoran Anda</p>
                </div>
                {{-- Dropdown filter 6 bulan telah dihapus sesuai instruksi --}}
            </div>
            <div class="h-[350px] w-full">
                <canvas id="hafalanChart"></canvas>
            </div>
        </div>

        {{-- SIDEBAR UTILITY COLUMN --}}
        <div class="space-y-6">
            {{-- MENTOR CARD --}}
            <div class="bg-white rounded-[2rem] p-6 shadow-sm border border-slate-200/50">
                <h3 class="font-black text-[11px] uppercase tracking-[0.2em] text-slate-400 mb-4">Pembimbing Anda</h3>
                <div class="flex items-center gap-4 p-4 rounded-2xl bg-gradient-to-r from-slate-50 to-white border border-slate-100">
                    <div class="w-14 h-14 bg-gradient-to-tr from-emerald-800 to-emerald-600 rounded-2xl flex items-center justify-center text-yellow-300 font-black text-xl shadow-md shadow-emerald-900/10 flex-shrink-0">
                        D
                    </div>
                    <div class="space-y-0.5">
                        <p class="font-bold text-slate-800 text-base">Ustazah Dewi Sartika</p>
                        <p class="text-[10px] font-extrabold text-emerald-600 uppercase tracking-widest bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-100/50 w-fit">Pembina Tahfizh</p>
                    </div>
                </div>
            </div>

            {{-- ANNOUNCEMENT INFOBAR --}}
            <div class="bg-slate-900 rounded-[2rem] p-8 text-white relative overflow-hidden shadow-xl shadow-slate-950/20 group">
                {{-- Decorative Bell Background Icon --}}
                <div class="absolute top-0 right-0 p-4 opacity-5 group-hover:scale-110 group-hover:opacity-10 transition-all duration-500">
                    <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"></path>
                    </svg>
                </div>
                
                <h3 class="text-lg font-bold mb-6 relative z-10 flex items-center gap-2">
                    <span class="inline-block w-1.5 h-4 bg-yellow-400 rounded-full"></span>
                    Informasi Terbaru
                </h3>
                
                <div class="relative z-10">
                    @if(!empty($tanggalMulai) && !empty($tanggalSelesai))
                        <div class="border-l-2 border-emerald-500 pl-4 space-y-2">
                            <p class="text-emerald-400 text-[10px] font-black uppercase tracking-widest">Jadwal Storan</p>
                            <div class="pt-0.5">
                                <div class="inline-flex flex-wrap items-center gap-2 bg-white/5 backdrop-blur-md p-1.5 px-3 rounded-xl border border-white/5 text-[11px] shadow-sm">
                                    <span class="text-slate-300 font-semibold flex items-center gap-1">
                                        <span>📅</span> Periode:
                                    </span>
                                    <span class="text-white font-medium tracking-wide">
                                        {{ $tanggalMulai->format('d M Y') }} — {{ $tanggalSelesai->format('d M Y') }}
                                    </span>
                                    <span class="px-2 py-0.5 {{ $periodeAktif ? 'bg-emerald-500 shadow-emerald-500/20' : 'bg-rose-500 shadow-rose-500/20' }} text-white text-[9px] rounded-md font-black uppercase tracking-wider shadow-sm border border-white/10">
                                        {{ $periodeAktif ? 'Aktif' : 'Non-Aktif' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @else
                        {{-- Fallback jika data tanggal kosong agar card tidak kosong melompong --}}
                        <p class="text-slate-400 text-xs italic pl-4">Tidak ada informasi periode aktif saat ini.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- EXTRA SMOOTH ANIMATION LAYER --}}
<style>
    @keyframes fadeIn { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in { animation: fadeIn 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
</style>

{{-- CHART SCRIPT LOGIC --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('hafalanChart');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($labels),
            datasets: [{
                label: 'Setoran',
                data: @json($dataChart),
                borderColor: '#10b981',
                borderWidth: 4,
                backgroundColor: (context) => {
                    const bg = context.chart.ctx.createLinearGradient(0, 0, 0, 350);
                    bg.addColorStop(0, 'rgba(16, 185, 129, 0.15)');
                    bg.addColorStop(1, 'rgba(16, 185, 129, 0)');
                    return bg;
                },
                fill: true,
                tension: 0.38,
                pointRadius: 0,
                pointHitRadius: 25,
                pointHoverRadius: 7,
                pointHoverBackgroundColor: '#facc15',
                pointHoverBorderColor: '#fff',
                pointHoverBorderWidth: 3.5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { intersect: false, mode: 'index' },
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { drawBorder: false, color: '#f1f5f9' },
                    ticks: { stepSize: 1, color: '#94a3b8', font: { weight: 'bold', size: 11 } }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#94a3b8', font: { weight: 'bold', size: 11 } }
                }
            }
        }
    });
</script>
@endsection