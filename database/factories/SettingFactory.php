<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Setting>
 */
class SettingFactory extends Factory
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
        ];

        //  return [
        //     'name' => fake()->title(),
        //     'position' => fake()->sentence(),
        //     'image' => fake()->imageUrl('640', '480', 'members'),
        //     'facebook' => fake()->sentence(),
        //     'twitter' => fake()->sentence(),
        //     'linkedin' => fake()->sentence(),
        // ];
    }
}
