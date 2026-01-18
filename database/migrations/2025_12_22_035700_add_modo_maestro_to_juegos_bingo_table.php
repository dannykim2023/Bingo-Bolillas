<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('juegos_bingo', function (Blueprint $table) {
            // Almacenará los números seleccionados en orden (ej: [5, 12, 44])
            $table->json('bolillas_seleccionadas')->after('modo')->nullable();
            
            // Para saber si el locutor tiene el control manual encendido
            $table->boolean('modo_maestro_activo')->after('bolillas_seleccionadas')->default(false);
        });
    }

    public function down()
    {
        Schema::table('juegos_bingo', function (Blueprint $table) {
            $table->dropColumn(['bolillas_seleccionadas', 'modo_maestro_activo']);
        });
    }
};
