@props([
    'title' => 'Gangguan Koneksi API',
    'message' => 'Sebagian data dari provider tidak dapat dimuat saat ini. Silakan coba beberapa saat lagi.',
    'retryUrl' => null,
])

<div class="rounded-2xl bg-rose-500/10 border border-rose-500/30 p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="flex items-start gap-3">
        <div class="w-10 h-10 rounded-xl bg-rose-500/20 text-rose-400 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z"/>
            </svg>
        </div>
        <div>
            <h3 class="text-sm font-semibold text-rose-300">{{ $title }}</h3>
            <p class="text-xs sm:text-sm text-mv-muted mt-1">{{ $message }}</p>
        </div>
    </div>

    @if($retryUrl)
        <a href="{{ $retryUrl }}"
           class="px-4 py-2 rounded-xl bg-mv-card border border-mv-border hover:border-rose-400/50 text-xs font-semibold text-white shrink-0 text-center transition-colors">
            Muat Ulang
        </a>
    @endif
</div>
