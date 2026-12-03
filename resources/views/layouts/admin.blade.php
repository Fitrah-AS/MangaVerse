@php
    $siteName = \App\Models\SiteSetting::getValue('site_name', 'MangaVerse');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') — {{ $siteName }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-mv-bg text-mv-text flex flex-col lg:flex-row">

    <aside class="w-full lg:w-64 bg-mv-card border-b lg:border-b-0 lg:border-r border-mv-border shrink-0">
        <div class="p-4 sm:p-5 flex items-center justify-between lg:block border-b border-mv-border">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-mv-primary flex items-center justify-center font-black text-[#0B0C0F] shadow-sm shadow-mv-primary/30">
                    M
                </div>
                <div>
                    <span class="font-extrabold text-white block leading-tight tracking-tight">{{ $siteName }}</span>
                    <span class="text-[11px] text-mv-primary font-bold uppercase tracking-wider">Admin Console</span>
                </div>
            </a>

            <a href="{{ route('home') }}" class="lg:hidden text-xs font-semibold text-mv-primary hover:underline">
                Ke Situs →
            </a>
        </div>

        <nav class="p-3 flex lg:flex-col gap-1 overflow-x-auto">
            <a href="{{ route('admin.dashboard') }}"
               class="px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-bold whitespace-nowrap transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-mv-primary text-[#0B0C0F]' : 'text-mv-muted hover:text-white hover:bg-mv-bg/60 font-medium' }}">
                Dashboard
            </a>
            <a href="{{ route('admin.local-comics.index') }}"
               class="px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-bold whitespace-nowrap transition-colors {{ request()->routeIs('admin.local-comics.*') ? 'bg-mv-primary text-[#0B0C0F]' : 'text-mv-muted hover:text-white hover:bg-mv-bg/60 font-medium' }}">
                Komik Lokal
            </a>
            <a href="{{ route('admin.providers.index') }}"
               class="px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-bold whitespace-nowrap transition-colors {{ request()->routeIs('admin.providers.*') ? 'bg-mv-primary text-[#0B0C0F]' : 'text-mv-muted hover:text-white hover:bg-mv-bg/60 font-medium' }}">
                API Provider
            </a>
            <a href="{{ route('admin.logs.index') }}"
               class="px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-bold whitespace-nowrap transition-colors {{ request()->routeIs('admin.logs.*') ? 'bg-mv-primary text-[#0B0C0F]' : 'text-mv-muted hover:text-white hover:bg-mv-bg/60 font-medium' }}">
                Log Sinkronisasi
            </a>
            <a href="{{ route('admin.users.index') }}"
               class="px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-bold whitespace-nowrap transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-mv-primary text-[#0B0C0F]' : 'text-mv-muted hover:text-white hover:bg-mv-bg/60 font-medium' }}">
                Pengguna
            </a>
            <a href="{{ route('admin.genres.index') }}"
               class="px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-bold whitespace-nowrap transition-colors {{ request()->routeIs('admin.genres.*') ? 'bg-mv-primary text-[#0B0C0F]' : 'text-mv-muted hover:text-white hover:bg-mv-bg/60 font-medium' }}">
                Genre Internal
            </a>
            <a href="{{ route('admin.settings.edit') }}"
               class="px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-bold whitespace-nowrap transition-colors {{ request()->routeIs('admin.settings.*') ? 'bg-mv-primary text-[#0B0C0F]' : 'text-mv-muted hover:text-white hover:bg-mv-bg/60 font-medium' }}">
                Pengaturan Website
            </a>

            <div class="hidden lg:block my-3 border-t border-mv-border"></div>

            <a href="{{ route('home') }}"
               class="hidden lg:block px-3.5 py-2.5 rounded-xl text-sm font-medium text-mv-muted hover:text-white hover:bg-mv-bg/60">
                ← Kembali ke Website
            </a>
        </nav>
    </aside>

    <main class="flex-1 p-4 sm:p-8 max-w-6xl w-full mx-auto">
        @if(session('success'))
            <div class="mb-6 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-300">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
