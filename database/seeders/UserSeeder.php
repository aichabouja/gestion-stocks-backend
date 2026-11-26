<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrateur',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => 'admin123',
            'role' => 'Administrateur',
            'status' => 'Actif',
        ]);

        User::create([
            'name' => 'Gestionnaire Demo',
            'username' => 'gestionnaire',
            'email' => 'gestionnaire@example.com',
            'password' => 'gestionnaire123',
            'role' => 'Gestionnaire',
            'status' => 'Actif',
        ]);
    }
}
