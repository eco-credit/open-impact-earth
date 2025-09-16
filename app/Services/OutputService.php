<?php

namespace App\Services;

use Illuminate\Support\Collection;

class OutputService
{
	public function getTotalLandManagerCount(Collection $outputs): int
	{
		$landManagerCount = 0;

        foreach ($outputs as $output) {
            $landManagerCount += $output->land_managers_count;
        }

        return $landManagerCount;
	}

    public function getHectaresUnderManagement(Collection $outputs): float
    {
        $hectaresUnderManagement = 0;

        foreach ($outputs as $output) {
            $hectaresUnderManagement += $output->hectares_under_management;
        }

        return $hectaresUnderManagement;
    }
}