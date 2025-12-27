<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('siswa', function (Blueprint $table) {
            $table->id('siswa_id');
            $table->foreignId('user_id')->unique()->constrained('users', 'user_id')->onDelete('cascade');
            $table->string('nis', 20)->unique();
            $table->string('nama_lengkap', 100);
            $table->string('kelas', 10);
            $table->string('jurusan', 50)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->text('alamat')->nullable();
            $table->string('nama_wali', 100)->nullable();
            $table->string('telepon_wali', 20)->nullable();
            $table->string('foto_profil', 255)->nullable();
            $table->timestamps();
            
            $table->index('nis', 'idx_nis');
            $table->index('kelas', 'idx_kelas');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('siswa');
    }
};

