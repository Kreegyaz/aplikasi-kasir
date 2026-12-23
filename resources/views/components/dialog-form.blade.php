@props(['judul'])
<dialog class="dialog max-w-2xl !p-0" x-ref="dialog" aria-labelledby="judul-dialog">
    <form class="px-6 pt-6" method="post" :action="id ? `${url}/${id}` : url">
        @csrf
        <template x-if="id"><input type="hidden" name="_method" value="PUT"></template>
        <input type="hidden" name="_id" :value="id">
        <div class="mb-5 flex items-center justify-between">
            <h2 class="text-lg font-semibold" id="judul-dialog"><span x-text="id ? 'Ubah' : 'Tambah'"></span> {{ $judul }}</h2>
            <button class="btn-icon" type="button" @click="$refs.dialog.close()" aria-label="Tutup"><x-ikon nama="x" /></button>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">{{ $slot }}</div>
        <div class="sticky bottom-0 -mx-6 mt-6 flex justify-end gap-3 border-t bg-background px-6 py-4">
            <button class="btn-outline" type="button" @click="$refs.dialog.close()">Batal</button>
            <button class="btn-primary">Simpan</button>
        </div>
    </form>
</dialog>
