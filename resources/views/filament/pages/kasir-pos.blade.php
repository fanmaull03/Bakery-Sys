<x-filament-panels::page>
    <div x-init="$nextTick(() => $refs.searchInput?.focus())">

        {{-- Header Section --}}
        <div class="mb-4">
            <x-filament::section>
                <x-slot name="heading">
                    <div class="flex items-center gap-3">
                        <x-filament::icon icon="heroicon-o-shopping-cart" class="h-8 w-8 text-primary-600" />
                        <div>
                            <h2 class="text-xl font-bold">Point of Sales</h2>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Kasir: {{ auth()->user()->name }}</p>
                        </div>
                    </div>
                </x-slot>
                <x-slot name="headerEnd">
                    <div class="flex items-center gap-3">
                        <div class="text-right">
                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                {{ now()->translatedFormat('l, d F Y') }}</div>
                            <div class="text-lg font-bold" x-data x-init="setInterval(() => $el.textContent = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' }), 1000)">
                                {{ now()->format('H:i:s') }}
                            </div>
                        </div>

                        {{-- History Button --}}
                        <a href="/kasir/kasir-history">
                            <x-filament::button color="info" size="sm" tag="span">
                                <x-filament::icon icon="heroicon-o-clock" class="h-4 w-4" />
                                Riwayat
                            </x-filament::button>
                        </a>

                        {{-- Logout Button --}}
                        <form method="POST" action="{{ route('filament.kasir.auth.logout') }}">
                            @csrf
                            <x-filament::button type="submit" color="danger" size="sm">
                                <x-filament::icon icon="heroicon-o-arrow-right-on-rectangle" class="h-4 w-4" />
                                Logout
                            </x-filament::button>
                        </form>
                    </div>
                </x-slot>
            </x-filament::section>
        </div>

        {{-- Main Content Grid --}}
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">

            {{-- Left Side: Products List (2/3 width on LG screens) --}}
            <div class="lg:col-span-2">
                <x-filament::section>
                    <x-slot name="heading">
                        Daftar Produk
                    </x-slot>
                    <x-slot name="headerEnd">
                        <x-filament::badge>
                            {{ $this->products->count() }} Produk
                        </x-filament::badge>
                    </x-slot>

                    {{-- Search Bar --}}
                    <div class="mb-4">
                        <x-filament::input.wrapper>
                            <x-filament::input type="text" wire:model.live.debounce.300ms="search"
                                placeholder="Cari produk berdasarkan nama atau SKU..." x-ref="searchInput" />
                        </x-filament::input.wrapper>
                    </div>

                    {{-- Products Grid --}}
                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-3 xl:grid-cols-4"
                        wire:loading.class="opacity-50" wire:target="search">
                        @forelse ($this->products as $product)
                            <button type="button" wire:click="addToCart({{ $product->id }})"
                                wire:loading.attr="disabled" wire:target="addToCart({{ $product->id }})"
                                class="group flex flex-col overflow-hidden rounded-lg border bg-white shadow-sm transition hover:shadow-md hover:border-primary-500 active:scale-95 dark:border-gray-700 dark:bg-gray-800 disabled:opacity-50 disabled:cursor-not-allowed">

                                {{-- Product Image --}}
                                <div class="aspect-square w-full overflow-hidden bg-gray-100 dark:bg-gray-900">
                                    @if ($product->image)
                                        <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}"
                                            class="h-full w-full object-cover transition group-hover:scale-105">
                                    @else
                                        <div
                                            class="flex h-full w-full items-center justify-center text-4xl text-gray-400">
                                            🥐
                                        </div>
                                    @endif
                                </div>

                                {{-- Product Info --}}
                                <div class="flex flex-1 flex-col gap-2 p-3">
                                    <h3 class="line-clamp-2 text-sm font-semibold leading-tight">
                                        {{ $product->name }}
                                    </h3>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        SKU: {{ $product->sku }}
                                    </p>
                                    <div class="mt-auto flex items-center justify-between">
                                        <span class="text-sm font-bold text-primary-600 dark:text-primary-400">
                                            Rp {{ number_format($product->price, 0, ',', '.') }}
                                        </span>
                                        <x-filament::badge :color="$product->stock <= 5 ? 'danger' : 'success'" size="sm">
                                            {{ $product->stock }}
                                        </x-filament::badge>
                                    </div>
                                </div>
                            </button>
                        @empty
                            <div class="col-span-full py-12 text-center">
                                <x-filament::icon icon="heroicon-o-shopping-bag"
                                    class="mx-auto h-12 w-12 text-gray-400" />
                                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                    Tidak ada produk tersedia
                                </p>
                            </div>
                        @endforelse
                    </div>
                </x-filament::section>
            </div>

            {{-- Right Side: Cart (1/3 width on LG screens) --}}
            <div class="lg:col-span-1">
                <div class="lg:sticky lg:top-4">
                    <x-filament::section>
                        <x-slot name="heading">
                            Keranjang Belanja
                        </x-slot>
                        <x-slot name="headerEnd">
                            <x-filament::badge color="primary">
                                {{ count($cart) }} Item
                            </x-filament::badge>
                        </x-slot>

                        {{-- Cart Items --}}
                        <div class="mb-4 max-h-96 space-y-2 overflow-y-auto">
                            @forelse ($cart as $productId => $item)
                                <div class="rounded-lg border p-3 dark:border-gray-700">
                                    <div class="mb-2 flex items-start justify-between gap-2">
                                        <div class="flex-1 min-w-0">
                                            <h4 class="text-sm font-semibold leading-tight truncate">
                                                {{ $item['name'] }}
                                            </h4>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                                @ Rp {{ number_format($item['price'], 0, ',', '.') }}
                                            </p>
                                        </div>
                                        <x-filament::icon-button icon="heroicon-o-trash" color="danger" size="sm"
                                            wire:click="removeFromCart({{ $productId }})" tooltip="Hapus" />
                                    </div>

                                    {{-- Quantity Controls --}}
                                    <div class="flex items-center gap-2">
                                        <x-filament::icon-button icon="heroicon-o-minus" size="sm"
                                            wire:click="updateQuantity({{ $productId }}, {{ $item['quantity'] - 1 }})" />

                                        <div class="flex-1 text-center">
                                            <span class="text-sm font-semibold">
                                                {{ $item['quantity'] }}x
                                            </span>
                                        </div>

                                        <x-filament::icon-button icon="heroicon-o-plus" size="sm" color="primary"
                                            wire:click="updateQuantity({{ $productId }}, {{ $item['quantity'] + 1 }})" />

                                        <div class="text-right min-w-[80px]">
                                            <span class="text-sm font-bold">
                                                Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="py-8 text-center">
                                    <x-filament::icon icon="heroicon-o-shopping-cart"
                                        class="mx-auto h-8 w-8 text-gray-400" />
                                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                        Keranjang kosong
                                    </p>
                                </div>
                            @endforelse
                        </div>

                        {{-- Subtotal --}}
                        <div class="mb-3 rounded-lg bg-primary-50 p-3 dark:bg-primary-950">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-semibold">Subtotal</span>
                                <span class="text-xl font-bold text-primary-600 dark:text-primary-400">
                                    Rp {{ number_format($this->subtotal, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="space-y-2">
                            <x-filament::button wire:click="openCheckout" :disabled="empty($cart)" color="primary"
                                class="w-full">
                                <x-filament::icon icon="heroicon-o-credit-card" class="h-4 w-4" />
                                Bayar Sekarang
                            </x-filament::button>

                            <x-filament::button wire:click="clearCart" :disabled="empty($cart)" color="danger" outlined
                                class="w-full">
                                <x-filament::icon icon="heroicon-o-trash" class="h-4 w-4" />
                                Kosongkan Keranjang
                            </x-filament::button>
                        </div>
                    </x-filament::section>
                </div>
            </div>
        </div>

        {{-- Checkout Modal - Konfirmasi Pesanan --}}
        <x-filament::modal id="checkout-modal" width="2xl">
            <x-slot name="heading">
                <div class="flex items-center gap-2">
                    <x-filament::icon icon="heroicon-o-clipboard-document-list" class="h-6 w-6 text-primary-600" />
                    <span>Konfirmasi Pesanan</span>
                </div>
            </x-slot>

            <div class="space-y-4">
                {{-- Customer Name --}}
                <div>
                    <x-filament::input.wrapper>
                        <x-slot name="label">
                            Nama Pelanggan (Opsional)
                        </x-slot>
                        <x-filament::input type="text" wire:model="customer_name"
                            placeholder="Masukkan nama pelanggan" />
                    </x-filament::input.wrapper>
                </div>

                {{-- Payment Method --}}
                <div>
                    <x-filament::input.wrapper>
                        <x-slot name="label">
                            Metode Pembayaran
                        </x-slot>
                    </x-filament::input.wrapper>
                    <div class="mt-2 grid grid-cols-4 gap-2">
                        <x-filament::button size="sm" :color="$payment_method === 'cash' ? 'primary' : 'gray'" :outlined="$payment_method !== 'cash'"
                            wire:click="$set('payment_method', 'cash')">
                            💵 Tunai
                        </x-filament::button>
                        <x-filament::button size="sm" :color="$payment_method === 'debit' ? 'primary' : 'gray'" :outlined="$payment_method !== 'debit'"
                            wire:click="$set('payment_method', 'debit')">
                            💳 Debit
                        </x-filament::button>
                        <x-filament::button size="sm" :color="$payment_method === 'credit' ? 'primary' : 'gray'" :outlined="$payment_method !== 'credit'"
                            wire:click="$set('payment_method', 'credit')">
                            💳 Kredit
                        </x-filament::button>
                        <x-filament::button size="sm" :color="$payment_method === 'qris' ? 'primary' : 'gray'" :outlined="$payment_method !== 'qris'"
                            wire:click="$set('payment_method', 'qris')">
                            📱 QRIS
                        </x-filament::button>
                    </div>
                </div>

                {{-- Order Summary --}}
                <div class="rounded-lg border border-gray-200 dark:border-gray-700">
                    <div class="border-b border-gray-200 bg-gray-50 px-4 py-3 dark:border-gray-700 dark:bg-gray-800">
                        <h3 class="font-semibold">Ringkasan Pesanan</h3>
                    </div>
                    <div class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach ($cart as $productId => $item)
                            <div class="flex items-start justify-between gap-3 px-4 py-3">
                                <div class="flex-1">
                                    <h4 class="font-medium">{{ $item['name'] }}</h4>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">
                                        {{ $item['quantity'] }} x Rp {{ number_format($item['price'], 0, ',', '.') }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold">
                                        Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="border-t-2 border-gray-300 bg-gray-50 px-4 py-3 dark:border-gray-600 dark:bg-gray-800">
                        <div class="flex items-center justify-between">
                            <span class="text-lg font-bold">Total</span>
                            <span class="text-2xl font-bold text-primary-600 dark:text-primary-400">
                                Rp {{ number_format($this->subtotal, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Payment Amount --}}
                <div>
                    <x-filament::input.wrapper>
                        <x-slot name="label">
                            Jumlah Uang Dibayar
                        </x-slot>
                        <x-filament::input type="number" wire:model.live="payment_amount"
                            min="{{ $this->subtotal }}" step="1000" placeholder="0" />
                    </x-filament::input.wrapper>

                    {{-- Quick Amount Buttons --}}
                    <div class="mt-2 grid grid-cols-4 gap-2">
                        @foreach ([50000, 100000, 200000, 500000] as $amount)
                            <x-filament::button size="xs" color="gray" outlined
                                wire:click="$set('payment_amount', {{ $this->subtotal + $amount }})">
                                +{{ number_format($amount / 1000, 0) }}K
                            </x-filament::button>
                        @endforeach
                    </div>
                </div>

                {{-- Change Display --}}
                @if ($payment_amount)
                    <div
                        class="rounded-lg p-4 {{ $this->change >= 0 ? 'bg-success-50 dark:bg-success-950' : 'bg-danger-50 dark:bg-danger-950' }}">
                        <div class="flex items-center justify-between">
                            <span
                                class="font-semibold {{ $this->change >= 0 ? 'text-success-700 dark:text-success-300' : 'text-danger-700 dark:text-danger-300' }}">
                                Kembalian
                            </span>
                            <span
                                class="text-2xl font-bold {{ $this->change >= 0 ? 'text-success-600 dark:text-success-400' : 'text-danger-600 dark:text-danger-400' }}">
                                Rp {{ number_format(abs($this->change), 0, ',', '.') }}
                            </span>
                        </div>
                        @if ($this->change < 0)
                            <p class="mt-2 text-sm text-danger-600 dark:text-danger-400">
                                ⚠️ Uang yang dibayarkan kurang Rp {{ number_format(abs($this->change), 0, ',', '.') }}
                            </p>
                        @endif
                    </div>
                @endif
            </div>

            <x-slot name="footerActions">
                <x-filament::button color="gray" outlined x-on:click="close">
                    Batal
                </x-filament::button>

                <x-filament::button color="primary" wire:click="processCheckout" :disabled="$this->change < 0 || !$payment_amount">
                    <x-filament::icon icon="heroicon-o-check-circle" class="h-4 w-4" />
                    Konfirmasi & Bayar
                </x-filament::button>
            </x-slot>
        </x-filament::modal>
    </div>

    {{-- Keyboard Shortcuts & Notifications --}}
    @script
        <script>
            // Keyboard shortcuts
            document.addEventListener('keydown', function(e) {
                // F2 untuk fokus search
                if (e.key === 'F2') {
                    e.preventDefault();
                    const searchInput = document.querySelector(
                    'input[wire\\:model\\.live\\.debounce\\.300ms="search"]');
                    if (searchInput) {
                        searchInput.focus();
                        searchInput.select();
                    }
                }
            });

            // Custom lightweight notifications
            window.addEventListener('notify', event => {
                const {
                    type,
                    message
                } = event.detail[0];

                // Create toast element
                const toast = document.createElement('div');
                toast.className = `fixed bottom-4 right-4 px-4 py-3 rounded-lg shadow-lg text-white transform transition-all duration-300 z-50 ${
                    type === 'success' ? 'bg-green-500' : 
                    type === 'error' ? 'bg-red-500' : 
                    type === 'warning' ? 'bg-yellow-500' : 'bg-blue-500'
                }`;
                toast.textContent = message;
                toast.style.transform = 'translateX(400px)';

                document.body.appendChild(toast);

                // Animate in
                setTimeout(() => {
                    toast.style.transform = 'translateX(0)';
                }, 10);

                // Animate out and remove
                setTimeout(() => {
                    toast.style.transform = 'translateX(400px)';
                    setTimeout(() => toast.remove(), 300);
                }, 2000);
            });
        </script>
    @endscript

    {{-- Custom Styles untuk Panel Kasir --}}
    <style>
        /* Hide sidebar completely */
        .fi-sidebar,
        aside.fi-sidebar {
            display: none !important;
        }

        /* Hide topbar */
        .fi-topbar,
        header.fi-topbar {
            display: none !important;
        }

        /* Full width layout */
        .fi-body,
        .fi-main {
            margin: 0 !important;
            padding: 1rem !important;
            max-width: 100% !important;
        }

        @media (min-width: 1024px) {

            .fi-body,
            .fi-main {
                padding: 1.5rem !important;
            }
        }
    </style>
</x-filament-panels::page>
