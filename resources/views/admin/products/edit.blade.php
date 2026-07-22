<!DOCTYPE html>
<html lang="id">
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-2xl mx-auto bg-white p-6 rounded-xl shadow-sm border border-gray-200">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Edit Produk</h2>

        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-semibold mb-1">Nama Produk</label>
                <input type="text" name="name" value="{{ $product->name }}" required class="w-full border rounded-lg px-4 py-2">
            </div>

            <div>
                <label class="block font-semibold mb-1">Kategori</label>
                <select name="category_id" required class="w-full border rounded-lg px-4 py-2">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold mb-1">Harga (Rp)</label>
                    <input type="number" name="price" value="{{ $product->price }}" required class="w-full border rounded-lg px-4 py-2">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Stok</label>
                    <input type="number" name="stock" value="{{ $product->stock }}" required class="w-full border rounded-lg px-4 py-2">
                </div>
            </div>

            <div>
                <label class="block font-semibold mb-1">Deskripsi Produk</label>
                <textarea name="description" rows="3" class="w-full border rounded-lg px-4 py-2">{{ $product->description }}</textarea>
            </div>

            <div>
                <label class="block font-semibold mb-1">Ganti Gambar (Opsional)</label>
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" class="w-20 h-20 object-cover rounded-lg mb-2">
                @endif
                <input type="file" name="image" accept="image/*" class="w-full border rounded-lg px-4 py-2">
            </div>

            <div class="flex justify-between items-center pt-4">
                <a href="{{ route('products.index') }}" class="text-gray-500 hover:underline">Batal</a>
                <button type="submit" class="bg-emerald-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-emerald-500">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</body>
</html>