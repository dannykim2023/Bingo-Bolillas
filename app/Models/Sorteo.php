<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sorteo extends Model
{
    use HasFactory;

    protected $table = 'sorteos';
    
    // El modelo Sorteo NO tiene updated_at[cite: 69], así que lo desactivamos
    public $timestamps = false; 

    protected $fillable = [
        'juego_id', // FK juegos_bingo.id [cite: 66]
        'bolilla_id', // FK bolillas.id [cite: 67]
        'tipo',
        'created_at',
    ];

    // Relación: Un Sorteo pertenece a un JuegoBingo
    public function juego()
    {
        return $this->belongsTo(JuegoBingo::class, 'juego_id');
    }
    
    // Relación: Un Sorteo está asociado a una Bolilla
    public function bolilla()
    {
        return $this->belongsTo(Bolilla::class, 'bolilla_id');
    }
}