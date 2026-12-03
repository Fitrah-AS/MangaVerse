@extends('layouts.admin')

@section('title', 'Komik Lokal')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-white">Komik Lokal (Self-Hosted)</h1>
            <p class="text-sm text-mv-muted mt-1">Unggah komik, cover, dan halaman chapter langsung ke server lokal agar bisa dibaca tanpa API eksternal.</p>
        </div>

        <a href="{{ route('admin.local-comics.create') }}"
           class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-mv-primary hover:bg-mv-primary-hover text-xs sm:text-sm font-extrabold text-[#0B0C0F] transition-colors shrink-0">
            + Tambah Komik Lokal
        </a>
    </div>

    @if($comics->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($comics as $comic)
                <div class="bg-mv-card border border-mv-border rounded-2xl p-4 flex gap-4">
                    <div class="w-24 h-36 rounded-xl bg-mv-bg border border-mv-border overflow-hidden shrink-0"
                         style="width: 96px; height: 144px; min-width: 96px;">
                        @if($comic->cover_path)
                            <img src="{{ route('local.media', ['path' => $comic->cover_path]) }}"
                                 alt="{{ $comic->title }}"
                                 class="w-full h-full object-cover"
                                 style="width: 100%; height: 100%; object-fit: cover; display: block;">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-[11px] text-mv-muted text-center p-2">
                                Tanpa Cover
                            </div>
                        @endif
                    </div>

                    <div class="flex-1 min-w-0 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-mv-secondary/15 text-mv-secondary">
                                    {{ $comic->comic_type }}
                                </span>
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold uppercase {{ $comic->is_published ? 'bg-emerald-500/15 text-emerald-400' : 'bg-amber-500/15 text-amber-400' }}">
                                    {{ $comic->is_published ? 'Terbit' : 'Draft' }}
                                </span>
                            </div>
                            <h2 class="text-base font-bold text-white truncate">{{ $comic->title }}</h2>
                            <p class="text-xs text-mv-muted mt-0.5">
                                {{ $comic->chapters_count }} Chapter • {{ ucfirst($comic->status) }}
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 mt-3">
                            <a href="{{ route('admin.local-comics.show', $comic) }}"
                               class="px-3.5 py-1.5 rounded-lg bg-mv-primary hover:bg-mv-primary-hover text-xs font-bold text-[#0B0C0F] transition-colors">
                                Kelola &amp; Upload Chapter
                            </a>
                            @if($comic->is_published)
                                <a href="{{ route('comics.show', ['provider' => 'local', 'externalId' => $comic->slug]) }}"
                                   target="_blank"
                                   class="px-3 py-1.5 rounded-lg bg-mv-bg border border-mv-border hover:border-mv-primary text-xs text-white transition-colors">
                                    Lihat di Web ↗
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">{{ $comics->links() }}</div>
    @else
        <div class="bg-mv-card border border-mv-border rounded-2xl p-10 text-center">
            <h2 class="text-base font-bold text-white">Belum Ada Komik Lokal</h2>
            <p class="text-sm text-mv-muted mt-1 max-w-md mx-auto">
                Tambahkan komik pertama Anda, unggah gambar cover dan halaman chapternya, lalu komik otomatis tampil di Beranda, Katalog, dan Reader.
            </p>
            <a href="{{ route('admin.local-comics.create') }}"
               class="inline-flex mt-5 px-5 py-2.5 rounded-xl bg-mv-primary hover:bg-mv-primary-hover text-sm font-extrabold text-[#0B0C0F] transition-colors">
                + Tambah Komik Pertama
            </a>
        </div>
    @endif
@endsection
