<?php

namespace Database\Factories;

use App\Enums\MapTypeEnum;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Georeference>
 */
class GeoreferenceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'latitude' => $this->faker->latitude,
            'longitude' => $this->faker->longitude,
            'tenure' => $this->faker->randomElement(MapTypeEnum::values()),
            'name' => $this->faker->word,
        ];
    }
}
