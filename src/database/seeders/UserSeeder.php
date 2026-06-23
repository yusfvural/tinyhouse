<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin Kullanıcısı
        User::create([
            'name' => 'Admin',
            'surname' => 'User',
            'email' => 'admin@tinyhouse.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Ev Sahibi Kullanıcılar
        User::factory()->count(20)->create([
            'role' => 'owner',
        ]);

        // Kiracı Kullanıcılar
        User::factory()->count(100)->create([
            'role' => 'tenant',
        ]);
    }
}
