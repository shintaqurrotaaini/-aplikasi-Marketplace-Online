<!DOCTYPE html>
<html lang="id">
<head> // buat halaman edit kategori di admin panel, dari index.blade.php
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori - Admin</title>
    <!-- Memuat CDN Tailwind CSS untuk styling UI -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

    <div class="flex h-screen">
        <!-- ==================== SIDEBAR ADMIN ==================== -->
        <div class="w-64 bg-slate-800 text-white flex flex-col p-5">
            <!-- Brand / Header Sidebar -->
            <h1 class="text-xl font-bold mb-8 text-emerald-400">Admin Panel</h1>
            
            <!-- Navigasi Utama Admin -->
            <nav class="space-y-3 flex-1">
                <a href="{{ route('admin.dashboard') }}" class="block py-2 px-4 rounded hover:bg-slate-700">Dashboard</a>
                <a href="{{ route('categories.index') }}" class="block py-2 px-4 rounded bg-slate-700 font-semibold">Kategori</a>
                <a href="{{ route('products.index') }}" class="block py-2 px-4 rounded hover:bg-slate-700">Produk</a>
                <a href="{{ route('admin.orders.index') }}" class="block py-2 px-4 rounded hover:bg-slate-700">Pesanan</a>
            </nav>
        </div>

        <!-- ==================== KONTEN FORM EDIT KATEGORI ==================== -->
        <div class="flex-1 p-8 overflow-y-auto">
            <div class="max-w-md bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                <!-- Judul Halaman Form Edit -->
                <h2 class="text-xl font-bold text-gray-800 mb-4">Edit Kategori</h2>

                <!-- Form untuk Memproses Update Data Kategori -->
                <!-- Mengirimkan HTTP POST yang diubah menjadi PUT lewat directive @method('PUT') -->
                <form action="{{ route('categories.update', $category->id) }}" method="POST">
                    <!-- Token Keamanan CSRF (Wajib di Laravel) -->
                    @csrf
                    
                    <!-- Directive Method PUT untuk Pengkinian Data (Update/RESTful API) -->
                    @method('PUT')

                    <!-- Input Nama Kategori -->
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Kategori</label>
                        <!-- Mengisi nilai input awal secara otomatis dari database ($category->name) -->
                        <input type="text" name="name" value="{{ old('name', $category->name) }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>

                    <!-- Tombol Aksi Form -->
                    <div class="flex items-center gap-3">
                        <!-- Tombol Submit untuk Eksekusi Perubahan -->
                        <button type="submit" class="bg-emerald-600 text-white font-bold px-4 py-2 rounded-lg hover:bg-emerald-500 transition text-sm">
                            Update Kategori
                        </button>
                        
                        <!-- Tombol Batal Mengembalikan ke Halaman Utama Kategori -->
                        <a href="{{ route('categories.index') }}" class="bg-gray-200 text-gray-700 font-bold px-4 py-2 rounded-lg hover:bg-gray-300 transition text-sm">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>