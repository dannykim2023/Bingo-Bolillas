<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bolilla extends Model
{
    use HasFactory;

    protected $table = 'bolillas';
    
    protected $fillable = [
        'juego_id', // FK juegos_bingo.id [cite: 58]
        'numero',
        'veces_salio',
        'estado',
    ];

    // Relación: Una bolilla pertenece a un JuegoBingo (para el control de repeticiones)
    public function juego()
    {
        return $this->belongsTo(JuegoBingo::class, 'juego_id');
    }
}