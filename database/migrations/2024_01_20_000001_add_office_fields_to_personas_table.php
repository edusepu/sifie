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
        Schema::table('personas', function (Blueprint $table) {
            // Campos para identificar si es persona u oficina
            $table->enum('tipo_entidad', ['persona', 'oficina'])->default('persona')->after('id');

            // Campos específicos para oficinas
            $table->text('descripcion_corta')->nullable()->after('cargo');
            $table->string('ubicacion')->nullable()->after('descripcion_corta');

            // Campo para ordenamiento (útil para oficinas)
            $table->integer('orden_oficina')->default(0)->after('ubicacion');

            // Índices para optimizar consultas
            $table->index('tipo_entidad');
            $table->index('orden_oficina');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('personas', function (Blueprint $table) {
            $table->dropIndex(['tipo_entidad']);
            $table->dropIndex(['orden_oficina']);
            $table->dropColumn(['tipo_entidad', 'descripcion_corta', 'ubicacion', 'orden_oficina']);
        });
    }
};
