<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ganador extends Model
{
    use HasFactory;

    protected $table = 'ganadores';
    
    // El modelo Ganador NO tiene updated_at[cite: 75], así que lo desactivamos
    public $timestamps = false; 

    protected $fillable = [
        'juego_id', // FK juegos_bingo.id [cite: 71]
        'cliente_id', // FK clientes.id [cite: 72]
        'fecha',
        'registrado_por', // FK users.id [cite: 74]
        'created_at',
    ];

    // Relación: Un Ganador pertenece a un JuegoBingo
    public function juego()
    {
        return $this->belongsTo(JuegoBingo::class, 'juego_id');
    }
    
    // Relación: Un Ganador está asociado a un Cliente
    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }
    
    // Relación: Un Ganador fue registrado por un User (Administrador)
    public function registrador()
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }
}