<?php

namespace Database\Seeders;

use App\Models\admin\TipoPersona;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TipoPersonasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['descripcion' => 'CURSANTE', 'dependencia_id' => 1, 'activo' => 1],
            ['descripcion' => 'ALUMNO', 'dependencia_id' => 1, 'activo' => 1],
            ['descripcion' => 'PERSONAL DOCENTE', 'dependencia_id' => 2, 'activo' => 1],
            ['descripcion' => 'AGENTE CIVIL', 'dependencia_id' => 2, 'activo' => 1],
            ['descripcion' => 'MILITAR PLANTA PERMANENTE', 'dependencia_id' => 3, 'activo' => 1],
        ];

        foreach ($data as $item) {
            TipoPersona::create($item);
        }
    }
}
