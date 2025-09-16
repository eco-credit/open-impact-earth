<?php

namespace Tests\Feature\Http\Controllers\Users;

use App\Enums\RoleEnum;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SystemUserControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_index(): void
    {
        $this->get('/system-users')->assertRedirect('/login');
    }

    public function test_index_renders_for_authenticated_user(): void
    {
        $organization = Organization::factory()->create();
        /** @var User $viewer */
        $viewer = User::factory()->createOne([
            'organization_id' => $organization->id,
            'role' => RoleEnum::PROJECT_MANAGER,
        ]);
        User::factory()->count(2)->create([
            'organization_id' => $organization->id,
            'role' => RoleEnum::FIELD_OFFICER,
        ]);

        $this->actingAs($viewer)
            ->get(route('system-users.index'))
            ->assertStatus(200);
    }
} 
