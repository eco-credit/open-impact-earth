<?php

namespace Tests\Feature\http\Controllers;

use App\Enums\RoleEnum;
use App\Models\Output;
use App\Models\User;
use DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class OuputControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $clientOwner;

    public function setUp(): void
    {
        parent::setUp();

        // Run database seeder
        $this->seed();

        $this->clientOwner = User::findByRole(RoleEnum::CLIENT_OWNER)
            ->first();
    }

    // We only need one authenication test, all output routes are in the same middleware group
    public function test_user_needs_to_be_authenticated_to_view_index(): void
    {
        $this->get(route('outputs.index'))
            ->assertStatus(302);

        $this->actingAs($this->clientOwner)->get(route('outputs.index'))
            ->assertStatus(200);
    }

    public function test_user_can_view_the_show_output_page(): void
    {
        $output = Output::first();

        $response = $this->actingAs($this->clientOwner)
            ->get(route('outputs.show', ['output' => $output]))
            ->assertStatus(200)
            ->assertSee($output->name);
    }

    public function test_cannot_view_an_output_for_another_organisation(): void
    {
        $clientOwner = User::findByRole(RoleEnum::CLIENT_OWNER)
            ->where('organization_id', 2)
            ->first();

        $output = $this->clientOwner->organization->outputs()->first();

        $this->actingAs($clientOwner)
            ->get(route('outputs.show', ['output' => $output]))
            ->assertStatus(403);
    }
}
