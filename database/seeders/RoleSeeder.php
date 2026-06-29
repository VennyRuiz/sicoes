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
        $role1 = Role::create(['name' => 'Admin']);
        $role2 = Role::create(['name' => 'Directivo']);
        $role3 = Role::create(['name' => 'Administrativo']);
        $role4 = Role::create(['name' => 'Docente']);
        $role5 = Role::create(['name' => 'Prefecto']);
        $role6 = Role::create(['name' => 'Medico']);

        $permission1 = Permission::create(['name' => 'students.index'])->syncRoles([$role1, $role2, $role3, $role4, $role5, $role6]);
        $permission2 = Permission::create(['name' => 'students.create'])->syncRoles([$role1, $role3]);
        $permission3 = Permission::create(['name' => 'badnotes.index'])->syncRoles([$role1, $role2, $role3, $role4, $role5, $role6]);
        $permission4 = Permission::create(['name' => 'badnotes.create'])->syncRoles([$role1, $role2, $role3, $role4, $role5, $role6]);


    }
}
