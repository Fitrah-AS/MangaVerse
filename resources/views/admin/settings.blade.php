@extends('layouts.admin')

@section('title', 'Pengaturan Website')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-white">Pengaturan Website</h1>
        <p class="text-sm text-mv-muted mt-1">Konfigurasi identitas situs, batas katalog, dan kebijakan akses pembaca tamu.</p>
    </div>

    <div class="max-w-2xl bg-mv-card border border-mv-border rounded-2xl p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs text-mv-muted mb-1.5">Nama Platform</label>
                <input type="text" name="site_name" value="{{ old('site_name', $settings['site_name']) }}" required
                       class="w-full h-11 px-3.5 rounded-xl bg-mv-bg border border-mv-border text-sm text-white">
            </div>

            <div>
                <label class="block text-xs text-mv-muted mb-1.5">Tagline / Deskripsi Meta</label>
                <input type="text" name="site_tagline" value="{{ old('site_tagline', $settings['site_tagline']) }}" required
                       class="w-full h-11 px-3.5 rounded-xl bg-mv-bg border border-mv-border text-sm text-white">
            </div>

            <div>
                <label class="block text-xs text-mv-muted mb-1.5">Jumlah Komik per Halaman Katalog (6–40)</label>
                <input type="number" name="catalog_per_page" value="{{ old('catalog_per_page', $settings['catalog_per_page']) }}" min="6" max="40" required
                       class="w-full h-11 px-3.5 rounded-xl bg-mv-bg border border-mv-border text-sm text-white">
            </div>

            <div>
                <label class="block text-xs text-mv-muted mb-1.5">Banner Pengumuman Global (Kosongkan jika tidak perlu)</label>
                <input type="text" name="maintenance_banner" value="{{ old('maintenance_banner', $settings['maintenance_banner']) }}"
                       placeholder="Contoh: Pemeliharaan rutin berlangsung pukul 02.00 WIB."
                       class="w-full h-11 px-3.5 rounded-xl bg-mv-bg border border-mv-border text-sm text-white">
            </div>

            <label class="inline-flex items-center gap-2.5 text-sm text-white cursor-pointer">
                <input type="checkbox" name="allow_guest_reading" value="1" @checked($settings['allow_guest_reading'])
                       class="rounded bg-mv-bg border-mv-border text-mv-primary">
                <span>Izinkan Pengunjung Tamu (Guest) membaca chapter publik yang diizinkan</span>
            </label>

            <div>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-mv-primary hover:bg-mv-primary-hover text-sm font-bold text-[#0B0C0F] transition-colors">
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>
@endsection
