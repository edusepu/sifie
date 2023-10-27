<?php

namespace Database\Seeders;

use App\Models\TarjetasEstado;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TarjetasEstadosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $estados = [
            ['descripcion' => 'Solicitada', 'activo' => 1],
            ['descripcion' => 'En Revisión', 'activo' => 1],
            ['descripcion' => 'Aprobada', 'activo' => 1],
            ['descripcion' => 'Rechazada', 'activo' => 1],
            ['descripcion' => 'Impresa', 'activo' => 1],
            ['descripcion' => 'Entregada', 'activo' => 1],
        ];

        foreach ($estados as $estado) {
            TarjetasEstado::create($estado);
        }
    }
}
