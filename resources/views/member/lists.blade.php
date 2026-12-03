@extends('layouts.app')

@section('title', 'Reading List Saya')

@section('content')
    @include('member.partials.nav')

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-5 bg-mv-card border border-mv-border rounded-2xl p-6 h-fit">
            <div class="flex items-center justify-between gap-2 mb-4">
                <div>
                    <span class="inline-block px-2 py-0.5 rounded bg-mv-primary/15 border border-mv-primary/30 text-mv-primary text-[10px] font-extrabold uppercase tracking-wider mb-1">
                        Custom Shelf
                    </span>
                    <h2 class="text-lg font-extrabold text-white">Buat Rak Bacaan Baru</h2>
                </div>
            </div>

            <form method="POST" action="{{ route('member.lists.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="name" class="block text-xs font-semibold text-mv-muted mb-1.5">Nama Rak / Daftar *</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required
                           placeholder="Contoh: Peak Dark Fantasy"
                           class="w-full h-11 px-3.5 rounded-xl bg-mv-bg border border-mv-border text-sm text-white placeholder:text-mv-muted focus:outline-none focus:border-mv-primary">
                    @error('name')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block text-xs font-semibold text-mv-muted mb-1.5">Deskripsi &amp; Catatan Kurasi (Opsional)</label>
                    <textarea id="description" name="description" rows="3"
                              placeholder="Catatan singkat tentang daftar bacaan ini..."
                              class="w-full p-3.5 rounded-xl bg-mv-bg border border-mv-border text-sm text-white placeholder:text-mv-muted focus:outline-none focus:border-mv-primary">{{ old('description') }}</textarea>
                </div>

                <div>
                    <span class="block text-xs font-semibold text-mv-muted mb-2">Pengaturan Privasi</span>
                    <div class="grid grid-cols-2 gap-2.5">
                        <label class="cursor-pointer">
                            <input type="radio" name="is_public" value="1" @checked(old('is_public') == '1') class="sr-only peer">
                            <div class="p-3 rounded-xl bg-mv-bg border border-mv-border peer-checked:border-mv-primary peer-checked:bg-mv-primary/10 transition-colors">
                                <span class="block text-xs font-bold text-white">Publik</span>
                                <span class="block text-[11px] text-mv-muted mt-0.5">Dapat dibagikan</span>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="is_public" value="0" @checked(old('is_public', '0') != '1') class="sr-only peer">
                            <div class="p-3 rounded-xl bg-mv-bg border border-mv-border peer-checked:border-mv-primary peer-checked:bg-mv-primary/10 transition-colors">
                                <span class="block text-xs font-bold text-white">Pribadi</span>
                                <span class="block text-[11px] text-mv-muted mt-0.5">Hanya untuk saya</span>
                            </div>
                        </label>
                    </div>
                </div>

                <button type="submit" class="w-full h-11 rounded-xl bg-mv-primary hover:bg-mv-primary-hover text-sm font-extrabold text-[#0B0C0F] transition-colors shadow-lg shadow-mv-primary/15">
                    Simpan &amp; Buat Rak Baru
                </button>
            </form>
        </div>

        <div class="lg:col-span-7 space-y-3">
            @forelse($lists as $list)
                <div class="bg-mv-card border border-mv-border hover:border-mv-primary/60 rounded-2xl p-5 flex items-center justify-between gap-4 transition-colors">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $list->is_public ? 'bg-mv-primary/15 text-mv-primary border border-mv-primary/30' : 'bg-mv-bg text-mv-muted border border-mv-border' }}">
                                {{ $list->is_public ? 'Publik' : 'Pribadi' }}
                            </span>
                            <span class="text-xs text-mv-muted">{{ $list->items_count }} Komik</span>
                        </div>
                        <a href="{{ route('member.lists.show', $list) }}" class="text-base font-extrabold text-white hover:text-mv-primary transition-colors">
                            {{ $list->name }}
                        </a>
                        @if($list->description)
                            <p class="text-xs text-mv-muted mt-1 line-clamp-2">{{ $list->description }}</p>
                        @endif
                    </div>

                    <a href="{{ route('member.lists.show', $list) }}"
                       class="px-4 py-2 rounded-xl bg-mv-bg border border-mv-border hover:border-mv-primary hover:text-mv-primary text-xs font-bold text-white shrink-0 transition-colors">
                        Kelola →
                    </a>
                </div>
            @empty
                <x-empty-state
                    title="Belum Ada Reading List"
                    message="Buat Reading List kustom untuk mengelompokkan komik berdasarkan genre, mood, atau prioritas baca."
                />
            @endforelse
        </div>
    </div>
@endsection
