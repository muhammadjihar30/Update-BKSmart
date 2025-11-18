<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Check if password_hash column exists and rename it to password
        if (Schema::hasColumn('users', 'password_hash') && !Schema::hasColumn('users', 'password')) {
            // Rename column using raw SQL
            DB::statement('ALTER TABLE `users` CHANGE `password_hash` `password` VARCHAR(255) NOT NULL');
        } elseif (!Schema::hasColumn('users', 'password')) {
            // If neither exists, add password column
            Schema::table('users', function (Blueprint $table) {
                $table->string('password')->after('email');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Rename back to password_hash if needed
        if (Schema::hasColumn('users', 'password') && !Schema::hasColumn('users', 'password_hash')) {
            DB::statement('ALTER TABLE `users` CHANGE `password` `password_hash` VARCHAR(255) NOT NULL');
        }
    }
};
