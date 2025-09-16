<?php

namespace Database\Factories;

use App\Enums\MilestoneFileTypeEnum;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MilestoneFile>
 */
class MilestoneFileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'file' => 'images/default/milestoneFile.png',
            'file_name' => $this->faker->word,
            'latitude' => $this->faker->latitude,
            'longitude' => $this->faker->longitude,
            'pin' => $this->faker->postcode,
            'import_timestamp' => $this->faker->dateTimeThisYear()->format('Y-m-d H:i:s'),
            'type' => $this->faker->randomElement(MilestoneFileTypeEnum::values()),
        ];
    }
}
