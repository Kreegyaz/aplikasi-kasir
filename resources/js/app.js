import Alpine from 'alpinejs';

window.Alpine = Alpine;
window.rupiah = (angka) => 'Rp ' + Math.round(angka || 0).toLocaleString('id-ID');

/** Dialog tambah/ubah. `lama` berisi input sebelumnya kalau validasi server gagal. */
Alpine.data('crud', (url, kosong, lama) => ({
    url,
    form: { ...kosong },
    id: null,
    galat: false,

    init() {
        if (!lama) return;
        this.form = { ...kosong, ...lama };
        this.id = lama._id || null;
        this.galat = true;
        this.$nextTick(() => this.tampil());
    },

    buka(data = {}, id = null) {
        this.form = { ...kosong, ...data };
        this.id = id;
        this.galat = false;
        this.tampil();
    },

    tampil() {
        this.$refs.dialog.showModal();
        this.$refs.dialog.querySelector('.input').focus();
    },
}));

/** Keranjang untuk halaman kasir dan pembelian. Total akhir tetap dihitung ulang di server. */
Alpine.data('keranjang', ({ produk, batasiStok, lama, diskon, diterima }) => ({
    produk,
    cari: '',
    diskon: diskon ?? 0,
    diterima: diterima ?? '',
    items: [],
    mengirim: false,

    init() {
        this.items = (lama || []).flatMap((item) => {
            const p = produk.find((p) => p.id == item.id_produk);
            return p ? [{ ...p, jumlah: item.jumlah, harga: item.harga ?? p.harga }] : [];
        });
    },

    get hasil() {
        const kata = this.cari.trim().toLowerCase();
        return produk.filter((p) => `${p.nama} ${p.merk ?? ''}`.toLowerCase().includes(kata));
    },

    tambah(p) {
        if (!p || (batasiStok && p.stok <= 0)) return;
        const item = this.items.find((i) => i.id === p.id);
        if (item) this.ubah(item, 1);
        else this.items.push({ ...p, jumlah: batasiStok ? Math.min(1, p.stok) : 1 });
    },

    ubah(item, selisih) {
        const jumlah = Math.round((Number(item.jumlah) + selisih) * 100) / 100;
        if (jumlah > 0) item.jumlah = batasiStok ? Math.min(jumlah, item.stok) : jumlah;
    },

    subtotal: (item) => Math.round((item.harga * item.jumlah * (100 - item.diskon)) / 100),

    get total() {
        return this.items.reduce((jumlah, item) => jumlah + this.subtotal(item), 0);
    },

    get bayar() {
        return Math.round((this.total * (100 - this.diskon)) / 100);
    },
}));

Alpine.start();

// Form dengan data-konfirmasi menunggu persetujuan lewat dialog di layout.
document.addEventListener('submit', (event) => {
    const form = event.target;
    if (!form.dataset.konfirmasi) return;
    event.preventDefault();

    const dialog = document.getElementById('konfirmasi');
    dialog.querySelector('p').textContent = form.dataset.konfirmasi;
    dialog.returnValue = '';
    dialog.onclose = () => dialog.returnValue === 'ya' && form.submit();
    dialog.showModal();
});
