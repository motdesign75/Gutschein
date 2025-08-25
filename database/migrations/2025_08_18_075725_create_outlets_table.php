<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('outlets', function (Blueprint $table) {
            $table->id();                              // BIGINT UNSIGNED (für FK)
            $table->string('code')->unique();          // z. B. SRS1
            $table->string('name');                    // z. B. „Rathaus Sarstedt“
            $table->json('address')->nullable();       // {street, zip, city, country}
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('outlets');
    }
};
