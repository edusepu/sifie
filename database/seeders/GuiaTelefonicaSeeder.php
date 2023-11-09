<?php

namespace Database\Seeders;

use App\Models\GuiaTelefonica;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GuiaTelefonicaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        {
            $guiatelefonica =[ 
                ['numero' => '2231', 'grado_cat' => 'Coronel', 'apellido_nombre' => 'nolose', 'cargo_puesto' => 'DIRECTOR', 'id_departamento' => '1'],
                ['numero' => '2231', 'grado_cat' => 'TC', 'apellido_nombre' => 'ASDASD', 'cargo_puesto' => 'JEFE', 'id_departamento' => '2'],
                ['numero' => '2231', 'grado_cat' => 'SG', 'apellido_nombre' => 'ASDASD', 'cargo_puesto' => 'SUMI', 'id_departamento' => '4'],
                ['numero' => '2231', 'grado_cat' => 'SI', 'apellido_nombre' => 'ASDASD', 'cargo_puesto' => 'VICE', 'id_departamento' => '2'],
                ['numero' => '2231', 'grado_cat' => 'CB', 'apellido_nombre' => 'nolASDASDose', 'cargo_puesto' => 'SS', 'id_departamento' => '10'],
                ['numero' => '2231', 'grado_cat' => 'CT', 'apellido_nombre' => 'nolASDASose', 'cargo_puesto' => 'ASDAS', 'id_departamento' => '5'],
                ['numero' => '2231', 'grado_cat' => 'TP', 'apellido_nombre' => 'QWEASD', 'cargo_puesto' => 'ASDASD', 'id_departamento' => '4'],
                ['numero' => '2231', 'grado_cat' => 'CI', 'apellido_nombre' => 'ZCZXCASD', 'cargo_puesto' => 'ASDAAA', 'id_departamento' => '3'],
                ['numero' => '2231', 'grado_cat' => 'CI', 'apellido_nombre' => 'ZXCASD', 'cargo_puesto' => 'QWEQWE', 'id_departamento' => '8'],
                ['numero' => '2231', 'grado_cat' => 'MY', 'apellido_nombre' => 'ZXCASD', 'cargo_puesto' => 'ASDWW', 'id_departamento' => '6'],
                ['numero' => '2231', 'grado_cat' => 'TT', 'apellido_nombre' => 'SDFSDF', 'cargo_puesto' => 'QWEQWE', 'id_departamento' => '9']
            ];
                
            foreach ($guiatelefonica as $guia) {
                GuiaTelefonica::create($guia);
                
            }
        }
    }
}
