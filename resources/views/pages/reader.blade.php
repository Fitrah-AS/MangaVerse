@extends('layouts.reader')

@section('title', ($comic['title'] ?? 'Reader') . ' — Ch. ' . ($chapter['chapter_number'] ?? '-'))

@section('content')
    <div id="reader-root"
         data-default-mode="{{ $readingMode ?? 'vertical' }}"
         data-initial-page="{{ $initialPage ?? 1 }}"
         data-total-pages="{{ count($pages) }}"
         data-provider="{{ $provider }}"
         data-external-id="{{ $externalId }}"
         data-chapter-id="{{ $chapterId }}"
         data-progress-url="{{ auth()->check() ? route('reader.progress') : '' }}">

        <header id="reader-topbar" class="sticky top-0 z-40 bg-[#0B0C0F]/95 backdrop-blur-md border-b border-mv-border transition-transform duration-200">
            <div class="max-w-5xl mx-auto px-3 sm:px-4 py-2.5 flex flex-wrap items-center justify-between gap-2.5">
                <div class="flex items-center gap-2.5 min-w-0 flex-1">
                    <a href="{{ route('comics.show', ['provider' => $provider, 'externalId' => $externalId]) }}"
                       class="px-3 py-1.5 rounded-lg bg-mv-card border border-mv-border text-xs font-semibold text-mv-muted hover:text-white hover:border-mv-primary/60 shrink-0 transition-colors">
                        ← Detail
                    </a>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="hidden sm:inline-block px-1.5 py-0.5 rounded bg-mv-primary text-[#0B0C0F] text-[10px] font-black uppercase tracking-wider shrink-0">
                                READER
                            </span>
                            <p class="text-xs sm:text-sm font-bold text-white truncate">
                                {{ $comic['title'] ?? 'MangaVerse Reader' }}
                            </p>
                        </div>
                        <p class="text-[11px] text-mv-muted truncate">
                            Chapter {{ $chapter['chapter_number'] ?? '-' }}
                            @if(! empty($chapter['title']))
                                — {{ $chapter['title'] }}
                            @endif
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @if(count($chapterList) > 0)
                        <select id="reader-chapter-select"
                                aria-label="Pilih Chapter"
                                class="h-8 max-w-[155px] px-2.5 rounded-lg bg-mv-card border border-mv-border text-xs font-medium text-white focus:outline-none focus:border-mv-primary">
                            @foreach($chapterList as $chItem)
                                <option value="{{ route('reader.show', ['provider' => $provider, 'externalId' => $externalId, 'chapterId' => $chItem['chapter_id'], 'quality' => $quality]) }}"
                                    @selected($chItem['chapter_id'] === $chapterId)>
                                    Ch. {{ $chItem['chapter_number'] ?? '-' }}
                                </option>
                            @endforeach
                        </select>
                    @endif

                    @if($allowed && count($pages) > 0)
                        <button type="button" id="reader-mode-toggle"
                                class="h-8 px-3 rounded-lg bg-mv-card border border-mv-border text-xs font-semibold text-white hover:border-mv-primary transition-colors">
                            Mode: {{ ($readingMode ?? 'vertical') === 'paged' ? 'Halaman' : 'Vertical' }}
                        </button>

                        <a href="{{ route('reader.show', ['provider' => $provider, 'externalId' => $externalId, 'chapterId' => $chapterId, 'quality' => $quality === 'data' ? 'data-saver' : 'data']) }}"
                           class="h-8 inline-flex items-center px-3 rounded-lg bg-mv-card border border-mv-border text-xs font-medium text-mv-muted hover:text-mv-primary hover:border-mv-primary/60 transition-colors"
                           title="Ubah kualitas gambar">
                            {{ $quality === 'data-saver' ? 'Hemat Data' : 'Kualitas HD' }}
                        </a>
                    @endif
                </div>
            </div>
        </header>

        <div class="max-w-3xl mx-auto px-4 pt-4">
            <div class="rounded-xl bg-mv-card/80 border border-mv-border px-4 py-2.5 text-xs text-mv-muted flex flex-wrap items-center justify-between gap-2">
                <span>
                    Sumber: <strong class="text-white">{{ strtoupper($provider) }}</strong>
                    (Non-komersial &amp; Bebas Iklan)
                </span>
                <span>
                    Grup Penerjemah:
                    <strong class="text-mv-primary">{{ $chapter['scanlation_group'] ?? 'Atribusi Resmi' }}</strong>
                </span>
            </div>
        </div>

        <main class="max-w-3xl mx-auto px-2 sm:px-4 py-6">
            @if(! empty($apiError))
                <div class="mb-6">
                    <x-error-state
                        title="Gangguan Memuat Chapter"
                        :message="$apiError"
                        :retryUrl="request()->fullUrl()"
                    />
                </div>
            @endif

            @if(! $allowed)
                <div class="rounded-2xl bg-mv-card border border-mv-border p-8 text-center">
                    <div class="w-12 h-12 rounded-2xl bg-amber-500/15 text-amber-400 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <h1 class="text-lg font-bold text-white">Konten Tidak Dapat Ditampilkan di Reader</h1>
                    <p class="text-sm text-mv-muted mt-2 max-w-md mx-auto">
                        {{ $blockReason ?? 'Chapter ini tidak tersedia untuk dibaca langsung atau hanya tersedia di platform penerbit resmi.' }}
                    </p>

                    <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                        @if(! empty($chapter['external_url']))
                            <a href="{{ $chapter['external_url'] }}" target="_blank" rel="noopener noreferrer"
                               class="px-5 py-2.5 rounded-xl bg-mv-primary hover:bg-mv-primary-hover text-sm font-bold text-[#0B0C0F] transition-colors">
                                Baca di Sumber Resmi ↗
                            </a>
                        @elseif(! empty($comic['official_url']))
                            <a href="{{ $comic['official_url'] }}" target="_blank" rel="noopener noreferrer"
                               class="px-5 py-2.5 rounded-xl bg-mv-primary hover:bg-mv-primary-hover text-sm font-bold text-[#0B0C0F] transition-colors">
                                Kunjungi Halaman Resmi ↗
                            </a>
                        @endif

                        <a href="{{ route('comics.show', ['provider' => $provider, 'externalId' => $externalId]) }}"
                           class="px-5 py-2.5 rounded-xl bg-mv-bg border border-mv-border text-sm font-semibold text-white hover:border-mv-primary/60 transition-colors">
                            Kembali ke Detail
                        </a>
                    </div>
                </div>
            @elseif(count($pages) > 0)
                <div id="paged-controls" class="hidden mb-4 flex items-center justify-between bg-mv-card border border-mv-border rounded-xl px-4 py-2.5">
                    <button type="button" id="paged-prev-btn"
                            class="px-3.5 py-1.5 rounded-lg bg-mv-bg border border-mv-border text-xs font-semibold text-white hover:border-mv-primary disabled:opacity-40">
                        ← Hal. Sebelumnya
                    </button>
                    <span id="paged-indicator" class="text-xs font-semibold text-mv-muted">
                        Halaman <span id="current-page-num" class="text-mv-primary font-bold">1</span> / {{ count($pages) }}
                    </span>
                    <button type="button" id="paged-next-btn"
                            class="px-3.5 py-1.5 rounded-lg bg-mv-bg border border-mv-border text-xs font-semibold text-white hover:border-mv-primary disabled:opacity-40">
                        Hal. Berikutnya →
                    </button>
                </div>

                <div id="reader-pages" class="space-y-1.5">
                    @foreach($pages as $index => $pageUrl)
                        <div class="reader-page-item relative bg-[#0B0C0F] rounded-lg overflow-hidden border border-mv-border/20"
                             data-page-index="{{ $index + 1 }}">
                            <div class="page-loader flex flex-col items-center justify-center py-24 text-xs text-mv-muted">
                                <div class="w-7 h-7 rounded-full border-2 border-mv-primary border-t-transparent animate-spin mb-2"></div>
                                <span>Memuat halaman {{ $index + 1 }}...</span>
                            </div>

                            <div class="page-error hidden flex-col items-center justify-center py-16 px-4 text-center">
                                <p class="text-xs text-rose-400 mb-3">Gagal memuat halaman {{ $index + 1 }}.</p>
                                <button type="button"
                                        class="retry-page-btn px-3.5 py-1.5 rounded-lg bg-mv-bg border border-mv-border text-xs font-semibold text-white hover:border-mv-primary">
                                    Coba Muat Ulang
                                </button>
                            </div>

                            <img
                                src="{{ $pageUrl }}"
                                data-src="{{ $pageUrl }}"
                                alt="Halaman {{ $index + 1 }}"
                                loading="{{ $index < 3 ? 'eager' : 'lazy' }}"
                                referrerpolicy="no-referrer"
                                class="reader-page-img w-full h-auto mx-auto block select-none opacity-0 transition-opacity duration-200"
                            >
                        </div>
                    @endforeach
                </div>
            @else
                <x-empty-state
                    title="Halaman Tidak Tersedia"
                    message="Tidak ada halaman yang ditemukan untuk chapter ini."
                    actionLabel="Kembali ke Detail Komik"
                    :actionUrl="route('comics.show', ['provider' => $provider, 'externalId' => $externalId])"
                />
            @endif
        </main>

        <footer id="reader-footer" class="max-w-3xl mx-auto px-4 pb-12">
            <div class="bg-mv-card border border-mv-border rounded-2xl p-6 text-center mb-4">
                <span class="inline-block px-2.5 py-0.5 rounded bg-mv-primary/15 text-mv-primary border border-mv-primary/30 text-[10px] font-extrabold uppercase tracking-wider mb-2">
                    Selesai Dibaca
                </span>
                <h2 class="text-lg font-extrabold text-white">
                    Chapter {{ $chapter['chapter_number'] ?? '-' }} Selesai
                </h2>
                <p class="text-xs text-mv-muted mt-1">
                    {{ $comic['title'] ?? 'MangaVerse Reader' }}
                </p>

                <div class="mt-5 flex flex-wrap items-center justify-center gap-3">
                    @if($prevChapterUrl)
                        <a href="{{ $prevChapterUrl }}"
                           class="px-4 py-2.5 rounded-xl bg-mv-bg border border-mv-border hover:border-mv-primary text-xs font-semibold text-white transition-colors">
                            ← Chapter Sebelumnya
                        </a>
                    @else
                        <span class="px-4 py-2.5 rounded-xl bg-mv-bg/40 border border-mv-border/50 text-xs text-mv-muted">
                            Chapter Pertama
                        </span>
                    @endif

                    @if($nextChapterUrl)
                        <a href="{{ $nextChapterUrl }}"
                           class="px-5 py-2.5 rounded-xl bg-mv-primary hover:bg-mv-primary-hover text-xs font-extrabold text-[#0B0C0F] transition-colors shadow-lg shadow-mv-primary/15">
                            Lanjut Chapter Berikutnya →
                        </a>
                    @else
                        <span class="px-4 py-2.5 rounded-xl bg-mv-bg/40 border border-mv-border/50 text-xs text-mv-muted">
                            Chapter Terbaru
                        </span>
                    @endif
                </div>

                <div class="mt-4 pt-4 border-t border-mv-border/70 flex flex-wrap items-center justify-center gap-4 text-xs text-mv-muted">
                    <a href="#reader-topbar" class="hover:text-white transition-colors">↑ Kembali ke Atas</a>
                    <span>•</span>
                    <a href="{{ route('comics.show', ['provider' => $provider, 'externalId' => $externalId]) }}#comments-section" class="text-mv-primary hover:underline font-medium">
                        Buka Komentar &amp; Ulasan Komik →
                    </a>
                </div>
            </div>
        </footer>

        @if($allowed && count($pages) > 0)
            <div id="reader-floating-hud"
                 aria-hidden="true"
                 class="opacity-0 pointer-events-none transition-opacity duration-200 ease-out">

                {{-- Floating Chapter Quick Drawer --}}
                @if(count($chapterList) > 0)
                    <div id="hud-chapter-popover"
                         class="hidden fixed bottom-24 left-1/2 -translate-x-1/2 z-50 w-[min(92vw,340px)] max-h-72 overflow-y-auto rounded-2xl bg-[#13151A]/95 backdrop-blur-xl border border-mv-border p-2 shadow-2xl">
                        <div class="px-3 py-2 border-b border-mv-border/80 flex items-center justify-between">
                            <span class="text-xs font-extrabold uppercase tracking-wider text-mv-primary">Pilih Chapter</span>
                            <span class="text-[11px] text-mv-muted">{{ count($chapterList) }} Chapter</span>
                        </div>
                        <div class="py-1 space-y-0.5">
                            @foreach($chapterList as $chItem)
                                @php $isCurrentCh = $chItem['chapter_id'] === $chapterId; @endphp
                                <a href="{{ route('reader.show', ['provider' => $provider, 'externalId' => $externalId, 'chapterId' => $chItem['chapter_id'], 'quality' => $quality]) }}"
                                   class="flex items-center justify-between gap-2 px-3 py-2 rounded-xl text-xs transition-colors {{ $isCurrentCh ? 'bg-mv-primary text-[#0B0C0F] font-extrabold' : 'text-white/90 hover:bg-mv-card-hover' }}">
                                    <span class="truncate">
                                        Ch. {{ $chItem['chapter_number'] ?? '-' }}
                                        @if(! empty($chItem['title']))
                                            — {{ $chItem['title'] }}
                                        @endif
                                    </span>
                                    @if($isCurrentCh)
                                        <span class="text-[10px] uppercase shrink-0">Aktif</span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Floating Quick Mode & Quality Popover --}}
                <div id="hud-mode-popover"
                     class="hidden fixed bottom-24 left-1/2 -translate-x-1/2 z-50 w-[min(92vw,320px)] rounded-2xl bg-[#13151A]/95 backdrop-blur-xl border border-mv-border p-4 shadow-2xl space-y-3">
                    <div>
                        <span class="block text-[10px] font-extrabold uppercase tracking-wider text-mv-primary mb-2">Mode Tampilan</span>
                        <div class="grid grid-cols-2 gap-2">
                            <button type="button" id="hud-mode-vertical"
                                    class="px-3 py-2 rounded-xl border text-xs font-bold transition-colors">
                                Vertical Scroll
                            </button>
                            <button type="button" id="hud-mode-paged"
                                    class="px-3 py-2 rounded-xl border text-xs font-bold transition-colors">
                                Single Page
                            </button>
                        </div>
                    </div>
                    <div class="pt-2 border-t border-mv-border/80 flex items-center justify-between gap-2">
                        <span class="text-xs text-mv-muted">Kualitas Gambar</span>
                        <a href="{{ route('reader.show', ['provider' => $provider, 'externalId' => $externalId, 'chapterId' => $chapterId, 'quality' => $quality === 'data' ? 'data-saver' : 'data']) }}"
                           class="px-3 py-1.5 rounded-lg bg-mv-bg border border-mv-border hover:border-mv-primary text-xs font-semibold text-white transition-colors">
                            {{ $quality === 'data-saver' ? 'Hemat Data → HD' : 'HD → Hemat Data' }}
                        </a>
                    </div>
                </div>

                {{-- Floating Bottom Control Pill --}}
                <div id="reader-floating-bar"
                     class="fixed bottom-5 left-1/2 -translate-x-1/2 z-50 max-w-[95vw] rounded-full bg-[#0B0C0F]/92 backdrop-blur-xl border border-mv-border shadow-[0_14px_40px_rgba(0,0,0,0.75)] px-2.5 sm:px-3.5 py-2 flex items-center gap-1 sm:gap-2">

                    @if($prevChapterUrl)
                        <a href="{{ $prevChapterUrl }}"
                           title="Chapter Sebelumnya"
                           class="w-9 h-9 rounded-full flex items-center justify-center text-white hover:bg-mv-card-hover hover:text-mv-primary transition-colors shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </a>
                    @else
                        <span title="Chapter Pertama"
                              class="w-9 h-9 rounded-full flex items-center justify-center text-mv-muted/35 cursor-not-allowed shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </span>
                    @endif

                    <span class="w-px h-6 bg-mv-border/80 mx-0.5 shrink-0"></span>

                    <button type="button" id="hud-chapter-btn"
                            class="px-2.5 sm:px-3 py-1 rounded-xl flex flex-col items-center justify-center gap-0.5 text-white hover:bg-mv-card-hover transition-colors">
                        <svg class="w-4 h-4 text-mv-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        <span class="text-[10px] font-semibold tracking-tight">Chapter</span>
                    </button>

                    <button type="button" id="hud-auto-btn"
                            class="px-2.5 sm:px-3 py-1 rounded-xl flex flex-col items-center justify-center gap-0.5 text-white hover:bg-mv-card-hover transition-colors">
                        <svg id="hud-auto-play-icon" class="w-4 h-4 text-mv-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                        </svg>
                        <svg id="hud-auto-pause-icon" class="hidden w-4 h-4 text-mv-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M10 9v6m4-6v6"/>
                        </svg>
                        <span id="hud-auto-label" class="text-[10px] font-semibold tracking-tight">Auto</span>
                    </button>

                    <button type="button" id="hud-mode-btn"
                            class="px-2.5 sm:px-3 py-1 rounded-xl flex flex-col items-center justify-center gap-0.5 text-white hover:bg-mv-card-hover transition-colors">
                        <svg class="w-4 h-4 text-mv-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                        </svg>
                        <span class="text-[10px] font-semibold tracking-tight">Mode</span>
                    </button>

                    <a href="{{ route('comics.show', ['provider' => $provider, 'externalId' => $externalId]) }}#comments-section"
                       class="px-2.5 sm:px-3 py-1 rounded-xl flex flex-col items-center justify-center gap-0.5 text-white hover:bg-mv-card-hover transition-colors">
                        <svg class="w-4 h-4 text-mv-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                        <span class="text-[10px] font-semibold tracking-tight">Komentar</span>
                    </a>

                    <span class="w-px h-6 bg-mv-border/80 mx-0.5 shrink-0"></span>

                    @if($nextChapterUrl)
                        <a href="{{ $nextChapterUrl }}"
                           title="Chapter Berikutnya"
                           class="w-9 h-9 rounded-full flex items-center justify-center text-mv-primary hover:bg-mv-primary hover:text-[#0B0C0F] transition-colors shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    @else
                        <span title="Chapter Terbaru"
                              class="w-9 h-9 rounded-full flex items-center justify-center text-mv-muted/35 cursor-not-allowed shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M9 5l7 7-7 7"/>
                            </svg>
                        </span>
                    @endif
                </div>

                {{-- Floating Right-Side Circular Action Buttons --}}
                <div id="reader-floating-side"
                     class="fixed right-3 sm:right-6 bottom-24 sm:bottom-8 z-50 flex flex-col gap-2.5">
                    <a href="{{ route('home') }}"
                       title="Beranda MangaVerse"
                       aria-label="Kembali ke Beranda"
                       class="w-11 h-11 rounded-full bg-[#13151A]/92 backdrop-blur-xl border border-mv-border text-white hover:border-mv-primary hover:text-mv-primary shadow-2xl flex items-center justify-center transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                    </a>

                    <button type="button" id="hud-scroll-btn"
                            title="Gulir ke Bawah / Atas"
                            aria-label="Gulir Cepat"
                            class="w-11 h-11 rounded-full bg-[#13151A]/92 backdrop-blur-xl border border-mv-border text-mv-primary hover:border-mv-primary hover:bg-mv-primary hover:text-[#0B0C0F] shadow-2xl flex items-center justify-center transition-all">
                        <svg id="hud-scroll-icon" class="w-5 h-5 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 13l-7 7-7-7m14-8l-7 7-7-7"/>
                        </svg>
                    </button>
                </div>
            </div>
        @endif
    </div>
@endsection
