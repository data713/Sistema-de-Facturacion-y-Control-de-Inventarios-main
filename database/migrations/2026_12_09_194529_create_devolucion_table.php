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
        Schema::create('devolucion', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->string('cod_detallefactura', 20);
            $table->integer('cod_detallearticulo');
            $table->string('Motivo', 15);
            $table->string('Fecha_devolucion', 10);
            $table->integer('cantidad');

            $table->primary(['cod_detallefactura', 'cod_detallearticulo']);

            $table->foreign(['cod_detallefactura', 'cod_detallearticulo'], 'fk_devolucion_detalle')
                ->references(['cod_factura', 'cod_articulo'])->on('detalle_factura')
                ->onUpdate('cascade')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devolucion');
    }
};
