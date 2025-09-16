<?php

namespace Tests\Feature\Http\Controllers\Admin;

use App\Enums\RoleEnum;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientOwnerControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_admin_index(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_non_admin_forbidden_from_admin_index(): void
    {
        $org = Organization::factory()->create();
        /** @var User $user */
        $user = User::factory()->createOne([
            'organization_id' => $org->id,
            'role' => RoleEnum::PROJECT_MANAGER,
        ]);

        $this->actingAs($user)
            ->get(route('admin.client-owners.index'))
            ->assertStatus(403);
    }

    public function test_admin_can_view_admin_index(): void
    {
        $org = Organization::factory()->create();
        /** @var User $admin */
        $admin = User::factory()->createOne([
            'organization_id' => $org->id,
            'role' => RoleEnum::ADMIN,
        ]);
        // Create a client owner to populate the view
        User::factory()->create([
            'organization_id' => $org->id,
            'role' => RoleEnum::CLIENT_OWNER,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.client-owners.index'))
            ->assertStatus(200);
    }
} 
