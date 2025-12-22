<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@banksampah.com'],
            [
                'name' => 'Admin Sistem',
                'password' => Hash::make('password'), // Ganti 'password' dengan password aman
                'role' => 'admin',
                'email_verified_at' => now(), // Langsung verifikasi
                'telepon' => '081234567890',
                'alamat' => 'Jalan Pampang III',
            ]
        );
    }
}