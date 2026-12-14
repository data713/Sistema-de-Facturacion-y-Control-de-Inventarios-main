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
        Schema::create('articulo', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->integer('id_articulo')->autoIncrement();
            $table->string('descripcion', 30);
            $table->integer('precio_venta');
            $table->integer('precio_costo');
            $table->integer('stock')->default(0);
            $table->integer('cod_tipo_articulo');
            $table->string('cod_proveedor', 20);
            $table->string('fecha_ingreso', 15);

            $table->foreign('cod_tipo_articulo', 'fk_articulo_tipo')
                ->references('id_tipoarticulo')->on('tipo_articulo')
                ->onUpdate('cascade')->onDelete('restrict');

            $table->foreign('cod_proveedor', 'fk_articulo_proveedor')
                ->references('No_documento')->on('proveedor')
                ->onUpdate('cascade')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articulo');
    }
};
