@extends('layouts.admin')

@section('title', 'Pengaturan API Provider')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-white">Pengaturan API Provider</h1>
            <p class="text-sm text-mv-muted mt-1">Kelola aktivasi, kepatuhan lisensi, cache TTL, dan batas request tiap sumber API.</p>
        </div>

        <form method="POST" action="{{ route('admin.providers.cache.clear') }}">
            @csrf
            <button type="submit" class="px-4 py-2 rounded-xl bg-mv-card border border-mv-border hover:border-mv-primary text-xs font-semibold text-white">
                Bersihkan Semua Cache API
            </button>
        </form>
    </div>

    <div class="space-y-6">
        @foreach($providers as $provider)
            <div class="bg-mv-card border border-mv-border rounded-2xl p-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 mb-5 border-b border-mv-border">
                    <div>
                        <div class="flex items-center gap-2.5">
                            <h2 class="text-lg font-bold text-white">{{ $provider->name }}</h2>
                            <span class="px-2 py-0.5 rounded text-[11px] font-semibold uppercase {{ $provider->isOperational() ? 'bg-emerald-500/15 text-emerald-400' : 'bg-amber-500/15 text-amber-400' }}">
                                {{ $provider->isOperational() ? 'Operasional' : 'Nonaktif' }}
                            </span>
                        </div>
                        <p class="text-xs text-mv-muted mt-1">{{ $provider->base_url }}</p>
                    </div>

                    <form method="POST" action="{{ route('admin.providers.health', $provider) }}">
                        @csrf
                        <button type="submit" class="px-4 py-2 rounded-xl bg-mv-bg border border-mv-border hover:border-mv-primary text-xs font-semibold text-white">
                            Tes Koneksi API
                        </button>
                    </form>
                </div>

                <form method="POST" action="{{ route('admin.providers.update', $provider) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-xs text-mv-muted mb-1">Prioritas</label>
                            <input type="number" name="priority" value="{{ $provider->priority }}" min="1" max="100"
                                   class="w-full h-10 px-3 rounded-xl bg-mv-bg border border-mv-border text-sm text-white">
                        </div>
                        <div>
                            <label class="block text-xs text-mv-muted mb-1">Rate Limit / Menit</label>
                            <input type="number" name="rate_limit_per_minute" value="{{ $provider->rate_limit_per_minute }}" min="10" max="600"
                                   class="w-full h-10 px-3 rounded-xl bg-mv-bg border border-mv-border text-sm text-white">
                        </div>
                        <div>
                            <label class="block text-xs text-mv-muted mb-1">Cache TTL (Detik)</label>
                            <input type="number" name="cache_ttl_seconds" value="{{ $provider->cache_ttl_seconds }}" min="60" max="86400"
                                   class="w-full h-10 px-3 rounded-xl bg-mv-bg border border-mv-border text-sm text-white">
                        </div>
                        <div>
                            <label class="block text-xs text-mv-muted mb-1">Timeout (Detik)</label>
                            <input type="number" name="timeout_seconds" value="{{ $provider->timeout_seconds }}" min="3" max="30"
                                   class="w-full h-10 px-3 rounded-xl bg-mv-bg border border-mv-border text-sm text-white">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs text-mv-muted mb-1">Catatan Kepatuhan &amp; Lisensi</label>
                        <textarea name="compliance_notes" rows="2" class="w-full p-3 rounded-xl bg-mv-bg border border-mv-border text-xs text-white">{{ $provider->compliance_notes }}</textarea>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-4 pt-2">
                        <div class="flex flex-wrap items-center gap-5">
                            <label class="inline-flex items-center gap-2 text-xs text-white cursor-pointer">
                                <input type="checkbox" name="is_enabled" value="1" @checked($provider->is_enabled) class="rounded bg-mv-bg border-mv-border text-mv-primary">
                                <span>Aktifkan Provider</span>
                            </label>
                            <label class="inline-flex items-center gap-2 text-xs text-white cursor-pointer">
                                <input type="checkbox" name="compliance_approved" value="1" @checked($provider->compliance_approved) class="rounded bg-mv-bg border-mv-border text-mv-secondary">
                                <span>Kepatuhan ToS Disetujui</span>
                            </label>
                        </div>

                        <button type="submit" class="px-5 py-2 rounded-xl bg-mv-primary hover:bg-mv-primary-hover text-xs font-bold text-[#0B0C0F] transition-colors">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        @endforeach
    </div>
@endsection
