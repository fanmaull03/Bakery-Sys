<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BakerySys - Sistem Manajemen Toko Roti</title>
    <link rel="icon"
        href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🥐</text></svg>">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        .float-animation {
            animation: float 3s ease-in-out infinite;
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .slide-in-left {
            animation: slideInLeft 0.8s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .fade-in {
            animation: fadeIn 1s ease-in;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>

<body class="bg-gradient-to-br from-purple-50 via-white to-pink-50 min-h-screen">
    <!-- Navbar -->
    <nav class="bg-white shadow-lg">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="text-5xl">🥐</div>
                    <div>
                        <h1 class="text-2xl font-bold text-purple-600">BakerySys</h1>
                        <p class="text-xs text-gray-500">Sistem Manajemen Toko Roti</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-600">{{ now()->translatedFormat('l, d F Y') }}</span>
                    <span class="text-sm font-semibold text-purple-600 clock">{{ now()->format('H:i') }}</span>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="container mx-auto px-6 py-16">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <!-- Left Content -->
            <div class="slide-in-left">
                <h2 class="text-5xl font-bold text-gray-800 mb-4">
                    Selamat Datang di
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-pink-600">
                        BakerySys
                    </span>
                </h2>
                <p class="text-xl text-gray-600 mb-8">
                    Solusi lengkap untuk mengelola toko roti Anda dengan mudah dan efisien.
                    Dari produksi hingga penjualan, semua dalam satu sistem.
                </p>

                <div class="space-y-4">
                    <div class="flex items-center space-x-3">
                        <div class="bg-green-100 p-2 rounded-full">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7">
                                </path>
                            </svg>
                        </div>
                        <span class="text-gray-700">Manajemen Produksi & Inventory</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="bg-green-100 p-2 rounded-full">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7">
                                </path>
                            </svg>
                        </div>
                        <span class="text-gray-700">Point of Sales (POS) Real-time</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="bg-green-100 p-2 rounded-full">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7">
                                </path>
                            </svg>
                        </div>
                        <span class="text-gray-700">Laporan & Analytics Lengkap</span>
                    </div>
                </div>
            </div>

            <!-- Right Content - Floating Bread Icons -->
            <div class="relative h-96 fade-in">
                <div class="absolute top-0 right-0 text-9xl float-animation" style="animation-delay: 0s;">🥐</div>
                <div class="absolute bottom-0 left-0 text-7xl float-animation" style="animation-delay: 0.5s;">🥖</div>
                <div class="absolute top-1/3 left-1/3 text-8xl float-animation" style="animation-delay: 1s;">🍞</div>
                <div class="absolute bottom-1/4 right-1/4 text-6xl float-animation" style="animation-delay: 1.5s;">🥯
                </div>
            </div>
        </div>
    </div>

    <!-- Login Cards Section -->
    <div class="container mx-auto px-6 py-16">
        <h3 class="text-3xl font-bold text-center text-gray-800 mb-12">
            Pilih Role Anda untuk Masuk
        </h3>

        <div class="grid md:grid-cols-3 gap-8">
            <!-- Admin Card -->
            <div class="card-hover bg-white rounded-2xl shadow-xl p-8 text-center border-t-4 border-purple-500">
                <div class="text-6xl mb-4">👨‍💼</div>
                <h4 class="text-2xl font-bold text-gray-800 mb-3">Administrator</h4>
                <p class="text-gray-600 mb-6">
                    Kelola seluruh sistem, user, produk, dan laporan lengkap
                </p>
                <ul class="text-sm text-left text-gray-600 mb-6 space-y-2">
                    <li>✓ Dashboard Analytics</li>
                    <li>✓ Manajemen User & Role</li>
                    <li>✓ Produk & Recipe</li>
                    <li>✓ Laporan Lengkap</li>
                </ul>
                <a href="/admin/login"
                    class="block w-full bg-gradient-to-r from-purple-600 to-purple-700 text-white font-semibold py-3 px-6 rounded-lg hover:from-purple-700 hover:to-purple-800 transition duration-300 transform hover:scale-105">
                    Login sebagai Admin
                </a>
            </div>

            <!-- Kasir Card -->
            <div class="card-hover bg-white rounded-2xl shadow-xl p-8 text-center border-t-4 border-green-500">
                <div class="text-6xl mb-4">💰</div>
                <h4 class="text-2xl font-bold text-gray-800 mb-3">Kasir</h4>
                <p class="text-gray-600 mb-6">
                    Kelola transaksi penjualan dan layani pelanggan
                </p>
                <ul class="text-sm text-left text-gray-600 mb-6 space-y-2">
                    <li>✓ Point of Sales (POS)</li>
                    <li>✓ Transaksi Cepat</li>
                    <li>✓ Riwayat Penjualan</li>
                    <li>✓ Multiple Payment</li>
                </ul>
                <a href="/kasir/login"
                    class="block w-full bg-gradient-to-r from-green-600 to-green-700 text-white font-semibold py-3 px-6 rounded-lg hover:from-green-700 hover:to-green-800 transition duration-300 transform hover:scale-105">
                    Login sebagai Kasir
                </a>
            </div>

            <!-- Produksi Card -->
            <div class="card-hover bg-white rounded-2xl shadow-xl p-8 text-center border-t-4 border-orange-500">
                <div class="text-6xl mb-4">👨‍🍳</div>
                <h4 class="text-2xl font-bold text-gray-800 mb-3">Produksi</h4>
                <p class="text-gray-600 mb-6">
                    Kelola produksi roti dan manajemen bahan baku
                </p>
                <ul class="text-sm text-left text-gray-600 mb-6 space-y-2">
                    <li>✓ Produksi Roti</li>
                    <li>✓ Recipe Management</li>
                    <li>✓ Inventory Bahan</li>
                    <li>✓ Tracking Produksi</li>
                </ul>
                <a href="/produksi/login"
                    class="block w-full bg-gradient-to-r from-orange-600 to-orange-700 text-white font-semibold py-3 px-6 rounded-lg hover:from-orange-700 hover:to-orange-800 transition duration-300 transform hover:scale-105">
                    Login sebagai Produksi
                </a>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="container mx-auto px-6 py-16">
        <div class="bg-gradient-to-r from-purple-600 to-pink-600 rounded-3xl p-12 text-white text-center">
            <h3 class="text-3xl font-bold mb-6">Fitur Unggulan BakerySys</h3>
            <div class="grid md:grid-cols-4 gap-8 mt-8">
                <div>
                    <div class="text-5xl mb-3">📊</div>
                    <h5 class="font-semibold mb-2">Dashboard Analytics</h5>
                    <p class="text-sm opacity-90">Laporan real-time lengkap</p>
                </div>
                <div>
                    <div class="text-5xl mb-3">📦</div>
                    <h5 class="font-semibold mb-2">Inventory Auto</h5>
                    <p class="text-sm opacity-90">Stok update otomatis</p>
                </div>
                <div>
                    <div class="text-5xl mb-3">🔔</div>
                    <h5 class="font-semibold mb-2">Smart Alerts</h5>
                    <p class="text-sm opacity-90">Notifikasi stok menipis</p>
                </div>
                <div>
                    <div class="text-5xl mb-3">📱</div>
                    <h5 class="font-semibold mb-2">Responsive Design</h5>
                    <p class="text-sm opacity-90">Mobile & Desktop ready</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8">
        <div class="container mx-auto px-6 text-center">
            <div class="flex items-center justify-center space-x-3 mb-4">
                <div class="text-4xl">🥐</div>
                <h3 class="text-2xl font-bold">BakerySys</h3>
            </div>
            <p class="text-gray-400 mb-2">Sistem Manajemen Toko Roti Terpadu</p>
            <p class="text-sm text-gray-500">© {{ now()->year }} BakerySys. All rights reserved.</p>
        </div>
    </footer>

    <!-- Real-time Clock Script -->
    <script>
        function updateClock() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit'
            });
            const clockElements = document.querySelectorAll('.clock');
            clockElements.forEach(el => el.textContent = timeString);
        }

        setInterval(updateClock, 1000);
        updateClock();
    </script>
</body>

</html>
