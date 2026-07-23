<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['mesero', 'cajero', 'admin'])->default('mesero')->after('password');
            $table->boolean('activo')->default(true)->after('role');
            $table->unsignedBigInteger('turno_actual_id')->nullable()->after('activo');
            $table->foreign('turno_actual_id')->references('id')->on('turnos_caja')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['turno_actual_id']);
            $table->dropColumn(['role', 'activo', 'turno_actual_id']);
        });
    }
};
