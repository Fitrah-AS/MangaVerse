<header class="sticky top-0 z-40 w-full bg-mv-bg/95 backdrop-blur-md border-b border-mv-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
        <div class="flex items-center gap-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 group shrink-0">
                <div class="w-8 h-8 rounded-lg bg-mv-primary flex items-center justify-center font-black text-sm text-[#0B0C0F] shadow-sm shadow-mv-primary/30">
                    M
                </div>
                <span class="text-base sm:text-lg font-extrabold tracking-tight text-white uppercase">
                    {{ $siteName ?? 'MangaVerse' }}<span class="text-mv-primary">.</span>
                </span>
            </a>

            <nav class="hidden md:flex items-center gap-1" aria-label="Navigasi Utama">
                <a href="{{ route('home') }}"
                   class="px-3 py-1.5 rounded-lg text-xs sm:text-sm font-semibold transition-colors {{ request()->routeIs('home') ? 'text-mv-primary bg-mv-card border border-mv-border' : 'text-mv-muted hover:text-white hover:bg-mv-card/60' }}">
                    Beranda
                </a>
                <a href="{{ route('catalog') }}"
                   class="px-3 py-1.5 rounded-lg text-xs sm:text-sm font-semibold transition-colors {{ request()->routeIs('catalog') && ! request('type') ? 'text-mv-primary bg-mv-card border border-mv-border' : 'text-mv-muted hover:text-white hover:bg-mv-card/60' }}">
                    Katalog
                </a>
                <a href="{{ route('catalog', ['type' => 'manga']) }}"
                   class="px-3 py-1.5 rounded-lg text-xs sm:text-sm font-semibold transition-colors {{ request('type') === 'manga' ? 'text-mv-primary bg-mv-card border border-mv-border' : 'text-mv-muted hover:text-white hover:bg-mv-card/60' }}">
                    Manga
                </a>
                <a href="{{ route('catalog', ['type' => 'manhwa']) }}"
                   class="px-3 py-1.5 rounded-lg text-xs sm:text-sm font-semibold transition-colors {{ request('type') === 'manhwa' ? 'text-mv-primary bg-mv-card border border-mv-border' : 'text-mv-muted hover:text-white hover:bg-mv-card/60' }}">
                    Manhwa
                </a>
                <a href="{{ route('catalog', ['type' => 'manhua']) }}"
                   class="px-3 py-1.5 rounded-lg text-xs sm:text-sm font-semibold transition-colors {{ request('type') === 'manhua' ? 'text-mv-primary bg-mv-card border border-mv-border' : 'text-mv-muted hover:text-white hover:bg-mv-card/60' }}">
                    Manhua
                </a>
                @auth
                    @if(\Illuminate\Support\Facades\Route::has('member.bookmarks.index'))
                        <a href="{{ route('member.bookmarks.index') }}"
                           class="px-3 py-1.5 rounded-lg text-xs sm:text-sm font-semibold transition-colors {{ request()->routeIs('member.*') ? 'text-mv-primary border-b-2 border-mv-primary rounded-b-none' : 'text-mv-muted hover:text-white hover:bg-mv-card/60' }}">
                            Library
                        </a>
                    @endif
                @endauth
            </nav>
        </div>

        <form action="{{ route('catalog') }}" method="GET" class="hidden lg:flex flex-1 max-w-sm relative">
            <input
                id="navbar-search-input"
                type="search"
                name="q"
                value="{{ request('q') }}"
                placeholder="Cari manga, manhwa, atau manhua..."
                aria-label="Cari komik"
                class="w-full h-9 pl-9 pr-12 rounded-xl bg-mv-card border border-mv-border text-xs sm:text-sm text-white placeholder:text-mv-muted focus:outline-none focus:border-mv-primary transition-colors"
            >
            <svg class="w-4 h-4 text-mv-muted absolute left-3 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
            </svg>
            <span class="absolute right-2.5 top-1.5 px-1.5 py-0.5 rounded bg-mv-bg border border-mv-border text-[10px] font-semibold text-mv-muted pointer-events-none">
                ⌘K
            </span>
        </form>

        <div class="flex items-center gap-2">
            <button type="button"
                    data-toggle-mobile-search
                    aria-label="Buka pencarian"
                    class="lg:hidden p-2 rounded-xl bg-mv-card border border-mv-border text-mv-muted hover:text-white transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                </svg>
            </button>

            @auth
                @if(auth()->user()->isAdmin() && \Illuminate\Support\Facades\Route::has('admin.dashboard'))
                    <a href="{{ route('admin.dashboard') }}"
                       class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-mv-secondary/15 border border-mv-secondary/40 text-xs font-bold text-purple-300 hover:bg-mv-secondary/25 transition-colors">
                        Admin Panel
                    </a>
                @endif

                @if(\Illuminate\Support\Facades\Route::has('member.bookmarks.index'))
                    <a href="{{ route('member.bookmarks.index') }}"
                       title="Bookmark Saya"
                       class="hidden sm:inline-flex items-center justify-center w-9 h-9 rounded-xl bg-mv-card border border-mv-border text-mv-muted hover:text-mv-primary hover:border-mv-primary/50 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                        </svg>
                    </a>
                @endif

                <div class="relative" data-dropdown>
                    <button type="button"
                            data-dropdown-trigger
                            class="flex items-center gap-2 pl-1.5 pr-2.5 py-1 rounded-xl bg-mv-card border border-mv-border hover:border-mv-primary/60 transition-colors">
                        <span class="relative w-7 h-7 rounded-lg bg-mv-primary text-[#0B0C0F] font-extrabold text-xs flex items-center justify-center uppercase">
                            {{ mb_substr(auth()->user()->name, 0, 1) }}
                        </span>
                        <span class="hidden sm:inline text-xs font-semibold text-white max-w-[110px] truncate">
                            {{ auth()->user()->name }}
                        </span>
                        <svg class="w-3.5 h-3.5 text-mv-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div data-dropdown-menu class="hidden absolute right-0 mt-2 w-52 rounded-xl bg-mv-card border border-mv-border shadow-2xl py-1.5 z-50">
                        @if(\Illuminate\Support\Facades\Route::has('member.bookmarks.index'))
                            <a href="{{ route('member.bookmarks.index') }}" class="block px-4 py-2 text-xs font-medium text-mv-muted hover:text-white hover:bg-mv-bg/80">Bookmark Saya</a>
                        @endif
                        @if(\Illuminate\Support\Facades\Route::has('member.history.index'))
                            <a href="{{ route('member.history.index') }}" class="block px-4 py-2 text-xs font-medium text-mv-muted hover:text-white hover:bg-mv-bg/80">Riwayat Baca</a>
                        @endif
                        @if(\Illuminate\Support\Facades\Route::has('member.lists.index'))
                            <a href="{{ route('member.lists.index') }}" class="block px-4 py-2 text-xs font-medium text-mv-muted hover:text-white hover:bg-mv-bg/80">Reading List</a>
                        @endif
                        @if(\Illuminate\Support\Facades\Route::has('member.preferences.edit'))
                            <a href="{{ route('member.preferences.edit') }}" class="block px-4 py-2 text-xs font-medium text-mv-muted hover:text-white hover:bg-mv-bg/80">Preferensi Baca</a>
                        @endif

                        @if(\Illuminate\Support\Facades\Route::has('logout'))
                            <div class="my-1 border-t border-mv-border"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-xs font-semibold text-rose-400 hover:bg-rose-500/10">
                                    Keluar
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @else
                @if(\Illuminate\Support\Facades\Route::has('login'))
                    <a href="{{ route('login') }}" class="px-3.5 py-2 rounded-xl text-xs sm:text-sm font-semibold text-mv-muted hover:text-white transition-colors">
                        Masuk
                    </a>
                @endif
                @if(\Illuminate\Support\Facades\Route::has('register'))
                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold bg-mv-primary hover:bg-mv-primary-hover text-[#0B0C0F] transition-colors shadow-md shadow-mv-primary/15">
                        Daftar
                    </a>
                @endif
            @endauth
        </div>
    </div>

    <div id="mobile-search-panel" class="hidden lg:hidden border-t border-mv-border bg-mv-bg px-4 py-3">
        <form action="{{ route('catalog') }}" method="GET" class="relative">
            <input
                type="search"
                name="q"
                value="{{ request('q') }}"
                placeholder="Cari judul komik..."
                class="w-full h-10 pl-10 pr-4 rounded-xl bg-mv-card border border-mv-border text-sm text-white placeholder:text-mv-muted focus:outline-none focus:border-mv-primary"
            >
            <svg class="w-4 h-4 text-mv-muted absolute left-3.5 top-3 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
            </svg>
        </form>
    </div>
</header>
