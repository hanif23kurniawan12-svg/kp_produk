<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel artikel kesehatan.
     */
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete(); // Relasi ke penulis
            $table->string('title');                      // Judul artikel
            $table->string('slug')->unique();             // Slug untuk URL
            $table->text('excerpt')->nullable();          // Ringkasan artikel
            $table->longText('content');                  // Isi artikel lengkap
            $table->string('thumbnail')->nullable();      // Path gambar thumbnail
            $table->string('status')->default('draft');   // Status: draft / published
            $table->timestamp('published_at')->nullable(); // Tanggal publikasi
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
