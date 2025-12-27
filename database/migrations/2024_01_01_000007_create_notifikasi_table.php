<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifikasi', function (Blueprint $table) {
            $table->id('notifikasi_id');
            $table->foreignId('user_id')->constrained('users', 'user_id')->onDelete('cascade');
            $table->foreignId('booking_id')->nullable()->constrained('booking_konseling', 'booking_id')->onDelete('set null');
            $table->enum('tipe', ['reminder', 'confirmation', 'cancellation', 'update', 'system']);
            $table->string('judul', 200);
            $table->text('pesan');
            $table->enum('channel', ['email', 'whatsapp', 'in_app']);
            $table->enum('status_kirim', ['pending', 'sent', 'failed'])->default('pending');
            $table->dateTime('waktu_kirim')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamp('created_at')->useCurrent();
            
            $table->index('booking_id'); // Foreign key index
            $table->index('user_id', 'idx_user');
            $table->index('status_kirim', 'idx_status');
            $table->index('is_read', 'idx_is_read');
            $table->index(['user_id', 'is_read'], 'idx_notif_user_read');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasi');
    }
};

