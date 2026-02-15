<?php

use Illuminate\Support\Facades\Route;
use App\Models\Product;   // Importante
use App\Models\Category;  // Importante
use Illuminate\Support\Str;

// Ruta principal (la que viene por defecto)
Route::get('/', function () {
    return view('welcome');
});

// --- RUTA DE MIGRACIÓN (EJECUTAR UNA SOLA VEZ) ---
Route::get('/migrar-categorias', function () {
    // 1. Obtenemos todos los productos que tienen algo escrito en 'categoria'
    // Asegúrate de que tu modelo Product tenga 'categoria' en $fillable o no lo leerá si usas select, 
    // pero con Eloquent directo suele funcionar.
    $products = Product::whereNotNull('categoria')->get();
    
    $count = 0;

    foreach ($products as $product) {
        // 2. Buscamos o creamos la categoría basada en el texto viejo
        $catName = trim($product->categoria);
        
        // Evitamos procesar categorías vacías
        if (empty($catName)) continue;

        $slug = Str::slug($catName);

        if ($slug) {
            $category = Category::firstOrCreate(
                ['slug' => $slug], // Busca por slug
                ['nombre' => $catName] // Si no existe, créala con este nombre
            );

            // 3. Creamos la relación en la tabla pivote (sin duplicar)
            $product->categories()->syncWithoutDetaching([$category->id]);
            $count++;
        }
    }

    return "Migración completada. Se actualizaron {$count} productos a la nueva estructura.";
});