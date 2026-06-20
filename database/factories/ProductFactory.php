<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);

        return [
            'category_id'   => Category::factory(),
            'name'          => ucfirst($name),
            'slug'          => Str::slug($name),
            'description'   => fake()->paragraph(),
            'price'         => fake()->randomFloat(2, 10, 500),
            'compare_price' => fake()->randomFloat(2, 500, 600),
            'stock'         => fake()->numberBetween(0, 100),
            'sku'           => fake()->unique()->ean8(),
            'is_active'     => true,
            'is_featured'   => false,
        ];
    }
}
