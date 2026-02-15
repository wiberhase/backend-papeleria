<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Campos que se pueden guardar directamente (Mass Assignment)
    protected $fillable = [
        'nombre',
        // 'categoria', <--- OJO: Si usas tabla pivote, esta columna ya no es necesaria en la tabla products, pero puedes dejarla mientras migras.
        'descripcion',
        'imagen',
        'precio_compra',
        'precio_venta',
        'stock',
        'stock_minimo',
        'es_servicio',
        'sku', // Agregué SKU porque lo usábamos en el controlador
        'activo'
    ];

    /**
     * RELACIÓN MUCHO A MUCHOS
     * Esto conecta el Producto con la tabla 'categories' 
     * a través de la tabla pivote 'category_product'.
     */
    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }
}