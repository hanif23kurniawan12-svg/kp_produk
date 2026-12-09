<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel produk apotek.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('name');                        // Nama produk
            $table->string('slug')->unique();              // Slug untuk URL
            $table->decimal('price', 12, 2)->default(0);  // Harga produk
            $table->integer('stock')->default(0);          // Stok produk
            $table->text('description')->nullable();       // Deskripsi produk
            $table->string('image')->nullable();           // Path gambar utama
            $table->boolean('is_active')->default(true);  // Status aktif/nonaktif
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
