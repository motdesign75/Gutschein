<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // vorhandene NULL/leer auf 'monthly' setzen
        DB::statement("UPDATE merchants SET settlement_cycle='monthly' WHERE settlement_cycle IS NULL OR settlement_cycle=''");

        // Spalte mit Default absichern (MySQL)
        DB::statement("ALTER TABLE merchants MODIFY settlement_cycle VARCHAR(50) NOT NULL DEFAULT 'monthly'");
    }

    public function down(): void
    {
        // falls nötig: wieder nullable machen (ohne Default)
        DB::statement("ALTER TABLE merchants MODIFY settlement_cycle VARCHAR(50) NULL");
    }
};
