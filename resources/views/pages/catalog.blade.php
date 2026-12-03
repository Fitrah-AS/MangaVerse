@extends('layouts.app')

@section('title', 'Katalog Komik')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
        <div>
            <span class="inline-block px-2 py-0.5 rounded bg-mv-primary text-[#0B0C0F] text-[10px] font-extrabold uppercase tracking-wider mb-1.5">
                Eksplorasi Koleksi
            </span>
            <h1 class="text-2xl sm:text-3xl font-black text-white">Katalog Komik</h1>
            <p class="text-xs sm:text-sm text-mv-muted mt-1">Telusuri komik dari seluruh sumber aktif dengan filter tipe, genre, dan status.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @foreach($activeProviders as $provider)
                <span class="px-2.5 py-1 rounded-lg bg-mv-card border border-mv-border text-xs text-mv-muted">
                    Sumber: <strong class="text-mv-primary">{{ $provider->name }}</strong>
                </span>
            @endforeach
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-2 mb-5">
        @foreach(['' => 'Semua Status', 'ongoing' => 'Sedang Berjalan (Ongoing)', 'completed' => 'Tamat (Completed)', 'hiatus' => 'Hiatus'] as $stKey => $stLabel)
            <a href="{{ route('catalog', array_filter(array_merge(request()->except('page', 'status'), $stKey ? ['status' => $stKey] : []))) }}"
               class="px-3.5 py-2 rounded-xl text-xs font-bold transition-colors {{ request('status', '') === $stKey ? 'bg-mv-primary text-[#0B0C0F]' : 'bg-mv-card border border-mv-border text-mv-muted hover:text-white hover:border-mv-primary/60' }}">
                {{ $stLabel }}
            </a>
        @endforeach
    </div>

    <form action="{{ route('catalog') }}" method="GET" data-catalog-filter class="bg-mv-card border border-mv-border rounded-2xl p-4 sm:p-5 mb-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            <div class="lg:col-span-2">
                <label for="q" class="block text-xs font-medium text-mv-muted mb-1.5">Kata Kunci</label>
                <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Judul komik..."
                       class="w-full h-10 px-3.5 rounded-xl bg-mv-bg border border-mv-border text-sm text-white placeholder:text-mv-muted focus:outline-none focus:border-mv-primary">
            </div>

            <div>
                <label for="type" class="block text-xs font-medium text-mv-muted mb-1.5">Tipe</label>
                <select id="type" name="type" class="w-full h-10 px-3 rounded-xl bg-mv-bg border border-mv-border text-sm text-white focus:outline-none focus:border-mv-primary">
                    <option value="">Semua Tipe</option>
                    <option value="manga" @selected(request('type') === 'manga')>Manga</option>
                    <option value="manhwa" @selected(request('type') === 'manhwa')>Manhwa</option>
                    <option value="manhua" @selected(request('type') === 'manhua')>Manhua</option>
                </select>
            </div>

            <div>
                <label for="genre" class="block text-xs font-medium text-mv-muted mb-1.5">Genre</label>
                <select id="genre" name="genre" class="w-full h-10 px-3 rounded-xl bg-mv-bg border border-mv-border text-sm text-white focus:outline-none focus:border-mv-primary">
                    <option value="">Semua Genre</option>
                    @foreach($genres as $genre)
                        <option value="{{ $genre->name }}" @selected(request('genre') === $genre->name)>{{ $genre->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="status" class="block text-xs font-medium text-mv-muted mb-1.5">Status</label>
                <select id="status" name="status" class="w-full h-10 px-3 rounded-xl bg-mv-bg border border-mv-border text-sm text-white focus:outline-none focus:border-mv-primary">
                    <option value="">Semua Status</option>
                    <option value="ongoing" @selected(request('status') === 'ongoing')>Ongoing</option>
                    <option value="completed" @selected(request('status') === 'completed')>Completed</option>
                    <option value="hiatus" @selected(request('status') === 'hiatus')>Hiatus</option>
                    <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelled</option>
                </select>
            </div>

            <div>
                <label for="year" class="block text-xs font-medium text-mv-muted mb-1.5">Tahun</label>
                <input id="year" type="number" name="year" min="1950" max="{{ date('Y') + 1 }}" value="{{ request('year') }}" placeholder="Contoh: 2024"
                       class="w-full h-10 px-3.5 rounded-xl bg-mv-bg border border-mv-border text-sm text-white placeholder:text-mv-muted focus:outline-none focus:border-mv-primary">
            </div>
        </div>

        <div class="mt-4 pt-3 border-t border-mv-border flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2 text-xs text-mv-muted">
                <span>Urutkan:</span>
                <select name="sort" class="h-8 px-2.5 rounded-lg bg-mv-bg border border-mv-border text-xs text-white focus:outline-none focus:border-mv-primary">
                    <option value="popular" @selected(request('sort', 'popular') === 'popular')>Terpopuler</option>
                    <option value="latest" @selected(request('sort') === 'latest')>Terbaru</option>
                    <option value="rating" @selected(request('sort') === 'rating')>Rating Tertinggi</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('catalog') }}" class="px-4 py-2 rounded-xl border border-mv-border text-xs font-semibold text-mv-muted hover:text-white transition-colors">
                    Reset
                </a>
                <button type="submit" class="px-5 py-2 rounded-xl bg-mv-primary hover:bg-mv-primary-hover text-xs font-bold text-[#0B0C0F] transition-colors">
                    Terapkan Filter
                </button>
            </div>
        </div>
    </form>

    @if(! empty($apiErrors))
        <div class="mb-6">
            <x-error-state :message="implode(' ', $apiErrors)" :retryUrl="request()->fullUrl()" />
        </div>
    @endif

    @if($showSkeleton ?? false)
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
            <x-skeleton-card :count="12" />
        </div>
    @elseif(count($comics) > 0)
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
            @foreach($comics as $comic)
                <x-comic-card :comic="$comic" />
            @endforeach
        </div>

        @if($paginator)
            <div class="mt-8">
                {{ $paginator->withQueryString()->links() }}
            </div>
        @endif
    @else
        <x-empty-state
            title="Tidak Ada Komik Ditemukan"
            message="Coba ubah filter pencarian Anda atau periksa kembali koneksi provider API."
        />
    @endif
@endsection
