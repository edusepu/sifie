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
        Schema::create('parte_novedades_detalle', function (Blueprint $table) {
            $table->id();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->timestamp('fecha')->nullable();
            $table->unsignedBigInteger('parte_novedades_id');
            $table->unsignedBigInteger('persona_id');
            $table->unsignedBigInteger('escalafon');
            $table->boolean('presente')->default(2);
            $table->string('novedad', 100);
            $table->unsignedBigInteger('departamento_id');
            $table->unsignedBigInteger('create_by');
            $table->foreign('create_by')->references('id')->on('users');

         //  $table->foreign('parte_novedades_id')->references('id')->on('parte_novedades');
            $table->foreign('persona_id')->references('id')->on('personas');
            $table->foreign('departamento_id')->references('id')->on('departamentos');


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parte_novedades_detalle');
    }
};
