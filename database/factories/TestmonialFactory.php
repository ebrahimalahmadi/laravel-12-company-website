<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Testmonial>
 */
class TestmonialFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->title(),
            'position' => fake()->sentence(),
            // 'image' => fake()->paragraph(),
            // 'image' => 'def.png',
            // 'image' => fake()->image('def.png'),
            'image' => fake()->imageUrl('640', '480', 'Testmonials'),
            'description' => fake()->sentence(),
        ];
    }
}
