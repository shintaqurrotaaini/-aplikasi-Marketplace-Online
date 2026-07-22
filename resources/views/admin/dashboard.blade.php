<!DOCTYPE html>
<html lang="id">
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <!-- Memuat Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <div class="flex h-screen">
        <!-- ==================== SIDEBAR ADMIN ==================== -->
        <div class="w-64 bg-slate-800 text-white flex flex-col p-5">
            <!-- Header Brand Admin Panel -->
            <h1 class="text-xl font-bold mb-8 text-emerald-400">Admin Panel</h1>
            
            <!-- Menu Navigasi Utama Admin -->
            <nav class="space-y-3 flex-1">
                <a href="{{ route('admin.dashboard') }}" class="block py-2 px-4 rounded bg-slate-700 font-semibold">Dashboard</a> 
                <a href="{{ route('categories.index') }}" class="block py-2 px-4 rounded hover:bg-slate-700">Kategori</a>
                <a href="{{ route('products.index') }}" class="block py-2 px-4 rounded hover:bg-slate-700">Produk</a>
                <a href="{{ route('admin.orders.index') }}" class="block py-2 px-4 rounded hover:bg-slate-700">Pesanan</a>
            </nav>

            <!-- Area Akses Toko & Logout (Bagian Bawah Sidebar) -->
            <div class="space-y-2 pt-4 border-t border-slate-700">
                <!-- Tombol Navigasi ke Landing Page Utama Toko -->
                <a href="{{ route('home') }}" target="_blank" class="block py-2 px-4 bg-emerald-600 rounded text-center text-sm font-bold hover:bg-emerald-500 transition">
                    Lihat Toko ↗
                </a>

                <!-- Form untuk Memproses Akun Logout Admin -->
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full py-2 px-4 bg-red-600/20 text-red-400 rounded text-center text-sm font-bold hover:bg-red-600 hover:text-white transition flex items-center justify-center gap-2">
                        🚪 Logout
                    </button>
                </form>
            </div>
        </div>

        <!-- ==================== KONTEN UTAMA DASHBOARD ==================== -->
        <div class="flex-1 p-8 overflow-y-auto">
            <!-- Header Ucapan Selamat Datang -->
            <h2 class="text-2xl font-bold mb-6 text-gray-800">Selamat Datang, Admin! 👋</h2>
            
            <!-- Grid Ringkasan Navigasi Cepat Dashboard -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <!-- Card 1: Akses Kelola Kategori -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <p class="text-gray-500 text-sm font-medium">Total Kategori</p>
                    <h3 class="text-3xl font-bold text-gray-800 my-2">{{ $totalCategories }}</h3>
                    <a href="{{ route('categories.index') }}" class="inline-block text-emerald-600 font-bold hover:underline text-sm">
                        Lihat Kategori &rarr; 
                    </a>
                </div>

                <!-- Card 2: Akses Kelola Produk -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <p class="text-gray-500 text-sm font-medium">Total Produk</p>
                    <h3 class="text-3xl font-bold text-gray-800 my-2">{{ $totalProducts }}</h3>
                    <a href="{{ route('products.index') }}" class="inline-block text-emerald-600 font-bold hover:underline text-sm">
                        Lihat Produk &rarr;
                    </a>
                </div>

                <!-- Card 3: Akses Kelola Pesanan Masuk -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <p class="text-gray-500 text-sm font-medium">Pesanan Masuk</p>
                    <h3 class="text-3xl font-bold text-gray-800 my-2">{{ $totalOrders }}</h3>
                    <a href="{{ route('admin.orders.index') }}" class="inline-block text-emerald-600 font-bold hover:underline text-sm">
                        Lihat Pesanan &rarr;
                    </a>
                </div>

            </div>
        </div>
    </div>

</body>
</html>