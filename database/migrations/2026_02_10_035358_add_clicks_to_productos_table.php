<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // CAMBIO AQUÍ: 'products' en lugar de 'productos'
        Schema::table('products', function (Blueprint $table) {
            $table->integer('clicks')->default(0);
        });
    }

    public function down(): void
    {
        // CAMBIO AQUÍ TAMBIÉN
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('clicks');
        });
    }
};