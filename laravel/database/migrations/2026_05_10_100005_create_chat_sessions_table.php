<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel sesi chat customer service.
     */
    public function up(): void
    {
        Schema::create('chat_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); // Null jika tamu
            $table->string('guest_name')->nullable();     // Nama tamu (jika belum login)
            $table->string('guest_phone', 20)->nullable(); // HP tamu
            $table->string('token')->unique()->nullable(); // Token unik untuk sesi tamu
            $table->enum('topic', ['konsultasi', 'pemesanan', 'komplain', 'lainnya'])->default('lainnya');
            $table->enum('status', ['open', 'closed'])->default('open');
            $table->tinyInteger('rating')->nullable();    // Rating 1-5 setelah selesai
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_sessions');
    }
};
