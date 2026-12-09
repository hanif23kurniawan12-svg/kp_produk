<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Buat data dummy kategori produk Apotek Kinanthi.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Obat Bebas',         'slug' => 'obat-bebas',         'icon' => 'pill'],
            ['name' => 'Vitamin & Suplemen',  'slug' => 'vitamin-suplemen',   'icon' => 'vitamin'],
            ['name' => 'Alat Kesehatan',      'slug' => 'alat-kesehatan',     'icon' => 'stethoscope'],
            ['name' => 'Obat Resep',          'slug' => 'obat-resep',         'icon' => 'prescription'],
            ['name' => 'Perawatan Pribadi',   'slug' => 'perawatan-pribadi',  'icon' => 'care'],
            ['name' => 'Herbal & Tradisional','slug' => 'herbal-tradisional', 'icon' => 'herb'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }

        $this->command->info('✓ ' . count($categories) . ' kategori berhasil dibuat.');
    }
}
