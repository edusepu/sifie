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
            ['descripcion' => 'Solicitada', 'color' =>'#17a2b8' ,'activo' => 1],
            ['descripcion' => 'En Revisión', 'color' =>'#ffc107' , 'activo' => 1],
            ['descripcion' => 'Aprobada', 'color' =>'#28a745' , 'activo' => 1],
            ['descripcion' => 'Rechazada', 'color' =>'#dc3545' , 'activo' => 1],
            ['descripcion' => 'Impresa', 'color' =>'#007bff' , 'activo' => 1],
            ['descripcion' => 'Entregada', 'color' =>'#28a745' , 'activo' => 1],
        ];

        foreach ($estados as $estado) {
            TarjetasEstado::create($estado);
        }
    }
}
