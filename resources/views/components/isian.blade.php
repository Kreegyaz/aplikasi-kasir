@props(['name', 'label', 'value' => ''])
{{-- Isian form biasa (di luar dialog crud). --}}
<div class="space-y-2">
    <label class="label" for="{{ $name }}">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" value="{{ old($name, $value) }}" {{ $attributes->class('input')->merge(['type' => 'text']) }}>
    @error($name)
        <p class="text-xs text-destructive">{{ $message }}</p>
    @enderror
</div>
