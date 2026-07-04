@extends('layouts.app')

@section('title', 'Daftar Akun - Telyu Voice')

@section('content')
<div class="flex min-h-[85vh] items-center justify-center px-4 py-12 sm:px-6 lg:px-8 bg-slate-50">
    <div class="w-full max-w-md space-y-8 animate-scale-up">
        <!-- Brand/Header -->
        <div class="text-center">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-tr from-red-700 to-red-500 text-white shadow-lg shadow-red-500/30">
                <i data-lucide="mic" class="h-7 w-7"></i>
            </div>
            <h2 class="mt-6 text-3xl font-bold tracking-tight text-slate-900">Daftar Akun Baru</h2>
            <p class="mt-2 text-sm text-slate-500">
                Buat akun untuk menyampaikan pengaduan dan memantau respons kampus.
            </p>
        </div>

        <!-- Card Container -->
        <div class="rounded-2xl border border-slate-100 bg-white p-8 shadow-xl shadow-slate-100/50">
            <form class="space-y-5" action="{{ route('register') }}" method="POST">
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

                <!-- Name -->
                <div class="space-y-1">
                    <label for="name" class="text-sm font-medium text-slate-700 flex items-center gap-1.5">
                        <i data-lucide="user" class="h-4 w-4 text-slate-400"></i> Nama Lengkap
                    </label>
                    <input id="name" name="name" type="text" required 
                        value="{{ old('name') }}"
                        class="block w-full rounded-xl border border-slate-200 px-4 py-3 text-slate-900 placeholder-slate-400 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none transition-all" 
                        placeholder="Nama Lengkap Anda">
                </div>

                <!-- Email -->
                <div class="space-y-1">
                    <label for="email" class="text-sm font-medium text-slate-700 flex items-center gap-1.5">
                        <i data-lucide="mail" class="h-4 w-4 text-slate-400"></i> Email Telkom / NIM
                    </label>
                    <input id="email" name="email" type="email" required 
                        value="{{ old('email') }}"
                        class="block w-full rounded-xl border border-slate-200 px-4 py-3 text-slate-900 placeholder-slate-400 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none transition-all" 
                        placeholder="contoh@student.telkomuniversity.ac.id">
                </div>

                <!-- Role Selection -->
                <div class="space-y-1">
                    <label for="role" class="text-sm font-medium text-slate-700 flex items-center gap-1.5">
                        <i data-lucide="users" class="h-4 w-4 text-slate-400"></i> Pilih Peran (Role)
                    </label>
                    <select id="role" name="role" required
                        class="block w-full rounded-xl border border-slate-200 px-4 py-3 text-slate-900 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none transition-all bg-white">
                        <option value="student" {{ old('role') === 'student' ? 'selected' : '' }}>Mahasiswa</option>
                        <option value="staff" {{ old('role') === 'staff' ? 'selected' : '' }}>Staff Kampus</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                    </select>
                    <p class="text-[11px] text-slate-400 mt-1">
                        Pilih peran yang ingin Anda gunakan untuk simulasi/pengujian.
                    </p>
                </div>

                <!-- Password -->
                <div class="space-y-1">
                    <label for="password" class="text-sm font-medium text-slate-700 flex items-center gap-1.5">
                        <i data-lucide="lock" class="h-4 w-4 text-slate-400"></i> Kata Sandi
                    </label>
                    <input id="password" name="password" type="password" required 
                        class="block w-full rounded-xl border border-slate-200 px-4 py-3 text-slate-900 placeholder-slate-400 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none transition-all" 
                        placeholder="Minimal 6 karakter">
                </div>

                <!-- Confirm Password -->
                <div class="space-y-1">
                    <label for="password_confirmation" class="text-sm font-medium text-slate-700 flex items-center gap-1.5">
                        <i data-lucide="check" class="h-4 w-4 text-slate-400"></i> Konfirmasi Kata Sandi
                    </label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required 
                        class="block w-full rounded-xl border border-slate-200 px-4 py-3 text-slate-900 placeholder-slate-400 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none transition-all" 
                        placeholder="Ketik ulang kata sandi">
                </div>

                <!-- Submit Button -->
                <div class="pt-2">
                    <button type="submit" 
                        class="flex w-full justify-center rounded-xl bg-gradient-to-r from-red-700 to-red-600 py-3 text-sm font-semibold text-white shadow-lg shadow-red-500/20 hover:shadow-red-500/30 hover:brightness-110 active:scale-[0.98] transition-all duration-150">
                        Daftar Akun
                    </button>
                </div>
            </form>
            
            <div class="mt-6 text-center text-sm">
                <span class="text-slate-500">Sudah punya akun?</span>
                <a href="{{ route('login') }}" class="font-semibold text-red-600 hover:text-red-700 transition-colors">Masuk di sini</a>
            </div>
        </div>
    </div>
</div>
@endsection
