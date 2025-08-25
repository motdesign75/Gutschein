<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('merchants', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('iban')->nullable();
            $t->string('bic')->nullable();
            $t->json('address')->nullable();
            $t->boolean('active')->default(true);
            $t->string('settlement_cycle')->default('monthly');
            $t->timestamps();
        });

        Schema::create('merchant_user', function (Blueprint $t) {
            $t->id();
            $t->foreignId('merchant_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('role')->default('manager');
            $t->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('merchant_user');
        Schema::dropIfExists('merchants');
    }
};
