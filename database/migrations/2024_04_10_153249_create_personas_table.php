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
        Schema::create('personas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->string('apellido', 100);
            $table->string('dni', 8);
            $table->string('email', 100);
            $table->string('interno', 4);
            $table->unsignedBigInteger('grado_id')->nullable();
            $table->unsignedBigInteger('departamento_id')->nullable();
            $table->string('cargo', 100);
            $table->unsignedBigInteger('arma')->nullable();//nulleable
            $table->boolean('activo')->default(true);

            $table->foreign('grado_id')->references('id')->on('grados');
            $table->foreign('departamento_id')->references('id')->on('departamentos');
            $table->foreign('arma')->references('id')->on('armas');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personas');
    }
};
