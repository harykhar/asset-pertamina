<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
{
    \App\Models\User::factory()->create([
        'name' => 'Admin Pertamina',
        'email' => 'admin@gmail.com',
        'password' => bcrypt('admin123'),
        'role' => 'Super Admin', // Memastikan user memiliki akses ke dashboard
    ]);
}
}
