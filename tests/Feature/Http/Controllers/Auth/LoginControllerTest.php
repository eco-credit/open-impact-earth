<?php

namespace Tests\Feature\Http\Controllers\Auth;

use App\Enums\RoleEnum;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_shows_login_form_to_guests(): void
    {
        $this->get('/')->assertStatus(200);
    }

    public function test_authenticated_user_is_redirected_to_home(): void
    {
        $org = Organization::factory()->create();
        /** @var User $user */
        $user = User::factory()->createOne([
            'organization_id' => $org->id,
            'role' => RoleEnum::PROJECT_MANAGER,
        ]);

        $this->actingAs($user)
            ->get('/')
            ->assertRedirect('/');
    }
} 
