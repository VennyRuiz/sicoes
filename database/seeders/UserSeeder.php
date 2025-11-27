<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user1 = User::create(['name' => 'Admin', 'email' => 'admin@sicoes.test', 'password' => bcrypt('Venancio@Ruiz&72')])->assignRole('Admin');
        $user2 = User::create(['name' => 'Lorena Ledezma', 'email' => 'lorenaledezma@sicoes.test', 'password' => bcrypt('saorikido')])->assignRole('Administrativo');
        $user3 = User::create(['name' => 'Martina Diaz', 'email' => 'martinadiaz@sicoes.test', 'password' => bcrypt('EvanKarlaSofia')])->assignRole('Prefecto');
        $user4 = User::create(['name' => 'Verónica Hernández', 'email' => 'veronicahernandez@sicoes.test', 'password' => bcrypt('veritoahg')])->assignRole('Directivo');
    }
}
