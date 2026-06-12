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
        // Add 'staff' to the role enum (safe - skip if already has staff)
        try {
            $column = DB::select("SHOW COLUMNS FROM users WHERE Field = 'role'");
            if (!empty($column) && strpos($column[0]->Type, "'staff'") === false) {
                DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('buyer','seller','admin','staff') NOT NULL DEFAULT 'buyer'");
            }
        } catch (\Exception $e) {
            // Enum already includes staff or table doesn't exist yet
        }

        // Add permissions JSON column for staff (safe - skip if already exists)
        if (!Schema::hasColumn('users', 'permissions')) {
            Schema::table('users', function (Blueprint $table) {
                $table->json('permissions')->nullable()->after('role');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove permissions column
        if (Schema::hasColumn('users', 'permissions')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('permissions');
            });
        }

        // Revert enum (must convert staff users first)
        DB::table('users')->where('role', 'staff')->update(['role' => 'buyer']);
        try {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('buyer','seller','admin') NOT NULL DEFAULT 'buyer'");
        } catch (\Exception $e) {
            // Ignore if fails
        }
    }
};
