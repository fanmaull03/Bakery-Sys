<div class="p-4">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead>
                <tr class="bg-gray-50 dark:bg-gray-800">
                    <th
                        class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        Bahan Baku
                    </th>
                    <th
                        class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        Jumlah
                    </th>
                    <th
                        class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        Harga/Unit
                    </th>
                    <th
                        class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        Total Biaya
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-gray-900 divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($recipe->recipeItems as $item)
                    <tr>
                        <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100">
                            {{ $item->ingredient->name }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400 text-right">
                            {{ number_format($item->quantity, 2) }} {{ $item->ingredient->unit }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400 text-right">
                            Rp {{ number_format($item->ingredient->cost_per_unit, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100 text-right">
                            Rp {{ number_format($item->getTotalCost(), 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
                            Belum ada bahan yang ditambahkan
                        </td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot class="bg-gray-50 dark:bg-gray-800">
                <tr class="font-semibold">
                    <td colspan="3" class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100 text-right">
                        Total Biaya Resep:
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100 text-right">
                        Rp {{ number_format($recipe->getTotalCost(), 0, ',', '.') }}
                    </td>
                </tr>
                <tr class="font-semibold">
                    <td colspan="3" class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100 text-right">
                        HPP per Unit ({{ $recipe->yield_qty }} pcs):
                    </td>
                    <td class="px-4 py-3 text-sm text-primary-600 dark:text-primary-400 text-right">
                        Rp {{ number_format($recipe->getCostPerUnit(), 0, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
