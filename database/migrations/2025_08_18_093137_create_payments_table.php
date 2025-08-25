<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('payments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('outlet_id')->constrained('outlets')->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); // Kassierer:in
            $t->foreignId('transaction_id')->nullable()->constrained('transactions')->nullOnDelete(); // Verknüpfung zur ISSUE/TOPUP-Transaktion
            $t->enum('method', ['cash','card','sepa','online'])->index(); // bar / bargeldlos
            $t->bigInteger('amount_minor');          // Bruttobetrag in Cent
            $t->bigInteger('fee_minor')->nullable(); // Gebühren (z.B. Kartenfee) in Cent
            $t->string('reference')->nullable();     // Terminal-Referenz / Kassenbonnr.
            $t->json('meta')->nullable();            // Rohdaten (z.B. PSP-Response)
            $t->timestamps();

            $t->index(['outlet_id','created_at']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('payments');
    }
};
