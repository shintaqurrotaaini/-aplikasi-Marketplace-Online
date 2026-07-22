<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations. (membuat tabel di database)
     */
    public function up(): void
{
    // membuat tabel categories dengan kolom id, name, slug, creted_at, dan updated_at 
    Schema::create('categories', function (Blueprint $table) {
        $table->id(); // kolom id sebagai primary key
        $table->string('name'); // kolom nama tipe data string
        $table->string('slug')->unique(); // kolom slug untuk menyimpan url, harus unik / tidak boleh sama dengan slug yang lain
        $table->timestamps(); // kolom created_at dan updated_at untuk mencatat waktu pembuatan dan update data, otomatis diisi oleh laravel
    });
}

    /**
     * Reverse the migrations. (membalikkan proses migrasi, menghapus tabel di database)
     */
    public function down(): void
    {
        Schema::dropIfExists('categories'); // menghapus tabel categories jika ada
    }
};
