@extends('layouts.app')

@section('title', 'Admin Panel - Telyu Voice')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 bg-slate-50 min-h-[85vh]">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-black tracking-tight text-slate-900 flex items-center gap-2">
            <i data-lucide="shield-check" class="h-8 w-8 text-red-700"></i>
            Panel Administrator & Staff
        </h1>
        <p class="text-slate-500 text-sm mt-1">Kelola seluruh aspirasi mahasiswa dan tindak lanjuti laporan mereka.</p>
    </div>

    <!-- Stats grid -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-8">
        <!-- Card Total -->
        <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white p-5 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Laporan</p>
                <h3 class="text-2xl font-black text-slate-950 mt-1">{{ $stats['total'] }}</h3>
            </div>
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-slate-100 text-slate-600">
                <i data-lucide="folder" class="h-6 w-6"></i>
            </div>
        </div>

        <!-- Card Pending -->
        <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white p-5 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Menunggu (Pending)</p>
                <h3 class="text-2xl font-black text-amber-600 mt-1">{{ $stats['pending'] }}</h3>
            </div>
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                <i data-lucide="clock" class="h-6 w-6"></i>
            </div>
        </div>

        <!-- Card Proses -->
        <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white p-5 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Sedang Diproses</p>
                <h3 class="text-2xl font-black text-blue-600 mt-1">{{ $stats['proses'] }}</h3>
            </div>
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                <i data-lucide="settings" class="h-6 w-6 animate-spin" style="animation-duration: 8s;"></i>
            </div>
        </div>

        <!-- Card Selesai -->
        <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white p-5 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Selesai Ditangani</p>
                <h3 class="text-2xl font-black text-emerald-600 mt-1">{{ $stats['selesai'] }}</h3>
            </div>
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                <i data-lucide="check-circle" class="h-6 w-6"></i>
            </div>
        </div>
    </div>

    <!-- Table List -->
    <div class="rounded-2xl border border-slate-100 bg-white shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-white">
            <h3 class="text-lg font-bold text-slate-900">Daftar Pengaduan Aktif</h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-xs font-bold text-slate-500 uppercase tracking-wider">
                        <th class="px-6 py-4">Judul Aspirasi</th>
                        <th class="px-6 py-4">Pengirim</th>
                        <th class="px-6 py-4">Kategori</th>
                        <th class="px-6 py-4">Metode</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-center">Dukungan</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                    @if($aspirations->isEmpty())
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-400 font-medium">
                                <i data-lucide="inbox" class="mx-auto h-8 w-8 text-slate-300 mb-2"></i>
                                Belum ada aspirasi mahasiswa yang dikirimkan.
                            </td>
                        </tr>
                    @else
                        @foreach($aspirations as $aspiration)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <!-- Title -->
                                <td class="px-6 py-4 font-semibold text-slate-900 max-w-[280px]">
                                    <div class="truncate" title="{{ $aspiration->title }}">
                                        {{ $aspiration->title }}
                                    </div>
                                    <div class="text-[10px] text-slate-400 font-normal mt-0.5">
                                        Dibuat: {{ $aspiration->created_at->format('d M Y, H:i') }}
                                    </div>
                                </td>
                                
                                <!-- User -->
                                <td class="px-6 py-4">
                                    <span class="font-medium text-slate-800">{{ $aspiration->user->name }}</span>
                                    @if($aspiration->is_anonymous)
                                        <span class="block text-[10px] font-semibold text-red-500 uppercase">Kirim Anonim</span>
                                    @else
                                        <span class="block text-[10px] text-slate-400 font-normal">NIM/Email Kampus</span>
                                    @endif
                                </td>
                                
                                <!-- Category -->
                                <td class="px-6 py-4 capitalize">
                                    <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-700">
                                        {{ $aspiration->category }}
                                    </span>
                                </td>
                                
                                <!-- Method/Type -->
                                <td class="px-6 py-4">
                                    @if($aspiration->type === 'voice')
                                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-slate-600">
                                            <i data-lucide="mic" class="h-4 w-4 text-red-600"></i> Suara
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-xs text-slate-500">
                                            <i data-lucide="align-left" class="h-4 w-4"></i> Teks
                                        </span>
                                    @endif
                                </td>
                                
                                <!-- Status -->
                                <td class="px-6 py-4">
                                    @if($aspiration->status === 'pending')
                                        <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-bold text-amber-700 inline-flex items-center gap-1">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span> Menunggu
                                        </span>
                                    @elseif($aspiration->status === 'proses')
                                        <span class="rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-bold text-blue-700 inline-flex items-center gap-1">
                                            <span class="h-1.5 w-1.5 rounded-full bg-blue-500 animate-pulse"></span> Diproses
                                        </span>
                                    @elseif($aspiration->status === 'selesai')
                                        <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-bold text-emerald-700 inline-flex items-center gap-1">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Selesai
                                        </span>
                                    @endif
                                </td>
                                
                                <!-- Upvotes Count -->
                                <td class="px-6 py-4 text-center font-bold text-slate-800">
                                    {{ $aspiration->upvotes_count }}
                                </td>
                                
                                <!-- Action -->
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('aspirations.show', $aspiration->id) }}" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-bold text-slate-700 shadow-sm hover:bg-slate-50 transition-all inline-flex items-center gap-1">
                                        <i data-lucide="eye" class="h-3.5 w-3.5"></i> Detail & Respons
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
