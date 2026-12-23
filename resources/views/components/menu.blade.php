@props(['m', 'aktif'])
<a href="{{ route($m[0]) }}" @if ($aktif === $m[0]) aria-current="page" @endif
    @class(['flex h-12 items-center gap-3 rounded-md px-3 transition-colors hover:bg-foreground/5', 'bg-primary/10 font-semibold text-primary' => $aktif === $m[0]])>
    <x-ikon :nama="$m[2]" /> {{ $m[1] }}
</a>
