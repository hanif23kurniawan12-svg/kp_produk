<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel pesan chat.
     */
    public function up(): void
    {
        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('chat_sessions')->onDelete('cascade');
            $table->enum('sender_type', ['user', 'guest', 'admin']); // Pengirim pesan
            $table->text('message');                                   // Isi pesan
            $table->string('attachment_path')->nullable();             // Path lampiran gambar
            $table->boolean('is_read')->default(false);               // Status baca
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_messages');
    }
};
