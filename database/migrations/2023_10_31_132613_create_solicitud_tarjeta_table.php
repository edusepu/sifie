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
        Schema::create('solicitud_tarjeta', function (Blueprint $table) {
            $table->id();
            $table->integer('tipo_persona_id');
            $table->integer('grado_id')->nullable();
            $table->string('nombre', 60);
            $table->string('apellido', 60);
            $table->string('dni', 8);
            $table->string('email', 60);
            $table->string('celular', 20)->nullable();
            $table->integer('nro_solicitud')->default(1);
            $table->string('nro_ticket',20)->nullable();
            $table->string('nro_tarjeta',20)->nullable();
            $table->integer('estado_id')->default(1);
            $table->boolean("activo")->default(1);
            $table->unsignedBigInteger('create_by');
            $table->foreign('create_by')->references('id')->on('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('solicitud_tarjeta');
    }
};
