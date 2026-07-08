@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

<div class="min-h-screen bg-[#F8FAFC] p-4 md:p-8 space-y-6">

    {{-- ================= SUCCESS ALERT ================= --}}
    @if(session('success'))
        <div class="flex items-center p-4 text-emerald-800 rounded-xl bg-emerald-50 border border-emerald-100/80 shadow-sm transition-all">
            <svg class="w-5 h-5 mr-2.5 text-emerald-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <span class="text-sm font-semibold">{{ session('success') }}</span>
        </div>
    @endif

    {{-- ================= ERROR ALERT ================= --}}
    @if(session('error'))
        <div class="flex items-center p-4 text-rose-800 rounded-xl bg-rose-50 border border-rose-100/80 shadow-sm transition-all">
            <svg class="w-5 h-5 mr-2.5 text-rose-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10A8 8 0 1110 2a8 8 0 018 8zm-8-4a1 1 0 00-1 1v4a1 1 0 102 0V7a1 1 0 00-1-1zm0 8a1.5 1.5 0 100-3 1.5 1.5 0 000 3z" clip-rule="evenodd"/>
            </svg>
            <span class="text-sm font-semibold">{{ session('error') }}</span>
        </div>
    @endif

    {{-- ========================================================= --}}
    {{-- WELCOME CARD (FULL WIDTH) --}}
    {{-- ========================================================= --}}
    <div class="bg-gradient-to-br from-[#1f4a44] via-[#215e55] to-[#163e39] rounded-3xl px-6 md:px-10 py-8 text-white shadow-lg relative overflow-hidden">

        {{-- Ornamen --}}
        <div class="absolute -top-16 -right-16 w-72 h-72 bg-emerald-400/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-10 -left-10 w-60 h-60 bg-white/5 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10">
            {{-- Judul --}}
            <h1 class="text-2xl md:text-3xl font-bold tracking-tight">
                Assalamu'alaikum, 
                <span class="text-emerald-300 font-extrabold block sm:inline">
                    {{ Auth::user()->name ?? 'Admin' }}
                </span>
            </h1>

            {{-- Deskripsi --}}
            <p class="text-emerald-100/80 mt-2 max-w-2xl text-sm md:text-base leading-relaxed font-medium">
                Pantau aktivitas santri, progres hafalan, dan pencairan dana dalam satu dashboard yang terintegrasi.
            </p>

            {{-- Info Box --}}
            <div class="flex flex-wrap gap-3 mt-6">

                {{-- Periode Aktif --}}
                <div class="bg-white/10 backdrop-blur-md border border-white/10 px-4 py-3 rounded-xl min-w-[140px]">
                    <p class="text-[10px] uppercase tracking-wider text-emerald-200/80 font-bold">
                        Periode Aktif
                    </p>
                    <p class="text-xs md:text-sm font-bold mt-1 text-white">
                        {{ optional($setting->setoran_mulai)->format('d M Y') ?? '-' }} 
                        <span class="text-emerald-300/60 mx-1">s/d</span> 
                        {{ optional($setting->setoran_selesai)->format('d M Y') ?? '-' }}
                    </p>
                </div>

                {{-- Status --}}
                <div class="bg-emerald-500/10 backdrop-blur-md border border-emerald-400/20 px-4 py-3 rounded-xl min-w-[120px] flex flex-col justify-center">
                    <p class="text-[10px] uppercase tracking-wider text-emerald-300 font-bold">
                        Status
                    </p>
                    <div class="flex items-center gap-1.5 mt-1">
                        <span class="h-2 w-2 rounded-full {{ $periodeAktif ? 'bg-emerald-400 animate-pulse' : 'bg-rose-400' }}"></span>
                        <p class="text-xs md:text-sm font-bold text-white">
                            {{ $periodeAktif ? 'Sedang Dibuka' : 'Ditutup' }}
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- ========================================================= --}}
    {{-- REMINDER CARD --}}
    {{-- ========================================================= --}}
    @if($periodeAktif)
    <div class="bg-amber-50/60 border border-amber-200/70 rounded-2xl p-5 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 bg-amber-500 rounded-xl flex items-center justify-center text-white shadow-sm flex-shrink-0">
                    {{-- Selaras Icon Ganti Emoji Bell --}}
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.07 6.07 0 00-1-3.5M12 2a3 3 0 00-3 3v.158c0 .538-.214 1.055-.595 1.436L4 11v3.159c0 .538-.214 1.055-.595 1.436L2 17h5m5 0a3 3 0 11-6 0m6 0H9" />
                    </svg>
                </div>

                <div>
                    <h2 class="font-bold text-amber-900 text-base">
                        Reminder Setoran Hafalan
                    </h2>
                    <p class="text-xs text-amber-800/70 mt-0.5">
                        Kirim pengingat otomatis via WhatsApp kepada seluruh santri yang belum setoran.
                    </p>
                </div>
            </div>

            <form action="{{ route('admin.kirim.reminder') }}" method="POST" class="w-full sm:w-auto">
                @csrf
                <button type="submit"
                    class="w-full sm:w-auto flex items-center justify-center gap-2 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs uppercase tracking-wider px-6 py-3 rounded-xl transition shadow-sm hover:shadow duration-150">
                    {{-- Selaras Icon Rocket --}}
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                    </svg>
                    Kirim Reminder
                </button>
            </form>
        </div>
    </div>
    @endif

    {{-- ========================================================= --}}
    {{-- STATISTICS --}}
    {{-- ========================================================= --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

        @php
            // Memetakan Icon SVG Pengganti Emoji agar Selaras Warna
            $stats = [
                [
                    'label' => 'Total Hafalan',
                    'val'   => $totalHafalan ?? 0,
                    'color' => 'text-indigo-600',
                    'bg'    => 'bg-indigo-50 border-indigo-100/70 text-indigo-600',
                    'icon'  => '<svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>',
                ],
                [
                    'label' => 'Dana Sudah Cair',
                    'val'   => $totalSudahCair ?? 0,
                    'color' => 'text-emerald-600',
                    'bg'    => 'bg-emerald-50 border-emerald-100/70 text-emerald-600',
                    'icon'  => '<svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
                ],
                [
                    'label' => 'Dana Belum Cair',
                    'val'   => $totalBelumCair ?? 0,
                    'color' => 'text-amber-600',
                    'bg'    => 'bg-amber-50 border-amber-100/70 text-amber-600',
                    'icon'  => '<svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
                ],
                [
                    'label' => 'Belum Setoran Bulan Ini',
                    'val'   => $belumSetoranBulanIni ?? 0,
                    'color' => 'text-rose-600',
                    'bg'    => 'bg-rose-50 border-rose-100/70 text-rose-600',
                    'icon'  => '<svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
                ],
            ];
        @endphp

        @foreach($stats as $stat)
        <div class="bg-white rounded-2xl p-5 border border-slate-200/60 shadow-sm hover:shadow-md transition-all duration-200 flex flex-col justify-between">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 {{ $stat['bg'] }} border rounded-xl flex items-center justify-center">
                    {!! $stat['icon'] !!}
                </div>
                <span class="text-[10px] uppercase tracking-wider text-slate-400 font-bold bg-slate-50 px-2 py-1 rounded-md border border-slate-100">
                    Ringkasan
                </span>
            </div>

            <div>
                <p class="text-xs font-semibold tracking-wide text-slate-500">
                    {{ $stat['label'] }}
                </p>
                <h2 class="text-3xl font-extrabold mt-1.5 {{ $stat['color'] }} tracking-tight">
                    {{ number_format($stat['val']) }}
                </h2>
            </div>
        </div>
        @endforeach
    </div>

    {{-- ========================================================= --}}
    {{-- CHART + LOG --}}
    {{-- ========================================================= --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Grafik --}}
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-slate-200/60 shadow-sm flex flex-col justify-between">
            <div class="mb-5">
                <h2 class="text-lg font-bold text-slate-800 tracking-tight">
                    Grafik Setoran Hafalan
                </h2>
                <p class="text-xs text-slate-400 font-semibold uppercase tracking-wider mt-0.5">
                    Total kuantitas akumulasi setoran bulanan
                </p>
            </div>

            <div class="h-[300px] w-full">
                <canvas id="hafalanChart"></canvas>
            </div>
        </div>

        {{-- Aktivitas --}}
        <div class="bg-white rounded-2xl p-6 border border-slate-200/60 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-center mb-5">
                    <h2 class="text-lg font-bold text-slate-800 tracking-tight">Aktivitas Terbaru</h2>
                    <a href="{{ route('admin.log') }}"
                       class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 bg-slate-100 text-slate-600 rounded-md border border-slate-200/40 hover:bg-emerald-600 hover:text-white hover:border-transparent transition-all duration-150">
                        Lihat Semua
                    </a>
                </div>

                <div class="space-y-4 max-h-[300px] overflow-y-auto pr-1">
                    @forelse($recentLogs as $log)
                        <div class="relative pl-4 border-l-2 border-slate-100 hover:border-emerald-500 transition-colors py-0.5">
                            <p class="text-xs font-bold text-slate-800">
                                {{ $log->aksi }}
                            </p>
                            <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">
                                {{ $log->deskripsi }}
                            </p>
                            <span class="text-[10px] text-emerald-600 font-semibold mt-1 block uppercase tracking-wide">
                                {{ $log->created_at->diffForHumans() }}
                            </span>
                        </div>
                    @empty
                        <div class="flex flex-col items-center justify-center py-12 text-center opacity-60">
                            {{-- Icon Log Kosong Selaras --}}
                            <svg class="w-10 h-10 text-slate-300 mb-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            <p class="text-xs text-slate-400 italic">
                                Tidak ada aktivitas terbaru.
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

</div>

{{-- ================= CHART SCRIPT ================= --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('hafalanChart');

if (ctx) {
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],
            datasets: [{
                label: 'Total Hafalan',
                data: @json($monthlyHafalan ?? array_fill(0, 12, 0)),
                backgroundColor: '#1f4a44',
                hoverBackgroundColor: '#215e55',
                borderRadius: 6,
                borderSkipped: false,
                barThickness: 16
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: '#1e293b',
                    padding: 10,
                    titleFont: { size: 12, weight: 'bold' },
                    bodyFont: { size: 12 },
                    borderRadius: 8
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        color: '#94a3b8',
                        font: { size: 11 }
                    },
                    grid: {
                        color: '#f1f5f9'
                    }
                },
                x: {
                    ticks: {
                        color: '#94a3b8',
                        font: { size: 11 }
                    },
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
}
</script>

@endsection