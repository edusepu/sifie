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
        Schema::create('guiatelefonica', function (Blueprint $table) {
            $table->id();
            $table->string('numero');
            $table->string('grado_cat',40);
            $table->string('apellido_nombre',40);
            $table->string('cargo_puesto');

            $table->bigInteger('id_departamento')->unsigned();

            $table->timestamps();

            $table->foreign('id_departamento')->references('id')->on('departamentos');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guiatelefonica');
    }
};
