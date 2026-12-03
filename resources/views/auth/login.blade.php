@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
    <div class="max-w-md mx-auto py-8 sm:py-12">
        <div class="bg-mv-card border border-mv-border rounded-2xl p-6 sm:p-8 shadow-2xl">
            <div class="text-center mb-6">
                <div class="w-11 h-11 rounded-xl bg-mv-primary flex items-center justify-center font-black text-lg text-[#0B0C0F] mx-auto mb-3 shadow-md shadow-mv-primary/25">
                    M
                </div>
                <h1 class="text-xl font-extrabold text-white tracking-tight">Masuk ke MangaVerse</h1>
                <p class="text-xs sm:text-sm text-mv-muted mt-1">Akses bookmark, riwayat baca, dan daftar bacaan Anda.</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-medium text-mv-muted mb-1.5">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="email"
                        placeholder="nama@email.com"
                        class="w-full h-11 px-3.5 rounded-xl bg-mv-bg border {{ $errors->has('email') ? 'border-rose-500' : 'border-mv-border' }} text-sm text-white placeholder:text-mv-muted focus:outline-none focus:border-mv-primary"
                    >
                    @error('email')
                        <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-medium text-mv-muted mb-1.5">Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan password"
                        class="w-full h-11 px-3.5 rounded-xl bg-mv-bg border {{ $errors->has('password') ? 'border-rose-500' : 'border-mv-border' }} text-sm text-white placeholder:text-mv-muted focus:outline-none focus:border-mv-primary"
                    >
                    @error('password')
                        <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between text-xs">
                    <label class="inline-flex items-center gap-2 text-mv-muted cursor-pointer">
                        <input type="checkbox" name="remember" value="1" class="rounded border-mv-border bg-mv-bg text-mv-primary focus:ring-mv-primary">
                        <span>Ingat sesi saya</span>
                    </label>
                </div>

                <button type="submit"
                        class="w-full h-11 rounded-xl bg-mv-primary hover:bg-mv-primary-hover text-sm font-extrabold text-[#0B0C0F] transition-colors shadow-lg shadow-mv-primary/20">
                    Masuk
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-mv-border text-center text-xs text-mv-muted">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-mv-primary font-semibold hover:underline">Daftar sekarang</a>
            </div>
        </div>
    </div>
@endsection
