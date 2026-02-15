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
    Schema::table('products', function (Blueprint $table) {
        // Agregamos SKU si no existe
        if (!Schema::hasColumn('products', 'sku')) {
            $table->string('sku')->nullable()->after('stock');
        }
        // Aseguramos que imagen exista también
        if (!Schema::hasColumn('products', 'imagen')) {
            $table->string('imagen')->nullable()->after('categoria');
        }
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            //
        });
    }
};
