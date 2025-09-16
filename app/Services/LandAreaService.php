<?php

namespace App\Services;

use App\Enums\MapTypeEnum;
use App\Models\Georeference;
use App\Repositories\OutputRepository;
use App\Repositories\UserRepository;

class LandAreaService
{
    protected UserRepository $userRepository;

    protected OutputRepository $outputRepository;

    public function __construct(
        OutputRepository $outputRepository,
        UserRepository $userRepository
    ) {
        $this->userRepository = $userRepository;
        $this->outputRepository = $outputRepository;
    }

    public function createMultipleLandAreas($data)
    {
        $georeferences = [];

        foreach ($data as $landArea) {
            if (! $output = $this->outputRepository->findByUserAndCode(auth()->user(), $landArea['selected_group'])) {
                continue;
            }

            $landArea['group_member_name'] = str_replace(' ', '_', $landArea['group_member_name']);

            if (! $landManager = $this->userRepository->findByProjectAndCode($output, $landArea['group_member_name'])) {
                continue;
            }

            if ($landArea['map_choice'] === 'estimate') {
                $georeference = $landManager->georeferences()->create([
                    'latitude' => $landArea['_map_reference_latitude'],
                    'longitude' => $landArea['_map_reference_longitude'],
                    'land_manager_id' => $landManager->id,
                    'output_id' => $output->id,
                    'type' => '',
                    'name' => $landArea['name'],
                    'tenure' => MapTypeEnum::from(ucfirst($landArea['resource'])),
                    'centre' => 1,
                ]);

                $georeference->hasLandArea()->create([
                    'land_manager_id' => $landManager->id,
                    'output_id' => $output->id,
                    'units' => 'acres',
                    'value' => $landArea['size'],
                ]);
            }

            if ($landArea['map_choice'] === 'boundary_points') {
                $points = explode(';', $landArea['map_boundary']);
                $point = explode(' ', $points[0]);

                $georeference = $landManager->georeferences()->create([
                    'lat' => $point['0'],
                    'lon' => $point['1'],
                    'project_id' => $output->id,
                    'type' => $landArea['resource'],
                    'name' => $landArea['name'],
                    'tenure' => $landArea['tenure'],
                    'centre' => 1,
                ]);

                $landArea = $georeference->hasLandArea()->create([
                    'land_manager_id' => $landManager->id,
                ]);

                foreach ($points as $point) {
                    $point = explode(' ', $point);

                    $georeferences[] = [
                        'lat' => $point['0'],
                        'lon' => $point['1'],
                        'project_id' => $output->id,
                        'land_manager_id' => $landManager->id,
                        'land_area_id' => $landArea->id,
                        'centre' => 0,
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s'),
                    ];
                }
            }
        }

        GeoReference::insert($georeferences);
    }
}
