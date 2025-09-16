<?php

namespace Tests\Feature\Http\Controllers;

use App\Enums\RoleEnum;
use App\Models\Organization;
use App\Models\Output;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OutputControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_outputs_index(): void
    {
        $this->get('/outputs')->assertRedirect('/login');
    }

    public function test_guest_is_redirected_from_outputs_show(): void
    {
        $organization = Organization::factory()->create();
        $creator = User::factory()->create(['organization_id' => $organization->id]);
        $output = Output::factory()->create(['organization_id' => $organization->id, 'created_by' => $creator->id]);

        $this->get(route('outputs.show', $output))->assertRedirect('/login');
    }

    public function test_index_renders_for_authenticated_user(): void
    {
        $organization = Organization::factory()->create();
        /** @var User $user */
        $user = User::factory()->createOne([
            'organization_id' => $organization->id,
            'role' => RoleEnum::PROJECT_MANAGER,
        ]);
        $creator = User::factory()->create(['organization_id' => $organization->id]);
        Output::factory()->count(2)->create(['organization_id' => $organization->id, 'created_by' => $creator->id]);

        $this->actingAs($user)
            ->get(route('outputs.index'))
            ->assertStatus(200);
    }

    public function test_show_renders_when_same_organization(): void
    {
        $organization = Organization::factory()->create();
        /** @var User $user */
        $user = User::factory()->createOne([
            'organization_id' => $organization->id,
            'role' => RoleEnum::PROJECT_MANAGER,
        ]);
        $creator = User::factory()->create(['organization_id' => $organization->id]);
        $output = Output::factory()->create(['organization_id' => $organization->id, 'created_by' => $creator->id]);

        $this->actingAs($user)
            ->get(route('outputs.show', $output))
            ->assertStatus(200);
    }

    public function test_show_forbidden_for_different_organization(): void
    {
        $orgA = Organization::factory()->create();
        $orgB = Organization::factory()->create();
        /** @var User $user */
        $user = User::factory()->createOne([
            'organization_id' => $orgA->id,
            'role' => RoleEnum::PROJECT_MANAGER,
        ]);
        $creatorB = User::factory()->create(['organization_id' => $orgB->id]);
        $output = Output::factory()->create(['organization_id' => $orgB->id, 'created_by' => $creatorB->id]);

        $this->actingAs($user)
            ->get(route('outputs.show', $output))
            ->assertStatus(403);
    }
} 
