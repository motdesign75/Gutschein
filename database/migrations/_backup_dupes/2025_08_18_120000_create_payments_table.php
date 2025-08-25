<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('payments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('outlet_id')->constrained('outlets')->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('transaction_id')->nullable()->constrained('transactions')->nullOnDelete();
            $t->enum('method', ['cash','card','sepa','online'])->index();
            $t->bigInteger('amount_minor');
            $t->bigInteger('fee_minor')->nullable();
            $t->string('reference')->nullable();
            $t->json('meta')->nullable();
            $t->timestamps();
            $t->index(['outlet_id','created_at']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('payments');
    }
};
