@extends('layouts.admin')

@section('title', 'Kelola ' . $comic->title)

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-4 min-w-0">
            @if($comic->cover_path)
                <div class="rounded-xl bg-mv-bg border border-mv-border overflow-hidden shrink-0"
                     style="width: 72px; height: 108px; min-width: 72px;">
                    <img src="{{ route('local.media', ['path' => $comic->cover_path]) }}"
                         alt="{{ $comic->title }}"
                         style="width: 100%; height: 100%; object-fit: cover; display: block;">
                </div>
            @endif
            <div class="min-w-0">
                <a href="{{ route('admin.local-comics.index') }}" class="text-xs text-mv-primary hover:underline">← Kembali ke Daftar Komik Lokal</a>
                <h1 class="text-2xl font-bold text-white mt-2 truncate">{{ $comic->title }}</h1>
                <p class="text-xs text-mv-muted mt-1">Slug: {{ $comic->slug }} • {{ $chapters->count() }} Chapter</p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            @if($comic->is_published)
                <a href="{{ route('comics.show', ['provider' => 'local', 'externalId' => $comic->slug]) }}"
                   target="_blank"
                   class="px-4 py-2 rounded-xl bg-mv-card border border-mv-border hover:border-mv-primary text-xs font-semibold text-white">
                    Lihat di Web ↗
                </a>
            @endif
            <form method="POST" action="{{ route('admin.local-comics.destroy', $comic) }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 rounded-xl bg-rose-500/10 border border-rose-500/30 text-xs font-semibold text-rose-300 hover:bg-rose-500/20">
                    Hapus Komik
                </button>
            </form>
        </div>
    </div>

    @if($errors->any())
        <div class="mb-6 rounded-xl border border-rose-500/30 bg-rose-500/10 p-4 text-xs text-rose-300 space-y-1">
            @foreach($errors->all() as $err)
                <p>• {{ $err }}</p>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8">
        <div class="lg:col-span-5 bg-mv-card border border-mv-border rounded-2xl p-6 h-fit">
            <h2 class="text-base font-bold text-white mb-4">Unggah Chapter Baru</h2>

            <form method="POST" action="{{ route('admin.local-comics.chapters.store', $comic) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs text-mv-muted mb-1">Nomor Chapter *</label>
                        <input type="text" name="chapter_number" value="{{ old('chapter_number', (string) ($chapters->count() + 1)) }}" required
                               placeholder="Contoh: 1 atau 1.5"
                               class="w-full h-10 px-3 rounded-xl bg-mv-bg border border-mv-border text-sm text-white">
                    </div>
                    <div>
                        <label class="block text-xs text-mv-muted mb-1">Volume (Opsional)</label>
                        <input type="text" name="volume" value="{{ old('volume') }}" placeholder="Contoh: 1"
                               class="w-full h-10 px-3 rounded-xl bg-mv-bg border border-mv-border text-sm text-white">
                    </div>
                </div>

                <div>
                    <label class="block text-xs text-mv-muted mb-1">Judul Chapter (Opsional)</label>
                    <input type="text" name="title" value="{{ old('title') }}" placeholder="Contoh: Awal Petualangan"
                           class="w-full h-10 px-3 rounded-xl bg-mv-bg border border-mv-border text-sm text-white">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs text-mv-muted mb-1">Bahasa *</label>
                        <select name="language" required class="w-full h-10 px-3 rounded-xl bg-mv-bg border border-mv-border text-sm text-white">
                            <option value="id" @selected(old('language', 'id') === 'id')>Indonesia (ID)</option>
                            <option value="en" @selected(old('language') === 'en')>English (EN)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-mv-muted mb-1">Studio / Kredit</label>
                        <input type="text" name="scanlation_group" value="{{ old('scanlation_group', 'MangaVerse Studio') }}"
                               class="w-full h-10 px-3 rounded-xl bg-mv-bg border border-mv-border text-sm text-white">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-mv-muted mb-1.5">Gambar Halaman Chapter * (Bisa pilih banyak file sekaligus)</label>
                    <div class="rounded-2xl border-2 border-dashed border-mv-primary/50 hover:border-mv-primary bg-mv-bg/80 p-4 transition-colors"
                         style="border: 2px dashed rgba(182, 255, 0, 0.55); border-radius: 16px; padding: 14px;">
                        <input type="file" name="pages[]" multiple required accept="image/jpeg,image/png,image/webp"
                               onchange="const files=Array.from(this.files||[]); const el=document.getElementById('chapter-pages-status'); if(files.length>0){el.textContent=files.length+' halaman dipilih ('+files.slice(0,3).map(f=>f.name).join(', ')+(files.length>3?', ...':'')+')'; el.classList.remove('text-mv-muted'); el.classList.add('text-emerald-400','font-semibold');}else{el.textContent='Belum ada file halaman dipilih.'; el.classList.add('text-mv-muted'); el.classList.remove('text-emerald-400','font-semibold');}"
                               class="w-full text-xs text-white file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border file:border-mv-primary file:text-xs file:font-bold file:bg-mv-primary file:text-[#0B0C0F] hover:file:bg-mv-primary-hover file:shadow-md file:cursor-pointer cursor-pointer">
                        <p id="chapter-pages-status" class="text-[11px] text-mv-muted mt-2">
                            Urutan halaman otomatis mengikuti nama file (misal: <code>01.jpg, 02.jpg, 03.jpg</code>). Maks. 5 MB per gambar.
                        </p>
                    </div>
                </div>

                <label class="inline-flex items-center gap-2 text-xs text-white cursor-pointer">
                    <input type="checkbox" name="is_published" value="1" checked class="rounded bg-mv-bg border-mv-border text-mv-primary">
                    <span>Langsung publikasikan chapter ini</span>
                </label>

                <button type="submit" class="w-full h-10 rounded-xl bg-mv-primary hover:bg-mv-primary-hover text-sm font-extrabold text-[#0B0C0F] transition-colors">
                    Upload Chapter Sekarang
                </button>
            </form>
        </div>

        <div class="lg:col-span-7 bg-mv-card border border-mv-border rounded-2xl p-6">
            <h2 class="text-base font-bold text-white mb-4">Daftar Chapter Terunggah</h2>

            @if($chapters->isNotEmpty())
                <div class="divide-y divide-mv-border/60">
                    @foreach($chapters as $chapter)
                        <div class="py-3.5 flex flex-wrap items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-white">
                                    Chapter {{ $chapter->chapter_number }}
                                    @if($chapter->title)
                                        — {{ $chapter->title }}
                                    @endif
                                </p>
                                <p class="text-xs text-mv-muted mt-0.5">
                                    {{ $chapter->pages_count }} Halaman • Bahasa: {{ strtoupper($chapter->language) }} • {{ $chapter->scanlation_group }}
                                </p>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <a href="{{ route('reader.show', ['provider' => 'local', 'externalId' => $comic->slug, 'chapterId' => $chapter->id]) }}"
                                   target="_blank"
                                   class="px-3.5 py-1.5 rounded-lg bg-mv-primary/15 border border-mv-primary/30 text-mv-primary hover:bg-mv-primary hover:text-[#0B0C0F] text-xs font-bold transition-colors">
                                    Baca di Reader ↗
                                </a>
                                <form method="POST" action="{{ route('admin.local-comics.chapters.destroy', [$comic, $chapter]) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-500/10 text-xs text-rose-400 hover:bg-rose-500/20">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="rounded-xl bg-mv-bg border border-mv-border p-8 text-center">
                    <p class="text-sm font-semibold text-white">Belum Ada Chapter</p>
                    <p class="text-xs text-mv-muted mt-1">Gunakan formulir di sebelah kiri untuk mengunggah gambar halaman chapter pertama.</p>
                </div>
            @endif
        </div>
    </div>

    <div class="bg-mv-card border border-mv-border rounded-2xl p-6">
        <h2 class="text-base font-bold text-white mb-4">Edit Informasi Komik</h2>

        <form method="POST" action="{{ route('admin.local-comics.update', $comic) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs text-mv-muted mb-1">Judul Komik</label>
                    <input type="text" name="title" value="{{ old('title', $comic->title) }}" required
                           class="w-full h-10 px-3 rounded-xl bg-mv-bg border border-mv-border text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs text-mv-muted mb-1">Tipe</label>
                    <select name="comic_type" required class="w-full h-10 px-3 rounded-xl bg-mv-bg border border-mv-border text-sm text-white">
                        <option value="manga" @selected($comic->comic_type === 'manga')>Manga</option>
                        <option value="manhwa" @selected($comic->comic_type === 'manhwa')>Manhwa</option>
                        <option value="manhua" @selected($comic->comic_type === 'manhua')>Manhua</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-mv-muted mb-1">Status</label>
                    <select name="status" required class="w-full h-10 px-3 rounded-xl bg-mv-bg border border-mv-border text-sm text-white">
                        <option value="ongoing" @selected($comic->status === 'ongoing')>Ongoing</option>
                        <option value="completed" @selected($comic->status === 'completed')>Completed</option>
                        <option value="hiatus" @selected($comic->status === 'hiatus')>Hiatus</option>
                        <option value="cancelled" @selected($comic->status === 'cancelled')>Cancelled</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-mv-muted mb-1">Tahun Rilis</label>
                    <input type="number" name="release_year" value="{{ old('release_year', $comic->release_year) }}"
                           class="w-full h-10 px-3 rounded-xl bg-mv-bg border border-mv-border text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs text-mv-muted mb-1">Rating</label>
                    <input type="number" step="0.1" name="rating" value="{{ old('rating', $comic->rating) }}"
                           class="w-full h-10 px-3 rounded-xl bg-mv-bg border border-mv-border text-sm text-white">
                </div>
                <div class="sm:col-span-3">
                    <label class="block text-xs text-mv-muted mb-1">Genre (pisahkan koma)</label>
                    <input type="text" name="genres" value="{{ old('genres', implode(', ', $comic->genres_json ?? [])) }}"
                           class="w-full h-10 px-3 rounded-xl bg-mv-bg border border-mv-border text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs text-mv-muted mb-1">Author</label>
                    <input type="text" name="authors" value="{{ old('authors', implode(', ', $comic->authors_json ?? [])) }}"
                           class="w-full h-10 px-3 rounded-xl bg-mv-bg border border-mv-border text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs text-mv-muted mb-1">Artist</label>
                    <input type="text" name="artists" value="{{ old('artists', implode(', ', $comic->artists_json ?? [])) }}"
                           class="w-full h-10 px-3 rounded-xl bg-mv-bg border border-mv-border text-sm text-white">
                </div>
                <div class="sm:col-span-3">
                    <label class="block text-xs text-mv-muted mb-1.5">Ganti Cover (Opsional)</label>
                    <div class="rounded-2xl border-2 border-dashed border-mv-border hover:border-mv-primary bg-mv-bg/80 p-3.5 transition-colors"
                         style="border: 2px dashed rgba(182, 255, 0, 0.45); border-radius: 14px; padding: 14px;">
                        <input type="file" name="cover" accept="image/jpeg,image/png,image/webp"
                               class="w-full text-xs text-white file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border file:border-mv-primary/60 file:bg-mv-primary/15 file:text-mv-primary hover:file:bg-mv-primary hover:file:text-[#0B0C0F] file:text-xs file:font-bold file:cursor-pointer cursor-pointer">
                    </div>
                </div>
                <div class="sm:col-span-3">
                    <label class="block text-xs text-mv-muted mb-1">Sinopsis</label>
                    <textarea name="synopsis" rows="3" class="w-full p-3 rounded-xl bg-mv-bg border border-mv-border text-sm text-white">{{ old('synopsis', $comic->synopsis) }}</textarea>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-4 pt-2">
                <label class="inline-flex items-center gap-2 text-xs text-white cursor-pointer">
                    <input type="checkbox" name="is_published" value="1" @checked($comic->is_published) class="rounded bg-mv-bg border-mv-border text-mv-primary">
                    <span>Publikasikan di Website</span>
                </label>

                <button type="submit" class="px-5 py-2 rounded-xl bg-mv-primary hover:bg-mv-primary-hover text-xs font-extrabold text-[#0B0C0F] transition-colors">
                    Perbarui Komik
                </button>
            </div>
        </form>
    </div>
@endsection
