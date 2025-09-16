<?php

namespace Tests\Feature\Api;

use App\Enums\RoleEnum;
use App\Models\Georeference;
use App\Models\LandArea;
use App\Models\Organization;
use App\Models\Output;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class LandAreaApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_land_area_endpoints(): void
    {
        $this->postJson('/api/land-areas', [])->assertStatus(401);
        $this->getJson('/api/land-areas/1')->assertStatus(401);
        $this->deleteJson('/api/land-areas/1')->assertStatus(401);
    }

    public function test_field_officer_can_create_quick_map_for_land_manager_and_view_it(): void
    {
        $org = Organization::factory()->create();
        $output = Output::factory()->create([
            'organization_id' => $org->id,
            'created_by' => User::factory()->create(['role' => RoleEnum::PROJECT_MANAGER, 'organization_id' => $org->id])->id,
            'funding_basis' => \App\Enums\FundingBasisEnum::cases()[0]->value,
            'slug' => Str::slug(Str::uuid()->toString()),
        ]);

        $officer = User::factory()->create([
            'role' => RoleEnum::FIELD_OFFICER,
            'organization_id' => $org->id,
        ]);

        $landManager = User::factory()->create([
            'role' => RoleEnum::LAND_MANAGER,
            'organization_id' => $org->id,
            'output_id' => $output->id,
            'field_officer_id' => $officer->id,
        ]);

        $centre = Georeference::factory()->create([
            'land_manager_id' => $landManager->id,
            'output_id' => $output->id,
            'centre' => 1,
        ]);

        $token = $officer->createToken('api')->plainTextToken;

        $res = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/land-areas', [
                'georeference_id' => $centre->id,
                'land_manager_id' => $landManager->id,
                'points' => [
                    ['latitude' => 1.1, 'longitude' => 2.2],
                    ['latitude' => 3.3, 'longitude' => 4.4],
                ],
            ])
            ->assertStatus(201)
            ->json('land_area');

        $this->assertArrayHasKey('id', $res);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/land-areas/'.$res['id'].'?land_manager_id='.$landManager->id)
            ->assertStatus(200)
            ->assertJsonStructure(['landArea' => ['id', 'points']]);
    }

    public function test_land_manager_can_create_estimated_map_for_self_and_delete(): void
    {
        $org = Organization::factory()->create();
        $output = Output::factory()->create([
            'organization_id' => $org->id,
            'created_by' => User::factory()->create(['role' => RoleEnum::PROJECT_MANAGER, 'organization_id' => $org->id])->id,
            'funding_basis' => \App\Enums\FundingBasisEnum::cases()[0]->value,
            'slug' => Str::slug(Str::uuid()->toString()),
        ]);

        $landManager = User::factory()->create([
            'role' => RoleEnum::LAND_MANAGER,
            'organization_id' => $org->id,
            'output_id' => $output->id,
        ]);

        $centre = Georeference::factory()->create([
            'land_manager_id' => $landManager->id,
            'output_id' => $output->id,
            'centre' => 1,
        ]);

        $token = $landManager->createToken('api')->plainTextToken;

        $res = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/land-areas', [
                'georeference_id' => $centre->id,
                'units' => 'acres',
                'value' => 12.5,
            ])
            ->assertStatus(201)
            ->json('land_area');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->deleteJson('/api/land-areas/'.$res['id'])
            ->assertStatus(200)
            ->assertJson(['success' => 'Land area deleted']);
    }
} 