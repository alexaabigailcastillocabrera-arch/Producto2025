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
        Schema::create('producto', function (Blueprint $table) {
            $table->id();

            $table->string('nombre_producto', 100);
            $table->string('descripcion_producto', 100);
            $table->double('precio_compra', 8, 2);
            $table->double('preciounitario', 8, 2);
            $table->date('fecha_ingreso');
            $table->integer('cantidad_ingresada');
            $table->integer('stock');
            $table->string('estado')->default('activo'); // puedes cambiar el valor por defecto si deseas

            $table->foreignId('modelo_id')->constrained('modelo')->onDelete('cascade');
            $table->foreignId('marca_id')->constrained('marca')->onDelete('cascade');
            $table->foreignId('categoria_id')->constrained('categoria')->onDelete('cascade');
            $table->foreignId('unidadmedida_id')->constrained('unidadmedida')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('producto');
    }
};
