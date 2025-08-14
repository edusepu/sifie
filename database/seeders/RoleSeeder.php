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

        //Roles para sistema de tickets
        $role19 = Role::firstOrCreate(['name' => 'Administrador Tickets']);
        $role20 = Role::firstOrCreate(['name' => 'Soporte Tickets']);
        $role21 = Role::firstOrCreate(['name' => 'usuario']);
        $role22 = Role::firstOrCreate(['name' => 'Mantenimiento Tickets']);
        $role26 = Role::firstOrCreate(['name' => 'SIU Tickets']);
        $role27 = Role::firstOrCreate(['name' => 'Planes y Programas Tickets']);


        Permission::firstOrCreate(['name' => 'tickets.abm'])->syncRoles([$role19]);
        Permission::firstOrCreate(['name' => 'tickets.ver'])->syncRoles([$role19,$role20,$role21,$role22,$role26,$role27]);
        Permission::firstOrCreate(['name' => 'tickets.cargar'])->syncRoles([$role19,$role20,$role21,$role22,$role26,$role27]);
        Permission::firstOrCreate(['name' => 'tickets.resolver'])->syncRoles([$role19,$role20,$role22,$role26,$role27]);
        Permission::firstOrCreate(['name' => 'tickets.comentar'])->syncRoles([$role19,$role20,$role21,$role22,$role26,$role27]);
        Permission::firstOrCreate(['name' => 'tickets.cambiarEstado'])->syncRoles([$role19,$role20,$role22,$role26,$role27]);
        Permission::firstOrCreate(['name' => 'tickets.cerrar'])->syncRoles([$role19,$role20, $role22,$role26,$role27]);
        Permission::firstOrCreate(['name' => 'tickets.reabrir'])->syncRoles([$role19,$role20, $role22,$role26,$role27]);
        Permission::firstOrCreate(['name' => 'tickets.asignar'])->syncRoles([$role19,$role20, $role22,$role26,$role27]);

        //Roles para sistema de salida de guarnicion
        $role23 = Role::firstOrCreate(['name' => 'Administrador Salida de Guarnicion']);
        $role24 = Role::firstOrCreate(['name' => 'Aprobador Salida de Guarnicion']);
        $role25 = Role::firstOrCreate(['name' => 'Aprobador Salida de Guarnicion Cursantes']);

        Permission::firstOrCreate(['name' => 'salida-guarnicion.ver'])->syncRoles([$role23, $role14, $role24, $role25, $role21]);
        Permission::firstOrCreate(['name' => 'salida-guarnicion.crear'])->syncRoles([$role23, $role14]);
        Permission::firstOrCreate(['name' => 'salida-guarnicion.editar'])->syncRoles([$role23, $role24]);
        Permission::firstOrCreate(['name' => 'salida-guarnicion.aprobar'])->syncRoles([$role23, $role24, $role25]);
        Permission::firstOrCreate(['name' => 'salida-guarnicion.rechazar'])->syncRoles([$role23, $role24, $role25]);
        Permission::firstOrCreate(['name' => 'salida-guarnicion.eliminar'])->syncRoles([$role23]);

        $role23 = Role::firstOrCreate(['name' => 'Planta Permanente']);
        Permission::firstOrCreate(['name' => 'guia-telefonica.ver'])->syncRoles([$role23]);












    }
}
