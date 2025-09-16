<?php

namespace Tests\Feature\Livewire;

use App\Enums\RoleEnum;
use App\Models\ImpactReport;
use App\Models\Organization;
use App\Models\Output;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ImpactReportRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_routes(): void
    {
        $org = Organization::factory()->create();
        $creator = User::factory()->create(['organization_id' => $org->id]);
        $output = Output::factory()->create(['organization_id' => $org->id, 'created_by' => $creator->id]);

        $this->get(route('impact-report', ['output' => $output]))->assertRedirect('/login');
        $this->get(route('impact-report.show', ['output' => $output]))->assertRedirect('/login');
    }

    public function test_impact_report_component_renders_for_authenticated_user(): void
    {
        $org = Organization::factory()->create();
        /** @var User $user */
        $user = User::factory()->createOne([
            'organization_id' => $org->id,
            'role' => RoleEnum::PROJECT_MANAGER,
        ]);
        $creator = User::factory()->create(['organization_id' => $org->id]);
        $output = Output::factory()->create(['organization_id' => $org->id, 'created_by' => $creator->id]);
        ImpactReport::factory()->create(['output_id' => $output->id]);

        $this->actingAs($user)
            ->get(route('impact-report', ['output' => $output]))
            ->assertStatus(200);
    }

    public function test_show_impact_report_renders_for_authenticated_user(): void
    {
        $org = Organization::factory()->create();
        /** @var User $user */
        $user = User::factory()->createOne([
            'organization_id' => $org->id,
            'role' => RoleEnum::PROJECT_MANAGER,
        ]);
        $creator = User::factory()->create(['organization_id' => $org->id]);
        $output = Output::factory()->create(['organization_id' => $org->id, 'created_by' => $creator->id]);
        ImpactReport::factory()->create(['output_id' => $output->id]);

        $this->actingAs($user)
            ->get(route('impact-report.show', ['output' => $output]))
            ->assertStatus(200);
    }
} 
