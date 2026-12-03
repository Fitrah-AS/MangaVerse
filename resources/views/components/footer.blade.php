<footer class="border-t border-mv-border bg-mv-card/40 mt-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-9">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 pb-7 border-b border-mv-border/70">
            <div>
                <div class="flex items-center gap-2 mb-2.5">
                    <span class="w-6 h-6 rounded-md bg-mv-primary text-[#0B0C0F] font-black text-xs flex items-center justify-center">M</span>
                    <span class="text-sm font-extrabold uppercase tracking-tight text-white">{{ $siteName ?? 'MangaVerse' }}<span class="text-mv-primary">.</span></span>
                </div>
                <p class="text-xs text-mv-muted leading-relaxed max-w-sm">
                    Platform katalog &amp; reader manga, manhwa, dan manhua dengan mode baca cepat, koleksi pribadi, dan dukungan komik lokal.
                </p>
            </div>

            <div class="grid grid-cols-2 gap-4 text-xs">
                <div>
                    <p class="font-bold text-white uppercase tracking-wider mb-2.5">Eksplorasi</p>
                    <ul class="space-y-1.5 text-mv-muted">
                        <li><a href="{{ route('home') }}" class="hover:text-mv-primary transition-colors">Beranda</a></li>
                        <li><a href="{{ route('catalog') }}" class="hover:text-mv-primary transition-colors">Katalog Utama</a></li>
                        <li><a href="{{ route('catalog', ['type' => 'manhwa']) }}" class="hover:text-mv-primary transition-colors">Manhwa</a></li>
                        <li><a href="{{ route('catalog', ['type' => 'manga']) }}" class="hover:text-mv-primary transition-colors">Manga</a></li>
                    </ul>
                </div>
                <div>
                    <p class="font-bold text-white uppercase tracking-wider mb-2.5">Perpustakaan</p>
                    <ul class="space-y-1.5 text-mv-muted">
                        @auth
                            <li><a href="{{ route('member.bookmarks.index') }}" class="hover:text-mv-primary transition-colors">Bookmark</a></li>
                            <li><a href="{{ route('member.history.index') }}" class="hover:text-mv-primary transition-colors">Riwayat Baca</a></li>
                            <li><a href="{{ route('member.lists.index') }}" class="hover:text-mv-primary transition-colors">Reading List</a></li>
                            <li><a href="{{ route('member.preferences.edit') }}" class="hover:text-mv-primary transition-colors">Preferensi Reader</a></li>
                        @else
                            <li><a href="{{ route('login') }}" class="hover:text-mv-primary transition-colors">Masuk</a></li>
                            <li><a href="{{ route('register') }}" class="hover:text-mv-primary transition-colors">Daftar Akun</a></li>
                        @endauth
                    </ul>
                </div>
            </div>

            <div class="md:text-right">
                <p class="text-xs font-bold text-white uppercase tracking-wider mb-2">Atribusi &amp; Lisensi</p>
                <p class="text-xs text-mv-muted leading-relaxed">
                    Seluruh hak cipta komik dimiliki oleh kreator &amp; penerbit masing-masing. Sumber: Komik Lokal, MangaDex API, dan AniList API.
                </p>
            </div>
        </div>

        <div class="pt-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-[11px] text-mv-muted">
            <span>© {{ date('Y') }} {{ $siteName ?? 'MangaVerse' }}. Non-Komersial &amp; Bebas Iklan.</span>
            <span class="inline-flex items-center gap-1.5 font-semibold text-mv-primary">
                <span class="w-1.5 h-1.5 rounded-full bg-mv-primary"></span>
                SYSTEM OPERATIONAL
            </span>
        </div>
    </div>
</footer>
