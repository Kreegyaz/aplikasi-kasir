@props(['name', 'model'])
{{-- Nominal rupiah: tampil bertitik, yang dikirim ke server angka polos. --}}
<div class="relative">
    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground" aria-hidden="true">Rp</span>
    <input id="{{ $name }}" type="text" inputmode="numeric" autocomplete="off" x-uang="{{ $model }}" {{ $attributes->class('input pl-11 tabular-nums') }}>
    <input type="hidden" name="{{ $name }}" :value="{{ $model }}">
</div>
