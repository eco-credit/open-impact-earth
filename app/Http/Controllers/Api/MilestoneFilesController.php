<?php

namespace App\Http\Controllers\Api;

use App\Enums\RoleEnum;
use App\Enums\MilestoneFileTypeEnum;
use App\Http\Controllers\Controller;
use App\Models\Milestone;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class MilestoneFilesController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'milestone_id' => ['required', 'integer'],
            'land_manager_id' => ['nullable', 'integer'],
        ]);

        $user = $request->user();
        $milestoneId = (int) $request->query('milestone_id');

        // Ensure milestone belongs to user's output/org
        $milestone = Milestone::query()->findOrFail($milestoneId);

        if ($user->role === RoleEnum::FIELD_OFFICER) {
            $landManagerId = (int) $request->query('land_manager_id');
            $landManager = $user->landManagers()->findOrFail($landManagerId);
            abort_if($landManager->output_id !== $milestone->output_id, 403);
            $files = $milestone->milestoneFiles()->where('land_manager_id', $landManager->id)->get();
        } elseif ($user->role === RoleEnum::LAND_MANAGER) {
            abort_if($user->output_id !== $milestone->output_id, 403);
            $files = $milestone->milestoneFiles()->where('land_manager_id', $user->id)->get();
        } else {
            $files = $milestone->milestoneFiles()->get();
        }

        $payload = $files->map(function ($milestoneFile) {
            return [
                'id' => $milestoneFile->id,
                'milestone_id' => $milestoneFile->milestone_id,
                'land_manager_id' => $milestoneFile->land_manager_id,
                'url' => $milestoneFile->file ? (string) $milestoneFile->file : '',
            ];
        })->values();

        return response()->json(['milestoneFiles' => $payload]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'milestone_id' => ['required', 'integer', 'exists:milestones,id'],
            'milestone_photo' => ['required', 'file', 'image'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'land_manager_id' => ['nullable', 'integer'],
        ]);

        $user = $request->user();

        $milestone = Milestone::findOrFail((int) $validated['milestone_id']);

        if ($user->role === RoleEnum::FIELD_OFFICER) {
            $landManager = $user->landManagers()->findOrFail((int) ($validated['land_manager_id'] ?? 0));
            abort_if($landManager->output_id !== $milestone->output_id, 403);
            $landManagerId = $landManager->id;
        } else {
            abort_if($user->output_id !== $milestone->output_id, 403);
            $landManagerId = $user->id;
        }

        $file = $request->file('milestone_photo');
        $path = $file->store('milestone_files', 'public');

        $milestoneFile = $milestone->milestoneFiles()->create([
            'file_name' => $file->getClientOriginalName(),
            'file' => $path,
            'land_manager_id' => $landManagerId,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'type' => MilestoneFileTypeEnum::SMARTPHONE,
        ]);

        return response()->json(['milestoneFile' => $milestoneFile], 201);
    }
} 