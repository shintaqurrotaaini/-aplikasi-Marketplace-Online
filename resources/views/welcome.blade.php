<!DOCTYPE html>
<html lang="id">
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marketplace Toko Online</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">

    <!-- Header Navbar -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-black text-emerald-600">Marketplace<span class="text-gray-800">ku</span></h1>
            
            <form action="{{ route('home') }}" method="GET" class="flex-1 max-w-md mx-4">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk..." class="w-full border border-gray-300 rounded-full px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </form>

            @if (Route::has('login')) 
                <div>
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="bg-slate-800 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-slate-700">Dashboard Admin</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-600 hover:text-emerald-600">Login Admin</a>
                    @endauth
                </div>
            @endif
        </div>
    </header>

    <!-- Content Main -->
    <main class="max-w-7xl mx-auto px-4 py-8">
        
        <!-- Pesan Sukses jika order berhasil -->
        @if(session('success'))
            <div class="bg-emerald-100 border border-emerald-400 text-emerald-700 px-4 py-3 rounded-xl mb-6">
                {{ session('success') }}
            </div>
        @endif

        <!-- Filter Kategori -->
        <div class="flex gap-2 overflow-x-auto pb-4 mb-6">
            <a href="{{ route('home') }}" class="px-4 py-2 rounded-full text-sm font-semibold whitespace-nowrap {{ !request('category') ? 'bg-emerald-600 text-white' : 'bg-white text-gray-600 border' }}">
                Semua Kategori
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('home', ['category' => $cat->slug]) }}" class="px-4 py-2 rounded-full text-sm font-semibold whitespace-nowrap {{ request('category') == $cat->slug ? 'bg-emerald-600 text-white' : 'bg-white text-gray-600 border' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>

        <!-- Grid Produk -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($products as $prod)
                <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm flex flex-col justify-between">
                    <div>
                        @if($prod->image)
                            <img src="{{ asset('storage/' . $prod->image) }}" class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-gray-100 flex items-center justify-center text-gray-400 text-sm">Tidak ada gambar</div>
                        @endif
                        <div class="p-4">
                            <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-2 py-1 rounded">{{ $prod->category->name ?? 'Umum' }}</span>
                            <h3 class="font-bold text-gray-900 mt-2 text-lg line-clamp-1">{{ $prod->name }}</h3>
                            <p class="text-sm text-gray-500 mt-1 line-clamp-2">{{ $prod->description ?? 'Tidak ada deskripsi.' }}</p>
                            <div class="mt-3 flex justify-between items-center">
                                <span class="text-lg font-black text-emerald-600">Rp {{ number_format($prod->price, 0, ',', '.') }}</span>
                                <span class="text-xs text-gray-400">Stok: {{ $prod->stock }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Aksi Kunjung Detail -->
                    <div class="p-4 bg-gray-50 border-t border-gray-100">
                        @if($prod->stock > 0)
                           <a href="{{ route('product.show', $prod->slug ?? $prod->id) }}" class="block w-full text-center bg-emerald-600 text-white text-xs font-bold rounded py-2 hover:bg-emerald-500 transition">
                            Lihat Detail / Beli
                            </a>
                        @else
                            <button disabled class="w-full bg-gray-300 text-gray-500 text-xs font-bold py-2 rounded cursor-not-allowed">Stok Habis</button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 text-gray-400">
                    <p class="text-lg">Tidak ada produk ditemukan.</p>
                </div>
            @endforelse
        </div>
    </main>

</body>
</html>