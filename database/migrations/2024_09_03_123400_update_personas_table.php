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
        //
        Schema::table('personas', function (Blueprint $table) {
            $table->boolean('turno_manana')->default(1);
            $table->boolean('turno_tarde')->default(0);
            $table->boolean('parte_novedades')->default(1);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
