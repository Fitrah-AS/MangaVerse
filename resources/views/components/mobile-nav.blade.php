<nav class="md:hidden fixed bottom-0 inset-x-0 z-40 bg-mv-card/95 backdrop-blur-md border-t border-mv-border" aria-label="Navigasi Mobile">
    <div class="grid grid-cols-4 h-16">
        <a href="{{ route('home') }}"
           class="flex flex-col items-center justify-center gap-1 text-[11px] font-medium {{ request()->routeIs('home') ? 'text-mv-primary' : 'text-mv-muted' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3m10-11v10a1 1 0 01-1 1h-3m-6 0v-6h6v6"/>
            </svg>
            <span>Beranda</span>
        </a>

        <a href="{{ route('catalog') }}"
           class="flex flex-col items-center justify-center gap-1 text-[11px] font-medium {{ request()->routeIs('catalog') ? 'text-mv-primary' : 'text-mv-muted' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h7v7H4V6zm9 0h7v7h-7V6zM4 15h7v5H4v-5zm9 0h7v5h-7v-5z"/>
            </svg>
            <span>Katalog</span>
        </a>

        @php
            $libraryUrl = \Illuminate\Support\Facades\Route::has('member.bookmarks.index')
                ? route('member.bookmarks.index')
                : (\Illuminate\Support\Facades\Route::has('login') ? route('login') : route('catalog'));
        @endphp
        <a href="{{ $libraryUrl }}"
           class="flex flex-col items-center justify-center gap-1 text-[11px] font-medium {{ request()->routeIs('member.*') ? 'text-mv-primary' : 'text-mv-muted' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
            </svg>
            <span>Koleksi</span>
        </a>

        @php
            $accountUrl = auth()->check()
                ? (\Illuminate\Support\Facades\Route::has('member.preferences.edit') ? route('member.preferences.edit') : route('home'))
                : (\Illuminate\Support\Facades\Route::has('login') ? route('login') : route('home'));
        @endphp
        <a href="{{ $accountUrl }}"
           class="flex flex-col items-center justify-center gap-1 text-[11px] font-medium text-mv-muted">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            <span>{{ auth()->check() ? 'Akun' : 'Masuk' }}</span>
        </a>
    </div>
</nav>
