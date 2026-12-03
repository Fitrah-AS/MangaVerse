@extends('layouts.app')

@php
    $featuredComic = $popularComics[0] ?? ($latestComics[0] ?? null);
@endphp

@section('content')
    @if($featuredComic)
        <section class="relative rounded-2xl bg-mv-card border border-mv-border overflow-hidden mb-8 min-h-[320px] flex items-center">
            @if(! empty($featuredComic['cover_url']))
                <img src="{{ $featuredComic['cover_url'] }}"
                     alt=""
                     class="absolute inset-y-0 right-0 w-full md:w-3/5 h-full object-cover opacity-35 pointer-events-none">
            @endif
            <div class="absolute inset-0 bg-gradient-to-r from-[#0B0C0F] via-[#0B0C0F]/92 to-[#0B0C0F]/35 pointer-events-none"></div>

            <div class="relative z-10 p-6 sm:p-10 max-w-2xl">
                <div class="flex flex-wrap items-center gap-2 mb-4">
                    <span class="px-2.5 py-1 rounded-md bg-mv-primary text-[#0B0C0F] text-[11px] font-extrabold uppercase tracking-wider">
                        ★ Pilihan Utama
                    </span>
                    @if(! empty($featuredComic['rating']))
                        <span class="px-2.5 py-1 rounded-md bg-mv-bg/90 border border-mv-border text-[11px] font-bold text-white">
                            ★ {{ number_format((float) $featuredComic['rating'], 1) }}
                        </span>
                    @endif
                    <span class="px-2.5 py-1 rounded-md bg-mv-bg/80 border border-mv-border text-[11px] font-semibold uppercase text-mv-muted">
                        {{ $featuredComic['comic_type'] ?? 'Manga' }} • {{ $featuredComic['source_name'] ?? strtoupper($featuredComic['provider'] ?? '') }}
                    </span>
                </div>

                <h1 class="text-2xl sm:text-4xl lg:text-5xl font-black tracking-tight text-white uppercase leading-[1.08]">
                    {{ $featuredComic['title'] }}
                </h1>

                @if(! empty($featuredComic['synopsis']))
                    <p class="text-xs sm:text-sm text-mv-muted mt-3 line-clamp-3 leading-relaxed max-w-xl">
                        {{ $featuredComic['synopsis'] }}
                    </p>
                @endif

                @if(! empty($featuredComic['genres']))
                    <div class="flex flex-wrap gap-1.5 mt-4">
                        @foreach(array_slice($featuredComic['genres'], 0, 4) as $g)
                            <a href="{{ route('catalog', ['genre' => $g]) }}"
                               class="px-2.5 py-1 rounded-lg bg-mv-bg/90 border border-mv-border text-[11px] font-medium text-mv-muted hover:text-mv-primary hover:border-mv-primary/60">
                                {{ $g }}
                            </a>
                        @endforeach
                    </div>
                @endif

                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <a href="{{ route('comics.show', ['provider' => $featuredComic['provider'], 'externalId' => $featuredComic['external_id']]) }}"
                       class="px-5 py-3 rounded-xl bg-mv-primary hover:bg-mv-primary-hover text-xs sm:text-sm font-extrabold text-[#0B0C0F] transition-colors shadow-lg shadow-mv-primary/20">
                        Mulai Baca &amp; Detail →
                    </a>
                    <a href="{{ route('catalog') }}"
                       class="px-5 py-3 rounded-xl bg-mv-bg/90 border border-mv-border hover:border-mv-primary/60 text-xs sm:text-sm font-semibold text-white transition-colors">
                        Jelajahi Katalog
                    </a>
                </div>
            </div>
        </section>
    @else
        <section class="relative rounded-2xl bg-mv-card border border-mv-border p-6 sm:p-10 mb-8 overflow-hidden">
            <div class="absolute -top-24 -right-24 w-64 h-64 rounded-full bg-mv-primary/10 blur-3xl pointer-events-none"></div>
            <div class="relative z-10 max-w-2xl">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-md bg-mv-primary text-[#0B0C0F] text-[11px] font-extrabold uppercase tracking-wider mb-4">
                    MangaVerse Reader &amp; Katalog
                </span>
                <h1 class="text-2xl sm:text-4xl font-black tracking-tight text-white leading-tight uppercase">
                    Jelajahi Dunia <span class="text-mv-primary">Manga</span>, Manhwa, &amp; Manhua
                </h1>
                <p class="text-sm sm:text-base text-mv-muted mt-3 leading-relaxed">
                    Temukan judul komik favorit, pantau progres bacaan, simpan ke daftar pribadi, atau kelola komik lokal dari satu tempat.
                </p>

                <form action="{{ route('catalog') }}" method="GET" class="mt-6 flex flex-col sm:flex-row gap-3">
                    <div class="relative flex-1">
                        <input
                            type="search"
                            name="q"
                            placeholder="Cari judul komik..."
                            class="w-full h-11 pl-11 pr-4 rounded-xl bg-mv-bg border border-mv-border text-sm text-white placeholder:text-mv-muted focus:outline-none focus:border-mv-primary"
                        >
                        <svg class="w-4 h-4 text-mv-muted absolute left-3.5 top-3.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                        </svg>
                    </div>
                    <button type="submit"
                            class="h-11 px-6 rounded-xl bg-mv-primary hover:bg-mv-primary-hover text-sm font-bold text-[#0B0C0F] transition-colors shrink-0">
                        Cari Komik
                    </button>
                </form>
            </div>
        </section>
    @endif

    @if(! empty($apiErrors))
        <div class="mb-8">
            <x-error-state
                title="Sebagian Provider Tidak Merespons"
                :message="implode(' ', $apiErrors)"
                :retryUrl="route('home')"
            />
        </div>
    @endif

    @auth
        @if(isset($continueReading) && $continueReading->isNotEmpty())
            <section class="mb-9">
                <div class="flex items-center justify-between mb-3.5">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-mv-primary"></span>
                        <h2 class="text-sm sm:text-base font-extrabold uppercase tracking-wide text-white">Lanjutkan Membaca</h2>
                    </div>
                    <a href="{{ route('member.history.index') }}" class="text-xs font-bold text-mv-primary hover:underline">Semua Riwayat →</a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                    @foreach($continueReading as $history)
                        <a href="{{ route('reader.show', ['provider' => $history->provider, 'externalId' => $history->external_id, 'chapterId' => $history->chapter_id]) }}"
                           class="group flex items-center gap-3.5 p-3 rounded-2xl bg-mv-card border border-mv-border hover:border-mv-primary/70 transition-colors">
                            <div class="w-12 h-16 rounded-lg bg-mv-bg border border-mv-border overflow-hidden shrink-0">
                                @if($history->cover_url)
                                    <img src="{{ $history->cover_url }}" alt="{{ $history->comic_title }}" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs sm:text-sm font-bold text-white truncate group-hover:text-mv-primary transition-colors">{{ $history->comic_title }}</p>
                                <p class="text-[11px] font-semibold text-mv-primary mt-0.5">
                                    Ch. {{ $history->chapter_number ?? '-' }} • Hal. {{ $history->last_page }}
                                </p>
                                @if($history->total_pages)
                                    <div class="mt-2 h-1.5 w-full rounded-full bg-mv-bg overflow-hidden">
                                        <div class="h-full bg-mv-primary" style="width: {{ $history->progress_percent }}%"></div>
                                    </div>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    @endauth

    <section class="mb-10">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('catalog') }}"
               class="px-3.5 py-2 rounded-xl bg-mv-primary text-[#0B0C0F] text-xs font-extrabold transition-colors">
                Semua Komik
            </a>
            @foreach(['manga' => 'Manga', 'manhwa' => 'Manhwa', 'manhua' => 'Manhua'] as $tKey => $tLabel)
                <a href="{{ route('catalog', ['type' => $tKey]) }}"
                   class="px-3.5 py-2 rounded-xl bg-mv-card border border-mv-border text-xs font-semibold text-white hover:border-mv-primary/70 hover:text-mv-primary transition-colors">
                    {{ $tLabel }}
                </a>
            @endforeach
            @foreach($popularGenres->take(8) as $genre)
                <a href="{{ route('catalog', ['genre' => $genre->name]) }}"
                   class="px-3.5 py-2 rounded-xl bg-mv-card border border-mv-border text-xs font-medium text-mv-muted hover:text-mv-primary hover:border-mv-primary/60 transition-colors">
                    {{ $genre->name }}
                </a>
            @endforeach
        </div>
    </section>

    <section class="mb-12">
        <div class="flex items-end justify-between mb-4">
            <div>
                <h2 class="text-lg sm:text-xl font-extrabold text-white">Pembaruan Terbaru</h2>
                <p class="text-xs text-mv-muted mt-0.5">Rilisan &amp; pembaruan chapter terkini</p>
            </div>
            <a href="{{ route('catalog', ['sort' => 'latest']) }}" class="text-xs font-bold text-mv-primary hover:underline">Lihat Semua →</a>
        </div>

        @if($showSkeleton ?? false)
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                <x-skeleton-card :count="6" />
            </div>
        @elseif(count($latestComics) > 0)
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                @foreach($latestComics as $comic)
                    <x-comic-card :comic="$comic" />
                @endforeach
            </div>
        @else
            <x-empty-state title="Belum Ada Pembaruan Terbaru" message="Daftar pembaruan chapter terkini belum tersedia dari provider aktif." />
        @endif
    </section>

    <section class="mb-12">
        <div class="flex items-end justify-between mb-4">
            <div>
                <span class="inline-block px-2 py-0.5 rounded bg-mv-primary text-[#0B0C0F] text-[10px] font-extrabold uppercase tracking-wider mb-1">
                    Katalog Utama
                </span>
                <h2 class="text-lg sm:text-xl font-extrabold text-white">Populer Saat Ini</h2>
            </div>
            <a href="{{ route('catalog', ['sort' => 'popular']) }}" class="text-xs font-bold text-mv-primary hover:underline">Selengkapnya →</a>
        </div>

        @if($showSkeleton ?? false)
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                <x-skeleton-card :count="6" />
            </div>
        @elseif(count($popularComics) > 0)
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                @foreach($popularComics as $comic)
                    <x-comic-card :comic="$comic" />
                @endforeach
            </div>
        @else
            <x-empty-state title="Katalog Populer Tidak Tersedia" message="Tidak ada data komik populer yang berhasil dimuat dari provider saat ini." />
        @endif
    </section>

    <section class="mb-12">
        <div class="flex items-end justify-between mb-4">
            <div>
                <h2 class="text-lg sm:text-xl font-extrabold text-white">Rekomendasi Pilihan</h2>
                <p class="text-xs text-mv-muted mt-0.5">Pilihan komik dengan rating terbaik</p>
            </div>
            <a href="{{ route('catalog', ['sort' => 'rating']) }}" class="text-xs font-bold text-mv-primary hover:underline">Selengkapnya →</a>
        </div>

        @if($showSkeleton ?? false)
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                <x-skeleton-card :count="6" />
            </div>
        @elseif(count($recommendedComics) > 0)
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                @foreach($recommendedComics as $comic)
                    <x-comic-card :comic="$comic" />
                @endforeach
            </div>
        @else
            <x-empty-state title="Rekomendasi Belum Tersedia" message="Belum ada rekomendasi komik yang dapat ditampilkan saat ini." />
        @endif
    </section>

    @if(count($popularComics) > 0)
        <section class="bg-mv-card border border-mv-border rounded-2xl p-5 sm:p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-base sm:text-lg font-extrabold text-white">Peringkat Komik Terpopuler</h2>
                    <p class="text-xs text-mv-muted">Berdasarkan daftar populer aktif saat ini</p>
                </div>
                <a href="{{ route('catalog', ['sort' => 'popular']) }}" class="text-xs font-bold text-mv-primary hover:underline">Lihat Katalog →</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                @foreach(array_slice($popularComics, 0, 6) as $idx => $topComic)
                    <a href="{{ route('comics.show', ['provider' => $topComic['provider'], 'externalId' => $topComic['external_id']]) }}"
                       class="flex items-center justify-between gap-3 p-3 rounded-xl bg-mv-bg border border-mv-border hover:border-mv-primary/60 transition-colors group">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-7 text-center text-base font-black {{ $idx < 3 ? 'text-mv-primary' : 'text-mv-muted' }}">
                                {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <div class="w-10 h-14 rounded-lg bg-mv-card border border-mv-border overflow-hidden shrink-0">
                                @if(! empty($topComic['cover_url']))
                                    <img src="{{ $topComic['cover_url'] }}" alt="{{ $topComic['title'] }}" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-white truncate group-hover:text-mv-primary transition-colors">{{ $topComic['title'] }}</p>
                                <p class="text-[11px] text-mv-muted truncate">
                                    {{ strtoupper($topComic['comic_type'] ?? 'MANGA') }}
                                    @if(! empty($topComic['genres']))
                                        • {{ implode(', ', array_slice($topComic['genres'], 0, 2)) }}
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            @if(! empty($topComic['rating']))
                                <span class="text-xs font-bold text-mv-primary">★ {{ number_format((float) $topComic['rating'], 1) }}</span>
                            @endif
                            <span class="text-xs font-bold text-mv-muted group-hover:text-mv-primary">▶</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
@endsection
