<?php

namespace Tests\Feature\Api;

use App\Enums\FundingBasisEnum;
use App\Enums\RoleEnum;
use App\Models\Milestone;
use App\Models\Organization;
use App\Models\Output;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class MilestonesApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_milestones(): void
    {
        $this->getJson('/api/milestones')->assertStatus(401);
        $this->getJson('/api/milestones/1')->assertStatus(401);
    }

    public function test_land_manager_lists_and_shows_own_output_milestones(): void
    {
        $org = Organization::factory()->create();
        $output = Output::factory()->create([
            'organization_id' => $org->id,
            'created_by' => User::factory()->create(['role' => RoleEnum::PROJECT_MANAGER, 'organization_id' => $org->id])->id,
            'funding_basis' => FundingBasisEnum::cases()[0]->value,
            'slug' => Str::slug(Str::uuid()->toString()),
        ]);

        $milestones = Milestone::factory()->count(3)->create([
            'output_id' => $output->id,
        ]);

        $lm = User::factory()->create([
            'role' => RoleEnum::LAND_MANAGER,
            'organization_id' => $org->id,
            'output_id' => $output->id,
        ]);

        $token = $lm->createToken('api')->plainTextToken;

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/milestones')
            ->assertStatus(200)
            ->assertJsonStructure(['milestones']);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/milestones/'.$milestones->first()->id)
            ->assertStatus(200)
            ->assertJsonStructure(['milestone' => ['id']]);
    }

    public function test_field_officer_lists_milestones_for_org_and_can_filter_by_output(): void
    {
        $org = Organization::factory()->create();
        $output = Output::factory()->create([
            'organization_id' => $org->id,
            'created_by' => User::factory()->create(['role' => RoleEnum::PROJECT_MANAGER, 'organization_id' => $org->id])->id,
            'funding_basis' => FundingBasisEnum::cases()[0]->value,
            'slug' => Str::slug(Str::uuid()->toString()),
        ]);

        $milestones = Milestone::factory()->count(2)->create([
            'output_id' => $output->id,
        ]);

        $officer = User::factory()->create([
            'role' => RoleEnum::FIELD_OFFICER,
            'organization_id' => $org->id,
        ]);

        $token = $officer->createToken('api')->plainTextToken;

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/milestones?output_id='.$output->id)
            ->assertStatus(200)
            ->assertJsonStructure(['milestones']);
    }
} 