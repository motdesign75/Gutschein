<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('outlet_closures', function (Blueprint $t) {
            $t->id();
            $t->foreignId('outlet_id')->constrained('outlets')->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->date('business_date');
            $t->bigInteger('cash_expected_minor');
            $t->bigInteger('cash_counted_minor');
            $t->bigInteger('cash_diff_minor');
            $t->bigInteger('card_total_minor')->default(0);
            $t->text('notes')->nullable();
            $t->timestamp('closed_at')->nullable();
            $t->timestamps();
            $t->unique(['outlet_id','business_date']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('outlet_closures');
    }
};
