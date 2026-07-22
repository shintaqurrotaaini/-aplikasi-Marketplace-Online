<!DOCTYPE html>
<html lang="id">
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Masuk</title>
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
                <a href="{{ route('products.index') }}" class="block py-2 px-4 rounded hover:bg-slate-700">Produk</a>
                <a href="{{ route('admin.orders.index') }}" class="block py-2 px-4 rounded bg-slate-700 font-semibold">Pesanan</a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-8 overflow-y-auto">
            <h2 class="text-2xl font-bold mb-6 text-gray-800">Daftar Pesanan Masuk</h2>

            <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-200">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200 text-gray-600 text-sm">
                            <th class="p-4">Tanggal</th>
                            <th class="p-4">Nama Pembeli</th>
                            <th class="p-4">No. HP / WhatsApp</th>
                            <th class="p-4">Produk</th>
                            <th class="p-4">Jumlah</th>
                            <th class="p-4">Total Harga</th>
                            <th class="p-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-gray-700">
                        @forelse($orders as $order)
                        <tr>
                            <td class="p-4 text-sm text-gray-500">{{ $order->created_at->format('d M Y H:i') }}</td>
                            <td class="p-4 font-semibold">{{ $order->customer_name }}</td>
                            <td class="p-4">
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->customer_phone) }}" target="_blank" class="text-emerald-600 hover:underline font-semibold">
                                    {{ $order->customer_phone }} ↗
                                </a>
                            </td>
                            <td class="p-4">{{ $order->product->name ?? 'Produk Dihapus' }}</td>
                            <td class="p-4 font-bold">{{ $order->quantity }} pcs</td>
                            <td class="p-4 text-emerald-600 font-bold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                            <td class="p-4">
                                <span class="bg-yellow-100 text-yellow-800 text-xs px-2.5 py-1 rounded-full font-semibold capitalize">{{ $order->status }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="p-4 text-center text-gray-400">Belum ada pesanan masuk.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>