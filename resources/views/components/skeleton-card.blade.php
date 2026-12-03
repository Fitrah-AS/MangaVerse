@props(['count' => 6])

@for($i = 0; $i < $count; $i++)
    <div class="flex flex-col bg-mv-card border border-mv-border rounded-2xl overflow-hidden animate-pulse">
        <div class="aspect-[2/3] w-full bg-mv-border/60"></div>
        <div class="p-3.5 space-y-2.5">
            <div class="h-4 bg-mv-border/70 rounded w-4/5"></div>
            <div class="h-3 bg-mv-border/50 rounded w-2/3"></div>
            <div class="flex justify-between pt-2 border-t border-mv-border/50">
                <div class="h-3 bg-mv-border/40 rounded w-1/3"></div>
                <div class="h-3 bg-mv-border/40 rounded w-1/5"></div>
            </div>
        </div>
    </div>
@endfor
