<!DOCTYPE html>
<html lang="id">
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-slate-800 text-white flex flex-col p-5">
            <h1 class="text-xl font-bold mb-8 text-emerald-400">Admin Panel</h1>
            <nav class="space-y-3 flex-1">
                <a href="{{ route('admin.dashboard') }}" class="block py-2 px-4 rounded hover:bg-slate-700">Dashboard</a>
                <a href="{{ route('categories.index') }}" class="block py-2 px-4 rounded hover:bg-slate-700">Kategori</a>
                <a href="{{ route('products.index') }}" class="block py-2 px-4 rounded bg-slate-700 font-semibold">Produk</a>
                <a href="{{ route('admin.orders.index') }}" class="block py-2 px-4 rounded hover:bg-slate-700">Pesanan</a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-8 overflow-y-auto">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Daftar Produk</h2>
                <a href="{{ route('products.create') }}" class="bg-emerald-600 text-white px-5 py-2 rounded-lg font-bold hover:bg-emerald-500">+ Tambah Produk</a>
            </div>

            <!-- Tabel Data Produk -->
            <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-200">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200 text-gray-600 text-sm">
                            <th class="p-4">Gambar</th>
                            <th class="p-4">Nama Produk</th>
                            <th class="p-4">Kategori</th>
                            <th class="p-4">Harga</th>
                            <th class="p-4">Stok</th>
                            <th class="p-4 text-center">Tambah Stok</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-gray-700">
                        @forelse($products as $prod)
                        <tr>
                            <td class="p-4">
                                @if($prod->image)
                                    <img src="{{ asset('storage/' . $prod->image) }}" class="w-12 h-12 object-cover rounded-lg"> 
                                @else
                                    <div class="w-12 h-12 bg-gray-200 rounded-lg flex items-center justify-center text-xs text-gray-400">No Image</div>
                                @endif
                            </td>
                            <td class="p-4 font-semibold">{{ $prod->name }}</td> 
                            <td class="p-4"><span class="bg-emerald-100 text-emerald-800 text-xs px-2 py-1 rounded font-semibold">{{ $prod->category->name ?? 'Uncategorized' }}</span></td> 
                            <td class="p-4">Rp {{ number_format($prod->price, 0, ',', '.') }}</td> 
                            <td class="p-4 font-bold">{{ $prod->stock }}</td> 
                            
                            <!-- Form Tambah Stok -->
                            <td class="p-4 text-center">
                                <form action="{{ route('products.addStock', $prod->id) }}" method="POST" class="flex gap-2 justify-center">
                                    @csrf
                                    <input type="number" name="additional_stock" min="1" placeholder="+ Stok" required class="w-20 border rounded px-2 py-1 text-sm">
                                    <button type="submit" class="bg-blue-600 text-white px-3 py-1 rounded text-xs font-bold hover:bg-blue-500">Tambah</button>
                                </form>
                            </td>

                            <!-- Kolom Aksi (Edit & Hapus) -->
                            <td class="p-4 text-center">
                                <div class="flex items-center justify-center gap-3">
                                    <a href="{{ route('products.edit', $prod->id) }}" class="text-blue-600 hover:underline text-sm font-semibold">Edit</a>
                                    
                                    <form action="{{ route('products.destroy', $prod->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline text-sm font-semibold">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="p-4 text-center text-gray-400">Belum ada produk.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>