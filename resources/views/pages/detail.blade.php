@extends('layouts.app')

@section('title', $comic['title'] ?? 'Detail Komik')

@section('content')
    @if(! $comic)
        @if(! empty($apiError))
            <div class="mb-6">
                <x-error-state
                    title="Gagal Memuat Detail Komik"
                    :message="$apiError"
                    :retryUrl="request()->fullUrl()"
                />
            </div>
        @endif

        <x-empty-state
            title="Detail Komik Tidak Ditemukan"
            message="Komik ({{ $provider }}:{{ $externalId }}) tidak ditemukan, provider sedang nonaktif, atau terjadi gangguan koneksi."
            actionLabel="Kembali ke Katalog"
            :actionUrl="route('catalog')"
        />
    @else
        <section class="relative overflow-hidden bg-mv-card border border-mv-border rounded-2xl p-6 sm:p-8 mb-8 shadow-2xl">
            @if(! empty($comic['cover_url']))
                <div class="absolute inset-0 opacity-10 blur-2xl scale-110 pointer-events-none select-none"
                     style="background-image: url('{{ $comic['cover_url'] }}'); background-size: cover; background-position: center;"></div>
            @endif
            <div class="absolute -top-24 -right-24 w-72 h-72 rounded-full bg-mv-primary/10 blur-3xl pointer-events-none"></div>

            <div class="relative z-10 flex flex-col md:flex-row gap-6 sm:gap-8">
                <div class="w-44 sm:w-52 shrink-0 mx-auto md:mx-0">
                    <div class="aspect-[2/3] rounded-xl overflow-hidden bg-mv-bg border border-mv-border shadow-2xl">
                        @if(! empty($comic['cover_url']))
                            <img src="{{ $comic['cover_url'] }}" alt="{{ $comic['title'] }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-xs text-mv-muted">Tanpa Cover</div>
                        @endif
                    </div>
                </div>

                <div class="flex-1 min-w-0">
                    <div class="flex flex-wrap items-center gap-2 mb-3">
                        <span class="px-2.5 py-1 rounded-md text-[11px] font-extrabold uppercase tracking-wider bg-mv-primary text-[#0B0C0F]">
                            {{ $comic['comic_type'] ?? 'Manga' }}
                        </span>
                        <span class="px-2.5 py-1 rounded-md text-xs font-semibold uppercase bg-mv-primary/15 text-mv-primary border border-mv-primary/30">
                            {{ $comic['status'] ?? 'Unknown' }}
                        </span>
                        <span class="px-2.5 py-1 rounded-md text-xs font-medium bg-[#0B0C0F]/80 text-mv-muted border border-mv-border">
                            Sumber: {{ $comic['source_name'] ?? strtoupper($provider) }}
                        </span>
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">{{ $comic['title'] }}</h1>

                    @if(! empty($comic['alt_titles']))
                        <p class="text-xs sm:text-sm text-mv-muted mt-1.5">
                            Judul Alternatif: {{ implode(' • ', array_slice($comic['alt_titles'], 0, 3)) }}
                        </p>
                    @endif

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 my-5 p-4 rounded-xl bg-[#0B0C0F]/85 border border-mv-border text-xs">
                        <div>
                            <span class="text-mv-muted block mb-0.5">Author</span>
                            <span class="font-semibold text-white">{{ ! empty($comic['authors']) ? implode(', ', $comic['authors']) : '-' }}</span>
                        </div>
                        <div>
                            <span class="text-mv-muted block mb-0.5">Artist</span>
                            <span class="font-semibold text-white">{{ ! empty($comic['artists']) ? implode(', ', $comic['artists']) : '-' }}</span>
                        </div>
                        <div>
                            <span class="text-mv-muted block mb-0.5">Tahun Rilis</span>
                            <span class="font-semibold text-white">{{ $comic['release_year'] ?? '-' }}</span>
                        </div>
                        <div>
                            <span class="text-mv-muted block mb-0.5">Rating</span>
                            <span class="font-bold text-mv-primary">{{ ! empty($comic['rating']) ? '★ ' . number_format((float) $comic['rating'], 2) : '-' }}</span>
                        </div>
                    </div>

                    @if(! empty($comic['genres']))
                        <div class="flex flex-wrap gap-2 mb-5">
                            @foreach($comic['genres'] as $genre)
                                <a href="{{ route('catalog', ['genre' => $genre]) }}"
                                   class="px-3 py-1 rounded-lg bg-[#0B0C0F]/80 border border-mv-border text-xs font-medium text-mv-muted hover:text-mv-primary hover:border-mv-primary/60 transition-colors">
                                    {{ $genre }}
                                </a>
                            @endforeach
                        </div>
                    @endif

                    <p class="text-sm text-mv-muted leading-relaxed whitespace-pre-line">
                        {{ $comic['synopsis'] ?? 'Sinopsis belum tersedia.' }}
                    </p>

                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        @if(isset($lastHistory) && $lastHistory)
                            <a href="{{ route('reader.show', ['provider' => $provider, 'externalId' => $externalId, 'chapterId' => $lastHistory->chapter_id]) }}"
                               class="px-5 py-2.5 rounded-xl bg-mv-primary hover:bg-mv-primary-hover text-sm font-extrabold text-[#0B0C0F] transition-colors shadow-lg shadow-mv-primary/20">
                                Lanjutkan Ch. {{ $lastHistory->chapter_number ?? '-' }} →
                            </a>
                        @elseif(! empty($firstReadableChapter))
                            <a href="{{ route('reader.show', ['provider' => $provider, 'externalId' => $externalId, 'chapterId' => $firstReadableChapter['chapter_id']]) }}"
                               class="px-5 py-2.5 rounded-xl bg-mv-primary hover:bg-mv-primary-hover text-sm font-extrabold text-[#0B0C0F] transition-colors shadow-lg shadow-mv-primary/20">
                                Mulai Baca (Ch. {{ $firstReadableChapter['chapter_number'] ?? '1' }}) →
                            </a>
                        @endif

                        @if(! empty($comic['official_url']))
                            <a href="{{ $comic['official_url'] }}" target="_blank" rel="noopener noreferrer"
                               class="px-5 py-2.5 rounded-xl bg-[#0B0C0F]/80 border border-mv-border hover:border-mv-primary/60 text-sm font-semibold text-white transition-colors">
                                Buka Sumber Resmi ↗
                            </a>
                        @endif

                        @auth
                            <form method="POST" action="{{ route('member.bookmarks.toggle') }}">
                                @csrf
                                <input type="hidden" name="provider" value="{{ $provider }}">
                                <input type="hidden" name="external_id" value="{{ $externalId }}">
                                <input type="hidden" name="comic_title" value="{{ $comic['title'] }}">
                                <input type="hidden" name="cover_url" value="{{ $comic['cover_url'] ?? '' }}">
                                <input type="hidden" name="comic_type" value="{{ $comic['comic_type'] ?? 'manga' }}">
                                <input type="hidden" name="comic_status" value="{{ $comic['status'] ?? '' }}">
                                <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-semibold transition-colors {{ ($isBookmarked ?? false) ? 'bg-mv-primary/15 border border-mv-primary/50 text-mv-primary' : 'bg-[#0B0C0F]/80 border border-mv-border hover:border-mv-primary/60 text-white' }}">
                                    {{ ($isBookmarked ?? false) ? '✓ Tersimpan di Bookmark' : '+ Bookmark' }}
                                </button>
                            </form>

                            @if(isset($userReadingLists) && $userReadingLists->isNotEmpty())
                                <form method="POST" action="{{ route('member.lists.items.store') }}" class="flex items-center gap-2">
                                    @csrf
                                    <input type="hidden" name="provider" value="{{ $provider }}">
                                    <input type="hidden" name="external_id" value="{{ $externalId }}">
                                    <input type="hidden" name="comic_title" value="{{ $comic['title'] }}">
                                    <input type="hidden" name="cover_url" value="{{ $comic['cover_url'] ?? '' }}">
                                    <input type="hidden" name="comic_type" value="{{ $comic['comic_type'] ?? 'manga' }}">
                                    <select name="reading_list_id" required class="h-10 px-3 rounded-xl bg-[#0B0C0F] border border-mv-border text-xs text-white focus:outline-none focus:border-mv-primary">
                                        <option value="">+ Reading List...</option>
                                        @foreach($userReadingLists as $rList)
                                            <option value="{{ $rList->id }}">{{ $rList->name }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="h-10 px-3.5 rounded-xl bg-[#0B0C0F] border border-mv-border hover:border-mv-primary text-xs font-semibold text-white transition-colors">
                                        Simpan
                                    </button>
                                </form>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-mv-card border border-mv-border rounded-2xl p-6">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-5">
                <div>
                    <h2 class="text-lg font-extrabold text-white tracking-tight">Daftar Chapter</h2>
                    <p class="text-xs text-mv-muted mt-0.5">
                        {{ $comic['attribution_text'] ?? 'Atribusi sumber & grup penerjemah ditampilkan sesuai ketentuan provider.' }}
                    </p>
                </div>

                @if(! empty($comic['supports_in_app_reader']))
                    <form method="GET" action="{{ route('comics.show', ['provider' => $provider, 'externalId' => $externalId]) }}" class="flex flex-wrap items-center gap-2">
                        <select name="lang" onchange="this.form.submit()" class="h-9 px-3 rounded-xl bg-mv-bg border border-mv-border text-xs text-white focus:outline-none focus:border-mv-primary">
                            <option value="en" @selected($chapterLang === 'en')>Bahasa: English</option>
                            <option value="id" @selected($chapterLang === 'id')>Bahasa: Indonesia</option>
                            <option value="all" @selected($chapterLang === 'all')>Semua (EN &amp; ID)</option>
                        </select>
                        <select name="order" onchange="this.form.submit()" class="h-9 px-3 rounded-xl bg-mv-bg border border-mv-border text-xs text-white focus:outline-none focus:border-mv-primary">
                            <option value="desc" @selected($chapterOrder === 'desc')>Terbaru ↓</option>
                            <option value="asc" @selected($chapterOrder === 'asc')>Terlama ↑</option>
                        </select>
                    </form>
                @endif
            </div>

            @if(! empty($chaptersError))
                <div class="mb-4">
                    <x-error-state title="Gagal Memuat Daftar Chapter" :message="$chaptersError" :retryUrl="request()->fullUrl()" />
                </div>
            @endif

            @if(count($chapters) > 0)
                <div class="divide-y divide-mv-border/70">
                    @foreach($chapters as $chapter)
                        <div class="py-3.5 px-3 -mx-3 rounded-xl hover:bg-mv-card-hover/60 flex items-center justify-between gap-4 transition-colors">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-white truncate">
                                    @if($chapter['volume'])
                                        Vol. {{ $chapter['volume'] }} •
                                    @endif
                                    Chapter {{ $chapter['chapter_number'] ?? '-' }}
                                    @if(! empty($chapter['title']))
                                        — {{ $chapter['title'] }}
                                    @endif
                                </p>
                                <p class="text-xs text-mv-muted mt-0.5">
                                    Bahasa: <span class="uppercase text-white/80">{{ $chapter['language'] }}</span>
                                    • Grup: <span class="text-white/80">{{ $chapter['scanlation_group'] }}</span>
                                    @if(! empty($chapter['published_at']))
                                        • {{ \Illuminate\Support\Carbon::parse($chapter['published_at'])->format('d M Y') }}
                                    @endif
                                </p>
                            </div>

                            @if(! empty($chapter['is_readable']))
                                <a href="{{ route('reader.show', ['provider' => $provider, 'externalId' => $externalId, 'chapterId' => $chapter['chapter_id']]) }}"
                                   class="px-4 py-2 rounded-xl bg-mv-primary/15 border border-mv-primary/30 text-mv-primary hover:bg-mv-primary hover:text-[#0B0C0F] hover:border-mv-primary text-xs font-bold shrink-0 transition-colors">
                                    Baca →
                                </a>
                            @elseif(! empty($chapter['external_url']))
                                <a href="{{ $chapter['external_url'] }}" target="_blank" rel="noopener noreferrer"
                                   class="px-4 py-2 rounded-xl bg-mv-bg border border-mv-border text-xs font-semibold text-mv-muted hover:text-white shrink-0">
                                    Sumber Resmi ↗
                                </a>
                            @else
                                <span class="px-3 py-1.5 rounded-xl bg-mv-bg/50 border border-mv-border/60 text-[11px] text-mv-muted shrink-0">
                                    Tidak Tersedia
                                </span>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <x-empty-state
                    title="Chapter Tidak Tersedia di Dalam Aplikasi"
                    message="{{ empty($comic['supports_in_app_reader']) ? 'Provider ini hanya menyediakan metadata komik. Silakan baca melalui tautan sumber resmi.' : 'Belum ada chapter yang tersedia untuk bahasa yang dipilih.' }}"
                    :actionLabel="! empty($comic['official_url']) ? 'Lihat di Sumber Resmi' : null"
                    :actionUrl="$comic['official_url'] ?? null"
                />
            @endif
        </section>

        <section id="comments-section" class="mt-8 bg-mv-card border border-mv-border rounded-2xl p-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
                <div>
                    <h2 class="text-lg font-extrabold text-white tracking-tight">Komentar &amp; Ulasan Pembaca</h2>
                    <p class="text-xs text-mv-muted mt-0.5">
                        {{ $commentStats['total'] ?? 0 }} komentar tercatat untuk komik ini.
                    </p>
                </div>

                @if(! empty($commentStats['avg_rating']))
                    <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-mv-primary/10 border border-mv-primary/30 text-xs">
                        <span class="text-mv-primary font-extrabold text-sm">★ {{ number_format((float) $commentStats['avg_rating'], 1) }} / 5</span>
                        <span class="text-mv-muted">({{ $commentStats['rating_count'] }} ulasan)</span>
                    </div>
                @endif
            </div>

            @auth
                <form method="POST" action="{{ route('comments.store') }}" class="mb-8 rounded-2xl bg-mv-bg border border-mv-border p-4 sm:p-5 space-y-4">
                    @csrf
                    <input type="hidden" name="provider" value="{{ $provider }}">
                    <input type="hidden" name="external_id" value="{{ $externalId }}">
                    <input type="hidden" name="comic_title" value="{{ $comic['title'] ?? '' }}">

                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <span class="text-xs font-semibold text-white">Tulis Ulasan sebagai {{ auth()->user()->name }}</span>
                        <div class="flex items-center gap-1.5" id="rating-picker">
                            <span class="text-xs text-mv-muted mr-1">Beri Rating:</span>
                            @for($star = 1; $star <= 5; $star++)
                                <label class="cursor-pointer select-none">
                                    <input type="radio" name="rating" value="{{ $star }}" @checked((int) old('rating') === $star) class="sr-only peer">
                                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-mv-border bg-mv-card text-xs font-bold text-mv-muted peer-checked:border-mv-primary peer-checked:bg-mv-primary peer-checked:text-[#0B0C0F] hover:border-mv-primary/60 transition-colors">
                                        ★{{ $star }}
                                    </span>
                                </label>
                            @endfor
                        </div>
                    </div>

                    <div>
                        <textarea name="body" rows="3" required maxlength="2000"
                                  placeholder="Bagikan pendapat Anda tentang alur cerita, karakter, atau kualitas gambar komik ini..."
                                  class="w-full p-3.5 rounded-xl bg-mv-card border {{ $errors->has('body') ? 'border-rose-500' : 'border-mv-border' }} text-sm text-white placeholder:text-mv-muted focus:outline-none focus:border-mv-primary">{{ old('body') }}</textarea>
                        @error('body')
                            <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                        @enderror
                        @error('rating')
                            <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <label class="inline-flex items-center gap-2 text-xs text-mv-muted cursor-pointer">
                            <input type="checkbox" name="is_spoiler" value="1" @checked(old('is_spoiler')) class="rounded bg-mv-card border-mv-border text-mv-primary">
                            <span>Tandai sebagai Spoiler</span>
                        </label>

                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-mv-primary hover:bg-mv-primary-hover text-xs font-extrabold text-[#0B0C0F] transition-colors">
                            Kirim Komentar
                        </button>
                    </div>
                </form>
            @else
                <div class="mb-8 rounded-2xl bg-mv-bg border border-mv-border p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-semibold text-white">Ingin menulis komentar atau memberi rating?</p>
                        <p class="text-xs text-mv-muted mt-0.5">Masuk atau daftar akun MangaVerse gratis untuk berdiskusi dengan pembaca lain.</p>
                    </div>
                    <div class="flex items-center gap-2.5 shrink-0">
                        <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl bg-mv-card border border-mv-border hover:border-mv-primary text-xs font-semibold text-white transition-colors">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="px-4 py-2 rounded-xl bg-mv-primary hover:bg-mv-primary-hover text-xs font-bold text-[#0B0C0F] transition-colors">
                            Daftar Akun
                        </a>
                    </div>
                </div>
            @endauth

            @if(isset($comments) && $comments->isNotEmpty())
                <div class="space-y-4">
                    @foreach($comments as $comment)
                        @php
                            $authorName = $comment->user?->name ?? 'Pembaca';
                            $authorInitial = strtoupper(mb_substr($authorName, 0, 1));
                            $canDelete = auth()->check() && (auth()->id() === $comment->user_id || auth()->user()->isAdmin());
                        @endphp
                        <article class="rounded-2xl bg-mv-bg border border-mv-border p-4 sm:p-5">
                            <div class="flex items-start justify-between gap-3 mb-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-9 h-9 rounded-full bg-mv-primary text-[#0B0C0F] flex items-center justify-center text-xs font-extrabold shrink-0">
                                        {{ $authorInitial }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="text-sm font-semibold text-white truncate">{{ $authorName }}</span>
                                            @if($comment->user?->isAdmin())
                                                <span class="px-2 py-0.5 rounded-md bg-mv-primary/20 text-mv-primary border border-mv-primary/30 text-[10px] font-bold uppercase">
                                                    Admin
                                                </span>
                                            @endif
                                            @if($comment->rating)
                                                <span class="px-2 py-0.5 rounded-md bg-mv-primary/15 text-mv-primary text-[11px] font-bold">
                                                    ★ {{ $comment->rating }}/5
                                                </span>
                                            @endif
                                        </div>
                                        <p class="text-[11px] text-mv-muted">
                                            {{ $comment->created_at?->diffForHumans() ?? '' }}
                                        </p>
                                    </div>
                                </div>

                                @if($canDelete)
                                    <form method="POST" action="{{ route('comments.destroy', $comment) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-500/10 border border-rose-500/20 text-[11px] font-medium text-rose-400 hover:bg-rose-500/20">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>

                            @if($comment->is_spoiler)
                                <div class="space-y-2">
                                    <div class="flex items-center justify-between gap-2 rounded-xl bg-amber-500/10 border border-amber-500/30 px-3 py-2">
                                        <span class="text-[11px] font-semibold text-amber-300">Peringatan: Komentar ini mengandung spoiler</span>
                                        <button type="button"
                                                onclick="const box=this.closest('.space-y-2').querySelector('[data-spoiler-body]'); box.classList.toggle('blur-sm'); box.classList.toggle('select-none'); this.textContent = box.classList.contains('blur-sm') ? 'Tampilkan Spoiler' : 'Sembunyikan';"
                                                class="text-[11px] font-semibold text-white underline hover:text-amber-200">
                                            Tampilkan Spoiler
                                        </button>
                                    </div>
                                    <p data-spoiler-body class="text-sm text-mv-text/90 leading-relaxed whitespace-pre-line break-words blur-sm select-none transition-all">
                                        {{ $comment->body }}
                                    </p>
                                </div>
                            @else
                                <p class="text-sm text-mv-text/90 leading-relaxed whitespace-pre-line break-words">{{ $comment->body }}</p>
                            @endif
                        </article>
                    @endforeach
                </div>

                @if($comments->hasPages())
                    <div class="mt-6">
                        {{ $comments->fragment('comments-section')->links() }}
                    </div>
                @endif
            @else
                <div class="rounded-xl bg-mv-bg border border-mv-border p-8 text-center">
                    <p class="text-sm font-semibold text-white">Belum Ada Komentar</p>
                    <p class="text-xs text-mv-muted mt-1">Jadilah pembaca pertama yang menulis ulasan atau komentar untuk komik ini!</p>
                </div>
            @endif
        </section>
    @endif
@endsection
