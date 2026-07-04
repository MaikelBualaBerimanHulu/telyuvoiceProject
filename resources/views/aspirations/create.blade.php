@extends('layouts.app')

@section('title', 'Buat Aspirasi Baru - Telyu Voice')

@section('content')
<div class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8 bg-slate-50 min-h-[85vh]">
    <!-- Breadcrumb & Header -->
    <div class="mb-6 animate-fade-in-up">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-slate-500 hover:text-slate-800 transition-colors">
            <i data-lucide="chevron-left" class="h-4 w-4"></i> Kembali ke Dashboard
        </a>
        <h1 class="text-3xl font-black tracking-tight text-slate-900 mt-2">Buat Aspirasi Baru</h1>
        <p class="text-slate-500 text-sm mt-1">Sampaikan masukan, keluhan, atau ide Anda secara langsung.</p>
    </div>

    <!-- Form Container -->
    <div class="rounded-2xl border border-slate-100 bg-white p-8 shadow-sm animate-scale-up delay-75">
        <form id="aspirationForm" action="{{ route('aspirations.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            
            @if ($errors->any())
                <div class="rounded-xl bg-rose-50 border border-rose-100 p-4 text-sm text-rose-800">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Title -->
            <div class="space-y-1">
                <label for="title" class="text-sm font-bold text-slate-700 flex items-center gap-1.5">
                    <i data-lucide="type" class="h-4 w-4 text-slate-400"></i> Judul Aspirasi / Laporan
                </label>
                <input id="title" name="title" type="text" required 
                    value="{{ old('title') }}"
                    class="block w-full rounded-xl border border-slate-200 px-4 py-3 text-slate-900 placeholder-slate-400 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none transition-all" 
                    placeholder="Contoh: Kerusakan Fasilitas AC di Kelas KU3.02">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Category -->
                <div class="space-y-1">
                    <label for="category" class="text-sm font-bold text-slate-700 flex items-center gap-1.5">
                        <i data-lucide="tag" class="h-4 w-4 text-slate-400"></i> Kategori
                    </label>
                    <select id="category" name="category" required
                        class="block w-full rounded-xl border border-slate-200 px-4 py-3 text-slate-900 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none bg-white transition-all">
                        <option value="akademik" {{ old('category') === 'akademik' ? 'selected' : '' }}>Akademik</option>
                        <option value="fasilitas" {{ old('category') === 'fasilitas' ? 'selected' : '' }}>Fasilitas Kampus</option>
                        <option value="layanan" {{ old('category') === 'layanan' ? 'selected' : '' }}>Layanan Mahasiswa</option>
                        <option value="lainnya" {{ old('category') === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>

                <!-- Input Type -->
                <div class="space-y-1">
                    <label for="type" class="text-sm font-bold text-slate-700 flex items-center gap-1.5">
                        <i data-lucide="layers" class="h-4 w-4 text-slate-400"></i> Metode Penyampaian
                    </label>
                    <select id="type" name="type" required
                        class="block w-full rounded-xl border border-slate-200 px-4 py-3 text-slate-900 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none bg-white transition-all">
                        <option value="text" {{ old('type') === 'text' ? 'selected' : '' }}>Hanya Teks</option>
                        <option value="voice" {{ old('type') === 'voice' ? 'selected' : '' }}>Teks & Rekaman Suara</option>
                    </select>
                </div>
            </div>

            <!-- Content -->
            <div class="space-y-1">
                <label for="content" class="text-sm font-bold text-slate-700 flex items-center gap-1.5">
                    <i data-lucide="align-left" class="h-4 w-4 text-slate-400"></i> Deskripsi Aspirasi / Keluhan
                </label>
                <textarea id="content" name="content" required rows="5"
                    class="block w-full rounded-xl border border-slate-200 px-4 py-3 text-slate-900 placeholder-slate-400 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none transition-all" 
                    placeholder="Tuliskan secara lengkap detail keluhan atau saran Anda...">{{ old('content') }}</textarea>
            </div>

            <!-- Voice Recorder Section (Shows conditionally) -->
            <div id="voiceSection" class="hidden space-y-3 rounded-2xl border border-slate-100 bg-slate-50 p-6 transition-all duration-200">
                <label class="text-sm font-bold text-slate-700 flex items-center gap-1.5">
                    <i data-lucide="mic" class="h-4 w-4 text-red-600"></i> Perekam Suara Aspirasi
                </label>
                
                <div class="flex flex-col items-center justify-center py-6 space-y-4">
                    <!-- Timer & Pulsing circle -->
                    <div class="flex items-center gap-2">
                        <span id="recordingIndicator" class="h-3 w-3 rounded-full bg-red-600 animate-ping hidden"></span>
                        <span id="timer" class="text-2xl font-black text-slate-800 tracking-wider">00:00</span>
                    </div>

                    <!-- Record Controls -->
                    <div class="flex items-center gap-4">
                        <button type="button" id="recordBtn"
                            class="flex h-14 w-14 items-center justify-center rounded-full bg-red-600 text-white shadow-md shadow-red-500/20 hover:brightness-110 active:scale-95 transition-all">
                            <i data-lucide="mic" class="h-6 w-6"></i>
                        </button>
                        
                        <button type="button" id="stopBtn" disabled
                            class="flex h-12 w-12 items-center justify-center rounded-full bg-slate-800 text-white opacity-50 cursor-not-allowed hover:bg-slate-950 transition-all">
                            <i data-lucide="square" class="h-5 w-5"></i>
                        </button>

                        <button type="button" id="resetBtn" class="hidden flex h-12 w-12 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 transition-all">
                            <i data-lucide="trash-2" class="h-5 w-5"></i>
                        </button>
                    </div>

                    <!-- Hidden Input File for uploaded/recorded blob -->
                    <input type="file" id="audio_file_input" name="audio" accept="audio/*" class="hidden">

                    <!-- Audio Preview Player -->
                    <div id="audioPreviewContainer" class="hidden w-full max-w-md pt-4 border-t border-slate-200/50">
                        <p class="text-xs text-slate-500 mb-1 text-center font-medium">Pratinjau Hasil Rekaman:</p>
                        <audio id="audioPlayback" controls class="w-full h-10 outline-none"></audio>
                    </div>
                </div>
            </div>

            <!-- Anonymous Option -->
            <div class="relative flex items-start">
                <div class="flex h-6 items-center">
                    <input id="is_anonymous" name="is_anonymous" type="checkbox" value="1"
                        class="h-4 w-4 rounded border-slate-300 text-red-600 focus:ring-red-500">
                </div>
                <div class="ml-3 text-sm leading-6">
                    <label for="is_anonymous" class="font-semibold text-slate-800">Sampaikan sebagai Anonim</label>
                    <p class="text-slate-500">Nama Anda akan disembunyikan dari feed publik dan sesama mahasiswa (Staff/Admin tetap dapat melihat).</p>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('dashboard') }}" class="rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition-all">
                    Batal
                </a>
                <button type="submit" id="submitBtn"
                    class="rounded-xl bg-gradient-to-r from-red-700 to-red-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-red-500/20 hover:shadow-red-500/35 hover:brightness-110 active:scale-[0.98] transition-all">
                    Kirim Aspirasi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const typeSelect = document.getElementById('type');
        const voiceSection = document.getElementById('voiceSection');
        const recordBtn = document.getElementById('recordBtn');
        const stopBtn = document.getElementById('stopBtn');
        const resetBtn = document.getElementById('resetBtn');
        const timerText = document.getElementById('timer');
        const recordingIndicator = document.getElementById('recordingIndicator');
        const audioPlayback = document.getElementById('audioPlayback');
        const audioPreviewContainer = document.getElementById('audioPreviewContainer');
        const audioFileInput = document.getElementById('audio_file_input');

        let mediaRecorder;
        let audioChunks = [];
        let timerInterval;
        let seconds = 0;
        let audioBlob = null;

        // Toggle voice recorder section visibility
        function toggleVoiceSection() {
            if (typeSelect.value === 'voice') {
                voiceSection.classList.remove('hidden');
            } else {
                voiceSection.classList.add('hidden');
                // Reset recording if switched away
                resetRecording();
            }
        }

        typeSelect.addEventListener('change', toggleVoiceSection);
        toggleVoiceSection(); // Init on load

        // Voice Recording Logic
        async function startRecording() {
            audioChunks = [];
            try {
                const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                
                // Use standard media recorder
                mediaRecorder = new MediaRecorder(stream);
                
                mediaRecorder.ondataavailable = event => {
                    audioChunks.push(event.data);
                };

                mediaRecorder.onstop = () => {
                    audioBlob = new Blob(audioChunks, { type: 'audio/webm' });
                    const audioUrl = URL.createObjectURL(audioBlob);
                    audioPlayback.src = audioUrl;
                    
                    // Put audio blob into file input using DataTransfer
                    const file = new File([audioBlob], "recording.webm", { type: "audio/webm" });
                    const dataTransfer = new DataTransfer();
                    dataTransfer.items.add(file);
                    audioFileInput.files = dataTransfer.files;

                    audioPreviewContainer.classList.remove('hidden');
                    resetBtn.classList.remove('hidden');
                };

                mediaRecorder.start();
                
                // Update UI for recording
                recordBtn.classList.add('bg-slate-700');
                recordBtn.classList.remove('bg-red-600');
                recordBtn.innerHTML = '<i data-lucide="mic-off" class="h-6 w-6"></i>';
                lucide.createIcons();
                
                recordBtn.disabled = true;
                stopBtn.disabled = false;
                stopBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                recordingIndicator.classList.remove('hidden');
                
                // Start Timer
                seconds = 0;
                timerText.textContent = "00:00";
                timerInterval = setInterval(() => {
                    seconds++;
                    const mins = String(Math.floor(seconds / 60)).padStart(2, '0');
                    const secs = String(seconds % 60).padStart(2, '0');
                    timerText.textContent = `${mins}:${secs}`;
                }, 1000);

            } catch (err) {
                console.error("Microphone access error:", err);
                alert("Tidak dapat mengakses mikrofon. Pastikan Anda memberikan izin akses mikrofon di browser.");
            }
        }

        function stopRecording() {
            if (mediaRecorder && mediaRecorder.state !== 'inactive') {
                mediaRecorder.stop();
                // Stop all tracks on the stream to release the mic
                mediaRecorder.stream.getTracks().forEach(track => track.stop());
            }

            // Clear timer
            clearInterval(timerInterval);
            recordingIndicator.classList.add('hidden');
            
            // Update buttons UI
            stopBtn.disabled = true;
            stopBtn.classList.add('opacity-50', 'cursor-not-allowed');
            recordBtn.disabled = true; // Wait for reset to record again
        }

        function resetRecording() {
            stopRecording();
            audioChunks = [];
            audioBlob = null;
            audioFileInput.value = ''; // Clear file input
            audioPlayback.src = '';
            
            // Reset UI
            timerText.textContent = "00:00";
            audioPreviewContainer.classList.add('hidden');
            resetBtn.classList.add('hidden');
            
            recordBtn.disabled = false;
            recordBtn.classList.remove('bg-slate-700');
            recordBtn.classList.add('bg-red-600');
            recordBtn.innerHTML = '<i data-lucide="mic" class="h-6 w-6"></i>';
            lucide.createIcons();
        }

        recordBtn.addEventListener('click', startRecording);
        stopBtn.addEventListener('click', stopRecording);
        resetBtn.addEventListener('click', resetRecording);
    });
</script>
@endsection
