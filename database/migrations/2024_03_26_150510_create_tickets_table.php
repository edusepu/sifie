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
        $table->string('numero');
        $table->string('asunto');
        $table->text('descripcion');
        $table->unsignedBigInteger('usuario_id');
        $table->unsignedBigInteger('departamento_id');
        $table->unsignedTinyInteger('estado_id'); // Cambiado a unsignedTinyInteger para almacenar valores del 1 al 3
        $table->text('respuesta')->nullable();
        $table->timestamp('fecha_cierre')->nullable();
        $table->timestamps();

        // Definimos las restricciones de clave foránea
         $table->foreign('usuario_id')->references('id')->on('users');
        $table->foreign('departamento_id')->references('id')->on('departamentos');
      /*  $table->foreign('usuario_id')->on('sifie.users')->references('id');
        $table->foreign('departamento_id')->on('sifie.departamentos')->references('id');*/

    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket');
    }
};
