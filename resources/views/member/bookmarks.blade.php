@extends('layouts.app')

@section('title', 'Bookmark Saya')

@section('content')
    @include('member.partials.nav')

    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <p class="text-sm text-mv-muted">Total <strong class="text-white">{{ $bookmarks->total() }}</strong> komik tersimpan di bookmark Anda.</p>
        <div class="flex flex-wrap items-center gap-2">
            @foreach(['' => 'Semua', 'manga' => 'Manga', 'manhwa' => 'Manhwa', 'manhua' => 'Manhua'] as $key => $label)
                <a href="{{ route('member.bookmarks.index', $key ? ['type' => $key] : []) }}"
                   class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-colors {{ ($activeType ?? '') === $key ? 'bg-mv-primary text-[#0B0C0F]' : 'bg-mv-card border border-mv-border text-mv-muted hover:text-white hover:border-mv-primary/50' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    @if($bookmarks->isNotEmpty())
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
            @foreach($bookmarks as $bm)
                <div class="flex flex-col bg-mv-card border border-mv-border hover:border-mv-primary/60 rounded-2xl overflow-hidden group transition-colors">
                    <a href="{{ route('comics.show', ['provider' => $bm->provider, 'externalId' => $bm->external_id]) }}"
                       class="relative aspect-[2/3] bg-mv-bg overflow-hidden block">
                        @if($bm->cover_url)
                            <img src="{{ $bm->cover_url }}" alt="{{ $bm->comic_title }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-[1.04] transition-transform duration-300">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-xs text-mv-muted">Tanpa Cover</div>
                        @endif
                        <div class="absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-black/80 to-transparent pointer-events-none"></div>
                        <span class="absolute top-2.5 left-2.5 px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase bg-mv-primary text-[#0B0C0F] shadow-sm">
                            {{ $bm->comic_type }}
                        </span>
                    </a>
                    <div class="p-3.5 flex-1 flex flex-col justify-between gap-2">
                        <a href="{{ route('comics.show', ['provider' => $bm->provider, 'externalId' => $bm->external_id]) }}"
                           class="text-sm font-bold text-white line-clamp-2 group-hover:text-mv-primary transition-colors">
                            {{ $bm->comic_title }}
                        </a>
                        <div class="flex items-center justify-between pt-2 border-t border-mv-border/70">
                            <span class="text-[11px] text-mv-muted uppercase font-medium">{{ $bm->provider }}</span>
                            <form method="POST" action="{{ route('member.bookmarks.destroy', $bm) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[11px] font-semibold text-rose-400 hover:text-rose-300">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">{{ $bookmarks->links() }}</div>
    @else
        <x-empty-state
            title="Belum Ada Bookmark"
            message="Simpan komik favorit Anda dari halaman detail agar mudah ditemukan kembali."
            actionLabel="Jelajahi Katalog"
            :actionUrl="route('catalog')"
        />
    @endif
@endsection
