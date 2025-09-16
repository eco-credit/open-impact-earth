<?php

namespace Tests\Feature\Api;

use App\Enums\FundingBasisEnum;
use App\Enums\RoleEnum;
use App\Models\Organization;
use App\Models\Output;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class OutputIndexShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_outputs(): void
    {
        $this->getJson('/api/outputs')->assertStatus(401);
    }

    public function test_field_officer_sees_organization_outputs(): void
    {
        $org = Organization::factory()->create();
        $officer = User::factory()->create([
            'role' => RoleEnum::FIELD_OFFICER,
            'organization_id' => $org->id,
        ]);

        $outputsInOrg = Output::factory()->count(2)->create([
            'organization_id' => $org->id,
            'created_by' => $officer->id,
            'funding_basis' => FundingBasisEnum::cases()[0]->value,
            'slug' => Str::slug(Str::uuid()->toString()),
        ]);

        $outputsOther = Output::factory()->count(1)->create([
            'organization_id' => Organization::factory()->create()->id,
            'created_by' => $officer->id,
            'funding_basis' => FundingBasisEnum::cases()[0]->value,
            'slug' => Str::slug(Str::uuid()->toString()),
        ]);

        $token = $officer->createToken('api')->plainTextToken;

        $res = $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/outputs')
            ->assertStatus(200)
            ->json('outputs');

        $this->assertCount(2, $res);
    }

    public function test_land_manager_sees_only_their_output_in_index_and_show(): void
    {
        $org = Organization::factory()->create();
        $output = Output::factory()->create([
            'organization_id' => $org->id,
            'created_by' => User::factory()->create(['role' => RoleEnum::PROJECT_MANAGER, 'organization_id' => $org->id])->id,
            'funding_basis' => FundingBasisEnum::cases()[0]->value,
            'slug' => Str::slug(Str::uuid()->toString()),
        ]);

        $landManager = User::factory()->create([
            'role' => RoleEnum::LAND_MANAGER,
            'organization_id' => $org->id,
            'output_id' => $output->id,
        ]);

        $otherOutput = Output::factory()->create([
            'organization_id' => $org->id,
            'created_by' => $landManager->id,
            'funding_basis' => FundingBasisEnum::cases()[0]->value,
            'slug' => Str::slug(Str::uuid()->toString()),
        ]);

        $token = $landManager->createToken('api')->plainTextToken;

        $index = $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/outputs')
            ->assertStatus(200)
            ->json('outputs');

        $this->assertCount(1, $index);
        $this->assertEquals($output->id, $index[0]['id']);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/outputs/'.$otherOutput->slug)
            ->assertStatus(403);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/outputs/'.$output->slug)
            ->assertStatus(200)
            ->assertJson(['output' => ['id' => $output->id]]);
    }
} 