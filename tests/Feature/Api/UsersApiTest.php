<?php

namespace Tests\Feature\Api;

use App\Enums\RoleEnum;
use App\Models\Organization;
use App\Models\Output;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class UsersApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_user_endpoints(): void
    {
        $this->getJson('/api/user')->assertStatus(401);
        $this->putJson('/api/user', [])->assertStatus(401);
        $this->deleteJson('/api/user')->assertStatus(401);
    }

    public function test_show_authenticated_user_returns_projects_and_optional_plots(): void
    {
        $org = Organization::factory()->create();
        $output = Output::factory()->create([
            'organization_id' => $org->id,
            'created_by' => User::factory()->create(['role' => RoleEnum::PROJECT_MANAGER, 'organization_id' => $org->id])->id,
            'funding_basis' => \App\Enums\FundingBasisEnum::cases()[0]->value,
            'slug' => Str::slug(Str::uuid()->toString()),
        ]);

        $lm = User::factory()->create([
            'role' => RoleEnum::LAND_MANAGER,
            'organization_id' => $org->id,
            'output_id' => $output->id,
        ]);

        $token = $lm->createToken('api')->plainTextToken;

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/user')
            ->assertStatus(200)
            ->assertJsonStructure(['user' => ['id', 'name', 'email', 'role', 'unique_identifier', 'projects']]);
    }

    public function test_update_authenticated_user(): void
    {
        $user = User::factory()->create([
            'role' => RoleEnum::LAND_MANAGER,
        ]);

        $token = $user->createToken('api')->plainTextToken;

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->putJson('/api/user', [
                'email' => 'new@example.com',
                'first_name' => 'New',
                'last_name' => 'Name',
            ])
            ->assertStatus(200)
            ->assertJson(['success' => 'User information updated']);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email' => 'new@example.com',
            'first_name' => 'New',
            'last_name' => 'Name',
        ]);
    }

    public function test_delete_authenticated_user(): void
    {
        $user = User::factory()->create([
            'role' => RoleEnum::LAND_MANAGER,
        ]);

        $token = $user->createToken('api')->plainTextToken;

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->deleteJson('/api/user')
            ->assertStatus(200)
            ->assertJson(['success' => 'User removed from system']);

        $this->assertDatabaseMissing('users', [
            'id' => $user->id,
        ]);
    }
} 