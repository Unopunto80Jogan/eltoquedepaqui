<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone');
            $table->text('notes')->nullable();
            // Medidas (en cm)
            $table->string('chest')->nullable();   // pecho
            $table->string('waist')->nullable();   // cintura
            $table->string('hips')->nullable();    // cadera
            $table->string('length')->nullable();  // largo
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
