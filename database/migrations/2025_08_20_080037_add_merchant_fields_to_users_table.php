<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'merchant_id')) {
                $table->foreignId('merchant_id')
                    ->nullable()
                    ->constrained('merchants')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('merchant')->index();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'merchant_id')) {
                // Bei neueren Laravel-Versionen:
                // $table->dropConstrainedForeignId('merchant_id');
                // Fallback, falls dropConstrainedForeignId nicht greift:
                if (Schema::hasColumn('users', 'merchant_id')) {
                    try {
                        $table->dropForeign(['merchant_id']);
                    } catch (\Throwable $e) {
                        // ignorieren, falls FK nicht existiert
                    }
                    $table->dropColumn('merchant_id');
                }
            }

            if (Schema::hasColumn('users', 'role')) {
                $table->dropColumn('role');
            }
        });
    }
};
