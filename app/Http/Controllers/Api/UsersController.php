<?php

namespace App\Http\Controllers\Api;

use App\Enums\RoleEnum;
use App\Http\Controllers\Controller;
use App\Models\Output;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UsersController extends Controller
{
    public function showAuthenticated(Request $request): JsonResponse
    {
        $user = $request->user();

        $userSummary = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role->value,
            'unique_identifier' => $user->unique_identifier,
        ];

        // Projects => Outputs with minimal fields and milestones
        if ($user->role === RoleEnum::FIELD_OFFICER) {
            $outputs = Output::where('organization_id', $user->organization_id)
                ->with(['milestones'])
                ->get(['id', 'name']);
        } elseif ($user->role === RoleEnum::LAND_MANAGER && $user->output) {
            $outputs = $user->output()->with(['milestones'])->get(['id', 'name']);
        } else {
            $outputs = Output::where('organization_id', $user->organization_id)
                ->with(['milestones'])
                ->get(['id', 'name']);
        }

        $projects = $outputs->map(function ($output) {
            return [
                'id' => $output->id,
                'name' => $output->name,
                'milestones' => $output->milestones,
            ];
        })->values();

        // Plots for non-field officers: centres + boundary points
        if ($user->role !== RoleEnum::FIELD_OFFICER) {
            $plots = $user->georeferences()
                ->where('centre', 1)
                ->get()
                ->map(function ($centre) use ($user) {
                    $boundary = null;
                    if ($centre->hasLandArea) {
                        $boundary = $centre->hasLandArea
                            ->georeferences()
                            ->select(['latitude', 'longitude'])
                            ->get()
                            ->toArray();
                    }

                    return [
                        'centre' => $centre,
                        'boundary' => $boundary,
                    ];
                })->values();
        }

        $response = [
            'user' => $userSummary,
        ];

        $response['user']['projects'] = $projects;

        if ($user->role !== RoleEnum::FIELD_OFFICER) {
            $response['user']['plots'] = $plots ?? [];
        }

        return response()->json($response);
    }

    public function updateAuthenticated(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['sometimes', 'email'],
            'first_name' => ['sometimes', 'string', 'max:255'],
            'last_name' => ['sometimes', 'string', 'max:255'],
        ]);

        $user = $request->user();
        $user->fill($validated);
        $user->save();

        return response()->json(['success' => 'User information updated']);
    }

    public function deleteAuthenticated(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($token = $user->currentAccessToken()) {
            $token->delete();
        }

        $user->delete();

        return response()->json(['success' => 'User removed from system']);
    }
} 