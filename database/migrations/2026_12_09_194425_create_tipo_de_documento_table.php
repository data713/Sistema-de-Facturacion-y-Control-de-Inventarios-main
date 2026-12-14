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
        Schema::create('tipo_de_documento', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->integer('id_tipo_documento')->autoIncrement();
            $table->string('Descripcion', 10);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tipo_de_documento');
    }
};
