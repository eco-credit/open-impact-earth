<?php

namespace Tests\Feature\Http\Controllers;

use App\Enums\RoleEnum;
use App\Models\Georeference;
use App\Models\LandArea;
use App\Models\Organization;
use App\Models\Output;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandAreaControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_edit_and_update(): void
    {
        $org = Organization::factory()->create();
        $creator = User::factory()->create(['organization_id' => $org->id]);
        $output = Output::factory()->create(['organization_id' => $org->id, 'created_by' => $creator->id]);
        $manager = User::factory()->create([
            'organization_id' => $org->id,
            'output_id' => $output->id,
            'role' => RoleEnum::LAND_MANAGER,
        ]);
        $centre = Georeference::factory()->create([
            'land_manager_id' => $manager->id,
            'output_id' => $output->id,
        ]);
        $landArea = LandArea::factory()->create([
            'land_manager_id' => $manager->id,
            'output_id' => $output->id,
            'georeference_id' => $centre->id,
        ]);

        $this->get(route('land-areas.edit', $landArea))->assertRedirect('/login');
        $this->put(route('land-areas.update', $landArea), [
            'area' => 12.5,
            'latitude' => 1.23,
            'longitude' => 3.21,
        ])->assertRedirect('/login');
    }

    public function test_edit_renders_for_same_organization_and_forbidden_for_different(): void
    {
        $orgA = Organization::factory()->create();
        $orgB = Organization::factory()->create();
        /** @var User $viewer */
        $viewer = User::factory()->createOne([
            'organization_id' => $orgA->id,
            'role' => RoleEnum::PROJECT_MANAGER,
        ]);
        $creatorA = User::factory()->create(['organization_id' => $orgA->id]);
        $creatorB = User::factory()->create(['organization_id' => $orgB->id]);
        $outputA = Output::factory()->create(['organization_id' => $orgA->id, 'created_by' => $creatorA->id]);
        $outputB = Output::factory()->create(['organization_id' => $orgB->id, 'created_by' => $creatorB->id]);
        $lmA = User::factory()->create([
            'organization_id' => $orgA->id,
            'output_id' => $outputA->id,
            'role' => RoleEnum::LAND_MANAGER,
        ]);
        $lmB = User::factory()->create([
            'organization_id' => $orgB->id,
            'output_id' => $outputB->id,
            'role' => RoleEnum::LAND_MANAGER,
        ]);
        $centreA = Georeference::factory()->create([
            'land_manager_id' => $lmA->id,
            'output_id' => $outputA->id,
        ]);
        $centreB = Georeference::factory()->create([
            'land_manager_id' => $lmB->id,
            'output_id' => $outputB->id,
        ]);
        $landAreaA = LandArea::factory()->create([
            'land_manager_id' => $lmA->id,
            'output_id' => $outputA->id,
            'georeference_id' => $centreA->id,
        ]);
        $landAreaB = LandArea::factory()->create([
            'land_manager_id' => $lmB->id,
            'output_id' => $outputB->id,
            'georeference_id' => $centreB->id,
        ]);

        $this->actingAs($viewer)
            ->get(route('land-areas.edit', $landAreaA))
            ->assertStatus(200);

        $this->actingAs($viewer)
            ->get(route('land-areas.edit', $landAreaB))
            ->assertStatus(403);
    }

    public function test_update_persists_changes_and_redirects(): void
    {
        $org = Organization::factory()->create();
        /** @var User $viewer */
        $viewer = User::factory()->createOne([
            'organization_id' => $org->id,
            'role' => RoleEnum::PROJECT_MANAGER,
        ]);
        $creator = User::factory()->create(['organization_id' => $org->id]);
        $output = Output::factory()->create(['organization_id' => $org->id, 'created_by' => $creator->id]);
        $landManager = User::factory()->create([
            'organization_id' => $org->id,
            'output_id' => $output->id,
            'role' => RoleEnum::LAND_MANAGER,
        ]);
        $centre = Georeference::factory()->create([
            'land_manager_id' => $landManager->id,
            'output_id' => $output->id,
        ]);
        $landArea = LandArea::factory()->create([
            'land_manager_id' => $landManager->id,
            'output_id' => $output->id,
            'georeference_id' => $centre->id,
        ]);

        $response = $this->actingAs($viewer)
            ->put(route('land-areas.update', $landArea), [
                'area' => 99.7,
                'latitude' => 10.5,
                'longitude' => 20.5,
            ]);

        $response->assertRedirect(route('outputs.land-managers.show', ['land_manager' => $landManager, 'output' => $output]));

        $landArea->refresh();
        $this->assertSame('hectares', $landArea->units);
        $this->assertEquals(99.7, $landArea->value);
        $this->assertEquals(10.5, $landArea->centre->latitude);
        $this->assertEquals(20.5, $landArea->centre->longitude);
    }
} 
