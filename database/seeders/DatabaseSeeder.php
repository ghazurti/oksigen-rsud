<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator Oksigen',
                'email' => 'admin@oksigen.local',
                'password' => bcrypt('password'),
                'role' => 'penerima',
                'unit' => null,
            ]
        );

        \App\Models\User::updateOrCreate(
            ['username' => 'staf'],
            [
                'name' => 'Staf Ruangan',
                'email' => 'staf@oksigen.local',
                'password' => bcrypt('password'),
                'role' => 'pembuat',
                'unit' => 'Melati',
            ]
        );

        \App\Models\User::updateOrCreate(
            ['username' => 'staf_igd'],
            [
                'name' => 'Staf IGD',
                'email' => 'igd@oksigen.local',
                'password' => bcrypt('password'),
                'role' => 'pembuat',
                'unit' => 'IGD',
            ]
        );

        \App\Models\User::updateOrCreate(
            ['username' => 'staf_cvcu'],
            [
                'name' => 'Staf CVCU',
                'email' => 'cvcu@oksigen.local',
                'password' => bcrypt('password'),
                'role' => 'pembuat',
                'unit' => 'CVCU',
            ]
        );

        \App\Models\User::updateOrCreate(
            ['username' => 'superadmin'],
            [
                'name' => 'Super Admin Oksigen',
                'email' => 'superadmin@oksigen.local',
                'password' => bcrypt('password'),
                'role' => 'superadmin',
                'unit' => null,
            ]
        );

        // --- Oxygen Stocks ---
        \App\Models\OxygenStock::updateOrCreate(
            ['name' => 'Tabung Besar'],
            ['quantity' => 60, 'unit' => 'Kubik']
        );

        \App\Models\OxygenStock::updateOrCreate(
            ['name' => 'Tabung Kecil'],
            ['quantity' => 25, 'unit' => 'Kubik']
        );
    }
}
