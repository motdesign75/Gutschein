<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();         // interner Code
            $table->string('public_code')->unique();  // öffentlicher Code / QR
            $table->decimal('amount', 10, 2);         // Ursprungsbetrag
            $table->decimal('balance', 10, 2);        // aktuelles Guthaben
            $table->enum('status', ['active','blocked','redeemed'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
};
