@props(['url', 'pesan'])
<form method="post" action="{{ $url }}" data-konfirmasi="{{ $pesan }}">
    @csrf
    @method('delete')
    <button class="btn-outline text-destructive"><x-ikon nama="trash-2" /> Hapus</button>
</form>
