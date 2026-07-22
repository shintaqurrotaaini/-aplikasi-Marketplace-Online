<?php
// landing page untuk menampilkan katalog produk, detail produk, dan proses pemesanan dari pembeli
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    // Halaman Utama Katalog Produk (Tampilan Pembeli)
    public function index(Request $request)
    {
        $categories = Category::all();
        $query = Product::with('category');

        // Filter berdasarkan Kategori jika ada
        if ($request->has('category') && $request->category != '') {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Pencarian Produk
        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->latest()->get();

        return view('welcome', compact('products', 'categories'));
    }

    // Halaman Detail Produk
    public function show($slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();
        return view('product-detail', compact('product'));
    }

    // Proses Simpan Pesanan dari Pembeli
    public function storeOrder(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        // Validasi input termasuk Alamat Pembeli
        $request->validate([
            'customer_name'    => 'required|string|max:255',
            'customer_phone'   => 'required|string|max:20',
            'customer_address' => 'required|string',
            'quantity'         => 'required|integer|min:1|max:' . $product->stock,
        ]);

        $totalPrice = $product->price * $request->quantity;

        // Simpan Order ke Database
        Order::create([
            'product_id'       => $product->id,
            'customer_name'    => $request->customer_name,
            'customer_phone'   => $request->customer_phone,
            'customer_address' => $request->customer_address,
            'quantity'         => $request->quantity,
            'total_price'      => $totalPrice,
            'status'           => 'pending',
        ]);

        // Kurangi Stok Produk
        $product->decrement('stock', $request->quantity);

        return redirect()->route('home')->with('success', 'Pesanan berhasil dibuat! Admin akan segera menghubungi Anda.');
    }
}