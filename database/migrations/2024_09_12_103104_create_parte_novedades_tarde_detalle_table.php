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
        Schema::create('parte_novedades_tarde_detalle', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('parte_id');
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent();
                $table->timestamp('fecha')->nullable();
                $table->unsignedBigInteger('persona_id');
                $table->boolean('presente')->default(2);
                $table->string('novedad', 100)->nullable();
                $table->unsignedBigInteger('departamento_id');
                $table->unsignedBigInteger('create_by');
                $table->foreign('parte_id')->references('id')->on('parte_novedades_tarde');     
                $table->foreign('create_by')->references('id')->on('users');
                $table->foreign('persona_id')->references('id')->on('personas');
                $table->foreign('departamento_id')->references('id')->on('departamentos');
                
                
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parte_novedades_tarde_detalle');
    }
};
