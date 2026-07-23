<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_categorias', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->integer('orden')->default(0);
            $table->enum('estacion_impresion', ['cocina', 'barra', 'postres'])->default('cocina');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_categorias');
    }
};
