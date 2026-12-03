@extends('layouts.app')

@section('title', 'Riwayat Baca')

@section('content')
    @include('member.partials.nav')

    <div class="flex items-center justify-between gap-4 mb-6">
        <p class="text-sm text-mv-muted">Daftar komik yang terakhir Anda baca.</p>
        @if($histories->isNotEmpty())
            <form method="POST" action="{{ route('member.history.clear') }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-3.5 py-2 rounded-xl bg-rose-500/10 border border-rose-500/30 text-xs font-semibold text-rose-300 hover:bg-rose-500/20">
                    Bersihkan Semua Riwayat
                </button>
            </form>
        @endif
    </div>

    @if($histories->isNotEmpty())
        <div class="space-y-3">
            @foreach($histories as $item)
                <div class="bg-mv-card border border-mv-border hover:border-mv-primary/50 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 transition-colors">
                    <div class="flex items-center gap-4 min-w-0">
                        <a href="{{ route('comics.show', ['provider' => $item->provider, 'externalId' => $item->external_id]) }}"
                           class="w-16 h-24 rounded-xl bg-mv-bg overflow-hidden shrink-0 border border-mv-border">
                            @if($item->cover_url)
                                <img src="{{ $item->cover_url }}" alt="{{ $item->comic_title }}" class="w-full h-full object-cover">
                            @endif
                        </a>
                        <div class="min-w-0 flex-1">
                            <a href="{{ route('comics.show', ['provider' => $item->provider, 'externalId' => $item->external_id]) }}"
                               class="text-base font-bold text-white hover:text-mv-primary truncate block transition-colors">
                                {{ $item->comic_title }}
                            </a>
                            <p class="text-xs text-mv-primary font-semibold mt-1">
                                Chapter {{ $item->chapter_number ?? '-' }}
                                @if($item->chapter_title)
                                    — {{ $item->chapter_title }}
                                @endif
                            </p>
                            <p class="text-xs text-mv-muted mt-1">
                                Halaman {{ $item->last_page }}{{ $item->total_pages ? ' dari ' . $item->total_pages : '' }}
                                • Terakhir dibaca {{ $item->last_read_at->diffForHumans() }}
                            </p>
                            @if($item->total_pages)
                                <div class="mt-2 h-1.5 max-w-xs rounded-full bg-mv-bg overflow-hidden">
                                    <div class="h-full bg-mv-primary" style="width: {{ $item->progress_percent }}%"></div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5 shrink-0">
                        <a href="{{ route('reader.show', ['provider' => $item->provider, 'externalId' => $item->external_id, 'chapterId' => $item->chapter_id]) }}"
                           class="px-4 py-2 rounded-xl bg-mv-primary hover:bg-mv-primary-hover text-xs font-extrabold text-[#0B0C0F] transition-colors">
                            Lanjutkan Baca →
                        </a>
                        <form method="POST" action="{{ route('member.history.destroy', $item) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-2 rounded-xl bg-mv-bg border border-mv-border text-xs font-medium text-rose-400 hover:border-rose-400/50">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">{{ $histories->links() }}</div>
    @else
        <x-empty-state
            title="Riwayat Baca Masih Kosong"
            message="Mulailah membaca chapter komik di Reader dan progres halaman terakhir Anda akan otomatis tercatat di sini."
            actionLabel="Cari Komik"
            :actionUrl="route('catalog')"
        />
    @endif
@endsection
