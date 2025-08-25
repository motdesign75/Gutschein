<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // voucher_accounts ergänzen
        if (Schema::hasTable('voucher_accounts')) {
            Schema::table('voucher_accounts', function (Blueprint $t) {
                if (!Schema::hasColumn('voucher_accounts', 'qr_token')) {
                    $t->string('qr_token', 80)->nullable()->after('public_code');
                }
                if (!Schema::hasColumn('voucher_accounts', 'status')) {
                    $t->string('status', 20)->default('active')->after('qr_token'); // active|blocked|void
                }
                if (!Schema::hasColumn('voucher_accounts', 'balance_minor')) {
                    $t->bigInteger('balance_minor')->default(0)->after('status');
                }
                if (!Schema::hasColumn('voucher_accounts', 'meta')) {
                    $t->json('meta')->nullable()->after('balance_minor');
                }
                // keine unique() Anweisungen mehr
            });
        }

        // transactions optional ergänzen (für ISSUE-Quelle & Idempotenz)
        if (Schema::hasTable('transactions')) {
            Schema::table('transactions', function (Blueprint $t) {
                if (!Schema::hasColumn('transactions', 'idempotency_key')) {
                    $t->string('idempotency_key', 120)->nullable()->after('type');
                }
                if (!Schema::hasColumn('transactions', 'created_by')) {
                    $t->unsignedBigInteger('created_by')->nullable()->after('idempotency_key');
                }
                try { $t->index('idempotency_key', 'transactions_idem_idx'); } catch (\Throwable $e) {}
                try { $t->index('created_by', 'transactions_created_by_idx'); } catch (\Throwable $e) {}
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('voucher_accounts')) {
            Schema::table('voucher_accounts', function (Blueprint $t) {
                if (Schema::hasColumn('voucher_accounts', 'meta')) $t->dropColumn('meta');
                if (Schema::hasColumn('voucher_accounts', 'balance_minor')) $t->dropColumn('balance_minor');
                if (Schema::hasColumn('voucher_accounts', 'status')) $t->dropColumn('status');
                if (Schema::hasColumn('voucher_accounts', 'qr_token')) $t->dropColumn('qr_token');
            });
        }

        if (Schema::hasTable('transactions')) {
            Schema::table('transactions', function (Blueprint $t) {
                if (Schema::hasColumn('transactions', 'created_by')) $t->dropColumn('created_by');
                if (Schema::hasColumn('transactions', 'idempotency_key')) $t->dropColumn('idempotency_key');
            });
        }
    }
};
