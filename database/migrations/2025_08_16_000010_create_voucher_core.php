<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('voucher_accounts', function (Blueprint $t) {
            $t->id();
            $t->string('public_code')->unique();
            $t->string('qr_token')->unique();
            $t->string('currency', 3)->default('EUR');
            $t->enum('status', ['active','blocked','expired'])->default('active');
            $t->bigInteger('balance_minor')->default(0);
            $t->timestamps();
        });

        Schema::create('cards', function (Blueprint $t) {
            $t->id();
            $t->foreignId('account_id')->constrained('voucher_accounts')->cascadeOnDelete();
            $t->string('card_number')->unique();
            $t->string('qr_token')->unique();
            $t->boolean('active')->default(true);
            $t->timestamp('issued_at')->nullable();
            $t->timestamps();
        });

        Schema::create('voucher_codes', function (Blueprint $t) {
            $t->id();
            $t->foreignId('account_id')->constrained('voucher_accounts')->cascadeOnDelete();
            $t->string('code_token')->unique();
            $t->enum('kind', ['pdf','email']);
            $t->boolean('active')->default(true);
            $t->timestamp('issued_at')->nullable();
            $t->timestamps();
        });

        Schema::create('transactions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('account_id')->constrained('voucher_accounts')->cascadeOnDelete();
            $t->foreignId('merchant_id')->nullable()->constrained('merchants')->nullOnDelete();
            $t->enum('type', ['ISSUE','TOPUP','REDEEM','REFUND','ADJUST','TRANSFER']);
            $t->bigInteger('amount_minor');
            $t->bigInteger('balance_after_minor');
            $t->string('ref')->nullable();
            $t->string('idempotency_key')->nullable()->unique();
            $t->json('meta')->nullable();
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
        });

        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->enum('type',['online','pos'])->default('online');
            $t->bigInteger('gross_minor');
            $t->string('payment_status')->default('paid');
            $t->string('payment_provider')->nullable();
            $t->json('meta')->nullable();
            $t->timestamps();
        });

        Schema::create('order_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('account_id')->constrained('voucher_accounts')->cascadeOnDelete();
            $t->enum('kind', ['ISSUE','TOPUP']);
            $t->bigInteger('amount_minor');
            $t->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('voucher_codes');
        Schema::dropIfExists('cards');
        Schema::dropIfExists('voucher_accounts');
    }
};
