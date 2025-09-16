<?php

namespace App\Services;

use App\Repositories\BaseRepository;
use App\Repositories\MilestoneFileRepository;
use App\Repositories\OutputRepository;
use App\Repositories\UserRepository;

class MilestoneFileService extends BaseRepository
{
    public function __construct(
        protected OutputRepository $projectRepository,
        protected UserRepository $userRepository,
        protected MilestoneFileRepository $milestoneFileRepository
    ) {
    }

    public function createMultipleMilestoneFiles($data)
    {
        $milestoneFiles = [];

        foreach ($data as $milestoneFile) {
            $code = $milestoneFile['group_member'] ?? $milestoneFile['group_member_name'] ?? "";

            if (!$code) {
                continue;
            }

            if (!$output = $this->projectRepository->findByUserAndCode(auth()->user(), $milestoneFile['selected_group'])) {
                continue;
            }

            if (!$landManager = $this->userRepository->findByProjectAndCode($output, $code)) {
                continue;
            }

            if (!$milestone = $output->milestones->where('code', $milestoneFile['milestone'])->first()) {
                continue;
            }

            for ($i = 1; $i <= 5; $i++) {
                if (isset($milestoneFile["image_verif$i"])) {
                    $milestoneFiles[] = [
                        'milestone_id' => $milestone->id,
                        'file_name' => 'test',
                        'land_manager_id' => $landManager->id,
                        'file' => '/uncompressed/' . auth()->user()->id . '/media/' . $milestoneFile["image_verif$i"],
                        'lat' => $milestoneFile["geopoint_verif$i-Latitude"] ?? $milestoneFile["_geopoint_verif" . $i . "_latitude"] ?? "",
                        'lon' => $milestoneFile["geopoint_verif$i-Longitude"] ?? $milestoneFile["_geopoint_verif" . $i . "_longitude"] ?? "",
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s'),
                    ];
                }
            }
        }

        $this->milestoneFileRepository->saveMultiple($milestoneFiles);
    }
}
