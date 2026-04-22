<x-filament-panels::page>
    <div class="space-y-4">
        {{-- Header Info --}}
        <x-filament::section>
            <x-slot name="heading">
                <div class="flex items-center gap-3">
                    <x-filament::icon icon="heroicon-o-clock" class="h-8 w-8 text-primary-600" />
                    <div>
                        <h2 class="text-xl font-bold">Riwayat Transaksi</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Kasir: {{ auth()->user()->name }}</p>
                    </div>
                </div>
            </x-slot>
            <x-slot name="headerEnd">
                <div class="flex items-center gap-3">
                    <div class="text-right">
                        <div class="text-xs text-gray-500 dark:text-gray-400">
                            {{ now()->translatedFormat('l, d F Y') }}
                        </div>
                        <div class="text-lg font-bold">
                            {{ now()->format('H:i:s') }}
                        </div>
                    </div>

                    {{-- Back to POS Button --}}
                    <a href="/kasir/dashboard">
                        <x-filament::button color="primary" size="sm" tag="span">
                            <x-filament::icon icon="heroicon-o-arrow-left" class="h-4 w-4" />
                            Kembali ke Kasir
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

        {{-- Table --}}
        {{ $this->table }}
    </div>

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
