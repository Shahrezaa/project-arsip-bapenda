<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DummyUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userData = [
            [
                'name'=>'Super Admin',
                'role'=>'superAdmin',
                'password'=>bcrypt('123')
            ],
            [
                'name'=>'Admin',
                'role'=>'admin',
                'password'=>bcrypt('123')
            ],
            [
                'name'=>'Pegawai',
                'role'=>'pegawai',
                'password'=>bcrypt('123')
            ]
            ];

        foreach ($userData as $user) {
            // Jika user sudah ada berdasarkan email, update datanya
            User::updateOrInsert(
                ['name' => $user['name']], 
                [
                    'role' => $user['role'],
                    'password' => $user['password'],
                    'updated_at' => now()
                ]
            );
        }
    }
}
