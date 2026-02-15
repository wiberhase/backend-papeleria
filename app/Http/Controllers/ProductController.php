<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    // 1. VER LISTA (Ahora carga las relaciones)
    public function index()
    {
        // Usamos 'with' para traer el array de categorías junto con el producto
        return response()->json(Product::with('categories')->get());
    }

    // 2. CREAR (STORE)
    public function store(Request $request)
    {
        // Validación
        $request->validate([
            'nombre' => 'required|string',
            'precio_venta' => 'required|numeric',
            'stock' => 'required|integer',
            'categories' => 'array', // Esperamos un array de IDs, ej: [1, 5]
            'categories.*' => 'exists:categories,id' // Validar que existan
        ]);

        try {
            // Separamos los datos del producto de los de la relación
            $data = $request->except(['categories', 'imagen']);

            // Guardar imagen si viene
            if ($request->hasFile('imagen')) {
                $path = $request->file('imagen')->store('productos', 'public');
                $data['imagen'] = '/storage/' . $path;
            }

            // 1. Crear el producto base
            $product = Product::create($data);

            // 2. ASIGNAR CATEGORÍAS (La Magia de Muchos a Muchos)
            if ($request->has('categories')) {
                $product->categories()->attach($request->categories);
            }

            // Retornamos el producto con sus categorías cargadas
            return response()->json($product->load('categories'), 201);

        } catch (\Exception $e) {
            Log::error("Error Store: " . $e->getMessage());
            return response()->json(['error' => 'Error al crear: ' . $e->getMessage()], 500);
        }
    }

    // 3. EDITAR (UPDATE)
    public function update(Request $request, $id)
    {
        try {
            $product = Product::findOrFail($id);

            // Actualizamos datos básicos
            $product->nombre = $request->nombre;
            // NOTA: Ya no asignamos $product->categoria (texto) si usamos la tabla pivote
            // Pero si quieres mantener compatibilidad temporal, puedes dejarlo:
            if ($request->has('categoria')) { 
                $product->categoria = $request->categoria; 
            }
            
            $product->precio_venta = $request->precio_venta;
            $product->precio_compra = $request->precio_compra;
            $product->stock = $request->stock;
            $product->sku = $request->sku; 

            // Gestión de Imagen
            if ($request->hasFile('imagen')) {
                if ($product->imagen) {
                    $oldPath = str_replace('/storage/', '', $product->imagen);
                    if (Storage::disk('public')->exists($oldPath)) {
                        Storage::disk('public')->delete($oldPath);
                    }
                }
                $path = $request->file('imagen')->store('productos', 'public');
                $product->imagen = '/storage/' . $path;
            }

            $product->save();

            // 3. SINCRONIZAR CATEGORÍAS
            // 'sync' borra las relaciones viejas y pone las nuevas.
            if ($request->has('categories')) {
                $product->categories()->sync($request->categories);
            }

            return response()->json($product->load('categories'));

        } catch (\Exception $e) {
            Log::error("Error Update: " . $e->getMessage());
            return response()->json(['error' => 'Error al actualizar: ' . $e->getMessage()], 500);
        }
    }

    // Registrar Click (Corregido el typo Producto -> Product)
    public function registerClick($id) {
        $product = Product::find($id); 
        if($product) {
            $product->increment('clicks');
            return response()->json(['message' => 'Click registrado']);
        }
        return response()->json(['message' => 'Producto no encontrado'], 404);
    }

    // 4. BORRAR
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete(); // Laravel limpiará la tabla pivote automáticamente si la migración tiene onDelete('cascade')
        return response()->json(['message' => 'Eliminado']);
    }
}