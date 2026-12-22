@props(['url', 'pesan'])
<form method="post" action="{{ $url }}" data-konfirmasi="{{ $pesan }}">
    @csrf
    @method('delete')
    <button class="btn-icon hover:text-destructive" aria-label="Hapus" title="Hapus"><x-ikon nama="trash-2" /></button>
</form>
