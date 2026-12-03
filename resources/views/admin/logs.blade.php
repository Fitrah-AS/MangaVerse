@extends('layouts.admin')

@section('title', 'Log Sinkronisasi API')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-white">Log Request &amp; Error API</h1>
            <p class="text-sm text-mv-muted mt-1">Riwayat pemanggilan ke AniList dan MangaDex dari backend.</p>
        </div>

        <form method="GET" action="{{ route('admin.logs.index') }}" class="flex flex-wrap gap-2">
            <select name="provider" class="h-9 px-3 rounded-xl bg-mv-card border border-mv-border text-xs text-white">
                <option value="">Semua Provider</option>
                <option value="local" @selected($activeProvider === 'local')>Komik Lokal</option>
                <option value="mangadex" @selected($activeProvider === 'mangadex')>MangaDex</option>
                <option value="anilist" @selected($activeProvider === 'anilist')>AniList</option>
            </select>
            <select name="status" class="h-9 px-3 rounded-xl bg-mv-card border border-mv-border text-xs text-white">
                <option value="">Semua Status</option>
                <option value="success" @selected($activeStatus === 'success')>Success</option>
                <option value="failed" @selected($activeStatus === 'failed')>Failed</option>
                <option value="rate_limited" @selected($activeStatus === 'rate_limited')>Rate Limited</option>
            </select>
            <button type="submit" class="h-9 px-4 rounded-xl bg-mv-primary hover:bg-mv-primary-hover text-xs font-bold text-[#0B0C0F] transition-colors">Filter</button>
        </form>
    </div>

    <div class="bg-mv-card border border-mv-border rounded-2xl p-5 overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="text-mv-muted border-b border-mv-border">
                <tr>
                    <th class="py-2.5 pr-4">Waktu</th>
                    <th class="py-2.5 pr-4">Provider</th>
                    <th class="py-2.5 pr-4">Aksi</th>
                    <th class="py-2.5 pr-4">Endpoint</th>
                    <th class="py-2.5 pr-4">Status</th>
                    <th class="py-2.5 pr-4">Durasi</th>
                    <th class="py-2.5">Ringkasan Error</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-mv-border/60">
                @forelse($logs as $log)
                    <tr>
                        <td class="py-2.5 pr-4 text-mv-muted whitespace-nowrap">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                        <td class="py-2.5 pr-4 font-semibold uppercase text-white">{{ $log->provider_code }}</td>
                        <td class="py-2.5 pr-4 text-mv-muted">{{ $log->action }}</td>
                        <td class="py-2.5 pr-4 text-mv-muted max-w-[200px] truncate">{{ $log->endpoint }}</td>
                        <td class="py-2.5 pr-4 whitespace-nowrap">
                            <span class="px-2 py-0.5 rounded font-semibold {{ $log->status === 'success' ? 'bg-emerald-500/15 text-emerald-400' : 'bg-rose-500/15 text-rose-400' }}">
                                {{ $log->status }} ({{ $log->http_status ?? '-' }})
                            </span>
                        </td>
                        <td class="py-2.5 pr-4 text-mv-muted whitespace-nowrap">{{ $log->duration_ms }} ms</td>
                        <td class="py-2.5 text-rose-300 max-w-xs truncate">{{ $log->error_summary ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-mv-muted">Belum ada data log sesuai filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-5">{{ $logs->links() }}</div>
    </div>
@endsection
