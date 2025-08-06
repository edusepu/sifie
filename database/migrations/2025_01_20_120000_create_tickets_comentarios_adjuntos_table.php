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
        Schema::create('tickets_comentarios_adjuntos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ticket_comentario_id');
            $table->string('archivo');
            $table->timestamps();

            $table->foreign('ticket_comentario_id')->references('id')->on('tickets_comentarios')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets_comentarios_adjuntos');
    }
};
