<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable; // <--- 1. IMPORTANTE

class Cotizacion extends Model
{
    use Prunable; // <--- 2. ACTIVAR EL PODER DE BORRADO

    protected $table = 'cotizaciones';
    protected $fillable = ['folio', 'contenido', 'total', 'estado'];

    protected $casts = [
        'contenido' => 'array',
    ];

    /**
     * Define qué registros son "basura" y deben eliminarse.
     */
    public function prunable()
    {
        // La lógica: Estado es 'pendiente' Y se creó hace más de 1 día (24h)
        return static::where('estado', 'pendiente')
                     ->where('created_at', '<=', now()->subDay());
    }
}