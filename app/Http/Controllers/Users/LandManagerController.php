<?php

namespace App\Http\Controllers\Users;

use App\Enums\RoleEnum;
use App\Http\Controllers\Controller;
use App\Models\Output;
use App\Models\User;

class LandManagerController extends Controller
{
    public function show(Output $output, User $landManager)
    {
        abort_if($landManager->output_id !== $output->id || $landManager->role !== RoleEnum::LAND_MANAGER, 403);

        $milestones = $landManager
            ->output
            ->milestones()
            ->with('milestoneFiles', function ($query) use ($landManager) {
                $query->where('land_manager_id', $landManager->id);
            })
            ->get();

        return view('users.land_managers.show', compact('landManager', 'milestones'));
    }
}
