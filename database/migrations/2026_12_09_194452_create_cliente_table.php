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
        Schema::create('cliente', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->string('Documento', 15)->primary();
            $table->integer('cod_tipo_documento');
            $table->string('Nombres', 30);
            $table->string('Apellidos', 30);
            $table->string('Direccion', 20);
            $table->integer('cod_ciudad');
            $table->string('Telefono', 20);

            $table->foreign('cod_tipo_documento', 'fk_cliente_tipo_doc')
                ->references('id_tipo_documento')->on('tipo_de_documento')
                ->onUpdate('cascade')->onDelete('restrict');

            $table->foreign('cod_ciudad', 'fk_cliente_ciudad')
                ->references('Codigo_ciudad')->on('ciudad')
                ->onUpdate('cascade')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cliente');
    }
};
