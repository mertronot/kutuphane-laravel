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
        // Test Yöneticisi Kullanıcısı
        User::firstOrCreate(
            ['email' => 'admin@bto303.edu.tr'],
            [
                'name' => 'Kütüphane Yöneticisi',
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
            ]
        );

        $this->call([
            KategoriSeeder::class,
            KitapSeeder::class,
            UyeSeeder::class,
            OduncSeeder::class,
        ]);
    }
}
