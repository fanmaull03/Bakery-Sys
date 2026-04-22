<div class="min-h-[calc(100vh-12rem)] flex flex-col gap-6" x-data>
    <!-- Top action / search bar -->
    <div class="bg-white/70 backdrop-blur rounded-2xl shadow-sm border border-emerald-100 p-4 sticky top-4 z-10">
        <div class="flex flex-col md:flex-row gap-4 md:items-center">
            <div class="flex-1 relative">
                <span class="absolute left-5 top-1/2 -translate-y-1/2 text-emerald-500">🔍</span>
                <input type="text" wire:model.live="search" placeholder="Cari produk (nama / SKU)..."
                    class="w-full pl-12 pr-5 py-3.5 rounded-xl border border-emerald-200 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-200/50 text-base bg-white shadow-inner" />
            </div>
            <div class="flex gap-3 justify-end">
                <button wire:click="clearCart" @disabled(empty($cart))
                    class="px-4 py-3 rounded-xl text-sm font-semibold bg-white border border-red-200 text-red-600 hover:bg-red-50 disabled:opacity-40 disabled:cursor-not-allowed">Kosongkan</button>
                <button wire:click="openCheckout" @disabled(empty($cart))
                    class="px-6 py-3 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-emerald-500 to-teal-500 shadow hover:from-emerald-600 hover:to-teal-600 disabled:opacity-40 disabled:cursor-not-allowed">Bayar
                    {{ count($cart) ? '(' . count($cart) . ' item)' : '' }}</button>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-12 gap-6 flex-1">
        <!-- Products -->
        <div class="col-span-12 xl:col-span-8 space-y-4">
            <div
                class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4 max-h-[calc(100vh-340px)] overflow-y-auto pr-1 scrollbar">
                @forelse ($this->products as $product)
                    <button wire:click="addToCart({{ $product->id }})"
                        class="group relative rounded-2xl border border-emerald-100 bg-white p-4 shadow-sm hover:shadow-lg hover:border-emerald-300 transition overflow-hidden">
                        <div
                            class="aspect-square rounded-xl bg-gradient-to-br from-emerald-50 to-teal-50 mb-3 flex items-center justify-center overflow-hidden ring-1 ring-emerald-100 group-hover:ring-emerald-300">
                            @if ($product->image)
                                <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition" />
                            @else
                                <span class="text-5xl">🥐</span>
                            @endif
                        </div>
                        <h3 class="font-semibold text-gray-800 text-sm mb-0.5 truncate">{{ $product->name }}</h3>
                        <p class="text-[11px] tracking-wide text-gray-500 mb-2">{{ $product->sku }}</p>
                        <div class="flex justify-between items-center">
                            <span class="text-emerald-600 font-bold text-sm">Rp
                                {{ number_format($product->price, 0, ',', '.') }}</span>
                            <span
                                class="text-[11px] {{ $product->stock <= 5 ? 'text-red-500 font-semibold' : 'text-gray-500' }}">Stok
                                {{ $product->stock }}</span>
                        </div>
                        @if ($product->stock <= 2)
                            <span
                                class="absolute top-2 left-2 bg-red-500 text-white text-[10px] px-2 py-1 rounded-full shadow">Low</span>
                        @endif
                    </button>
                @empty
                    <div class="col-span-full text-center py-12">
                        <p class="text-gray-400 text-sm">📦 Tidak ada produk tersedia</p>
                    </div>
                @endforelse
            </div>
        </div>
        <!-- Cart -->
        <div class="col-span-12 xl:col-span-4">
            <div
                class="bg-white rounded-2xl border border-emerald-100 shadow-sm p-5 xl:sticky xl:top-24 flex flex-col h-full">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                        <span
                            class="bg-emerald-500 text-white w-7 h-7 rounded-full flex items-center justify-center text-xs shadow">{{ count($cart) }}</span>
                        Keranjang
                    </h2>
                    @if (count($cart))
                        <span class="text-[11px] text-gray-500">{{ count($cart) }} item</span>
                    @endif
                </div>
                <div class="space-y-2 overflow-y-auto scrollbar max-h-[calc(100vh-520px)] mb-4 pr-1">
                    @forelse ($cart as $productId => $item)
                        <div
                            class="group flex items-center gap-3 p-3 rounded-xl border border-gray-100 bg-gray-50 hover:bg-white hover:border-emerald-200 transition">
                            <div class="flex-1">
                                <h4 class="font-semibold text-gray-800 text-xs md:text-sm leading-tight truncate">
                                    {{ $item['name'] }}</h4>
                                <p class="text-emerald-600 font-bold text-xs">Rp
                                    {{ number_format($item['price'], 0, ',', '.') }}</p>
                            </div>
                            <div class="flex items-center gap-1 md:gap-2">
                                <button wire:click="updateQuantity({{ $productId }}, {{ $item['quantity'] - 1 }})"
                                    class="w-7 h-7 bg-gray-200 hover:bg-gray-300 rounded text-gray-700 font-bold">−</button>
                                <span
                                    class="w-8 text-center font-bold text-xs md:text-sm">{{ $item['quantity'] }}</span>
                                <button wire:click="updateQuantity({{ $productId }}, {{ $item['quantity'] + 1 }})"
                                    class="w-7 h-7 bg-emerald-500 hover:bg-emerald-600 text-white rounded font-bold">+</button>
                            </div>
                            <button wire:click="removeFromCart({{ $productId }})"
                                class="text-red-500 hover:text-red-600 font-bold text-sm">✕</button>
                        </div>
                    @empty
                        <div class="text-center py-8">
                            <p class="text-gray-400 text-sm">🛒 Keranjang kosong</p>
                        </div>
                    @endforelse
                </div>
                <div class="mt-auto border-t pt-4 space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600 text-sm">Subtotal</span>
                        <span class="text-xl font-bold text-gray-800">Rp
                            {{ number_format($this->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex gap-2">
                        <button wire:click="openCheckout" @disabled(empty($cart))
                            class="flex-1 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 text-white font-semibold py-3 rounded-xl shadow disabled:opacity-40 disabled:cursor-not-allowed">💳
                            Bayar</button>
                        <button wire:click="clearCart" @disabled(empty($cart))
                            class="px-4 py-3 rounded-xl text-sm font-semibold bg-red-500 hover:bg-red-600 text-white disabled:opacity-40 disabled:cursor-not-allowed">🗑️</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if ($showCheckoutModal)
        <div
            class="fixed inset-0 bg-gradient-to-br from-black/60 to-emerald-900/40 backdrop-blur-sm flex items-center justify-center z-50 p-4">
            <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden">
                <div class="absolute -top-10 -right-10 w-32 h-32 bg-emerald-100 rounded-full blur-2xl opacity-60"></div>
                <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-teal-100 rounded-full blur-2xl opacity-60"></div>
                <div class="relative p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <div
                            class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-500 text-white flex items-center justify-center shadow">
                            💳</div>
                        <h3 class="text-2xl font-bold text-gray-800">Checkout</h3>
                    </div>
                    <div class="space-y-5">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Pelanggan
                                (Opsional)</label>
                            <input type="text" wire:model="customer_name"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-200/50 text-sm"
                                placeholder="Contoh: Budi Santoso" />
                        </div>
                        <div
                            class="bg-gradient-to-r from-emerald-50 to-teal-50 rounded-xl p-4 border border-emerald-100">
                            <div class="flex justify-between items-center mb-1">
                                <span class="text-xs text-gray-600">Total</span>
                                <span class="text-lg font-bold text-emerald-700">Rp
                                    {{ number_format($this->subtotal, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Jumlah Bayar</label>
                            <input type="number" wire:model.live="payment_amount" min="{{ $this->subtotal }}"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-200/50 text-lg font-bold tracking-wide" />
                        </div>
                        <div class="rounded-xl p-4 bg-gray-50 border border-gray-200">
                            <div class="flex justify-between items-center">
                                <span class="text-xs font-semibold text-gray-600">Kembalian</span>
                                <span
                                    class="text-lg font-bold {{ $this->change >= 0 ? 'text-green-600' : 'text-red-600' }}">Rp
                                    {{ number_format($this->change, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex gap-3 mt-8">
                        <button wire:click="$set('showCheckoutModal', false)"
                            class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-3 rounded-xl transition">Batal</button>
                        <button wire:click="processCheckout"
                            class="flex-1 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 text-white font-bold py-3 rounded-xl shadow-lg transition">✓
                            Proses</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
