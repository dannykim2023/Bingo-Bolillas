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
        Schema::create('juegos_bingo', function (Blueprint $table) {
            $table->id(); // id (PK) [cite: 42]
            $table->string('nombre_juego'); // nombre_juego [cite: 43]
            $table->date('fecha_juego'); // fecha_juego [cite: 44]
            $table->integer('numero_inicio'); // numero_inicio [cite: 45]
            $table->integer('numero_fin'); // numero_fin [cite: 46]
            $table->integer('max_bolillas'); // max_bolillas [cite: 47]
            $table->boolean('permitir_repeticion')->default(false); // permitir_repeticion [cite: 48]
            $table->integer('limite_repeticion')->nullable(); // limite_repeticion [cite: 49]
            $table->enum('modo', ['normal', 'controlado']); // modo (normal / controlado) [cite: 50]
            $table->string('estado'); // estado [cite: 51]
            $table->foreignId('ganador_id')->nullable()->constrained('clientes'); // ganador_id (FK clientes.id) 
            $table->boolean('mostrar_ganador')->default(false); // mostrar_ganador [cite: 53]
            $table->timestamps(); // created_at y updated_at [cite: 54, 55]
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('juegos_bingo');
    }
};
