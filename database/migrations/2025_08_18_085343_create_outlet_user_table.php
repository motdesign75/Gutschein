<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('outlet_user', function (Blueprint $table) {
            $table->id(); // BIGINT UNSIGNED, Primary Key
            // Foreign Keys, passen zu outlets.id und users.id (beide BIGINT UNSIGNED)
            $table->foreignId('outlet_id')->constrained('outlets')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('role')->nullable(); // z.B. manager, clerk
            $table->timestamps();
            $table->unique(['outlet_id','user_id']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('outlet_user');
    }
};