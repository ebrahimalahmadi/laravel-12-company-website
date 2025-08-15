<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Message>
 */
class MessageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // // 'title' => fake()->title(),

            // 'name' => fake()->title(),
            // 'email' => fake()->sentence(),
            // 'subject' => fake()->paragraph(),
            // 'message' => fake()->sentence(),

            'name' => fake()->name(),
            'email' => fake()->email(),
            'subject' => fake()->sentence(),
            'message' => fake()->sentence(),
        ];
    }
}
