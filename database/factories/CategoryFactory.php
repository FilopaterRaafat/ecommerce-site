<?php

namespace Database\Factories;

use App\Models\category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title'=> $this->faker->name(),
            'slug'=> $this->faker->unique()->slug(),
            'image'=> $this->faker->imageUrl(600,400,'categories'),

        ];
    }
}
