<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AdminOrderController;

// Model di-import untuk mengambil hitungan jumlah data dashboard
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;

// --- RUTE UNTUK PEMBELI (PUBLIC) ---
Route::get('/', [FrontController::class, 'index'])->name('home');
Route::get('/product/{slug}', [FrontController::class, 'show'])->name('product.show'); // rute untuk menampilkan detail produk berdasarkan slug 
Route::post('/checkout/{id}', [FrontController::class, 'storeOrder'])->name('checkout.store');

// --- RUTE UNTUK ADMIN (DIPROTEKSI MIDDLEWARE ADMIN) ---
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    
    // Dashboard Admin (Menghitung Total Kategori, Produk, dan Pesanan)
    Route::get('/dashboard', function () {
        $totalCategories = Category::count();
        $totalProducts   = Product::count();
        $totalOrders     = Order::count();

        return view('admin.dashboard', compact('totalCategories', 'totalProducts', 'totalOrders'));
    })->name('admin.dashboard');

    // CRUD Kategori
    Route::resource('categories', CategoryController::class);

    // CRUD Produk & Tambah Stok
    Route::resource('products', ProductController::class);
    Route::post('products/{id}/add-stock', [ProductController::class, 'addStock'])->name('products.addStock');

    // Kelola Pesanan/Order Masuk
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('admin.orders.index');
});

// Load Rute Auth Bawaan (Breeze/Laravel UI jika ada)
// require __DIR__.'/auth.php';

// RUTE LOGIN & LOGOUT ADMIN
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (\Illuminate\Http\Request $request) {
    $credentials = $request->validate([
        'email'    => 'required|email',
        'password' => 'required',
    ]);

    if (auth()->attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->intended('/admin/dashboard');
    }

    return back()->withErrors(['email' => 'Email atau password salah.']);
});

Route::post('/logout', function (\Illuminate\Http\Request $request) {
    auth()->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');