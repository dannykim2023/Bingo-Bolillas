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
       Schema::create('clientes', function (Blueprint $table) {
            $table->id(); // id (PK) [cite: 33]
            $table->string('nombre'); // nombre [cite: 34]
            $table->string('documento')->nullable(); // documento (opcional) [cite: 35]
            $table->string('telefono'); // telefono [cite: 36]
            $table->string('email')->nullable(); // email (opcional) [cite: 37]
            $table->string('estado'); // estado [cite: 38]
            $table->timestamps(); // created_at y updated_at [cite: 39, 40]
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
