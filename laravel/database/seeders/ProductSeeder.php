<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Buat data dummy produk Apotek Kinanthi.
     */
    public function run(): void
    {
        $jsonPath = database_path('data/products.json');
        if (file_exists($jsonPath)) {
            $products = json_decode(file_get_contents($jsonPath), true);
        } else {
            $products = [];
        }

        foreach ($products as $item) {
            $category = Category::where('slug', $item['category'])->first();
            if (!$category) continue;

            Product::firstOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($item['name'])],
                [
                    'category_id' => $category->id,
                    'name'        => $item['name'],
                    'price'       => $item['price'],
                    'stock'       => $item['stock'],
                    'description' => $item['description'],
                    'is_active'   => true,
                ]
            );
        }

        $this->command->info('✓ ' . count($products) . ' produk berhasil dibuat.');
    }
}
