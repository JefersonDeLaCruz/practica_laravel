<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Producto>
 */
class ProductoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'nombreProducto' => $this->faker->word(),
            'precioProducto' => $this->faker->randomFloat(2, 10, 150),
            'stock' => fake()->numberBetween(5,50)
        ];
    }
}
