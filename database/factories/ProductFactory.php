<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = ucwords(fake()->unique()->words(2, true));
        $productionDate = now()->subDays(fake()->numberBetween(0, 2));

        return [
            'category_id' => Category::factory(),
            'name' => $name,
            'slug' => Str::slug($name),
            'price' => fake()->numberBetween(10, 60) * 1000,
            'stock' => fake()->numberBetween(2, 50),
            'description' => fake()->sentence(12),
            'status' => fake()->randomElement(['active', 'active', 'active', 'inactive']),
            'production_date' => $productionDate->toDateString(),
            'expiration_date' => $productionDate->copy()->addDays(fake()->numberBetween(2, 7))->toDateString(),
        ];
    }
}
