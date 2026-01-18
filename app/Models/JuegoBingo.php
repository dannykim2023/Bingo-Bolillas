<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JuegoBingo extends Model
{
    use HasFactory;

    protected $table = 'juegos_bingo';
    
    // Nota: Por convención, usamos nombres de modelos en singular
    
    protected $fillable = [
        'nombre_juego',
        'fecha_juego',
        'numero_inicio',
        'numero_fin',
        'max_bolillas',
        'permitir_repeticion',
        'limite_repeticion',
        'modo',
        'estado',
        'ganador_id', // FK clientes.id [cite: 52]
        'mostrar_ganador',
        // NUEVOS CAMPOS
        'bolillas_seleccionadas',
        'modo_maestro_activo',
    ];

    // ESTO ES CLAVE PARA LA EFICIENCIA
    protected $casts = [
        'bolillas_seleccionadas' => 'array',
        'modo_maestro_activo'    => 'boolean',
        'mostrar_ganador'        => 'boolean',
    ];

    // Relación: Un juego de bingo puede tener muchas bolillas sorteadas (Sorteos) [cite: 14]
    public function sorteos()   
    {
        return $this->hasMany(Sorteo::class, 'juego_id');
    }
    
    // Relación: Un juego puede tener un ganador registrado en la tabla ganadores
    public function ganadorRegistrado()
    {
        return $this->hasOne(Ganador::class, 'juego_id');
    }
}