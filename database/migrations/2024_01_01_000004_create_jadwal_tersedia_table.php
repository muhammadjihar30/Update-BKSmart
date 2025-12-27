<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_tersedia', function (Blueprint $table) {
            $table->id('jadwal_id');
            $table->foreignId('guru_id')->constrained('guru_bk', 'guru_id')->onDelete('cascade');
            $table->date('tanggal');
            $table->time('waktu_mulai');
            $table->time('waktu_selesai');
            $table->integer('kuota')->default(1);
            $table->integer('terisi')->default(0);
            $table->string('lokasi', 100)->nullable();
            $table->enum('tipe_konseling', ['individu', 'kelompok', 'online'])->default('individu');
            $table->text('catatan')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index('tanggal', 'idx_tanggal');
            $table->index(['guru_id', 'tanggal'], 'idx_guru_tanggal');
            $table->index(['guru_id', 'tanggal', 'is_active'], 'idx_jadwal_guru_tanggal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_tersedia');
    }
};

