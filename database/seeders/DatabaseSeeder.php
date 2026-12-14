<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach ([
            ['name' => 'Admin KostCare', 'email' => 'admin@kostcare.test', 'role' => 'admin'],
            ['name' => 'Mahasiswa Demo', 'email' => 'mahasiswa@kostcare.test', 'role' => 'mahasiswa'],
            ['name' => 'Cleaner Demo', 'email' => 'cleaner@kostcare.test', 'role' => 'cleaner'],
        ] as $account) {
            User::updateOrCreate(['email' => $account['email']], [
                ...$account,
                'phone' => '081234567890',
                'password' => 'Kostcare123!',
            ]);
        }

        $this->call(ServiceSeeder::class);
    }
}
