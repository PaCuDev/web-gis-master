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
        Schema::create('detalle_permiso', function (Blueprint $table) {
            $table->id('id_detalle_permiso');
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('id_permiso')->constrained('permisos', 'id_permiso'); // Referencia la columna 'id_categoria'
            $table->boolean('estado');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detalle_permiso');
    }
};
