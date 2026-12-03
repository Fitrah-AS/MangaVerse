@php
    $siteName = \App\Models\SiteSetting::getValue('site_name', 'MangaVerse');
    $siteTagline = \App\Models\SiteSetting::getValue('site_tagline', 'Platform Katalog & Reader Manga, Manhwa, dan Manhua');
    $bannerMessage = \App\Models\SiteSetting::getValue('maintenance_banner', '');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', $siteTagline)">
    <title>@yield('title', $siteName) — {{ $siteName }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen bg-mv-bg text-mv-text flex flex-col pb-16 md:pb-0 selection:bg-mv-primary selection:text-[#0B0C0F]">

    @if(! empty($bannerMessage))
        <div class="bg-mv-card border-b border-mv-primary/30 px-4 py-2 text-center text-xs sm:text-sm text-mv-text">
            <span class="inline-block w-2 h-2 rounded-full bg-mv-primary mr-2 align-middle"></span>
            {{ $bannerMessage }}
        </div>
    @endif

    @include('components.navbar', ['siteName' => $siteName])

    <main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
        @if(session('success'))
            <div class="mb-6 rounded-xl border border-mv-primary/40 bg-mv-primary/10 px-4 py-3 text-sm font-medium text-mv-primary">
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

    @include('components.footer', ['siteName' => $siteName])
    @include('components.mobile-nav')

    @stack('scripts')
</body>
</html>
