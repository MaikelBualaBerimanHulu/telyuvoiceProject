@extends('layouts.app')

@section('title', $aspiration->title . ' - Telyu Voice')

@section('content')
<div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8 bg-slate-50 min-h-[85vh]">
    <!-- Back Button -->
    <div class="mb-6 animate-fade-in-up">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-slate-500 hover:text-slate-800 transition-colors">
            <i data-lucide="chevron-left" class="h-4 w-4"></i> Kembali ke Dashboard
        </a>
    </div>

    <!-- Main Detail Card -->
    <div class="rounded-2xl border border-slate-100 bg-white p-8 shadow-sm mb-6 animate-scale-up delay-75">
        <div class="flex flex-wrap items-center gap-2 text-xs mb-4">
            <!-- Category -->
            <span class="rounded-full bg-red-50 px-2.5 py-0.5 font-bold text-red-700 capitalize">
                {{ $aspiration->category }}
            </span>

            <!-- Status Badge -->
            @if($aspiration->status === 'pending')
                <span class="rounded-full bg-amber-50 px-2.5 py-0.5 font-bold text-amber-700 flex items-center gap-1">
                    <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span> Menunggu Verifikasi
                </span>
            @elseif($aspiration->status === 'proses')
                <span class="rounded-full bg-blue-50 px-2.5 py-0.5 font-bold text-blue-700 flex items-center gap-1">
                    <span class="h-1.5 w-1.5 rounded-full bg-blue-500 animate-pulse"></span> Sedang Diproses
                </span>
            @elseif($aspiration->status === 'selesai')
                <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 font-bold text-emerald-700 flex items-center gap-1">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Laporan Selesai
                </span>
            @endif

            <!-- Date -->
            <span class="text-slate-400 flex items-center gap-1">
                <i data-lucide="clock" class="h-3.5 w-3.5"></i> {{ $aspiration->created_at->format('d M Y, H:i') }} ({{ $aspiration->created_at->diffForHumans() }})
            </span>
        </div>

        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-950 mb-4">{{ $aspiration->title }}</h1>

        <!-- Author info & Upvote -->
        <div class="flex items-center justify-between border-y border-slate-100 py-4 mb-6">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-600">
                    <i data-lucide="user" class="h-5 w-5"></i>
                </div>
                <div>
                    <p class="text-sm font-semibold text-slate-800">
                        {{ $aspiration->is_anonymous ? 'Pengirim Anonim' : $aspiration->user->name }}
                    </p>
                    <p class="text-xs text-slate-500">
                        Peran: <span class="capitalize">{{ $aspiration->is_anonymous ? 'Mahasiswa' : $aspiration->user->role }}</span>
                    </p>
                </div>
            </div>

            <!-- Upvote Button -->
            <form action="{{ route('aspirations.upvote', $aspiration->id) }}" method="POST" class="inline">
                @csrf
                <button type="submit" 
                    class="inline-flex items-center gap-2 rounded-xl border px-4 py-2 text-sm font-bold shadow-sm transition-all active:scale-95
                    {{ $aspiration->isUpvotedBy(Auth::user()) 
                        ? 'bg-red-50 border-red-200 text-red-700 hover:bg-red-100' 
                        : 'bg-white border-slate-200 text-slate-700 hover:bg-slate-50' }}">
                    <i data-lucide="thumbs-up" class="h-4 w-4 {{ $aspiration->isUpvotedBy(Auth::user()) ? 'fill-red-600' : '' }}"></i>
                    <span>Dukung Aspirasi ({{ $aspiration->upvotes->count() }})</span>
                </button>
            </form>
        </div>

        <!-- Description / Content -->
        <div class="prose prose-slate max-w-none text-slate-700 leading-relaxed mb-6 whitespace-pre-line">
            {{ $aspiration->content }}
        </div>

        <!-- Audio Player if voice -->
        @if($aspiration->type === 'voice' && $aspiration->audio_path)
            <div class="rounded-2xl border border-red-100 bg-red-50/30 p-5 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-100 text-red-700">
                        <i data-lucide="volume-2" class="h-6 w-6"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-slate-900">Aspirasi Rekaman Suara</h4>
                        <p class="text-xs text-slate-500">Klik tombol play untuk mendengarkan detail laporan.</p>
                    </div>
                </div>
                
                <div class="flex-grow max-w-md sm:ml-4">
                    <audio controls class="w-full h-10 outline-none">
                        <source src="{{ asset('storage/' . $aspiration->audio_path) }}" type="audio/webm">
                        Browser Anda tidak mendukung pemutar audio.
                    </audio>
                </div>
            </div>
        @endif
    </div>

    <!-- Admin/Staff Console (Shows if current user is admin/staff) -->
    @if(Auth::user()->isAdmin() || Auth::user()->isStaff())
        <div class="rounded-2xl border border-red-100 bg-red-50/20 p-6 shadow-sm mb-6">
            <h3 class="text-md font-bold text-red-950 mb-3 flex items-center gap-2">
                <i data-lucide="shield" class="h-5 w-5 text-red-700"></i>
                Konsol Staff / Administrator
            </h3>
            
            <form action="{{ route('admin.aspirations.status', $aspiration->id) }}" method="POST" class="flex flex-col sm:flex-row items-end gap-4">
                @csrf
                <div class="flex-grow w-full space-y-1">
                    <label for="status" class="text-xs font-bold text-slate-600">Ubah Status Tindak Lanjut</label>
                    <select id="status" name="status" required
                        class="block w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none bg-white transition-all">
                        <option value="pending" {{ $aspiration->status === 'pending' ? 'selected' : '' }}>Menunggu Verifikasi (Pending)</option>
                        <option value="proses" {{ $aspiration->status === 'proses' ? 'selected' : '' }}>Sedang Diproses</option>
                        <option value="selesai" {{ $aspiration->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>
                <button type="submit" class="w-full sm:w-auto rounded-xl bg-red-700 px-5 py-2.5 text-sm font-semibold text-white shadow-md hover:brightness-110 active:scale-95 transition-all">
                    Simpan Status
                </button>
            </form>
        </div>
    @endif

    <!-- Comments Section -->
    <div class="space-y-6 animate-fade-in-up delay-150">
        <h3 class="text-xl font-bold text-slate-950">Tanggapan & Diskusi ({{ $aspiration->comments->count() }})</h3>
        
        <!-- List Comments -->
        <div class="space-y-4">
            @if($aspiration->comments->isEmpty())
                <div class="text-center py-8 rounded-2xl border border-dashed border-slate-200 bg-white">
                    <p class="text-slate-400 text-sm font-medium">Belum ada tanggapan. Jadilah yang pertama memberikan masukan!</p>
                </div>
            @else
                @foreach($aspiration->comments as $comment)
                    <div class="rounded-2xl border p-5 bg-white shadow-sm transition-all
                        {{ $comment->is_official 
                            ? 'border-red-200 bg-gradient-to-br from-red-50/20 to-white' 
                            : 'border-slate-100' }}">
                        
                        <div class="flex justify-between items-start gap-4 mb-3">
                            <div class="flex items-center gap-3">
                                <div class="flex h-9 w-9 items-center justify-center rounded-xl text-slate-600
                                    {{ $comment->is_official ? 'bg-red-100 text-red-700' : 'bg-slate-100' }}">
                                    <i data-lucide="user" class="h-4.5 w-4.5"></i>
                                </div>
                                <div>
                                    <h4 class="text-sm font-bold text-slate-900 flex items-center gap-1.5">
                                        {{ $comment->user->name }}
                                        @if($comment->is_official)
                                            <span class="rounded-full bg-red-700 px-2 py-0.5 text-[10px] font-extrabold text-white tracking-wide uppercase">
                                                Tanggapan Resmi
                                            </span>
                                        @endif
                                    </h4>
                                    <p class="text-[10px] text-slate-400 capitalize">
                                        {{ $comment->user->role }} &bull; {{ $comment->created_at->diffForHumans() }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">
                            {{ $comment->content }}
                        </p>
                    </div>
                @endforeach
            @endif
        </div>

        <!-- Add Comment Form -->
        <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
            <h4 class="text-sm font-bold text-slate-900 mb-3 flex items-center gap-1.5">
                <i data-lucide="message-square" class="h-4.5 w-4.5 text-slate-500"></i>
                Tulis Tanggapan Anda
            </h4>

            <form action="{{ route('comments.store', $aspiration->id) }}" method="POST" class="space-y-4">
                @csrf
                
                <textarea name="content" required rows="4"
                    class="block w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none transition-all" 
                    placeholder="Tulis pendapat atau tanggapan Anda mengenai pengaduan ini..."></textarea>

                @if(Auth::user()->isAdmin() || Auth::user()->isStaff())
                    <div class="relative flex items-start">
                        <div class="flex h-5 items-center">
                            <input id="is_official" name="is_official" type="checkbox" value="1" checked
                                class="h-4 w-4 rounded border-slate-300 text-red-600 focus:ring-red-500">
                        </div>
                        <div class="ml-3 text-xs leading-5">
                            <label for="is_official" class="font-bold text-slate-800">Tandai sebagai Tanggapan Resmi</label>
                            <p class="text-slate-500">Komentar ini akan dihighlight khusus dan diberi label resmi staff kampus.</p>
                        </div>
                    </div>
                @endif

                <div class="flex justify-end">
                    <button type="submit" 
                        class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white shadow-md hover:bg-slate-800 active:scale-95 transition-all">
                        Kirim Tanggapan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
