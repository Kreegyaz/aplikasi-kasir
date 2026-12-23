@props(['kolom'])
<tr><td class="py-12 text-center text-muted-foreground" colspan="{{ $kolom }}">{{ $slot->isEmpty() ? 'Belum ada data.' : $slot }}</td></tr>
