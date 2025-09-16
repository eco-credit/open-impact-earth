<?php

namespace Tests\Feature\Livewire;

use App\Enums\RoleEnum;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountComponentRouteTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_account(): void
    {
        $this->get('/account')->assertRedirect('/login');
    }

    public function test_account_page_renders_for_authenticated_user(): void
    {
        $org = Organization::factory()->create();
        /** @var User $user */
        $user = User::factory()->createOne([
            'organization_id' => $org->id,
            'role' => RoleEnum::PROJECT_MANAGER,
        ]);

        $this->actingAs($user)
            ->get(route('account'))
            ->assertStatus(200);
    }
} 
