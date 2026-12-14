<?php

namespace Database\Factories;

use App\Models\category;
use App\Models\product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<product>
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
            'category_id'=> category::all()->random()->id,
            'title'=> $this->faker->name(),
            'description'=> $this->faker->sentence(50),
            'price'=> $this->faker->randomFloat(2,1000,5000),
            'stock'=> $this->faker->numberBetween(50,100),
            'slug'=> $this->faker->unique()->slug(),
            'is_active'=> $this->faker->boolean(),
            'is_featured'=> $this->faker->boolean(),
            'image'=> $this->faker->imageUrl(600,400,'products'),
        ];
    }
}
