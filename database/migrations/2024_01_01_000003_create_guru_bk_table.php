<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guru_bk', function (Blueprint $table) {
            $table->id('guru_id');
            $table->foreignId('user_id')->unique()->constrained('users', 'user_id')->onDelete('cascade');
            $table->string('nip', 20)->unique();
            $table->string('nama_lengkap', 100);
            $table->string('spesialisasi', 100)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->text('alamat')->nullable();
            $table->string('foto_profil', 255)->nullable();
            $table->text('bio')->nullable();
            $table->boolean('is_available')->default(true);
            $table->timestamps();
            
            $table->index('nip');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guru_bk');
    }
};

