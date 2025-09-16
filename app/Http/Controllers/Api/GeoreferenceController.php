<?php

namespace App\Http\Controllers\Api;

use App\Enums\RoleEnum;
use App\Http\Controllers\Controller;
use App\Models\Georeference;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GeoreferenceController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
            'output_id' => ['required', 'integer', 'exists:outputs,id'],
            'land_manager_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        $user = $request->user();

        if ($user->role === RoleEnum::FIELD_OFFICER) {
            $landManager = $user->landManagers()->where('users.id', $validated['land_manager_id'] ?? 0)->firstOrFail();
            abort_if($landManager->output_id !== (int) $validated['output_id'], 403);

            $georeference = $landManager->georeferences()->create([
                'name' => $validated['name'],
                'latitude' => $validated['latitude'],
                'longitude' => $validated['longitude'],
                'land_manager_id' => $landManager->id,
                'output_id' => (int) $validated['output_id'],
                'centre' => 1,
            ]);
        } else {
            abort_unless($user->output_id === (int) $validated['output_id'], 403);

            $georeference = $user->georeferences()->create([
                'name' => $validated['name'],
                'latitude' => $validated['latitude'],
                'longitude' => $validated['longitude'],
                'land_manager_id' => $user->id,
                'output_id' => (int) $validated['output_id'],
                'centre' => 1,
            ]);
        }

        return response()->json([
            'georeference' => $georeference,
        ], 201);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $user = $request->user();

        if ($user->role === RoleEnum::FIELD_OFFICER) {
            $landManagerId = (int) $request->query('land_manager_id');
            $landManager = $user->landManagers()->where('users.id', $landManagerId)->firstOrFail();
            $georeference = $landManager->georeferences()->findOrFail($id);
        } else {
            $georeference = $user->georeferences()->findOrFail($id);
        }

        return response()->json([
            'georeference' => $georeference,
        ]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'latitude' => ['sometimes', 'numeric'],
            'longitude' => ['sometimes', 'numeric'],
        ]);

        $user = $request->user();

        if ($user->role === RoleEnum::FIELD_OFFICER) {
            $landManagerId = (int) $request->query('land_manager_id');
            $georeference = $user->landManagers()->findOrFail($landManagerId)
                ->georeferences()->findOrFail($id);
        } else {
            $georeference = $user->georeferences()->findOrFail($id);
        }

        $georeference->update($validated);

        return response()->json([
            'georeference' => $georeference->refresh(),
        ]);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $user = $request->user();

        if ($user->role === RoleEnum::FIELD_OFFICER) {
            $landManagerId = (int) $request->query('land_manager_id');
            $georeference = $user->landManagers()->findOrFail($landManagerId)
                ->georeferences()->findOrFail($id);
        } else {
            $georeference = $user->georeferences()->findOrFail($id);
        }

        $georeference->delete();

        return response()->json(['success' => 'Georeference deleted']);
    }
} 