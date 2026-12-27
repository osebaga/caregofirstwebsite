<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $name = $this->faker->unique()->words(3, true);

        return [
            'name' => ucfirst($name),
            'sku' => 'SKU-' . strtoupper(Str::random(8)),

            'category_id' => Category::inRandomOrder()->first()?->id,
            'brand_id' => Brand::inRandomOrder()->first()?->id,
            'unit_id' => Unit::inRandomOrder()->first()?->id,

            'selling_price' => $this->faker->randomFloat(2, 500, 500000),

            'stock_quantity' => $this->faker->numberBetween(0, 200),

            'reorder_level' => $this->faker->numberBetween(5, 20),

            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
