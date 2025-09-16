<?php

namespace Tests\Feature\Api;

use App\Enums\RoleEnum;
use App\Models\Georeference;
use App\Models\Organization;
use App\Models\Output;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class GeoreferenceApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_georeference_endpoints(): void
    {
        $this->postJson('/api/georeferences', [])->assertStatus(401);
        $this->getJson('/api/georeferences/1')->assertStatus(401);
        $this->putJson('/api/georeferences/1', [])->assertStatus(401);
        $this->deleteJson('/api/georeferences/1')->assertStatus(401);
    }

    public function test_field_officer_can_create_centre_for_land_manager_and_view_update_delete(): void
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

        $token = $officer->createToken('api')->plainTextToken;

        $created = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/georeferences?land_manager_id='.$landManager->id, [
                'name' => 'Centre Point',
                'latitude' => 10.1,
                'longitude' => 11.2,
                'output_id' => $output->id,
            ])
            ->assertStatus(201)
            ->json('georeference');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/georeferences/'.$created['id'].'?land_manager_id='.$landManager->id)
            ->assertStatus(200)
            ->assertJson(['georeference' => ['id' => $created['id'], 'centre' => 1]]);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->putJson('/api/georeferences/'.$created['id'].'?land_manager_id='.$landManager->id, [
                'name' => 'Updated Centre',
            ])
            ->assertStatus(200)
            ->assertJson(['georeference' => ['name' => 'Updated Centre']]);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->deleteJson('/api/georeferences/'.$created['id'].'?land_manager_id='.$landManager->id)
            ->assertStatus(200)
            ->assertJson(['success' => 'Georeference deleted']);
    }

    public function test_land_manager_crud_on_own_georeferences(): void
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

        $token = $landManager->createToken('api')->plainTextToken;

        $created = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/georeferences', [
                'name' => 'Centre Point',
                'latitude' => 10.1,
                'longitude' => 11.2,
                'output_id' => $output->id,
            ])
            ->assertStatus(201)
            ->json('georeference');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/georeferences/'.$created['id'])
            ->assertStatus(200)
            ->assertJson(['georeference' => ['id' => $created['id'], 'centre' => 1]]);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->putJson('/api/georeferences/'.$created['id'], [
                'name' => 'Updated Centre',
            ])
            ->assertStatus(200)
            ->assertJson(['georeference' => ['name' => 'Updated Centre']]);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->deleteJson('/api/georeferences/'.$created['id'])
            ->assertStatus(200)
            ->assertJson(['success' => 'Georeference deleted']);
    }
} 