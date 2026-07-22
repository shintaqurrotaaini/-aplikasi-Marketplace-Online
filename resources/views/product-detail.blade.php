<!DOCTYPE html>
<html lang="id">
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} - Detail Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">

    <!-- Header Navbar -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('home') }}" class="text-2xl font-black text-emerald-600">Marketplace<span class="text-gray-800">ku</span></a>
            <a href="{{ route('home') }}" class="text-sm font-semibold text-gray-600 hover:text-emerald-600">&larr; Kembali ke Katalog</a>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 py-8">
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm grid grid-cols-1 md:grid-cols-2 gap-8 p-6">
            
            <!-- Kolom Kiri: Foto & Detail Produk -->
            <div>
                @if($product->image) 
                    <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-80 object-cover rounded-xl border border-gray-100">
                @else
                    <div class="w-full h-80 bg-gray-100 flex items-center justify-center text-gray-400 rounded-xl">Tidak ada gambar</div>
                @endif

                <div class="mt-4">
                    <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-full">{{ $product->category->name ?? 'Umum' }}</span> 
                    <h1 class="text-2xl font-bold text-gray-900 mt-2">{{ $product->name }}</h1>
                    <p class="text-2xl font-black text-emerald-600 mt-2">Rp {{ number_format($product->price, 0, ',', '.') }}</p> 
                    
                    <div class="mt-4 border-t pt-4">
                        <h3 class="text-sm font-bold text-gray-700">Deskripsi Produk:</h3> 
                        <p class="text-sm text-gray-600 mt-1 leading-relaxed">{{ $product->description ?? 'Tidak ada deskripsi.' }}</p>
                    </div>

                    <div class="mt-4 text-xs text-gray-500">
                        Sisa Stok: <span class="font-bold text-gray-800">{{ $product->stock }} pcs</span> 
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Form Pemesanan -->
            <div class="bg-gray-50 p-6 rounded-xl border border-gray-100 flex flex-col justify-between">
                <div>
                    <h2 class="text-lg font-bold text-gray-900 border-b pb-3 mb-4">Form Pemesanan</h2>
                    
                    @if($product->stock > 0)
                        <form action="{{ route('checkout.store', $product->id) }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                                <input type="text" name="customer_name" placeholder="Masukkan nama Anda" required class="w-full text-sm border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Nomor HP / WhatsApp</label>
                                <input type="text" name="customer_phone" placeholder="Contoh: 08123456789" required class="w-full text-sm border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Alamat Lengkap Pengiriman</label>
                                <textarea name="customer_address" placeholder="Jalan, No. Rumah, Kecamatan, Kota" required rows="3" class="w-full text-sm border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:outline-none resize-none"></textarea>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Jumlah Pesanan</label>
                                <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" required class="w-full text-sm border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                            </div>

                            <button type="submit" class="w-full bg-emerald-600 text-white font-bold text-sm py-3 rounded-lg hover:bg-emerald-500 shadow-md transition mt-2">
                                Beli Sekarang
                            </button>
                        </form>
                    @else
                        <div class="text-center py-8 text-gray-400">
                            <p class="font-semibold">Maaf, stok produk ini telah habis.</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </main>

</body>
</html>