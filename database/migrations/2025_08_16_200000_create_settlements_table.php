<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('settlements', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('merchant_id')->index();
            $t->string('month', 7)->index(); // YYYY-MM
            $t->bigInteger('total_minor');   // Summe REDEEM absolut (positiv, in Cent)
            $t->string('status')->default('open'); // open|exported|paid|void
            $t->json('meta')->nullable();    // z.B. export file name, notes
            $t->timestamps();

            $t->unique(['merchant_id','month']);
        });

        Schema::create('settlement_lines', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('settlement_id')->index();
            $t->unsignedBigInteger('transaction_id')->index(); // REDEEM-Transaktion
            $t->bigInteger('amount_minor'); // positiv (Abs-Wert), Cent
            $t->timestamps();

            $t->unique(['settlement_id','transaction_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settlement_lines');
        Schema::dropIfExists('settlements');
    }
};
