<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Fixes missing AUTO_INCREMENT and PRIMARY KEY on all tables.
     * This is a safety net for databases that lost these constraints
     * during export/import.
     */
    public function up(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // Get all tables with numeric 'id' column missing AUTO_INCREMENT
        $tables = DB::select("
            SELECT c.TABLE_NAME, c.DATA_TYPE
            FROM information_schema.COLUMNS c
            WHERE c.TABLE_SCHEMA = DATABASE()
              AND c.COLUMN_NAME = 'id'
              AND c.EXTRA NOT LIKE '%auto_increment%'
              AND c.DATA_TYPE IN ('bigint', 'int', 'mediumint', 'smallint', 'tinyint')
        ");

        foreach ($tables as $tableInfo) {
            $table = $tableInfo->TABLE_NAME;
            try {
                // Check if PRIMARY KEY already exists
                $pk = DB::select("SHOW KEYS FROM `{$table}` WHERE Key_name = 'PRIMARY'");

                if (empty($pk)) {
                    DB::statement("ALTER TABLE `{$table}` MODIFY `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT, ADD PRIMARY KEY (`id`)");
                } else {
                    DB::statement("ALTER TABLE `{$table}` MODIFY `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT");
                }
            } catch (\Exception $e) {
                // Skip tables that can't be fixed (e.g., duplicate IDs)
                \Log::warning("AutoIncrement fix skipped for {$table}: " . $e->getMessage());
            }
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Nothing to reverse - AUTO_INCREMENT should always be present
    }
};
