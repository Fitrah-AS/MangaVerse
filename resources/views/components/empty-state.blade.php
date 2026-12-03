@props([
    'title' => 'Belum ada data komik',
    'message' => 'Tidak ada hasil yang cocok atau provider API sedang belum aktif.',
    'actionLabel' => null,
    'actionUrl' => null,
])

<div class="rounded-2xl bg-mv-card border border-mv-border p-8 sm:p-10 text-center">
    <div class="w-12 h-12 rounded-2xl bg-mv-primary/15 border border-mv-primary/30 text-mv-primary flex items-center justify-center mx-auto mb-4">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
        </svg>
    </div>
    <h3 class="text-base font-bold text-white">{{ $title }}</h3>
    <p class="text-sm text-mv-muted mt-1.5 max-w-md mx-auto">{{ $message }}</p>

    @if($actionLabel && $actionUrl)
        <div class="mt-5">
            <a href="{{ $actionUrl }}"
               class="inline-flex items-center px-5 py-2.5 rounded-xl bg-mv-primary hover:bg-mv-primary-hover text-xs sm:text-sm font-bold text-[#0B0C0F] transition-colors">
                {{ $actionLabel }}
            </a>
        </div>
    @endif
</div>
