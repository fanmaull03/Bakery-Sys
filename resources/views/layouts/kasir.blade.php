<!DOCTYPE html>
<html lang="id" class="h-full bg-emerald-50">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Kasir | Bakery POS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .glass {
            backdrop-filter: blur(8px);
            background: linear-gradient(135deg, rgba(16, 185, 129, .85), rgba(20, 184, 166, .85));
        }

        .toast-enter {
            animation: toast-in .35s ease;
        }

        @keyframes toast-in {
            from {
                transform: translateX(1rem);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        .scrollbar::-webkit-scrollbar-track {
            background: #e2e8f0;
            border-radius: 10px;
        }

        .scrollbar::-webkit-scrollbar-thumb {
            background: #10b981;
            border-radius: 10px;
        }

        .scrollbar::-webkit-scrollbar-thumb:hover {
            background: #059669;
        }
    </style>
</head>

<body class="h-full flex flex-col text-gray-800">
    <!-- Top Bar -->
    <header class="glass text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl bg-white/20 flex items-center justify-center text-2xl">🥐</div>
                <div>
                    <h1 class="text-xl font-bold tracking-wide">Bakery POS</h1>
                    <p class="text-emerald-100 text-xs">Transaksi cepat & akurat</p>
                </div>
            </div>
            <div class="flex items-center gap-6">
                <div class="text-right hidden sm:block">
                    <p id="kasir-date" class="text-xs text-emerald-100"></p>
                    <p id="kasir-clock" class="text-lg font-bold"></p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="bg-white/20 px-3 py-2 rounded-lg text-sm font-medium">Kasir: {{ auth()->user()->name }}
                    </div>
                    <form method="POST" action="{{ route('filament.kasir.auth.logout') }}" class="m-0 p-0">
                        @csrf
                        <button
                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow focus:outline-none focus:ring-2 focus:ring-red-300">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- Content -->
    <main class="flex-1 max-w-7xl mx-auto w-full px-4 sm:px-6 py-6">
        @yield('content')
    </main>

    <footer class="text-center text-xs py-4 text-gray-500">
        &copy; {{ date('Y') }} Bakery POS. All rights reserved.
    </footer>

    <!-- Toast Container -->
    <div id="toast-container" class="fixed top-20 right-4 space-y-3 z-50 w-72"></div>

    <script>
        // Clock & Date
        function updateClock() {
            const now = new Date();
            const dateEl = document.getElementById('kasir-date');
            const clockEl = document.getElementById('kasir-clock');
            if (dateEl) dateEl.textContent = now.toLocaleDateString('id-ID', {
                day: '2-digit',
                month: 'long',
                year: 'numeric'
            });
            if (clockEl) clockEl.textContent = now.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit'
            });
        }
        setInterval(updateClock, 1000);
        updateClock();

        // Simple toast system
        window.addEventListener('kasir-toast', (e) => {
            const {
                type,
                message
            } = e.detail;
            const container = document.getElementById('toast-container');
            const div = document.createElement('div');
            const colors = {
                success: 'bg-emerald-500',
                danger: 'bg-red-500',
                warning: 'bg-yellow-500',
                info: 'bg-blue-500'
            };
            div.className =
                `${colors[type]||colors.info} toast-enter text-white px-4 py-3 rounded-lg shadow flex items-start gap-3`;
            div.innerHTML =
                `<span class="text-lg">${type==='danger'?'❌':type==='success'?'✅':type==='warning'?'⚠️':'ℹ️'}</span><div class="text-sm leading-snug">${message}</div>`;
            container.appendChild(div);
            setTimeout(() => {
                div.classList.add('opacity-0', 'transition');
                setTimeout(() => div.remove(), 400);
            }, 4000);
        });
    </script>
    @livewireScripts
</body>

</html>
