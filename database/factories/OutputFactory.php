<?php

namespace Database\Factories;

use App\Enums\FundingBasisEnum;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Output>
 */
class OutputFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = $this->faker->company;
        $organization = Organization::factory()->create();
        $creator = User::factory()->create([
            'organization_id' => $organization->id,
        ]);

        return [
            'name' => $name,
            'funding_basis' => $this->faker->randomElement(FundingBasisEnum::values()),
            'reference_number' => $this->faker->unique()->numberBetween(1000, 9999),
            'location' => $this->faker->address,
            'target_sector' => $this->faker->word,
            'slug' => Str::slug($name),
            'created_by' => $creator->id,
            'organization_id' => $organization->id,
            'project_manager_id' => null,
        ];
    }
}
