<?php

namespace Tests\Feature\Api;

use App\Enums\RoleEnum;
use App\Enums\FundingBasisEnum;
use App\Models\Milestone;
use App\Models\Organization;
use App\Models\Output;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class MilestoneFilesApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_milestone_files_endpoints(): void
    {
        $this->getJson('/api/milestone-files?milestone_id=1')->assertStatus(401);
        $this->postJson('/api/milestone-files', [])->assertStatus(401);
    }

    public function test_land_manager_can_upload_and_list_own_milestone_files(): void
    {
        Storage::fake('public');

        $org = Organization::factory()->create();
        $output = Output::factory()->create([
            'organization_id' => $org->id,
            'created_by' => User::factory()->create(['role' => RoleEnum::PROJECT_MANAGER, 'organization_id' => $org->id])->id,
            'funding_basis' => FundingBasisEnum::cases()[0]->value,
            'slug' => Str::slug(Str::uuid()->toString()),
        ]);

        $lm = User::factory()->create([
            'role' => RoleEnum::LAND_MANAGER,
            'organization_id' => $org->id,
            'output_id' => $output->id,
        ]);

        $milestone = Milestone::factory()->create([
            'output_id' => $output->id,
            'name' => 'M1',
        ]);

        $token = $lm->createToken('api')->plainTextToken;

        $file = UploadedFile::fake()->image('photo.jpg');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/milestone-files', [
                'milestone_id' => $milestone->id,
                'milestone_photo' => $file,
                'latitude' => 1.23,
                'longitude' => 4.56,
            ])
            ->assertStatus(201)
            ->assertJsonStructure(['milestoneFile' => ['id', 'file_name', 'file', 'land_manager_id', 'milestone_id']]);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/milestone-files?milestone_id='.$milestone->id)
            ->assertStatus(200)
            ->assertJsonStructure(['milestoneFiles']);
    }

    public function test_field_officer_uploads_and_lists_for_land_manager(): void
    {
        Storage::fake('public');

        $org = Organization::factory()->create();
        $output = Output::factory()->create([
            'organization_id' => $org->id,
            'created_by' => User::factory()->create(['role' => RoleEnum::PROJECT_MANAGER, 'organization_id' => $org->id])->id,
            'funding_basis' => FundingBasisEnum::cases()[0]->value,
            'slug' => Str::slug(Str::uuid()->toString()),
        ]);

        $officer = User::factory()->create([
            'role' => RoleEnum::FIELD_OFFICER,
            'organization_id' => $org->id,
        ]);

        $lm = User::factory()->create([
            'role' => RoleEnum::LAND_MANAGER,
            'organization_id' => $org->id,
            'output_id' => $output->id,
            'field_officer_id' => $officer->id,
        ]);

        $milestone = Milestone::factory()->create([
            'output_id' => $output->id,
            'name' => 'M1',
        ]);

        $token = $officer->createToken('api')->plainTextToken;

        $file = UploadedFile::fake()->image('photo.jpg');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/milestone-files', [
                'milestone_id' => $milestone->id,
                'milestone_photo' => $file,
                'land_manager_id' => $lm->id,
            ])
            ->assertStatus(201);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/milestone-files?milestone_id='.$milestone->id.'&land_manager_id='.$lm->id)
            ->assertStatus(200)
            ->assertJsonStructure(['milestoneFiles']);
    }
} 