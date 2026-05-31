<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Los "arreglos" o trabajos de costura de la clienta.
     * OJO: la tabla se llama 'jobs' (igual que el modelo App\Models\Job).
     * La tabla de colas de Laravel se renombró a 'queue_jobs' en este proyecto
     * (ver 0001_01_01_000002_create_jobs_table.php y config/queue.php).
     */
    public function up(): void
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('status')->default('pending'); // pending | sewing | ready | delivered
            $table->decimal('price', 8, 2)->default(0);
            $table->date('delivery_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('ready_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};
