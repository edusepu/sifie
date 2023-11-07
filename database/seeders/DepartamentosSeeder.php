<?php

namespace Database\Seeders;

use App\Models\Departamento;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartamentosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $departamentos =[ 
            ['descripcion' => 'Decanato'],
            ['descripcion' => 'Vicedecanato'],
            ['descripcion' => 'Secretaría de Evaluación'],
            ['descripcion' => 'Secretaría Académica'],
            ['descripcion' => 'Secretaría de Investigación'],
            ['descripcion' => 'Secretaría de Extensión Universitaria'],
            ['descripcion' => 'Departamento Apoyo Universitario'],
            ['descripcion' => 'Departamento Sistemas Informáticos y Comunicaciones'],
            ['descripcion' => 'CEPTM MOSCONI'],
            ['descripcion' => 'CECTyS SAVIO'],
            ['descripcion' => 'Otros']
        ];
            
        foreach ($departamentos as $departamento) {
            Departamento::create($departamento);
            
        }
    }
}
