@props(['name', 'label', 'type' => 'text', 'rupiah' => false])
{{-- Isian di dalam dialog crud; nilainya terikat ke `form` milik Alpine. --}}
<div class="space-y-2 {{ $attributes->get('class') }}">
    <label class="label" for="{{ $name }}">{{ $label }}</label>
    @if ($type === 'select')
        <select class="input" id="{{ $name }}" name="{{ $name }}" x-model="form.{{ $name }}" {{ $attributes->except('class') }}>{{ $slot }}</select>
    @elseif ($type === 'textarea')
        <textarea class="input" id="{{ $name }}" name="{{ $name }}" rows="2" x-model="form.{{ $name }}" {{ $attributes->except('class') }}></textarea>
    @else
        <input class="input" id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" x-model="form.{{ $name }}" {{ $attributes->except('class') }}>
    @endif
    @if ($rupiah)
        <p class="text-xs text-muted-foreground" x-text="rupiah(form.{{ $name }})"></p>
    @endif
    @error($name)
        <p class="text-xs text-destructive" x-show="galat">{{ $message }}</p>
    @enderror
</div>
