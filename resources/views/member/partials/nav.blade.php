@php
    $memberUser = auth()->user();
    $bookmarkTotal = $memberUser ? $memberUser->bookmarks()->count() : 0;
    $historyTotal = $memberUser ? $memberUser->readingHistories()->count() : 0;
    $listsTotal = $memberUser ? $memberUser->readingLists()->count() : 0;
    $activeModeLabel = ($memberUser?->preference?->reading_mode ?? 'vertical') === 'paged' ? 'Single Page' : 'Vertical';
@endphp

<section class="relative overflow-hidden rounded-2xl bg-mv-card border border-mv-border p-5 sm:p-6 mb-6">
    <div class="absolute -top-20 -right-20 w-56 h-56 rounded-full bg-mv-primary/10 blur-3xl pointer-events-none"></div>

    <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4 pb-5 mb-5 border-b border-mv-border">
        <div class="flex items-center gap-4 min-w-0">
            <div class="w-14 h-14 rounded-2xl bg-mv-primary text-[#0B0C0F] font-black text-xl flex items-center justify-center uppercase shrink-0 shadow-lg shadow-mv-primary/20">
                {{ mb_substr($memberUser?->name ?? 'M', 0, 1) }}
            </div>
            <div class="min-w-0">
                <span class="inline-block px-2 py-0.5 rounded bg-mv-primary/15 border border-mv-primary/30 text-mv-primary text-[10px] font-extrabold uppercase tracking-wider mb-1">
                    Koleksi &amp; Perpustakaan Saya
                </span>
                <h1 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight truncate">
                    {{ $memberUser?->name ?? 'Member MangaVerse' }}
                </h1>
                <p class="text-xs text-mv-muted mt-0.5">
                    Bergabung {{ $memberUser?->created_at?->format('M Y') ?? '-' }} • Peran: {{ ucfirst($memberUser?->role ?? 'member') }}
                </p>
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 shrink-0">
            <div class="px-3.5 py-2.5 rounded-xl bg-mv-bg border border-mv-border">
                <span class="block text-[10px] uppercase tracking-wider text-mv-muted">Bookmark</span>
                <span class="text-base font-extrabold text-white">{{ $bookmarkTotal }}</span>
            </div>
            <div class="px-3.5 py-2.5 rounded-xl bg-mv-bg border border-mv-border">
                <span class="block text-[10px] uppercase tracking-wider text-mv-muted">Riwayat</span>
                <span class="text-base font-extrabold text-white">{{ $historyTotal }}</span>
            </div>
            <div class="px-3.5 py-2.5 rounded-xl bg-mv-bg border border-mv-border">
                <span class="block text-[10px] uppercase tracking-wider text-mv-muted">Reading List</span>
                <span class="text-base font-extrabold text-white">{{ $listsTotal }}</span>
            </div>
            <div class="px-3.5 py-2.5 rounded-xl bg-mv-bg border border-mv-border">
                <span class="block text-[10px] uppercase tracking-wider text-mv-muted">Mode Reader</span>
                <span class="text-sm font-bold text-mv-primary">{{ $activeModeLabel }}</span>
            </div>
        </div>
    </div>

    <nav class="relative z-10 flex flex-wrap gap-2">
        <a href="{{ route('member.bookmarks.index') }}"
           class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition-colors {{ request()->routeIs('member.bookmarks.*') ? 'bg-mv-primary text-[#0B0C0F]' : 'bg-mv-bg border border-mv-border text-mv-muted hover:text-white hover:border-mv-primary/50' }}">
            Bookmark
        </a>
        <a href="{{ route('member.history.index') }}"
           class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition-colors {{ request()->routeIs('member.history.*') ? 'bg-mv-primary text-[#0B0C0F]' : 'bg-mv-bg border border-mv-border text-mv-muted hover:text-white hover:border-mv-primary/50' }}">
            Riwayat Baca
        </a>
        <a href="{{ route('member.lists.index') }}"
           class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition-colors {{ request()->routeIs('member.lists.*') ? 'bg-mv-primary text-[#0B0C0F]' : 'bg-mv-bg border border-mv-border text-mv-muted hover:text-white hover:border-mv-primary/50' }}">
            Reading List
        </a>
        <a href="{{ route('member.preferences.edit') }}"
           class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition-colors {{ request()->routeIs('member.preferences.*') ? 'bg-mv-primary text-[#0B0C0F]' : 'bg-mv-bg border border-mv-border text-mv-muted hover:text-white hover:border-mv-primary/50' }}">
            Preferensi
        </a>
    </nav>
</section>
