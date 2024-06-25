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
        Schema::create('parte_novedades_cursantes', function (Blueprint $table) {
            $table->id();
            //$table->unsignedBigInteger('cursante_id');
           // $table->foreign('cursante_id')->references('id')->on('cursantes');
            $table->integer('estado')->default(1);
            //$table->integer('presente')->default(2);
            //$table->string('novedad', 100);
            $table->integer('anio')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->unsignedBigInteger('confirmado_por')->nullable();
            $table->foreign('confirmado_por')->references('id')->on('users');
            $table->timestamp('fecha')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parte_novedades_cursantes');
    }
};
