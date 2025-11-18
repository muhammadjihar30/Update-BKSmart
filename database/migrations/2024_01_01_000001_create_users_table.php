<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id('user_id');
                $table->string('username', 50)->unique();
                $table->string('email', 100)->unique();
                $table->string('password');
                $table->enum('role', ['siswa', 'guru_bk', 'admin']);
                $table->string('phone_number', 20)->nullable();
                $table->boolean('is_active')->default(true);
                $table->dateTime('last_login')->nullable();
                $table->timestamps();
                
                $table->index('email');
                $table->index('role');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};

