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

        //Roles Parte de Novedades
        $role9 = Role::firstOrCreate(['name' => 'Administrador Novedades']);
        Permission::firstOrCreate(['name' => 'novedades.abm'])->syncRoles([$role9]);
        $role10 = Role::firstOrCreate(['name' => 'Jefe de Departamento']);
        $role11 = Role::firstOrCreate(['name' => 'Encargado de Departamento']);

      //  Permission::firstOrCreate(['name' => 'novedades.ver'])->syncRoles([$role10,$role11]);
       // Permission::firstOrCreate(['name' => 'novedades.cargar'])->syncRoles([$role10,$role11]);

        $role12 = Role::firstOrCreate(['name' => 'Encargado de Personal']);
        $role13 = Role::firstOrCreate(['name' => 'Subdirector']);
        Permission::firstOrCreate(['name' => 'novedades.cargar'])->syncRoles([$role10,$role11,$role12]);
        Permission::firstOrCreate(['name' => 'novedades.confirmar'])->syncRoles([$role12]);
        //Permission::firstOrCreate(['name' => 'novedades.imprimir'])->syncRoles([$role12]);

       // $role13 = Role::firstOrCreate(['name' => 'Subdirector']);
        //Permission::firstOrCreate(['name' => 'novedades.ver'])->syncRoles([$role13]);
        Permission::firstOrCreate(['name' => 'novedades.imprimir'])->syncRoles([$role13, $role12, $role9]);

        $role14 = Role::firstOrCreate(['name' => 'Bedel']);
        $role15 = Role::firstOrCreate(['name' => 'Jefe de Cursantes']);
        Permission::firstOrCreate(['name' => 'novedadescursantes.ver'])->syncRoles([$role14,$role15]);
        Permission::firstOrCreate(['name' => 'novedadescursantes.cargar'])->syncRoles([$role14,$role15]);
        Permission::firstOrCreate(['name' => 'novedadescursantes.confirmar'])->syncRoles([$role14, $role15]);
        Permission::firstOrCreate(['name' => 'novedadescursantes.gestionar'])->syncRoles([$role15, $role13]);
        Permission::firstOrCreate(['name' => 'novedades.ver'])->syncRoles([$role9,$role10,$role11,$role12,$role14,$role15]);

        //Roles para sistema de efectos
        $role16 = Role::firstOrCreate(['name' => 'Administrador Efectos']);

        //Roles para sistema de guardia
        $role17 = Role::firstOrCreate(['name' => 'Administrador Guardia']);
        $role18 = Role::firstOrCreate(['name' => 'Parte Turno Tarde']);
        Permission::firstOrCreate(['name' => 'novedades.tarde'])->syncRoles([$role18]);
        













    }
}
