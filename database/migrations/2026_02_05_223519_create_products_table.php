<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        
        // 1. Identificación
        $table->string('nombre'); 
        $table->string('categoria')->nullable(); // Ej: "Escolar", "Oficina", "Impresiones"
        
        // 2. Detalles
        $table->text('descripcion')->nullable();
        $table->string('imagen')->nullable(); // Para guardar la ruta de la foto
        
        // 3. Dinero (Importante separar costo de venta)
        $table->decimal('precio_compra', 10, 2)->nullable(); // A cómo lo compraste tú
        $table->decimal('precio_venta', 10, 2);              // A cómo lo vendes al cliente
        
        // 4. Inventario
        $table->integer('stock')->default(0);
        $table->integer('stock_minimo')->default(5); // Para que el sistema te avise cuando falte poco
        
        // 5. Control
        $table->boolean('es_servicio')->default(false); // True si es una "Copia" o "Renta de PC" (no baja stock igual)
        $table->boolean('activo')->default(true); // Para ocultarlo sin borrarlo si ya no lo vendes
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
