@extends('layouts.app')

@section('title', 'Masuk - Telyu Voice')

@section('content')
<div class="flex min-h-[80vh] items-center justify-center px-4 py-12 sm:px-6 lg:px-8 bg-slate-50">
    <div class="w-full max-w-md space-y-8 animate-scale-up">
        <!-- Brand/Header -->
        <div class="text-center">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-tr from-red-700 to-red-500 text-white shadow-lg shadow-red-500/30">
                <i data-lucide="mic" class="h-7 w-7"></i>
            </div>
            <h2 class="mt-6 text-3xl font-bold tracking-tight text-slate-900">Selamat Datang Kembali</h2>
            <p class="mt-2 text-sm text-slate-500">
                Masuk untuk menyuarakan aspirasi dan melihat tindak lanjut pengaduan Anda.
            </p>
        </div>

        <!-- Card Container -->
        <div class="rounded-2xl border border-slate-100 bg-white p-8 shadow-xl shadow-slate-100/50">
            <form class="space-y-6" action="{{ route('login') }}" method="POST">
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

                <!-- Email Address -->
                <div class="space-y-1">
                    <label for="email" class="text-sm font-medium text-slate-700 flex items-center gap-1.5">
                        <i data-lucide="mail" class="h-4 w-4 text-slate-400"></i> Email / NIM Telkom
                    </label>
                    <input id="email" name="email" type="email" autocomplete="email" required 
                        value="{{ old('email') }}"
                        class="block w-full rounded-xl border border-slate-200 px-4 py-3 text-slate-900 placeholder-slate-400 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none transition-all" 
                        placeholder="contoh@student.telkomuniversity.ac.id">
                </div>

                <!-- Password -->
                <div class="space-y-1">
                    <div class="flex justify-between items-center">
                        <label for="password" class="text-sm font-medium text-slate-700 flex items-center gap-1.5">
                            <i data-lucide="lock" class="h-4 w-4 text-slate-400"></i> Kata Sandi
                        </label>
                    </div>
                    <input id="password" name="password" type="password" autocomplete="current-password" required 
                        class="block w-full rounded-xl border border-slate-200 px-4 py-3 text-slate-900 placeholder-slate-400 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none transition-all" 
                        placeholder="••••••••">
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox" 
                            class="h-4 w-4 rounded border-slate-300 text-red-600 focus:ring-red-500">
                        <label for="remember" class="ml-2 block text-sm text-slate-600">Ingat saya</label>
                    </div>
                </div>

                <!-- Submit Button -->
                <div>
                    <button type="submit" 
                        class="flex w-full justify-center rounded-xl bg-gradient-to-r from-red-700 to-red-600 py-3 text-sm font-semibold text-white shadow-lg shadow-red-500/20 hover:shadow-red-500/30 hover:brightness-110 active:scale-[0.98] transition-all duration-150">
                        Masuk
                    </button>
                </div>
            </form>
            
            <div class="mt-6 text-center text-sm">
                <span class="text-slate-500">Belum punya akun?</span>
                <a href="{{ route('register') }}" class="font-semibold text-red-600 hover:text-red-700 transition-colors">Daftar Sekarang</a>
            </div>
        </div>
    </div>
</div>
@endsection
