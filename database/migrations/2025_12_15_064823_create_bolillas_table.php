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
        Schema::create('bolillas', function (Blueprint $table) {
            $table->id(); // id (PK) [cite: 57]
            $table->foreignId('juego_id')->constrained('juegos_bingo')->onDelete('cascade'); // juego_id (FK juegos_bingo.id) [cite: 58]
            $table->integer('numero'); // numero [cite: 59]
            $table->integer('veces_salio')->default(0); // veces_salio [cite: 60]
            $table->string('estado'); // estado [cite: 61]
            $table->timestamps(); // created_at y updated_at [cite: 62, 63]
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bolillas');
    }
};
