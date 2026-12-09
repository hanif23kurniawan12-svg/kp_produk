<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Buat akun admin utama Apotek Kinanthi.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@apotekkinanthi.com'],
            [
                'name'      => 'Admin Apotek Kinanthi',
                'password'  => Hash::make('password'),
                'phone'     => '081234567890',
                'is_active' => true,
            ]
        );

        // Assign role admin
        $admin->assignRole('admin');

        $this->command->info('✓ Akun admin berhasil dibuat: admin@apotekkinanthi.com / password');
    }
}
