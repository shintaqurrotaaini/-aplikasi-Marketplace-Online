<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Relasi: Order terhubung ke satu produk
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    protected $fillable = [
    'product_id', // id produk yang dibeli
    'customer_name', // nama pembeli
    'customer_phone', // nomor telepon pembeli
    'customer_address', // alamat pelanggan yang memesan produk
    'quantity', // jumlah produk yang dipesan
    'total_price', // harga total dari produk yang dipesan
    'status', // status pesanan
];
}
