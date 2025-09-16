<?php

namespace Database\Seeders;

use App\Enums\RoleEnum;
use App\Models\Georeference;
use App\Models\LandArea;
use App\Models\Milestone;
use App\Models\MilestoneFile;
use App\Models\Organization;
use App\Models\Output;
use App\Models\User;
use Database\Factories\LandManagerFactory;
use Database\Factories\MilestoneFactory;
use Database\Factories\SystemUserFactory;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'email' => 'admin@email.com',
            'password' => Hash::make('Secret11'),
            'role' => RoleEnum::ADMIN,
        ]);

        $organization = Organization::factory()->create(['id' => 1]);

        $organization2 = Organization::factory()->create(['id' => 2]);

        // Set the name and password to allow for dev login
        $clientOwner = User::factory()->create([
            'email' => 'clientOwner@email.com',
            'password' => Hash::make('Secret11'),
            'role' => RoleEnum::CLIENT_OWNER,
            'organization_id' => $organization->id,
        ]);

        $clientOwner2 = User::factory()->create([
            'role' => RoleEnum::CLIENT_OWNER,
            'organization_id' => $organization2->id,
        ]);

        // Compliance Analysts for both organizations
        User::factory()->create([
            'email' => 'analyst1@email.com',
            'password' => Hash::make('Secret11'),
            'role' => RoleEnum::COMPLIANCE_ANALYST,
            'organization_id' => $organization->id,
        ]);

        User::factory()->create([
            'email' => 'analyst2@email.com',
            'password' => Hash::make('Secret11'),
            'role' => RoleEnum::COMPLIANCE_ANALYST,
            'organization_id' => $organization2->id,
        ]);

        //System Users for both organizations
        User::factory()->times(10)->create([
            'role' => RoleEnum::PROJECT_MANAGER,
            'organization_id' => $organization->id,
        ]);

        User::factory()->times(10)->create([
            'role' => RoleEnum::FIELD_OFFICER,
            'organization_id' => $organization->id,
        ]);

        User::factory()->times(10)->create([
            'role' => RoleEnum::PROJECT_MANAGER,
            'organization_id' => $organization2->id,
        ]);

        User::factory()->times(10)->create([
            'role' => RoleEnum::FIELD_OFFICER,
            'organization_id' => $organization2->id,
        ]);

        $projectManager = $organization->systemUsers->firstWhere('role', RoleEnum::PROJECT_MANAGER);
        $projectManager2 = $organization2->systemUsers->firstWhere('role', RoleEnum::PROJECT_MANAGER);

        Output::factory()->times(10)->create([
            'created_by' => $clientOwner->id,
            'organization_id' => $organization->id,
            'project_manager_id' => $projectManager->id,
        ]);

        Output::factory()->times(10)->create([
            'created_by' => $clientOwner2->id,
            'organization_id' => $organization2->id,
            'project_manager_id' => $projectManager2->id,
        ]);

        $outputs = Output::all();

        foreach ($outputs as $output) {
            $output->load('organization');

            $fieldOfficer = $output->organization->systemUsers->firstWhere('role', RoleEnum::FIELD_OFFICER);

            User::factory()->times(10)->create([
                'output_id' => $output->id,
                'field_officer_id' => $fieldOfficer->id,
                'unique_identifier' => function () {
                    return fake()->unique()->uuid;
                },
            ]);
            
            Milestone::factory()->times(5)->create([
                'output_id' => $output->id,
            ]);

            $output->load('milestones');

            $output->load('landManagers');

            $landManager = $output->landManagers->first();

            $centre = Georeference::factory()->create([
                'output_id' => $output->id,
                'land_manager_id' => $landManager->id,
                'name' => 'Centre',
                'centre' => true,
                'type' => 'estimate',
                'latitude' => '-9.400767', 
                'longitude' => '38.721354',
            ]);

            LandArea::factory()->create([
                // 'value' => 1000,
                'output_id' => $output->id,
                'land_manager_id' => $landManager->id,
                'georeference_id' => $centre->id,
                'milestone_id' => $output->milestones->first()->id,
            ]);


            foreach ($output->milestones as $milestone) {
                MilestoneFile::factory()->times(5)->create([
                    'land_manager_id' => $landManager->id,
                    'milestone_id' => $milestone->id,
                ]);
            }
        }

    }
}
