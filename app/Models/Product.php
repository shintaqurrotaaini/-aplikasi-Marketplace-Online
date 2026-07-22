<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $guarded = []; // mengatur atribut yang tidak dapat diisi secara massal, dalam hal ini tidak ada atribut yang dikecualikan

    // Relasi: Produk dimiliki oleh satu kategori
    public function category()
    {
        return $this->belongsTo(Category::class); // satu produk dimiliki oleh satu kategori relasi belongsTo digunakan untuk mendefinisikan relasi ini
    }

    // Relasi: Satu produk bisa ada di banyak order
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}