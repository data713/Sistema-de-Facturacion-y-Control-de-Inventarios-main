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
        Schema::create('detalle_factura', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->string('cod_factura', 20);
            $table->integer('cod_articulo');
            $table->integer('cantidad');
            $table->decimal('total', 10, 2)->default(0.00);

            $table->primary(['cod_factura', 'cod_articulo']);

            $table->foreign('cod_factura', 'fk_detalle_factura')
                ->references('Nnm_factura')->on('factura')
                ->onUpdate('cascade')->onDelete('cascade');

            $table->foreign('cod_articulo', 'fk_detalle_articulo')
                ->references('id_articulo')->on('articulo')
                ->onUpdate('cascade')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detalle_factura');
    }
};
