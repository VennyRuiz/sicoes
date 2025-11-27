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

        $permission1 = Permission::create(['name' => 'Students.show-student']);
        $permission2 = Permission::create(['name' => 'Students.create-student']);
        $permission3 = Permission::create(['name' => 'Badnotes.show-badnotes']);
    }
}
