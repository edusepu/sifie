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
        Schema::create('oficinas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('descripcion_corta')->nullable();
            $table->string('interno')->nullable();
            $table->string('email')->nullable();
            $table->string('ubicacion')->nullable();
            $table->unsignedBigInteger('departamento_id')->nullable();
            $table->boolean('activo')->default(true);
            $table->integer('orden')->default(0);
            $table->timestamps();

            // Foreign key
            $table->foreign('departamento_id')->references('id')->on('departamentos')->onDelete('set null');

            // Índices
            $table->index('activo');
            $table->index('orden');
            $table->index('departamento_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('oficinas');
    }
};
