<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class MilestoneFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->sentence,
            'requirement' => $this->faker->paragraph(1),
            'time' => $this->faker->dateTimeBetween('-1 year', '+1 year')->format('Y-m-d'),
            'term_index' => $this->faker->word,
            'to_review' => $this->faker->boolean,
            'code' => $this->faker->word,
        ];
    }
}
