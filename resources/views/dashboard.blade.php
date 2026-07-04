@extends('layouts.app')

@section('title', 'Dashboard Aspirasi - Telyu Voice')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 bg-slate-50 min-h-[85vh]">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 gap-4 animate-fade-in-up">
        <div>
            <h1 class="text-3xl font-black tracking-tight text-slate-900">Dashboard Aspirasi</h1>
            <p class="text-slate-500 text-sm mt-1">Pantau dan dukung aspirasi mahasiswa Telkom University di sini.</p>
        </div>
        <a href="{{ route('aspirations.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-red-700 to-red-600 px-5 py-3 text-sm font-bold text-white shadow-md shadow-red-500/10 hover:shadow-red-500/25 hover:brightness-110 active:scale-[0.98] transition-all">
            <i data-lucide="plus-circle" class="h-5 w-5"></i> Buat Aspirasi Baru
        </a>
    </div>

    <!-- Filters & Search -->
    <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm mb-6 animate-fade-in-up delay-75">
        <form action="{{ route('dashboard') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4">
            <!-- Search -->
            <div class="md:col-span-4 relative">
                <label class="sr-only">Cari Aspirasi</label>
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                    <i data-lucide="search" class="h-5 w-5 text-slate-400"></i>
                </div>
                <input type="text" name="q" value="{{ request('q') }}"
                    class="block w-full rounded-xl border border-slate-200 pl-10 pr-4 py-2.5 text-sm text-slate-950 placeholder-slate-400 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none transition-all"
                    placeholder="Cari aspirasi atau keluhan...">
            </div>

            <!-- Category -->
            <div class="md:col-span-2.5">
                <select name="category" onchange="this.form.submit()"
                    class="block w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm text-slate-800 bg-white outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition-all">
                    <option value="all" {{ request('category') === 'all' || !request('category') ? 'selected' : '' }}>Semua Kategori</option>
                    <option value="akademik" {{ request('category') === 'akademik' ? 'selected' : '' }}>Akademik</option>
                    <option value="fasilitas" {{ request('category') === 'fasilitas' ? 'selected' : '' }}>Fasilitas</option>
                    <option value="layanan" {{ request('category') === 'layanan' ? 'selected' : '' }}>Layanan</option>
                    <option value="lainnya" {{ request('category') === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
            </div>

            <!-- Status -->
            <div class="md:col-span-2.5">
                <select name="status" onchange="this.form.submit()"
                    class="block w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm text-slate-800 bg-white outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition-all">
                    <option value="all" {{ request('status') === 'all' || !request('status') ? 'selected' : '' }}>Semua Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu (Pending)</option>
                    <option value="proses" {{ request('status') === 'proses' ? 'selected' : '' }}>Diproses</option>
                    <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>

            <!-- Sorting -->
            <div class="md:col-span-2">
                <select name="sort" onchange="this.form.submit()"
                    class="block w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm text-slate-800 bg-white outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition-all">
                    <option value="recent" {{ request('sort') === 'recent' || !request('sort') ? 'selected' : '' }}>Terbaru</option>
                    <option value="popular" {{ request('sort') === 'popular' ? 'selected' : '' }}>Terpopuler</option>
                </select>
            </div>

            <!-- Filter Buttons (Hidden on desktop, submit on mobile) -->
            <div class="md:col-span-1 flex items-center justify-end">
                <button type="submit" class="w-full md:w-auto rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-slate-800 transition-all">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Feed -->
    <div class="space-y-4">
        @if($aspirations->isEmpty())
            <div class="text-center py-20 rounded-2xl border border-dashed border-slate-200 bg-white shadow-sm">
                <i data-lucide="inbox" class="mx-auto h-12 w-12 text-slate-300 mb-3 animate-pulse"></i>
                <h3 class="text-lg font-bold text-slate-900 mb-1">Aspirasi tidak ditemukan</h3>
                <p class="text-slate-500 text-sm">Coba cari dengan kata kunci lain atau pilih filter yang berbeda.</p>
            </div>
        @else
            @foreach($aspirations as $aspiration)
                <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm hover:shadow-md transition-all animate-fade-in-up delay-{{ ($loop->index % 5 + 1) * 75 }}">
                    <div class="flex flex-col md:flex-row justify-between md:items-start gap-4">
                        <!-- Left Details -->
                        <div class="flex-grow space-y-3">
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                <!-- Category -->
                                <span class="rounded-full bg-red-50 px-2.5 py-0.5 font-bold text-red-700 capitalize">
                                    {{ $aspiration->category }}
                                </span>

                                <!-- Status Badge -->
                                @if($aspiration->status === 'pending')
                                    <span class="rounded-full bg-amber-50 px-2.5 py-0.5 font-bold text-amber-700 flex items-center gap-1">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span> Menunggu
                                    </span>
                                @elseif($aspiration->status === 'proses')
                                    <span class="rounded-full bg-blue-50 px-2.5 py-0.5 font-bold text-blue-700 flex items-center gap-1">
                                        <span class="h-1.5 w-1.5 rounded-full bg-blue-500 animate-pulse"></span> Diproses
                                    </span>
                                @elseif($aspiration->status === 'selesai')
                                    <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 font-bold text-emerald-700 flex items-center gap-1">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Selesai
                                    </span>
                                @endif

                                <!-- Date -->
                                <span class="text-slate-400 flex items-center gap-1">
                                    <i data-lucide="calendar" class="h-3.5 w-3.5"></i> {{ $aspiration->created_at->diffForHumans() }}
                                </span>

                                <!-- Type -->
                                @if($aspiration->type === 'voice')
                                    <span class="rounded-full bg-slate-100 px-2 py-0.5 font-semibold text-slate-600 flex items-center gap-1" title="Mengandung rekaman suara">
                                        <i data-lucide="mic" class="h-3 w-3"></i> Suara
                                    </span>
                                @endif
                            </div>

                            <!-- Title -->
                            <h2 class="text-xl font-bold text-slate-950">
                                <a href="{{ route('aspirations.show', $aspiration->id) }}" class="hover:text-red-700 transition-colors">
                                    {{ $aspiration->title }}
                                </a>
                            </h2>

                            <!-- Content preview -->
                            <p class="text-slate-600 text-sm line-clamp-3 leading-relaxed">
                                {{ $aspiration->content }}
                            </p>

                            <!-- Audio Player preview (if voice) -->
                            @if($aspiration->type === 'voice' && $aspiration->audio_path)
                                <div class="mt-3 p-3 rounded-xl bg-slate-50 max-w-md border border-slate-100/50">
                                    <audio controls class="w-full h-8 outline-none">
                                        <source src="{{ asset('storage/' . $aspiration->audio_path) }}" type="audio/webm">
                                        Browser Anda tidak mendukung pemutar audio.
                                    </audio>
                                </div>
                            @endif
                        </div>

                        <!-- Right Stats/Actions -->
                        <div class="flex md:flex-col justify-between items-center md:items-end border-t md:border-t-0 border-slate-50 pt-4 md:pt-0 gap-3 shrink-0 min-w-[120px]">
                            <div class="text-xs text-slate-400 text-left md:text-right">
                                Oleh: <strong class="text-slate-700 font-medium capitalize">{{ $aspiration->is_anonymous ? 'Anonim' : $aspiration->user->name }}</strong>
                            </div>

                            <!-- Action buttons -->
                            <div class="flex items-center gap-3">
                                <!-- Upvote Form -->
                                <form action="{{ route('aspirations.upvote', $aspiration->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" 
                                        class="inline-flex items-center gap-1.5 rounded-xl border px-3 py-1.5 text-xs font-semibold shadow-sm transition-all active:scale-95
                                        {{ $aspiration->isUpvotedBy(Auth::user()) 
                                            ? 'bg-red-50 border-red-200 text-red-700 hover:bg-red-100' 
                                            : 'bg-white border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                                        <i data-lucide="thumbs-up" class="h-4 w-4 {{ $aspiration->isUpvotedBy(Auth::user()) ? 'fill-red-600' : '' }}"></i>
                                        <span>{{ $aspiration->upvotes_count }}</span>
                                    </button>
                                </form>

                                <!-- Comment count and link -->
                                <a href="{{ route('aspirations.show', $aspiration->id) }}" 
                                    class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 shadow-sm hover:bg-slate-50 transition-all">
                                    <i data-lucide="message-square" class="h-4 w-4"></i>
                                    <span>{{ $aspiration->comments->count() }}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- Pagination Links -->
            <div class="mt-6">
                {{ $aspirations->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
