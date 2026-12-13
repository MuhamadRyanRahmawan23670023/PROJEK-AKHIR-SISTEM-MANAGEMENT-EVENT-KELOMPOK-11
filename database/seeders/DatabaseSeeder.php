<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['Technology', 'Workshop', 'Seminar', 'Design'];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['name' => $cat]);
        }

        // Akun Resmi Admin
        User::firstOrCreate(
            ['email' => 'admin@eventify.com'],
            [
                'name'     => 'Admin Eventify',
                'role'     => 'admin',
                'password' => Hash::make('password'),
            ]
        );

        // Akun Contoh User / Peserta
        User::firstOrCreate(
            ['email' => 'user@eventify.com'],
            [
                'name'     => 'Budi Peserta',
                'role'     => 'user',
                'password' => Hash::make('password'),
            ]
        );
    }
}