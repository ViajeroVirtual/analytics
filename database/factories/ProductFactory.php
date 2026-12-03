<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'name' => Str::title($name),
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(1, 99999),
            'category' => fake()->randomElement(['Hoja Fija', 'Navaja EDC', 'Defensa Personal', 'Machetes y Hachas']),
            'steel' => fake()->randomElement(['D2', 'S35VN', 'N690Co', '1095']),
            'short_description' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'price' => fake()->randomFloat(2, 20, 300),
            'stock' => fake()->numberBetween(5, 50),
            'image' => null,
            'video' => null,
            'tag' => null,
            'specs' => ['Longitud total' => '22 cm'],
            'is_featured' => false,
            'is_active' => true,
        ];
    }

    public function outOfStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'stock' => 0,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
