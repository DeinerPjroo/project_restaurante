<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mesa_id')->constrained('mesas');
            $table->foreignId('mesero_id')->constrained('users');
            $table->enum('estado', ['abierto', 'cerrado'])->default('abierto');
            $table->timestamp('creado_en')->useCurrent();
            $table->timestamp('cerrado_en')->nullable();
            $table->timestamps();
        });

        Schema::create('pedido_rondas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pedido_id')->constrained('pedidos')->onDelete('cascade');
            $table->integer('numero_ronda')->default(1);
            $table->timestamp('creado_en')->useCurrent();
            $table->timestamps();
        });

        Schema::create('pedido_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ronda_id')->constrained('pedido_rondas')->onDelete('cascade');
            $table->foreignId('producto_id')->constrained('menu_productos');
            $table->integer('cantidad')->default(1);
            $table->text('notas')->nullable();
            $table->decimal('precio_unitario', 10, 2);
            $table->enum('estado', ['pendiente', 'preparacion', 'listo', 'entregado'])->default('pendiente');
            $table->timestamps();
        });

        Schema::create('item_modificadores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pedido_item_id')->constrained('pedido_items')->onDelete('cascade');
            $table->foreignId('modificador_id')->constrained('modificadores');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('item_modificadores');
        Schema::dropIfExists('pedido_items');
        Schema::dropIfExists('pedido_rondas');
        Schema::dropIfExists('pedidos');
    }
};
