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
        Schema::create('salida_guarnicion', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('persona_id');
            $table->tinyInteger('curso')->comment('1-5');
            $table->string('lugar', 120);
            $table->string('telefono', 20);
            $table->unsignedBigInteger('motivo');
            $table->date('fecha_desde');
            $table->date('fecha_hasta');
            $table->tinyInteger('estado')->default(1)->comment('1-4');
            $table->unsignedBigInteger('persona_autoriza')->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();
            $table->text('observaciones_autoriza')->nullable();
            $table->date('fecha_autoriza')->nullable();

            // Foreign keys
            $table->foreign('persona_id')->references('id')->on('personas')->onDelete('cascade');
           // $table->foreign('motivo_id')->references('id')->on('motivos')->onDelete('cascade');
            $table->foreign('persona_autoriza')->references('id')->on('personas')->onDelete('set null');
            // Indexes
            $table->index(['persona_id', 'estado']);
            $table->index('fecha_desde');
            $table->index('fecha_hasta');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salida_guarnicion');
    }
};
