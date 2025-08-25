<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('transactions', function (Blueprint $table) {
            if (!Schema::hasColumn('transactions', 'outlet_id')) {
                $table->foreignId('outlet_id')
                      ->nullable()
                      ->after('merchant_id')
                      ->constrained('outlets')
                      ->nullOnDelete();
            }
        });
    }

    public function down(): void {
        Schema::table('transactions', function (Blueprint $table) {
            if (Schema::hasColumn('transactions', 'outlet_id')) {
                $table->dropConstrainedForeignId('outlet_id');
            }
        });
    }
};
