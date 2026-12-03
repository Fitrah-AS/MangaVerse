@extends('layouts.admin')

@section('title', 'Genre Internal')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-white">Manajemen Genre Internal</h1>
        <p class="text-sm text-mv-muted mt-1">Atur daftar genre populer yang ditampilkan di Homepage dan filter Katalog.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-mv-card border border-mv-border rounded-2xl p-5 h-fit">
            <h2 class="text-base font-bold text-white mb-4">Tambah / Perbarui Genre</h2>
            <form method="POST" action="{{ route('admin.genres.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs text-mv-muted mb-1">Nama Genre</label>
                    <input type="text" name="name" required placeholder="Contoh: Historical"
                           class="w-full h-10 px-3.5 rounded-xl bg-mv-bg border border-mv-border text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs text-mv-muted mb-1">Urutan Tampil</label>
                    <input type="number" name="sort_order" value="0" min="0" max="999"
                           class="w-full h-10 px-3.5 rounded-xl bg-mv-bg border border-mv-border text-sm text-white">
                </div>
                <label class="inline-flex items-center gap-2 text-xs text-white cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" checked class="rounded bg-mv-bg border-mv-border text-mv-primary">
                    <span>Tampilkan di Genre Populer Homepage</span>
                </label>
                <button type="submit" class="w-full h-10 rounded-xl bg-mv-primary hover:bg-mv-primary-hover text-sm font-bold text-[#0B0C0F] transition-colors">
                    Simpan Genre
                </button>
            </form>
        </div>

        <div class="lg:col-span-2 bg-mv-card border border-mv-border rounded-2xl p-5">
            <div class="divide-y divide-mv-border/60">
                @foreach($genres as $genre)
                    <div class="py-3 flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold text-white">{{ $genre->name }}</p>
                            <p class="text-xs text-mv-muted">
                                Slug: {{ $genre->slug }} • Urutan: {{ $genre->sort_order }}
                                @if($genre->is_featured) • <span class="text-mv-primary">Unggulan</span> @endif
                            </p>
                        </div>
                        <div class="flex items-center gap-2">
                            <form method="POST" action="{{ route('admin.genres.toggle', $genre) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-mv-bg border border-mv-border text-xs {{ $genre->is_active ? 'text-emerald-400' : 'text-mv-muted' }}">
                                    {{ $genre->is_active ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.genres.destroy', $genre) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-500/10 text-xs text-rose-400 hover:bg-rose-500/20">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
