@extends('layouts.app')

@section('title', $list->name)

@section('content')
    @include('member.partials.nav')

    <div class="relative overflow-hidden bg-mv-card border border-mv-border rounded-2xl p-6 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="absolute -top-20 -right-20 w-48 h-48 rounded-full bg-mv-primary/10 blur-3xl pointer-events-none"></div>

        <div class="relative z-10">
            <a href="{{ route('member.lists.index') }}" class="text-xs font-semibold text-mv-primary hover:underline">← Kembali ke Semua Reading List</a>
            <div class="flex flex-wrap items-center gap-2 mt-2">
                <span class="px-2 py-0.5 rounded bg-mv-primary text-[#0B0C0F] text-[10px] font-extrabold uppercase tracking-wider">
                    {{ $list->items->count() }} Judul
                </span>
                <span class="px-2 py-0.5 rounded bg-mv-bg border border-mv-border text-[10px] font-bold uppercase text-mv-muted">
                    {{ $list->is_public ? 'Rak Publik' : 'Rak Pribadi' }}
                </span>
            </div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-white mt-2 tracking-tight">{{ $list->name }}</h2>
            @if($list->description)
                <p class="text-sm text-mv-muted mt-1 max-w-2xl">{{ $list->description }}</p>
            @endif
        </div>

        <form method="POST" action="{{ route('member.lists.destroy', $list) }}" class="relative z-10 shrink-0">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-4 py-2 rounded-xl bg-rose-500/10 border border-rose-500/30 text-xs font-semibold text-rose-300 hover:bg-rose-500/20">
                Hapus Daftar Ini
            </button>
        </form>
    </div>

    @if($list->items->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($list->items as $idx => $item)
                <div class="bg-mv-card border border-mv-border hover:border-mv-primary/60 rounded-2xl p-4 flex gap-4 group transition-colors">
                    <a href="{{ route('comics.show', ['provider' => $item->provider, 'externalId' => $item->external_id]) }}"
                       class="relative w-20 h-28 rounded-xl bg-mv-bg overflow-hidden shrink-0 border border-mv-border block">
                        @if($item->cover_url)
                            <img src="{{ $item->cover_url }}" alt="{{ $item->comic_title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @endif
                        <span class="absolute top-1.5 left-1.5 px-1.5 py-0.5 rounded bg-mv-primary text-[#0B0C0F] text-[10px] font-black">
                            #{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                        </span>
                    </a>

                    <div class="flex-1 min-w-0 flex flex-col justify-between gap-2">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-[10px] font-bold uppercase text-mv-primary">{{ $item->comic_type ?? 'manga' }}</span>
                                <span class="text-[10px] text-mv-muted uppercase">• {{ $item->provider }}</span>
                            </div>
                            <a href="{{ route('comics.show', ['provider' => $item->provider, 'externalId' => $item->external_id]) }}"
                               class="text-sm font-bold text-white line-clamp-2 group-hover:text-mv-primary transition-colors">
                                {{ $item->comic_title }}
                            </a>
                            @if($item->notes)
                                <p class="text-[11px] text-mv-muted mt-1.5 line-clamp-2 bg-mv-bg border border-mv-border rounded-lg px-2.5 py-1.5">
                                    {{ $item->notes }}
                                </p>
                            @endif
                        </div>

                        <div class="flex items-center justify-between gap-2 pt-1">
                            <a href="{{ route('comics.show', ['provider' => $item->provider, 'externalId' => $item->external_id]) }}"
                               class="text-xs font-bold text-mv-primary hover:underline">
                                Buka Komik →
                            </a>
                            <form method="POST" action="{{ route('member.lists.items.destroy', ['readingList' => $list, 'item' => $item]) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[11px] font-medium text-rose-400 hover:underline">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <x-empty-state
            title="Daftar Ini Masih Kosong"
            message="Buka halaman detail komik lalu pilih tambahkan ke Reading List '{{ $list->name }}'."
            actionLabel="Cari Komik"
            :actionUrl="route('catalog')"
        />
    @endif
@endsection
