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
        Schema::create('forma_de_pago', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->integer('id_formapago')->autoIncrement();
            $table->string('Descripcion_formapago', 20);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('forma_de_pago');
    }
};
