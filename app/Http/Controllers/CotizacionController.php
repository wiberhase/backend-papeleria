<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cotizacion; // Importamos el modelo que creamos antes

class CotizacionController extends Controller
{
    public function store(Request $request)
    {
        try {
            // Validamos que los datos vengan correctos
            $validated = $request->validate([
                'folio' => 'required|unique:cotizaciones,folio',
                'contenido' => 'required|array', // Aquí viene la lista dividida
                'total' => 'required|numeric'
            ]);

            // Guardamos en la base de datos
            $cotizacion = Cotizacion::create([
                'folio' => $validated['folio'],
                'contenido' => $validated['contenido'], // Laravel lo guarda como JSON automáticamente
                'total' => $validated['total'],
                'estado' => 'pendiente'
            ]);

            return response()->json([
                'message' => '¡Cotización registrada!',
                'folio' => $cotizacion->folio
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al guardar: ' . $e->getMessage()
            ], 400);
        }
    }

    // Opcional: Para que tú puedas ver todas las cotizaciones desde el panel de Staff
    public function index()
    {
        return Cotizacion::latest()->get();
    }
}