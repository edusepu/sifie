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
        Schema::create('parte_detalles_cursantes', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('parte_id');
           // $table->foreign('parte_id')->references('id')->on('parte_novedades_cursantes');
            $table->unsignedBigInteger('cursante_id');
            $table->foreign('cursante_id')->references('id')->on('cursantes');
            $table->integer('anio')->nullable();
            $table->integer('presente')->default(2);
            $table->string('novedad', 100)->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->timestamp('fecha')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parte_detalles_cursantes');
    }
};
