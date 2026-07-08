@extends('layouts.app')

@section('title','Data Alumni')

@section('content')

<div class="min-h-screen bg-[#F8FAFC] p-4 md:p-8 space-y-6">

    {{-- HEADER SECTION --}}
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-slate-800 tracking-tight">
                Data <span class="text-[#1f4a44]">Alumni</span>
            </h1>
            <p class="text-xs md:text-sm text-slate-500 font-medium mt-1">Manajemen informasi lulusan dan pelacakan karir.</p>
        </div>

        {{-- SEARCH BAR --}}
        <form method="GET" action="{{ route('admin.alumni.index') }}" class="relative group w-full lg:w-96">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-4 w-4 text-slate-400 group-focus-within:text-[#1f4a44] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
            <input type="text" 
                   name="search" 
                   value="{{ request('search') }}"
                   placeholder="Cari nama, NIK, atau instansi..." 
                   class="block w-full pl-9 pr-28 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#1f4a44]/20 focus:border-[#1f4a44] transition-all shadow-sm text-slate-700 placeholder-slate-400">
            <button type="submit" 
                    class="absolute inset-y-1.5 right-1.5 px-3 bg-[#1f4a44] text-white text-xs font-semibold rounded-lg hover:bg-[#163d38] transition-colors shadow-sm">
                Cari Data
            </button>
        </form>
    </div>

    {{-- TABLE CARD CONTAINER --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200/60">
                        <th class="px-6 py-4 font-bold text-slate-500 uppercase tracking-wider text-[11px] whitespace-nowrap">Informasi Dasar</th>
                        <th class="px-6 py-4 font-bold text-slate-500 uppercase tracking-wider text-[11px] whitespace-nowrap">Kontak & Alamat</th>
                        <th class="px-6 py-4 font-bold text-slate-500 uppercase tracking-wider text-[11px] whitespace-nowrap">Jurusan</th>
                        <th class="px-6 py-4 font-bold text-slate-500 uppercase tracking-wider text-[11px] whitespace-nowrap">Instansi Asal</th>
                        <th class="px-6 py-4 font-bold text-slate-500 uppercase tracking-wider text-[11px] whitespace-nowrap">No Hp</th>
                        <th class="px-6 py-4 font-bold text-slate-500 uppercase tracking-wider text-[11px] whitespace-nowrap">Email</th>
                        <th class="px-6 py-4 font-bold text-slate-500 uppercase tracking-wider text-[11px] text-center whitespace-nowrap">Ijazah</th>
                        <th class="px-6 py-4 font-bold text-slate-500 uppercase tracking-wider text-[11px] whitespace-nowrap">Status Karir</th>
                        <th class="px-6 py-4 font-bold text-slate-500 uppercase tracking-wider text-[11px] whitespace-nowrap">Instansi/Tempat</th>
                        <th class="px-6 py-4 font-bold text-slate-500 uppercase tracking-wider text-[11px] text-center whitespace-nowrap">Lulus</th>
                        <th class="px-6 py-4 font-bold text-slate-500 uppercase tracking-wider text-[11px] whitespace-nowrap">Status Approval</th>
                        <th class="px-6 py-4 font-bold text-slate-500 uppercase tracking-wider text-[11px] text-center whitespace-nowrap">Approval</th>
                        <th class="px-6 py-4 font-bold text-slate-500 uppercase tracking-wider text-[11px] text-center whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($alumni as $item)
                    <tr class="hover:bg-slate-50/60 transition-colors duration-150 text-slate-600">

                        {{-- 1 Nama & NIK --}}
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex flex-col">
                                <span class="font-semibold text-slate-800 text-sm">
                                    {{ $item->nama }}
                                </span>
                                <span class="text-xs text-slate-400 mt-0.5">
                                    NIK: {{ $item->nik }}
                                </span>
                            </div>
                        </td>

                        {{-- 2 Alamat --}}
                        <td class="px-6 py-4 text-xs max-w-[200px] truncate">
                            {{ $item->alamat ?? '-' }}
                        </td>

                        {{-- 3 Jurusan --}}
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 bg-slate-100 text-slate-600 rounded-md text-xs font-medium">
                                {{ $item->jurusan ?? '-' }}
                            </span>
                        </td>

                        {{-- 4 Instansi --}}
                        <td class="px-6 py-4 text-xs max-w-[150px] truncate">
                            {{ $item->instansi_asal ?? '-' }}
                        </td>

                        {{-- 5 HP --}}
                        <td class="px-6 py-4 text-xs whitespace-nowrap">
                            {{ $item->hp ?? '-' }}
                        </td>

                        {{-- 6 Email --}}
                        <td class="px-6 py-4 text-xs whitespace-nowrap">
                            {{ $item->email ?? '-' }}
                        </td>

                        {{-- 7 Ijazah --}}
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            @if($item->foto_ijazah)
                                <a href="{{ asset('storage/'.$item->foto_ijazah) }}" 
                                   target="_blank"
                                   class="inline-flex items-center justify-center px-2.5 py-1 bg-indigo-50 text-indigo-600 rounded-md text-xs font-semibold hover:bg-indigo-600 hover:text-white transition-colors">
                                    Lihat
                                </a>
                            @else
                                <span class="text-xs text-slate-400 italic">Belum Ada</span>
                            @endif
                        </td>

                        {{-- 8 Status --}}
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($item->kegiatan_selanjutnya == 'Bekerja')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-emerald-50 text-emerald-700 rounded-md text-xs font-semibold">
                                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span> Bekerja
                                </span>
                            @elseif($item->kegiatan_selanjutnya == 'Melanjutkan Pendidikan')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-blue-50 text-blue-700 rounded-md text-xs font-semibold">
                                    <span class="w-1.5 h-1.5 bg-blue-500 rounded-full"></span> Kuliah
                                </span>
                            @elseif($item->kegiatan_selanjutnya == 'Berwirausaha')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-amber-50 text-amber-700 rounded-md text-xs font-semibold">
                                    <span class="w-1.5 h-1.5 bg-amber-500 rounded-full"></span> Berwirausaha
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-slate-100 text-slate-500 rounded-md text-xs font-semibold">
                                    <span class="w-1.5 h-1.5 bg-slate-400 rounded-full"></span> Belum Diisi
                                </span>
                            @endif
                        </td>

                        {{-- 9 Tempat --}}
                        <td class="px-6 py-4 text-xs max-w-[150px] truncate">
                            {{ $item->tempat_kegiatan ?? '-' }}
                        </td>

                        {{-- 10 Tahun --}}
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <span class="px-2 py-0.5 bg-slate-100 text-slate-700 rounded text-xs font-bold">
                                {{ $item->tahun_kelulusan }}
                            </span>
                        </td>

                        {{-- STATUS APPROVAL --}}
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($item->status == 'pending')
                                <span class="px-2.5 py-1 bg-amber-50 text-amber-600 rounded-md text-xs font-semibold border border-amber-200/40">
                                    Pending
                                </span>
                            @elseif($item->status == 'approved')
                                <span class="px-2.5 py-1 bg-emerald-50 text-emerald-600 rounded-md text-xs font-semibold border border-emerald-200/40">
                                    Approved
                                </span>
                            @else
                                <span class="px-2.5 py-1 bg-rose-50 text-rose-600 rounded-md text-xs font-semibold border border-rose-200/40">
                                    Rejected
                                </span>
                            @endif
                        </td>

                        {{-- APPROVAL ACTION --}}
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            @if($item->status == 'pending')
                                <div class="flex items-center justify-center gap-1.5">
                                    <form action="{{ route('admin.alumni.approve', $item->id) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                                class="px-2.5 py-1 bg-emerald-600 text-white rounded-md text-xs font-semibold hover:bg-emerald-700 transition-colors shadow-sm">
                                            Approve
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.alumni.reject', $item->id) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                                class="px-2.5 py-1 bg-rose-600 text-white rounded-md text-xs font-semibold hover:bg-rose-700 transition-colors shadow-sm">
                                            Reject
                                        </button>
                                    </form>
                                </div>
                            @else
                                <span class="text-slate-400 text-xs italic">Selesai</span>
                            @endif
                        </td>

                        {{-- 11 Aksi Hapus --}}
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <form action="{{ route('admin.alumni.destroy',$item->id) }}"
                                  method="POST"
                                  class="inline-block"
                                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')

                                <button class="w-8 h-8 flex items-center justify-center bg-rose-50 text-rose-600 rounded-lg hover:bg-rose-600 hover:text-white transition-all duration-150 shadow-sm mx-auto">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 7h12M9 7V4h6v3m-8 4v6m4-6v6m4-6v6M4 7h16l-1 14H5L4 7z"/>
                                    </svg>
                                </button>
                            </form>
                        </td>
                    </tr>

                    @empty
                    {{-- Diubah ke colspan 13 agar sesuai jumlah kolom asli di atasnya --}}
                    <tr>
                        <td colspan="13" class="py-16 text-center">
                            <div class="flex flex-col items-center space-y-2">
                                <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center border border-slate-100">
                                    <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 9.172a4 4 0 015.656 0M12 14h.01M12 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <h3 class="text-slate-600 font-semibold text-sm">Belum Ada Data Alumni</h3>
                                <p class="text-slate-400 text-xs">Data akan muncul setelah alumni melakukan pengisian.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- PAGINATION --}}
    @if(method_exists($alumni, 'links'))
    <div class="mt-2">
        {{ $alumni->appends(['search' => request('search')])->links() }}
    </div>
    @endif

</div>

@endsection