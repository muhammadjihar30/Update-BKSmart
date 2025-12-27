<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_konseling', function (Blueprint $table) {
            $table->id('riwayat_id');
            $table->foreignId('booking_id')->unique()->constrained('booking_konseling', 'booking_id')->onDelete('cascade');
            $table->foreignId('siswa_id')->constrained('siswa', 'siswa_id')->onDelete('cascade');
            $table->foreignId('guru_id')->constrained('guru_bk', 'guru_id')->onDelete('cascade');
            $table->dateTime('tanggal_konseling');
            $table->integer('durasi_menit')->nullable();
            $table->text('diagnosa')->nullable();
            $table->text('intervensi');
            $table->text('hasil_konseling')->nullable();
            $table->text('rekomendasi')->nullable();
            $table->text('tindak_lanjut')->nullable();
            $table->boolean('perlu_rujukan')->default(false);
            $table->string('rujukan_ke', 100)->nullable();
            $table->enum('tingkat_keberhasilan', ['1', '2', '3', '4', '5'])->nullable();
            $table->text('catatan_rahasia')->nullable();
            $table->string('lampiran', 255)->nullable();
            $table->timestamps();
            
            $table->index('guru_id'); // Foreign key index
            $table->index('siswa_id', 'idx_siswa');
            $table->index('tanggal_konseling', 'idx_tanggal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_konseling');
    }
};

