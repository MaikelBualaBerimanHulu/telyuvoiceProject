@extends('layouts.app')

@section('title', 'Telyu Voice - Suarakan Aspirasimu untuk Telkom University')

@section('content')
<!-- Hero Section -->
<div class="relative overflow-hidden bg-white py-20 lg:py-32">
    <!-- Background patterns -->
    <div class="absolute inset-0 bg-gradient-to-b from-red-50/30 to-slate-50/50 pointer-events-none"></div>
    <div class="absolute top-0 right-0 -z-10 h-[600px] w-[600px] rounded-full bg-red-500/5 blur-3xl pointer-events-none"></div>
    
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <!-- Hero Left -->
            <div class="lg:col-span-7 space-y-6 text-center lg:text-left animate-fade-in-up">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">
                    <span class="h-1.5 w-1.5 rounded-full bg-red-600 animate-ping"></span>
                    Platform Aspirasi & Pengaduan Telkom University
                </span>
                
                <h1 class="text-4xl font-extrabold tracking-tight text-slate-900 sm:text-6xl leading-[1.15]">
                    Suarakan Aspirasimu, <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-red-700 to-red-500">
                        Wujudkan Perubahan.
                    </span>
                </h1>
                
                <p class="text-lg text-slate-600 max-w-2xl mx-auto lg:mx-0">
                    Telyu Voice memberikan wadah bagi mahasiswa Telkom University untuk menyampaikan kritik, saran, dan pengaduan baik melalui teks maupun **rekaman suara langsung**. Mari bersama-sama membangun kampus yang lebih baik!
                </p>
                
                <div class="flex flex-wrap gap-4 justify-center lg:justify-start">
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-xl bg-gradient-to-r from-red-700 to-red-600 px-6 py-3.5 text-base font-bold text-white shadow-lg shadow-red-500/20 hover:shadow-red-500/30 hover:brightness-110 active:scale-[0.98] transition-all">
                            Buka Dashboard
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="rounded-xl bg-gradient-to-r from-red-700 to-red-600 px-6 py-3.5 text-base font-bold text-white shadow-lg shadow-red-500/20 hover:shadow-red-500/30 hover:brightness-110 active:scale-[0.98] transition-all">
                            Mulai Suarakan Sekarang
                        </a>
                        <a href="{{ route('login') }}" class="rounded-xl border border-slate-200 bg-white px-6 py-3.5 text-base font-semibold text-slate-700 shadow-sm hover:bg-slate-50 transition-all">
                            Masuk Akun
                        </a>
                    @endauth
                </div>
            </div>
            
            <!-- Hero Right (Interactive Stats/Visual) -->
            <div class="lg:col-span-5 relative flex justify-center animate-scale-up delay-150">
                <div class="w-full max-w-sm rounded-3xl border border-slate-100 bg-white p-6 shadow-2xl shadow-slate-200/50">
                    <h3 class="text-lg font-bold text-slate-900 mb-4 flex items-center gap-2">
                        <i data-lucide="bar-chart-3" class="text-red-600 h-5 w-5"></i>
                        Statistik Laporan Aktif
                    </h3>
                    
                    <div class="space-y-4">
                        <!-- Stat Item 1 -->
                        <div class="flex items-center justify-between p-3.5 rounded-2xl bg-amber-50/50 border border-amber-100/50">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-500 text-white shadow-sm">
                                    <i data-lucide="clock" class="h-5 w-5"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-500 font-medium">Menunggu</p>
                                    <h4 class="text-sm font-bold text-slate-800">Antrean Verifikasi</h4>
                                </div>
                            </div>
                            <span class="text-2xl font-black text-amber-600">{{ $stats['pending'] ?? 0 }}</span>
                        </div>
                        
                        <!-- Stat Item 2 -->
                        <div class="flex items-center justify-between p-3.5 rounded-2xl bg-blue-50/50 border border-blue-100/50">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-500 text-white shadow-sm">
                                    <i data-lucide="settings" class="h-5 w-5"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-500 font-medium">Diproses</p>
                                    <h4 class="text-sm font-bold text-slate-800">Sedang Ditindaklanjuti</h4>
                                </div>
                            </div>
                            <span class="text-2xl font-black text-blue-600">{{ $stats['proses'] ?? 0 }}</span>
                        </div>
                        
                        <!-- Stat Item 3 -->
                        <div class="flex items-center justify-between p-3.5 rounded-2xl bg-emerald-50/50 border border-emerald-100/50">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-500 text-white shadow-sm">
                                    <i data-lucide="check-circle-2" class="h-5 w-5"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-500 font-medium">Selesai</p>
                                    <h4 class="text-sm font-bold text-slate-800">Laporan Terselesaikan</h4>
                                </div>
                            </div>
                            <span class="text-2xl font-black text-emerald-600">{{ $stats['selesai'] ?? 0 }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="bg-slate-50 py-16 sm:py-24 border-y border-slate-100">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto space-y-4">
            <h2 class="text-3xl font-extrabold text-slate-900">Mengapa Menggunakan Telyu Voice?</h2>
            <p class="text-slate-600">Kami menghadirkan fitur-fitur modern untuk memudahkan penyaluran suara dan transparansi tindak lanjut.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-12">
            <!-- Feature 1 -->
            <div class="rounded-2xl bg-white border border-slate-100 p-6 shadow-sm flex flex-col items-start gap-4 animate-fade-in-up delay-100">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-50 text-red-700">
                    <i data-lucide="mic-2" class="h-6 w-6"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-900">Perekam Aspirasi Suara</h3>
                <p class="text-slate-600 text-sm">
                    Lelah mengetik pengaduan yang panjang? Rekam suara Anda secara langsung melalui browser dan unggah sebagai bukti pengaduan.
                </p>
            </div>
            
            <!-- Feature 2 -->
            <div class="rounded-2xl bg-white border border-slate-100 p-6 shadow-sm flex flex-col items-start gap-4 animate-fade-in-up delay-200">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-50 text-red-700">
                    <i data-lucide="eye" class="h-6 w-6"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-900">Anonimitas Terjamin</h3>
                <p class="text-slate-600 text-sm">
                    Khawatir akan privasi? Anda dapat memilih opsi "Kirim sebagai Anonim" agar identitas Anda tidak dipublikasikan ke mahasiswa lain.
                </p>
            </div>
            
            <!-- Feature 3 -->
            <div class="rounded-2xl bg-white border border-slate-100 p-6 shadow-sm flex flex-col items-start gap-4 animate-fade-in-up delay-300">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-50 text-red-700">
                    <i data-lucide="thumbs-up" class="h-6 w-6"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-900">Dukungan Kolektif (Upvote)</h3>
                <p class="text-slate-600 text-sm">
                    Dukung aspirasi sesama mahasiswa yang memiliki keluhan serupa agar mendapat prioritas lebih tinggi untuk ditindaklanjuti oleh staff.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Recent Aspirations Section -->
<div class="py-16 sm:py-24 bg-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-12 gap-4">
            <div>
                <h2 class="text-3xl font-extrabold text-slate-900">Aspirasi Terpopuler</h2>
                <p class="text-slate-600 mt-1">Daftar keluhan dan saran dengan dukungan terbanyak saat ini.</p>
            </div>
            @auth
                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 font-bold text-red-700 hover:text-red-800 transition-colors text-sm">
                    Lihat Semua Aspirasi <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
            @endauth
        </div>

        @if($recentAspirations->isEmpty())
            <div class="text-center py-12 rounded-2xl border border-dashed border-slate-200 bg-slate-50/50">
                <i data-lucide="info" class="mx-auto h-10 w-10 text-slate-400 mb-2"></i>
                <p class="text-slate-500 font-medium">Belum ada aspirasi publik yang dikirimkan.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($recentAspirations as $aspiration)
                    <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-lg shadow-slate-100 hover:shadow-slate-200/60 hover:-translate-y-0.5 transition-all flex flex-col justify-between animate-fade-in-up delay-{{ ($loop->index + 1) * 100 }}">
                        <div>
                            <!-- Header Info -->
                            <div class="flex justify-between items-center mb-3">
                                <span class="rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-semibold text-red-700 capitalize">
                                    {{ $aspiration->category }}
                                </span>
                                <span class="inline-flex items-center gap-1 text-xs text-slate-400">
                                    <i data-lucide="clock" class="h-3 w-3"></i> {{ $aspiration->created_at->diffForHumans() }}
                                </span>
                            </div>
                            
                            <!-- Title -->
                            <h3 class="text-base font-bold text-slate-950 mb-2 line-clamp-1">
                                {{ $aspiration->title }}
                            </h3>
                            
                            <!-- Content Preview -->
                            <p class="text-slate-600 text-sm line-clamp-3 mb-4">
                                {{ $aspiration->content }}
                            </p>
                        </div>
                        
                        <!-- Footer / Actions -->
                        <div class="flex items-center justify-between border-t border-slate-50 pt-4 mt-2">
                            <span class="text-xs text-slate-400">
                                Oleh: <strong class="text-slate-700 font-medium">Mahasiswa</strong>
                            </span>
                            
                            <div class="flex items-center gap-3">
                                <span class="inline-flex items-center gap-1 text-xs font-bold text-red-700">
                                    <i data-lucide="thumbs-up" class="h-4 w-4"></i> {{ $aspiration->upvotes_count }} Dukungan
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
