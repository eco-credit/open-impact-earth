<?php

namespace App\Http\Controllers\Api;

use App\Enums\RoleEnum;
use App\Http\Controllers\Controller;
use App\Models\Milestone;
use App\Models\Output;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MilestonesController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $outputId = (int) ($request->query('output_id') ?? $request->query('project_id') ?? 0);

        if ($outputId) {
            $output = Output::findOrFail($outputId);

            if ($user->role === RoleEnum::FIELD_OFFICER) {
                abort_if($output->organization_id !== $user->organization_id, 403);
            } elseif ($user->role === RoleEnum::LAND_MANAGER) {
                abort_unless($user->output && $user->output_id === $output->id, 403);
            } else {
                abort_if($output->organization_id !== $user->organization_id, 403);
            }

            $milestones = $output->milestones()->get();
        } else {
            if ($user->role === RoleEnum::LAND_MANAGER && $user->output) {
                $milestones = $user->output->milestones;
            } else {
                $milestones = Milestone::whereIn('output_id', function ($q) use ($user) {
                    $q->select('id')->from('outputs')->where('organization_id', $user->organization_id);
                })->get();
            }
        }

        $count = 1;
        $milestones = $milestones->map(function (Milestone $milestone) use (&$count) {
            $milestone->name = 'Milestone '.$count;
            // score and stage rely on milestone reviews which are not in this codebase; default values
            $milestone->score = 'Not yet scored';
            $milestone->stage = 0;
            $count++;
            return $milestone;
        })->values();

        return response()->json([
            'milestones' => $milestones,
        ]);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $user = $request->user();

        $milestone = Milestone::findOrFail($id);

        if ($user->role === RoleEnum::FIELD_OFFICER) {
            abort_if($milestone->output_id && $user->organization_id !== $milestone->output->organization_id, 403);
        } elseif ($user->role === RoleEnum::LAND_MANAGER) {
            abort_unless($user->output && $user->output_id === $milestone->output_id, 403);
        } else {
            abort_if($milestone->output_id && $milestone->output->organization_id !== $user->organization_id, 403);
        }

        $milestone->name = $milestone->name ?: 'Milestone';
        $milestone->score = 'Not yet scored';
        $milestone->stage = 0;

        return response()->json([
            'milestone' => $milestone,
        ]);
    }
} 