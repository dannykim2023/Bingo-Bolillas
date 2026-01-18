<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;
    
    // Opcional, pero explícito: le dice que use la tabla 'clientes'
    protected $table = 'clientes'; 

    // Indica las columnas que pueden ser asignadas masivamente
    protected $fillable = [
        'nombre',
        'documento', // opcional [cite: 35]
        'telefono',
        'email', // opcional [cite: 37]
        'estado',
    ];

    // Relación: Un cliente puede ganar múltiples juegos (Ganadores) [cite: 16]
    public function premiosGanados()
    {
        return $this->hasMany(Ganador::class, 'cliente_id');
    }


    // Atributo virtual para obtener el total de victorias fácilmente
    public function getTotalVictoriasAttribute()
    {
        return $this->premiosGanados()->count();
    }

    // Atributo para la fecha de la última victoria
    public function getUltimaVictoriaAttribute()
    {
        $ultimo = $this->premiosGanados()->latest()->first();
        return $ultimo ? $ultimo->created_at->format('d/m/Y H:i') : 'Nunca';
    }
    }