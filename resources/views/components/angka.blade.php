@props(['label', 'nilai'])
<div class="card p-4">
    <p class="text-muted-foreground">{{ $label }}</p>
    <p class="mt-1 text-xl font-semibold tabular-nums xl:text-2xl">{{ $nilai }}</p>
    <p class="mt-1 text-xs text-muted-foreground">{{ $slot }}</p>
</div>
