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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->text('descripcion');
            $table->unsignedBigInteger('usuario_id'); // Usuario que crea el ticket
            $table->unsignedBigInteger('departamento_id'); // Departamento al que pertenece el ticket
            $table->unsignedBigInteger('resuelto_por')->nullable(); // Usuario que resuelve el ticket
            $table->unsignedBigInteger('tipo'); // informatica/mantenimiento
            $table->tinyInteger('prioridad')->default(1); // Valores fijos: 1 (Baja), 2 (Media), 3 (Alta)
            $table->tinyInteger('estado')->default(1); // Valores fijos: 1 (Abierto), 2 (En proceso), 3 (Cerrado)
            $table->timestamps();

            $table->timestamp('fecha_cierre')->nullable(); // Fecha de cierre del ticket
            $table->text('observaciones')->nullable(); // Observaciones del ticket
            $table->foreign('usuario_id')->references('id')->on('users');
            $table->foreign('resuelto_por')->references('id')->on('users');

        });

    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
