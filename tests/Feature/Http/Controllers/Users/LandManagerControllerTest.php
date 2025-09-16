<?php

namespace Tests\Feature\Http\Controllers\Users;

use App\Enums\RoleEnum;
use App\Models\Organization;
use App\Models\Output;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandManagerControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_show(): void
    {
        $org = Organization::factory()->create();
        $creator = User::factory()->create(['organization_id' => $org->id]);
        $output = Output::factory()->create(['organization_id' => $org->id, 'created_by' => $creator->id]);
        $landManager = User::factory()->create([
            'organization_id' => $org->id,
            'output_id' => $output->id,
            'role' => RoleEnum::LAND_MANAGER,
        ]);

        $this->get(route('outputs.land-managers.show', ['output' => $output, 'land_manager' => $landManager]))
            ->assertRedirect('/login');
    }

    public function test_show_renders_for_valid_land_manager_of_output(): void
    {
        $org = Organization::factory()->create();
        /** @var User $user */
        $user = User::factory()->createOne([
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

        $this->actingAs($user)
            ->get(route('outputs.land-managers.show', ['output' => $output, 'land_manager' => $landManager]))
            ->assertStatus(200);
    }

    public function test_show_forbidden_when_user_is_not_land_manager_or_mismatch(): void
    {
        $org = Organization::factory()->create();
        /** @var User $user */
        $user = User::factory()->createOne([
            'organization_id' => $org->id,
            'role' => RoleEnum::PROJECT_MANAGER,
        ]);
        $creator = User::factory()->create(['organization_id' => $org->id]);
        $output = Output::factory()->create(['organization_id' => $org->id, 'created_by' => $creator->id]);
        $otherOutput = Output::factory()->create(['organization_id' => $org->id, 'created_by' => $creator->id]);
        $wrongUser = User::factory()->create([
            'organization_id' => $org->id,
            'output_id' => $otherOutput->id,
            'role' => RoleEnum::FIELD_OFFICER,
        ]);

        $this->actingAs($user)
            ->get(route('outputs.land-managers.show', ['output' => $output, 'land_manager' => $wrongUser]))
            ->assertStatus(403);
    }
} 
