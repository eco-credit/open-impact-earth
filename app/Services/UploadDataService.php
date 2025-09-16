<?php

namespace App\Services;

class UploadDataService
{
    public function __construct(
        private CsvService $csvService,
        private LandAreaService $landAreaService,
        private UserService $userService,
        private ZipService $zipService,
    ) {}

    public function execute(string $path, string $fileName)
    {
        $path .= '/'.$fileName;

        $fileInfo = pathinfo($path);
     
        if ($fileInfo['extension'] === 'zip') {
            $this->zipService->extract($path, '');
        }

        if ($fileInfo['extension'] === 'csv') {
            $data = $this->csvService->csvFromPath($path);
        } 

        if (isset($data['register_member'])) {
            $this->userService->createMultipleUsers($data['register_member']);
        }

        if (isset($data['resource_map'])) {
            $this->landAreaService->createMultipleLandAreas($data['resource_map']);
        }

    }
}
