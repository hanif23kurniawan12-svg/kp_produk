<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Jalankan semua seeder Apotek Kinanthi secara berurutan.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,       // 1. Buat role terlebih dahulu
            AdminSeeder::class,      // 2. Buat akun admin
            CategorySeeder::class,   // 3. Buat kategori produk
            ProductSeeder::class,    // 4. Buat produk (butuh kategori)
            ArticleSeeder::class,    // 5. Buat artikel kesehatan
            SiteSettingSeeder::class,// 6. Buat pengaturan situs
            TestimonialSeeder::class,// 7. Buat pengguna dummy + testimoni
        ]);
    }
}
