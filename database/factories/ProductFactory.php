<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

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
        return [
            "name" => fake()->randomElement(
                ['Laptop', 'Smartphone', 'Headphones', 'Camera', 'Smartwatch', 'Tablet', 'Gaming Console', 'Bluetooth Speaker', 
                 'External Hard Drive', 'Wireless Charger']). ' ' . fake()->unique()->numberBetween(1, 50),
            "description" => $this->faker->sentence(),
            "price" => $this->faker->randomFloat(2, 1,100), 
            "image" => 'https://picsum.photos/'.fake()->numberBetween(200, 400).'/'.fake()->numberBetween(200, 400).'.jpg',
            "stock" => $this->faker->numberBetween(1, 100),
            "status" => 'active',
        ];
    }
}
