<!DOCTYPE html>
<html lang="id">
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori</title>
    <!-- Memuat CDN Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- ==================== SIDEBAR ADMIN ==================== -->
        <div class="w-64 bg-slate-800 text-white flex flex-col p-5">
            <h1 class="text-xl font-bold mb-8 text-emerald-400">Admin Panel</h1>
            <!-- Navigasi Menu Admin -->
            <nav class="space-y-3 flex-1">
                <a href="{{ route('admin.dashboard') }}" class="block py-2 px-4 rounded hover:bg-slate-700">Dashboard</a>
                <a href="{{ route('categories.index') }}" class="block py-2 px-4 rounded bg-slate-700 font-semibold">Kategori</a>
                <a href="{{ route('products.index') }}" class="block py-2 px-4 rounded hover:bg-slate-700">Produk</a>
                <a href="{{ route('admin.orders.index') }}" class="block py-2 px-4 rounded hover:bg-slate-700">Pesanan</a>
            </nav>
        </div>

        <!-- ==================== KONTEN UTAMA ==================== -->
        <div class="flex-1 p-8 overflow-y-auto">
            <h2 class="text-2xl font-bold mb-6 text-gray-800">Daftar Kategori</h2>

            <!-- Pesan Notifikasi Sukses Berhasil Tambah/Edit/Hapus -->
            @if(session('success'))
                <div class="bg-emerald-100 border border-emerald-400 text-emerald-700 px-4 py-3 rounded-lg mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Form Tambah Kategori Baru (CREATE / ADD) -->
            <div class="bg-white p-6 rounded-xl shadow-sm mb-6 border border-gray-200">
                <form action="{{ route('categories.store') }}" method="POST" class="flex gap-4">
                    @csrf
                    <input type="text" name="name" placeholder="Nama Kategori Baru..." required class="flex-1 border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <button type="submit" class="bg-emerald-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-emerald-500 transition">+ Tambah</button>
                </form>
            </div>

            <!-- Tabel Data Kategori (READ, EDIT, DELETE) -->
            <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-200">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200 text-gray-600 text-sm">
                            <th class="p-4">No</th>
                            <th class="p-4">Nama Kategori</th>
                            <th class="p-4">Kategori</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-gray-700">
                        @forelse($categories as $index => $cat)
                        <tr>
                            <td class="p-4">{{ $index + 1 }}</td>
                            <td class="p-4 font-semibold">{{ $cat->name }}</td>
                            <td class="p-4 text-gray-400">{{ $cat->slug }}</td>
                            <td class="p-4 text-center flex items-center justify-center gap-3">
                                <!-- Tombol EDIT (Mengarahkan ke halaman form edit kategori) -->
                                <a href="{{ route('categories.edit', $cat->id) }}" class="text-amber-600 hover:underline text-sm font-semibold">
                                    Edit
                                </a>

                                <!-- Form Tombol HAPUS (DELETE) -->
                                <form action="{{ route('categories.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Yakin hapus kategori ini?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline text-sm font-semibold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="p-4 text-center text-gray-400">Belum ada kategori.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>