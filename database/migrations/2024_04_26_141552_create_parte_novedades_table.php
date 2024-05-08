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
        Schema::create('parte_novedades', function (Blueprint $table) {
            $table->id();
            //$table->timestamps();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->timestamp('fecha');
            //cantidad
            $table->unsignedTinyInteger('of_FE')->default(0);
            $table->unsignedTinyInteger('of_Presente')->default(0);
            $table->unsignedTinyInteger('of_Ausente')->default(0);
            $table->unsignedTinyInteger('subof_FE')->default(0);
            $table->unsignedTinyInteger('subof_Presente')->default(0);
            $table->unsignedTinyInteger('subof_Ausente')->default(0);
            $table->unsignedTinyInteger('SV_FE')->default(0);
            $table->unsignedTinyInteger('SV_Presente')->default(0);
            $table->unsignedTinyInteger('SV_Ausente')->default(0);
            $table->unsignedBigInteger('departamento_id');
            $table->unsignedBigInteger('estado')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parte_novedades');
    }
};
