@extends('layouts.app')

@section('title', 'Preferensi Membaca')

@section('content')
    @include('member.partials.nav')

    <form method="POST" action="{{ route('member.preferences.update') }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-7 bg-mv-card border border-mv-border rounded-2xl p-6 space-y-6">
                <div>
                    <span class="inline-block px-2 py-0.5 rounded bg-mv-primary/15 border border-mv-primary/30 text-mv-primary text-[10px] font-extrabold uppercase tracking-wider mb-1">
                        Reader Engine
                    </span>
                    <h2 class="text-lg font-extrabold text-white">Preferensi Membaca</h2>
                    <p class="text-xs text-mv-muted mt-0.5">Pengaturan ini otomatis diterapkan saat Anda membuka Reader.</p>
                </div>

                <div>
                    <span class="block text-xs font-semibold text-mv-muted mb-2.5">Mode Tampilan Default</span>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label class="cursor-pointer">
                            <input type="radio" name="reading_mode" value="vertical" @checked($preference->reading_mode === 'vertical') class="sr-only peer">
                            <div class="p-4 rounded-xl bg-mv-bg border border-mv-border peer-checked:border-mv-primary peer-checked:bg-mv-primary/10 transition-colors h-full">
                                <div class="flex items-center justify-between gap-2 mb-1">
                                    <span class="text-sm font-bold text-white">Vertical Scroll</span>
                                    <span class="px-1.5 py-0.5 rounded bg-mv-primary/20 text-mv-primary text-[10px] font-bold uppercase">Webtoon</span>
                                </div>
                                <p class="text-xs text-mv-muted">Format gulir vertikal terus-menerus ke bawah tanpa jeda antar halaman.</p>
                            </div>
                        </label>

                        <label class="cursor-pointer">
                            <input type="radio" name="reading_mode" value="paged" @checked($preference->reading_mode === 'paged') class="sr-only peer">
                            <div class="p-4 rounded-xl bg-mv-bg border border-mv-border peer-checked:border-mv-primary peer-checked:bg-mv-primary/10 transition-colors h-full">
                                <div class="flex items-center justify-between gap-2 mb-1">
                                    <span class="text-sm font-bold text-white">Single Page</span>
                                    <span class="px-1.5 py-0.5 rounded bg-mv-card border border-mv-border text-mv-muted text-[10px] font-bold uppercase">Klasik</span>
                                </div>
                                <p class="text-xs text-mv-muted">Menampilkan satu halaman penuh per layar dengan navigasi tombol kiri/kanan.</p>
                            </div>
                        </label>
                    </div>
                </div>

                <div>
                    <span class="block text-xs font-semibold text-mv-muted mb-2.5">Kualitas Gambar Chapter</span>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label class="cursor-pointer">
                            <input type="radio" name="image_quality" value="data" @checked($preference->image_quality === 'data') class="sr-only peer">
                            <div class="p-4 rounded-xl bg-mv-bg border border-mv-border peer-checked:border-mv-primary peer-checked:bg-mv-primary/10 transition-colors h-full">
                                <span class="block text-sm font-bold text-white mb-1">Kualitas Penuh (HD)</span>
                                <p class="text-xs text-mv-muted">Resolusi gambar original dengan ketajaman panel maksimal.</p>
                            </div>
                        </label>

                        <label class="cursor-pointer">
                            <input type="radio" name="image_quality" value="data-saver" @checked($preference->image_quality === 'data-saver') class="sr-only peer">
                            <div class="p-4 rounded-xl bg-mv-bg border border-mv-border peer-checked:border-mv-primary peer-checked:bg-mv-primary/10 transition-colors h-full">
                                <span class="block text-sm font-bold text-white mb-1">Hemat Kuota (Data Saver)</span>
                                <p class="text-xs text-mv-muted">Gambar terkompresi agar hemat kuota dan lebih cepat dimuat.</p>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5 bg-mv-card border border-mv-border rounded-2xl p-6 space-y-5 h-fit">
                <div>
                    <h2 class="text-lg font-extrabold text-white">Preferensi Katalog</h2>
                    <p class="text-xs text-mv-muted mt-0.5">Filter bawaan saat menjelajah katalog MangaVerse.</p>
                </div>

                <div>
                    <label for="preferred_language" class="block text-xs font-semibold text-mv-muted mb-1.5">Bahasa Chapter Pilihan</label>
                    <select id="preferred_language" name="preferred_language" class="w-full h-11 px-3.5 rounded-xl bg-mv-bg border border-mv-border text-sm text-white focus:outline-none focus:border-mv-primary">
                        <option value="en" @selected($preference->preferred_language === 'en')>English (EN)</option>
                        <option value="id" @selected($preference->preferred_language === 'id')>Bahasa Indonesia (ID)</option>
                        <option value="all" @selected($preference->preferred_language === 'all')>Semua (EN &amp; ID)</option>
                    </select>
                </div>

                <div>
                    <label for="default_comic_type" class="block text-xs font-semibold text-mv-muted mb-1.5">Tipe Komik Favorit</label>
                    <select id="default_comic_type" name="default_comic_type" class="w-full h-11 px-3.5 rounded-xl bg-mv-bg border border-mv-border text-sm text-white focus:outline-none focus:border-mv-primary">
                        <option value="all" @selected($preference->default_comic_type === 'all')>Semua Tipe</option>
                        <option value="manga" @selected($preference->default_comic_type === 'manga')>Manga (Jepang)</option>
                        <option value="manhwa" @selected($preference->default_comic_type === 'manhwa')>Manhwa (Korea)</option>
                        <option value="manhua" @selected($preference->default_comic_type === 'manhua')>Manhua (Tiongkok)</option>
                    </select>
                </div>

                <div>
                    <label for="content_filter" class="block text-xs font-semibold text-mv-muted mb-1.5">Filter Konten Katalog</label>
                    <select id="content_filter" name="content_filter" class="w-full h-11 px-3.5 rounded-xl bg-mv-bg border border-mv-border text-sm text-white focus:outline-none focus:border-mv-primary">
                        <option value="safe" @selected($preference->content_filter === 'safe')>Aman (Safe &amp; Suggestive Ringan)</option>
                        <option value="all" @selected($preference->content_filter === 'all')>Tampilkan Lebih Luas (Termasuk Erotica)</option>
                    </select>
                </div>

                <button type="submit" class="w-full h-11 rounded-xl bg-mv-primary hover:bg-mv-primary-hover text-sm font-extrabold text-[#0B0C0F] transition-colors shadow-lg shadow-mv-primary/15">
                    Simpan Preferensi
                </button>
            </div>
        </div>
    </form>
@endsection
