<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin Demo',
            'email' => 'admin@demo.test',
            'role' => 'admin',
            'password' => 'password',
        ]);

        User::factory()->create([
            'name' => 'Cajero Demo',
            'email' => 'cajero@demo.test',
            'role' => 'cajero',
            'password' => 'password',
        ]);

        User::factory()->create([
            'name' => 'Mesero Demo',
            'email' => 'mesero@demo.test',
            'role' => 'mesero',
            'password' => 'password',
        ]);
    }
}
