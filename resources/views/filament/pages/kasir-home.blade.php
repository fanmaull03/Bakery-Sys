<x-filament::page>
    <div class="space-y-4">
        @if (auth()->user()->isKasir())
            <h1 class="text-2xl font-bold">Selamat datang Kasir</h1>
        @else
            <h1 class="text-2xl font-bold">Dashboard Kasir / POS</h1>
        @endif
        <p>Proses transaksi penjualan dan lihat riwayat.</p>
    </div>
</x-filament::page>
