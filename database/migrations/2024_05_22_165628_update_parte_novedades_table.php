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
        Schema::table('parte_novedades', function (Blueprint $table) {
            $table->unsignedBigInteger('confirmado_por')->nullable();
            $table->foreign('confirmado_por')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('parte_novedades', function (Blueprint $table) {
            //
        });
    }
};
