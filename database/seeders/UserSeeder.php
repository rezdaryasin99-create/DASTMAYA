<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $password = config('dastmaya.demo_password');

        User::factory()->admin()->create([
            'name' => 'Demo Admin',
            'email' => 'admin@example.com',
            'password' => $password,
        ]);

        User::factory()->agent()->create([
            'name' => 'Demo Agent',
            'email' => 'agent@example.com',
            'password' => $password,
        ]);

        User::factory()->create([
            'name' => 'Demo Customer',
            'email' => 'customer@example.com',
            'password' => $password,
        ]);

        User::factory(10)->create(['password' => $password]);
    }
}
