<form class="relative w-full sm:w-80" role="search">
    <x-ikon nama="search" class="absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground" />
    <input class="input pl-11" type="search" name="cari" value="{{ request('cari') }}" placeholder="Cari..." aria-label="Cari">
</form>
