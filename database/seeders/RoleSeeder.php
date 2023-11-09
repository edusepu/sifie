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
        $role1 = Role::create(['name'=>'Administrador']);
        $role2 = Role::create(['name'=>'Operador Tarjetas']);
        $role3 = Role::create(['name'=>'Aprobador tarjetas']);
        $role4 = Role::create(['name'=>'Impresión Tarjetas']);

        Permission::create(['name'=>'admin.home'])->syncRoles([$role1]);


    }
}
