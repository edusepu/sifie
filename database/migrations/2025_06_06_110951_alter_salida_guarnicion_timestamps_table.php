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
        Schema::table('salida_guarnicion', function (Blueprint $table) {
            //
            $table->timestamp('fecha_desde')->nullable()->change();
            $table->timestamp('fecha_hasta')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('salida_guarnicion', function (Blueprint $table) {
            //
            $table->date('fecha_desde')->nullable()->change();
            $table->date('fecha_hasta')->nullable()->change();
        });
    }
};
