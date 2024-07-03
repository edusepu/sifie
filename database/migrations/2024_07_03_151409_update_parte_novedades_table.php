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
            //
            $table->unsignedTinyInteger('Civiles_FE')->default(0);
            $table->unsignedTinyInteger('Civiles_Presente')->default(0);
            $table->unsignedTinyInteger('Civiles_Ausente')->default(0);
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
