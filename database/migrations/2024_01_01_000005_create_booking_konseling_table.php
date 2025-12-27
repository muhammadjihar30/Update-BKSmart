<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_konseling', function (Blueprint $table) {
            $table->id('booking_id');
            $table->foreignId('jadwal_id')->constrained('jadwal_tersedia', 'jadwal_id')->onDelete('cascade');
            $table->foreignId('siswa_id')->constrained('siswa', 'siswa_id')->onDelete('cascade');
            $table->foreignId('guru_id')->constrained('guru_bk', 'guru_id')->onDelete('cascade');
            $table->date('tanggal_booking');
            $table->time('waktu_mulai');
            $table->time('waktu_selesai');
            $table->enum('status', ['pending', 'confirmed', 'completed', 'cancelled', 'no_show'])->default('pending');
            $table->enum('jenis_masalah', ['akademik', 'pribadi', 'sosial', 'karir', 'lainnya']);
            $table->text('deskripsi_masalah')->nullable();
            $table->enum('tingkat_prioritas', ['rendah', 'sedang', 'tinggi', 'urgent'])->default('sedang');
            $table->text('alasan_pembatalan')->nullable();
            $table->timestamps();
            
            $table->index('jadwal_id'); // Foreign key index
            $table->index('siswa_id', 'idx_siswa');
            $table->index('guru_id', 'idx_guru');
            $table->index('tanggal_booking', 'idx_tanggal');
            $table->index('status', 'idx_status');
            $table->index(['tanggal_booking', 'status'], 'idx_booking_tanggal_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_konseling');
    }
};

