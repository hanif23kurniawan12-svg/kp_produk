<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Buat role admin dan pengguna untuk sistem Apotek Kinanthi.
     */
    public function run(): void
    {
        // Reset cache role & permission
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Buat role
        Role::firstOrCreate(['name' => 'admin',    'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'pengguna', 'guard_name' => 'web']);

        $this->command->info('✓ Role admin dan pengguna berhasil dibuat.');
    }
}
