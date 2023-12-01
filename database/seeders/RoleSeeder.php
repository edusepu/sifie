<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Roles Administración SIFIE
        $role1 = Role::firstOrCreate(['name' => 'Administrador']);
        Permission::firstOrCreate(['name' => 'admin.home'])->syncRoles([$role1]);


        //Roles Sistema de Tarjetas
        $role2 = Role::firstOrCreate(['name' => 'Operador Tarjetas']);
        Permission::firstOrCreate(['name' => 'tarjetas.abm'])->syncRoles([$role2]);

        $role3 = Role::firstOrCreate(['name' => 'Aprobador tarjetas Operaciones']);
        $role4 = Role::firstOrCreate(['name' => 'Aprobador tarjetas Académica']);

        $role5 = Role::firstOrCreate(['name' => 'Impresión Tarjetas']);
        Permission::firstOrCreate(['name' => 'tarjetas.imprimir'])->syncRoles([$role5]);


        //Roles Guía Telefónica
        $role6 = Role::firstOrCreate(['name' => 'Administrador Guía Telefónica']);
        Permission::firstOrCreate(['name' => 'guia.abm'])->syncRoles([$role6]);
        $role7 = Role::firstOrCreate(['name' => 'otro']);
        $role8 = Role::firstOrCreate(['name' => 'Aprobador Personal Docente']);
        Permission::firstOrCreate(['name' => 'tarjetas.ver'])->syncRoles([$role2, $role3, $role4, $role5,$role8]);
        Permission::firstOrCreate(['name' => 'tarjetas.aprobar'])->syncRoles([$role3,$role4,$role8]);















    }
}
