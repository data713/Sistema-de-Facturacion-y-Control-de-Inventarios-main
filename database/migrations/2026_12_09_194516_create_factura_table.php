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
        Schema::create('factura', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->string('Nnm_factura', 20)->primary();
            $table->string('cod_cliente', 15);
            $table->string('Nombre_empleado', 30);
            $table->string('Fecha_facturacion', 15);
            $table->integer('cod_formapago');
            $table->decimal('total_factura', 10, 2)->default(0.00);
            $table->decimal('IGV', 10, 2)->default(0.00);

            $table->foreign('cod_cliente', 'fk_factura_cliente')
                ->references('Documento')->on('cliente')
                ->onUpdate('cascade')->onDelete('restrict');

            $table->foreign('cod_formapago', 'fk_factura_forma_pago')
                ->references('id_formapago')->on('forma_de_pago')
                ->onUpdate('cascade')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('factura');
    }
};
