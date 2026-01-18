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
        Schema::create('ganadores', function (Blueprint $table) {
            $table->id(); // id (PK) [cite: 70]
            $table->foreignId('juego_id')->constrained('juegos_bingo')->onDelete('cascade'); // juego_id (FK juegos_bingo.id) [cite: 71]
            $table->foreignId('cliente_id')->constrained('clientes')->onDelete('cascade'); // cliente_id (FK clientes.id) [cite: 72]
            $table->date('fecha'); // fecha [cite: 73]
            $table->foreignId('registrado_por')->constrained('users')->onDelete('restrict'); // registrado_por (FK users.id) [cite: 74]
            $table->timestamp('created_at')->nullable(); // created_at [cite: 75]
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ganadores');
    }
};
