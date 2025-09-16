<?php

namespace App\Repositories;

use App\Models\MilestoneFile;

class MilestoneFileRepository extends BaseRepository
{
    public function __construct()
    {
        $this->model = new MilestoneFile;
    }
}
