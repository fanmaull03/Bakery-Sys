<div class="space-y-4">
    {{-- Transaction Info --}}
    <div class="grid grid-cols-2 gap-4">
        <div>
            <x-filament::section>
                <x-slot name="heading">Informasi Transaksi</x-slot>
                <dl class="space-y-2">
                    <div class="flex justify-between">
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Kode Transaksi:</dt>
                        <dd class="text-sm font-semibold">{{ $sale->transaction_code }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Tanggal:</dt>
                        <dd class="text-sm font-semibold">{{ $sale->created_at->format('d M Y, H:i:s') }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Kasir:</dt>
                        <dd class="text-sm font-semibold">{{ $sale->user->name }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Pelanggan:</dt>
                        <dd class="text-sm font-semibold">{{ $sale->customer_name ?: 'Walk-in Customer' }}</dd>
                    </div>
                </dl>
            </x-filament::section>
        </div>

        <div>
            <x-filament::section>
                <x-slot name="heading">Pembayaran</x-slot>
                <dl class="space-y-2">
                    <div class="flex justify-between">
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Metode:</dt>
                        <dd class="text-sm font-semibold">
                            <x-filament::badge :color="match ($sale->payment_method) {
                                'cash' => 'success',
                                'debit' => 'info',
                                'credit' => 'warning',
                                'qris' => 'primary',
                                default => 'gray',
                            }">
                                {{ match ($sale->payment_method) {
                                    'cash' => 'Tunai',
                                    'debit' => 'Debit',
                                    'credit' => 'Kredit',
                                    'qris' => 'QRIS',
                                    default => ucfirst($sale->payment_method),
                                } }}
                            </x-filament::badge>
                        </dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Status:</dt>
                        <dd class="text-sm font-semibold">
                            <x-filament::badge :color="match ($sale->status) {
                                'completed' => 'success',
                                'pending' => 'warning',
                                'canceled' => 'danger',
                                default => 'gray',
                            }">
                                {{ match ($sale->status) {
                                    'completed' => 'Selesai',
                                    'pending' => 'Pending',
                                    'canceled' => 'Dibatalkan',
                                    default => ucfirst($sale->status),
                                } }}
                            </x-filament::badge>
                        </dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Dibayar:</dt>
                        <dd class="text-sm font-semibold">Rp {{ number_format($sale->payment_amount, 0, ',', '.') }}
                        </dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Kembalian:</dt>
                        <dd class="text-sm font-semibold">Rp {{ number_format($sale->change_amount, 0, ',', '.') }}</dd>
                    </div>
                </dl>
            </x-filament::section>
        </div>
    </div>

    {{-- Items Table --}}
    <x-filament::section>
        <x-slot name="heading">Detail Item</x-slot>
        <div class="overflow-x-auto">
            <table class="w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-800">
                    <tr>
                        <th
                            class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-700 dark:text-gray-300">
                            Produk
                        </th>
                        <th
                            class="px-4 py-3 text-right text-xs font-semibold uppercase text-gray-700 dark:text-gray-300">
                            Harga
                        </th>
                        <th
                            class="px-4 py-3 text-center text-xs font-semibold uppercase text-gray-700 dark:text-gray-300">
                            Qty
                        </th>
                        <th
                            class="px-4 py-3 text-right text-xs font-semibold uppercase text-gray-700 dark:text-gray-300">
                            Subtotal
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach ($sale->saleItems as $item)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="flex h-10 w-10 items-center justify-center rounded-lg bg-gray-100 dark:bg-gray-800">
                                        🥐
                                    </div>
                                    <div>
                                        <div class="font-semibold">{{ $item->product->name }}</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">
                                            SKU: {{ $item->product->sku }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-right">
                                Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <x-filament::badge color="primary">
                                    {{ $item->quantity }}x
                                </x-filament::badge>
                            </td>
                            <td class="px-4 py-3 text-right font-semibold">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-50 dark:bg-gray-800">
                    <tr>
                        <td colspan="3" class="px-4 py-3 text-right text-lg font-bold">
                            TOTAL
                        </td>
                        <td class="px-4 py-3 text-right text-xl font-bold text-primary-600 dark:text-primary-400">
                            Rp {{ number_format($sale->total_amount, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </x-filament::section>
</div>
