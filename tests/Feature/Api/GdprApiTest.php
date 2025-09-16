<?php

namespace Tests\Feature\Api;

use App\Enums\RoleEnum;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GdprApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_submit_gdpr(): void
    {
        $this->postJson('/api/gdpr', [])->assertStatus(401);
    }

    public function test_authenticated_user_can_submit_gdpr_preferences(): void
    {
        $user = User::factory()->create([
            'role' => RoleEnum::LAND_MANAGER,
            'consent' => false,
            'data_processing' => false,
            'data_sharing' => false,
        ]);

        $token = $user->createToken('api')->plainTextToken;

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/gdpr', [
                'data_processing' => true,
                'data_sharing' => true,
            ])
            ->assertStatus(200)
            ->assertJson(['success' => 'GDPR options submitted']);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'consent' => 1,
            'data_processing' => 1,
            'data_sharing' => 1,
        ]);
    }
} 