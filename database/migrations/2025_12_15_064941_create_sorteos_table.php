<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       Schema::create('sorteos', function (Blueprint $table) {
            $table->id(); // id (PK) [cite: 65]
            $table->foreignId('juego_id')->constrained('juegos_bingo')->onDelete('cascade'); // juego_id (FK juegos_bingo.id) [cite: 66]
            $table->foreignId('bolilla_id')->constrained('bolillas')->onDelete('cascade'); // bolilla_id (FK bolillas.id) [cite: 67]
            $table->enum('tipo', ['auto', 'manual']); // tipo (auto / manual) [cite: 68]
            $table->timestamp('created_at')->nullable(); // created_at [cite: 69]
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sorteos');
    }
};
