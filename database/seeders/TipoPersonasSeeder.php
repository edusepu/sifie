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
            ['descripcion' => 'CURSANTE', 'color' =>'#95b3d7', 'dependencia_id' => 1, 'activo' => 1],
            ['descripcion' => 'ALUMNO', 'color' =>'#95b3d7', 'dependencia_id' => 1, 'activo' => 1],
            ['descripcion' => 'PERSONAL DOCENTE', 'color' =>'#ffff99', 'dependencia_id' => 2, 'activo' => 1],
            ['descripcion' => 'AGENTE CIVIL', 'color' =>'#ffff99', 'dependencia_id' => 2, 'activo' => 1],
            ['descripcion' => 'MILITAR PLANTA PERMANENTE', 'color' =>'#c2d69b', 'dependencia_id' => 3, 'activo' => 1],
            ['descripcion' => 'ALUMNO POSGRADO', 'color' =>'##95b3d7', 'dependencia_id' => 1, 'activo' => 1],
            ];

        foreach ($data as $item) {
            TipoPersona::create($item);
        }
    }
}
