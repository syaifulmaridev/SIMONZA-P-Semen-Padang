@extends('layouts.app')

@section('title','Log Aktivitas')

@section('content')

<div class="min-h-screen bg-[#F8FAFC] p-4 md:p-8 space-y-6 animate-fade-in">

    {{-- HEADER SECTION --}}
    <div>
        <h1 class="text-2xl md:text-3xl font-bold text-slate-800 tracking-tight">
            Log <span class="text-[#1f4a44]">Aktivitas Sistem</span>
        </h1>
        <p class="text-xs md:text-sm text-slate-500 font-medium mt-1">Riwayat jejak audit audit dan tindakan pengguna pada sistem.</p>
    </div>

    {{-- TABLE CARD CONTAINER --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200/60">
                        <th class="px-6 py-4 font-bold text-slate-500 uppercase tracking-wider text-[11px] whitespace-nowrap">Waktu</th>
                        <th class="px-6 py-4 font-bold text-slate-500 uppercase tracking-wider text-[11px] whitespace-nowrap">Pengguna</th>
                        <th class="px-6 py-4 font-bold text-slate-500 uppercase tracking-wider text-[11px] text-center whitespace-nowrap">Aksi</th>
                        <th class="px-6 py-4 font-bold text-slate-500 uppercase tracking-wider text-[11px] whitespace-nowrap">Deskripsi</th>
                    </tr>
                </thead>
                
                <tbody class="divide-y divide-slate-100">
                    @forelse($logs as $log)
                        <tr class="hover:bg-slate-50/60 transition-colors duration-150 text-slate-600">

                            {{-- WAKTU --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-semibold text-slate-700 text-sm">
                                    {{ $log->created_at->format('d M Y, H:i') }}
                                </div>
                                <div class="text-xs text-slate-400 mt-0.5">
                                    {{ $log->created_at->diffForHumans() }}
                                </div>
                            </td>

                            {{-- USER --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="font-medium text-slate-800 text-sm">
                                    {{ $log->user->name ?? 'System' }}
                                </span>
                            </td>

                            {{-- AKSI (Badge Warna yang Valid) --}}
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                @if(str_contains($log->aksi, 'Tambah'))
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-emerald-50 text-emerald-700 rounded-md text-xs font-semibold border border-emerald-200/40">
                                        {{ $log->aksi }}
                                    </span>
                                @elseif(str_contains($log->aksi, 'Update') || str_contains($log->aksi, 'Ubah'))
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-amber-50 text-amber-700 rounded-md text-xs font-semibold border border-amber-200/40">
                                        {{ $log->aksi }}
                                    </span>
                                @elseif(str_contains($log->aksi, 'Hapus'))
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-rose-50 text-rose-700 rounded-md text-xs font-semibold border border-rose-200/40">
                                        {{ $log->aksi }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-slate-100 text-slate-700 rounded-md text-xs font-semibold">
                                        {{ $log->aksi }}
                                    </span>
                                @endif
                            </td>

                            {{-- DESKRIPSI --}}
                            <td class="px-6 py-4 text-xs md:text-sm text-slate-600 min-w-[250px]">
                                {{ $log->deskripsi }}
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-16 text-center">
                                <div class="flex flex-col items-center space-y-2">
                                    <div class="w-14 h-14 bg-slate-50 rounded-full flex items-center justify-center border border-slate-100">
                                        <svg class="w-7 h-7 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                    <h3 class="text-slate-600 font-semibold text-sm mt-1">Belum Ada Aktivitas</h3>
                                    <p class="text-slate-400 text-xs">Seluruh rekam jejak operasional sistem akan tertera di sini.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- PAGINATION --}}
    @if(method_exists($logs, 'links'))
        <div class="mt-2 px-1">
            {{ $logs->links() }}
        </div>
    @endif

</div>

@endsection