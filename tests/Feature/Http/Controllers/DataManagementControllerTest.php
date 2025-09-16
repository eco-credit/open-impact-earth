<?php

namespace Tests\Feature\Http\Controllers;

use App\Enums\RoleEnum;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DataManagementControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_index(): void
    {
        $this->get('/data-management')->assertRedirect('/login');
    }

    public function test_index_renders_for_authenticated_user(): void
    {
        $organization = Organization::factory()->create();
        /** @var User $user */
        $user = User::factory()->createOne([
            'organization_id' => $organization->id,
            'role' => RoleEnum::PROJECT_MANAGER,
        ]);

        $this->actingAs($user)
            ->get(route('data-management.index'))
            ->assertStatus(200);
    }
} 
