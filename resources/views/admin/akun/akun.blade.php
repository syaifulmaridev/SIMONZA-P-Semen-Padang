@extends('layouts.app')

@section('title', 'Kelola Akun')

@section('content')

<div class="max-w-6xl mx-auto space-y-6 pb-10 px-4 md:px-0">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-2">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-slate-800 tracking-tight">
                Kelola Akun</span>
            </h1>
            <p class="text-xs md:text-sm text-slate-500 font-medium mt-1">
                Manajemen akses dan hak istimewa pengguna sistem.
            </p>
        </div>

        <div class="flex items-center gap-2 px-3.5 py-2 bg-white rounded-xl border border-slate-200/60 shadow-sm self-start sm:self-auto">
            <span class="flex h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
            <span class="text-xs font-bold text-slate-600 uppercase tracking-wider">
                Total: {{ $users->total() }} User
            </span>
        </div>
    </div>

    <x-table.main title="Daftar Pengguna">

        {{-- ACTION --}}
        <x-slot name="action">
            <form method="GET" class="flex flex-wrap items-center gap-2.5 w-full">

                {{-- SEARCH --}}
                <div class="relative w-full sm:w-64">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari nama / NIK..."
                        class="w-full pl-9 pr-4 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 focus:bg-white transition-all font-medium text-slate-700 placeholder-slate-400"
                    >
                    <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z">
                        </path>
                    </svg>
                </div>

                {{-- FILTER ROLE --}}
                <div class="relative w-full sm:w-auto">
                    <select
                        name="role"
                        class="w-full sm:w-auto pl-4 pr-8 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 focus:bg-white transition-all font-semibold text-slate-600 appearance-none cursor-pointer"
                    >
                        <option value="">Semua Role</option>
                        @foreach(['admin', 'user'] as $r)
                            <option value="{{ $r }}" {{ request('role') == $r ? 'selected' : '' }}>
                                {{ ucfirst($r) }}
                            </option>
                        @endforeach
                    </select>
                    {{-- Kustom Panah Dropdown --}}
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </div>

                {{-- ACTIONS BUTTONS --}}
                <div class="flex items-center gap-2 w-full sm:w-auto mt-1 sm:mt-0">
                    <button
                        type="submit"
                        class="flex-1 sm:flex-none px-5 py-2 bg-slate-800 text-white text-xs font-bold uppercase tracking-wider rounded-xl hover:bg-slate-700 transition shadow-sm text-center"
                    >
                        Filter
                    </button>

                    <a href="{{ route('admin.akun') }}"
                       class="flex-1 sm:flex-none px-4 py-2 bg-slate-100 text-slate-600 text-xs font-bold uppercase tracking-wider rounded-xl hover:bg-slate-200 transition text-center">
                        Reset
                    </a>

                    <a href="{{ route('admin.akun.create') }}"
                       class="flex-1 sm:flex-none px-4 py-2 bg-emerald-600 text-white text-xs font-bold uppercase tracking-wider rounded-xl hover:bg-emerald-700 transition shadow-sm whitespace-nowrap text-center">
                        + Tambah Akun
                    </a>
                </div>

            </form>
        </x-slot>

        {{-- TABLE HEADER --}}
        <x-table.header>
            <th class="px-6 py-4 text-left text-[11px] font-bold text-slate-500 uppercase tracking-wider whitespace-nowrap">
                Nama
            </th>
            <th class="px-6 py-4 text-left text-[11px] font-bold text-slate-500 uppercase tracking-wider whitespace-nowrap">
                NIK
            </th>
            <th class="px-6 py-4 text-left text-[11px] font-bold text-slate-500 uppercase tracking-wider whitespace-nowrap">
                Email
            </th>
            <th class="px-6 py-4 text-left text-[11px] font-bold text-slate-500 uppercase tracking-wider whitespace-nowrap">
                No Telpon
            </th>
            <th class="px-6 py-4 text-left text-[11px] font-bold text-slate-500 uppercase tracking-wider whitespace-nowrap">
                Role
            </th>
            <th class="px-6 py-4 text-right text-[11px] font-bold text-slate-500 uppercase tracking-wider whitespace-nowrap">
                Aksi
            </th>
        </x-table.header>

        {{-- TABLE BODY --}}
        <tbody class="divide-y divide-slate-100">
            @if($users->count())
                @foreach($users as $user)
                    @php
                        $role = $user->role_name;
                        $roleClasses = [
                            'admin' => 'bg-rose-50 text-rose-700 border-rose-200/40',
                            'user'  => 'bg-blue-50 text-blue-700 border-blue-200/40',
                        ];
                        $currentRoleClass = $roleClasses[$role] ?? 'bg-slate-50 text-slate-600 border-slate-200/40';
                    @endphp

                    <x-table.row class="hover:bg-slate-50/60 transition duration-150 text-slate-600 group">
                        
                        {{-- NAMA --}}
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-xs font-bold text-slate-600 border border-slate-200/60 shadow-sm uppercase">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                                <span class="font-semibold text-slate-800 text-sm group-hover:text-emerald-600 transition-colors">
                                    {{ $user->name }}
                                </span>
                            </div>
                        </td>

                        {{-- NIK --}}
                        <td class="px-6 py-4 text-sm font-medium text-slate-500 tracking-wide whitespace-nowrap">
                            {{ $user->nik }}
                        </td>

                        {{-- EMAIL --}}
                        <td class="px-6 py-4 text-sm text-slate-600 whitespace-nowrap">
                            {{ $user->email ?? '-' }}
                        </td>

                        {{-- NO HP --}}
                        <td class="px-6 py-4 text-sm font-medium text-slate-600 whitespace-nowrap">
                            {{ $user->no_hp ?? '-' }}
                        </td>

                        {{-- ROLE --}}
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-block px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider border rounded-md {{ $currentRoleClass }}">
                                {{ $role ?? 'user' }}
                            </span>
                        </td>

                        {{-- AKSI --}}
                        <td class="px-6 py-4 text-right whitespace-nowrap">
                            <form action="{{ route('admin.akun.delete', $user->id) }}"
                                  method="POST"
                                  class="inline-block"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus permanen akun ini?')"
                                    class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 border border-transparent hover:border-rose-100 rounded-lg transition-all shadow-sm hover:shadow-none"
                                >
                                    <svg class="w-4 h-4"
                                         fill="none"
                                         stroke="currentColor"
                                         viewBox="0 0 24 24"
                                    >
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                        </path>
                                    </svg>
                                </button>
                            </form>
                        </td>

                    </x-table.row>
                @endforeach
            @else
                <tr>
                    <td colspan="6" class="text-center py-16">
                        <div class="flex flex-col items-center space-y-2">
                            <div class="w-14 h-14 bg-slate-50 rounded-full flex items-center justify-center border border-slate-100">
                                <svg class="w-7 h-7 text-slate-300" 
                                     fill="none" 
                                     stroke="currentColor" 
                                     viewBox="0 0 24 24"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                          d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                    </path>
                                </svg>
                            </div>
                            <h3 class="text-slate-600 font-semibold text-sm mt-1 uppercase tracking-wider">Data tidak ditemukan</h3>
                            <p class="text-slate-400 text-xs">Akun yang Anda cari tidak tersedia atau belum terdaftar.</p>
                        </div>
                    </td>
                </tr>
            @endif
        </tbody>
    </x-table.main>

    {{-- PAGINATION --}}
    @if(method_exists($users, 'links'))
        <div class="mt-6 flex justify-center">
            <div class="bg-white px-3 py-1.5 rounded-xl border border-slate-200/60 shadow-sm">
                {{ $users->appends(request()->query())->links() }}
            </div>
        </div>
    @endif

</div>

@endsection