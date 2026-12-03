@props(['comic'])

@php
    $provider = $comic['provider'] ?? 'mangadex';
    $externalId = $comic['external_id'] ?? '';
    $title = $comic['title'] ?? 'Tanpa Judul';
    $coverUrl = $comic['cover_url'] ?? null;
    $type = strtoupper($comic['comic_type'] ?? 'MANGA');
    $status = strtoupper($comic['status'] ?? 'ONGOING');
    $year = $comic['release_year'] ?? null;
    $rating = $comic['rating'] ?? null;
    $detailUrl = $externalId !== '' ? route('comics.show', ['provider' => $provider, 'externalId' => $externalId]) : '#';
@endphp

<a href="{{ $detailUrl }}"
   class="group flex flex-col bg-mv-card border border-mv-border rounded-2xl overflow-hidden hover:border-mv-primary/70 hover:-translate-y-1 transition-all duration-200 shadow-lg shadow-black/30">
    <div class="relative aspect-[2/3] w-full bg-mv-bg overflow-hidden">
        @if($coverUrl)
            <img
                src="{{ $coverUrl }}"
                alt="Cover {{ $title }}"
                loading="lazy"
                class="w-full h-full object-cover group-hover:scale-[1.04] transition-transform duration-300"
            >
        @else
            <div class="w-full h-full flex flex-col items-center justify-center text-mv-muted p-4 text-center">
                <svg class="w-8 h-8 mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span class="text-xs">Cover Tidak Tersedia</span>
            </div>
        @endif

        <div class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-[#0B0C0F]/95 via-[#0B0C0F]/40 to-transparent pointer-events-none"></div>

        <span class="absolute top-2.5 left-2.5 px-2 py-0.5 rounded-md text-[10px] font-extrabold tracking-wide uppercase bg-mv-primary text-[#0B0C0F] shadow-sm">
            {{ $type }}
        </span>

        @if($rating)
            <span class="absolute top-2.5 right-2.5 px-2 py-0.5 rounded-md text-[11px] font-bold bg-[#0B0C0F]/85 backdrop-blur-sm text-mv-primary border border-mv-border">
                ★ {{ number_format((float) $rating, 1) }}
            </span>
        @endif

        <span class="absolute bottom-2.5 left-2.5 px-2 py-0.5 rounded-md text-[10px] font-bold uppercase bg-mv-bg/90 text-white border border-mv-border">
            {{ $provider === 'local' ? 'LOKAL' : strtoupper($provider) }}
        </span>
    </div>

    <div class="p-3.5 flex-1 flex flex-col justify-between gap-2.5">
        <h3 class="text-sm font-bold text-white line-clamp-2 group-hover:text-mv-primary transition-colors leading-snug">
            {{ $title }}
        </h3>
        <div class="flex items-center justify-between pt-2 border-t border-mv-border/70 text-[11px] text-mv-muted">
            <span class="font-medium">{{ ucfirst(strtolower($status)) }}{{ $year ? ' • ' . $year : '' }}</span>
            <span class="text-mv-primary font-bold group-hover:translate-x-0.5 transition-transform">→</span>
        </div>
    </div>
</a>
