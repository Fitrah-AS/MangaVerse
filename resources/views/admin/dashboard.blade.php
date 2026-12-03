@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-white">Dashboard Administrator</h1>
        <p class="text-sm text-mv-muted mt-1">Ringkasan pengguna, kesehatan provider API, dan aktivitas 24 jam terakhir.</p>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-mv-card border border-mv-border rounded-2xl p-5">
            <span class="text-xs text-mv-muted">Total Pengguna</span>
            <p class="text-2xl font-extrabold text-white mt-1">{{ $stats['total_users'] }}</p>
            <span class="text-[11px] text-emerald-400">{{ $stats['active_users'] }} aktif</span>
        </div>

        <div class="bg-mv-card border border-mv-border rounded-2xl p-5">
            <span class="text-xs text-mv-muted">Total Bookmark</span>
            <p class="text-2xl font-extrabold text-white mt-1">{{ $stats['total_bookmarks'] }}</p>
            <span class="text-[11px] text-mv-muted">{{ $stats['total_histories'] }} riwayat baca</span>
        </div>

        <div class="bg-mv-card border border-mv-border rounded-2xl p-5">
            <span class="text-xs text-mv-muted">Provider Operasional</span>
            <p class="text-2xl font-extrabold text-mv-primary mt-1">{{ $stats['operational_providers'] }}</p>
            <span class="text-[11px] text-mv-muted">dari {{ $providers->count() }} terdaftar</span>
        </div>

        <div class="bg-mv-card border border-mv-border rounded-2xl p-5">
            <span class="text-xs text-mv-muted">Request API (24 Jam)</span>
            <p class="text-2xl font-extrabold text-white mt-1">{{ $stats['api_success_24h'] }}</p>
            <span class="text-[11px] {{ $stats['api_failed_24h'] > 0 ? 'text-rose-400' : 'text-emerald-400' }}">
                {{ $stats['api_failed_24h'] }} gagal / limit
            </span>
        </div>
    </div>

    <div class="bg-mv-card border border-mv-border rounded-2xl p-6 mb-8">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-bold text-white">Status Koneksi Provider API</h2>
            <a href="{{ route('admin.providers.index') }}" class="text-xs font-semibold text-mv-primary hover:underline">Kelola Provider →</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($providers as $provider)
                <div class="p-4 rounded-xl bg-mv-bg border border-mv-border flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-bold text-white">{{ $provider->name }}</p>
                        <p class="text-xs text-mv-muted mt-0.5">
                            {{ $provider->isOperational() ? 'Aktif & Patuh Lisensi' : 'Nonaktif / Menunggu Persetujuan' }}
                        </p>
                        <p class="text-[11px] text-mv-muted mt-1">
                            Dicek: {{ $provider->last_checked_at ? $provider->last_checked_at->diffForHumans() : 'Belum pernah' }}
                        </p>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg text-xs font-semibold uppercase
                        {{ $provider->last_status === 'online' ? 'bg-emerald-500/15 text-emerald-400' : ($provider->last_status === 'offline' ? 'bg-rose-500/15 text-rose-400' : 'bg-mv-card text-mv-muted') }}">
                        {{ $provider->last_status }}
                    </span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="bg-mv-card border border-mv-border rounded-2xl p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-bold text-white">Aktivitas Request API Terbaru</h2>
            <a href="{{ route('admin.logs.index') }}" class="text-xs font-semibold text-mv-primary hover:underline">Semua Log →</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="text-mv-muted border-b border-mv-border">
                    <tr>
                        <th class="py-2.5 pr-4">Waktu</th>
                        <th class="py-2.5 pr-4">Provider</th>
                        <th class="py-2.5 pr-4">Aksi</th>
                        <th class="py-2.5 pr-4">Status</th>
                        <th class="py-2.5">Durasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-mv-border/60">
                    @forelse($recentLogs as $log)
                        <tr>
                            <td class="py-2.5 pr-4 text-mv-muted">{{ $log->created_at->format('d/m H:i:s') }}</td>
                            <td class="py-2.5 pr-4 font-semibold uppercase text-white">{{ $log->provider_code }}</td>
                            <td class="py-2.5 pr-4 text-mv-muted">{{ $log->action }}</td>
                            <td class="py-2.5 pr-4">
                                <span class="px-2 py-0.5 rounded text-[11px] font-semibold {{ $log->status === 'success' ? 'bg-emerald-500/15 text-emerald-400' : 'bg-rose-500/15 text-rose-400' }}">
                                    {{ $log->status }} ({{ $log->http_status ?? '-' }})
                                </span>
                            </td>
                            <td class="py-2.5 text-mv-muted">{{ $log->duration_ms }} ms</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-mv-muted">Belum ada catatan log API.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
