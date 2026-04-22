<x-filament::page>
    <div class="space-y-4">
        @if (auth()->user()->isStaffProduksi())
            <h1 class="text-2xl font-bold">Selamat datang Staff Produksi</h1>
        @else
            <h1 class="text-2xl font-bold">Dashboard Produksi</h1>
        @endif
        <p>Lihat resep, cek stok bahan, dan input hasil produksi.</p>
    </div>
</x-filament::page>
