<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        //  Product::factory()->count(100)->create();
        $categoryId = DB::table('categories')->first()->id ?? 1;
        $brandId = DB::table('brands')->first()->id ?? 1;
        $unitId = DB::table('units')->first()->id ?? 1;
        $products = [
            [
                'name' => 'Azam Apple Punch',
                'sku' => 'PROD-AZAM-APPLE-PUNCH',
                'category_id' => $categoryId,
                'unit_id' => $unitId,
                'selling_price' => 2500.00,
                'stock_quantity' => 0,
                'reorder_level' => 10,
                'brands' => [$brandId],
            ],
            [
                'name' => 'Azam Energy Drink',
                'sku' => 'PROD-AZAM-ENERGY-DRINK',
                'category_id' => $categoryId,
                'unit_id' => $unitId,
                'selling_price' => 2000.00,
                'stock_quantity' => 0,
                'reorder_level' => 15,
                'brands' => [$brandId],
            ],
            [
                'name' => 'Azam Cola (N)',
                'sku' => 'PROD-AZAM-COLA-N',
                'category_id' => $categoryId,
                'unit_id' => $unitId,
                'selling_price' => 1500.00,
                'stock_quantity' => 0,
                'reorder_level' => 20,
                'brands' => [$brandId],
            ],
            [
                'name' => 'Azam Cola (K)',
                'sku' => 'PROD-AZAM-COLA-K',
                'category_id' => $categoryId,
                'unit_id' => $unitId,
                'selling_price' => 1500.00,
                'stock_quantity' => 0,
                'reorder_level' => 20,
                'brands' => [$brandId],
            ],
            [
                'name' => 'Azam Embe Juice',
                'sku' => 'PROD-AZAM-EMBE-JUICE',
                'category_id' => $categoryId,
                'unit_id' => $unitId,
                'selling_price' => 1800.00,
                'stock_quantity' => 0,
                'reorder_level' => 25,
                'brands' => [$brandId],
            ],
            [
                'name' => 'Azam Malti Drink',
                'sku' => 'PROD-AZAM-MALTI',
                'category_id' => $categoryId,
                'unit_id' => $unitId,
                'selling_price' => 1700.00,
                'stock_quantity' => 90,
                'reorder_level' => 20,
                'brands' => [$brandId],
            ],
            [
                'name' => 'Azam Malti Coffee',
                'sku' => 'PROD-AZAM-MALTI-COFFEE',
                'category_id' => $categoryId,
                'unit_id' => $unitId,
                'selling_price' => 1900.00,
                'stock_quantity' => 0,
                'reorder_level' => 15,
                'brands' => [$brandId],
            ],
        ];

        foreach ($products as $data) {

            $product = Product::create([
                'name' => $data['name'],
                'sku' => $data['sku'],
                'category_id' => $data['category_id'],
                'unit_id' => $data['unit_id'],
                'selling_price' => $data['selling_price'],
                'stock_quantity' => $data['stock_quantity'],
                'reorder_level' => $data['reorder_level'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Attach brand(s) via pivot table
            $product->brands()->attach($data['brands']);
        }
    }
}
