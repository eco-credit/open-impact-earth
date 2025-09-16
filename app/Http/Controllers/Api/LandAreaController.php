<?php

namespace App\Http\Controllers\Api;

use App\Enums\RoleEnum;
use App\Http\Controllers\Controller;
use App\Models\Georeference;
use App\Models\LandArea;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LandAreaController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'georeference_id' => ['required', 'integer', 'exists:georeferences,id'],
            'points' => ['array'],
            'points.*.latitude' => ['required_with:points', 'numeric'],
            'points.*.longitude' => ['required_with:points', 'numeric'],
            'units' => ['nullable', 'string'],
            'value' => ['nullable', 'numeric'],
            'land_manager_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        $user = $request->user();

        $centreGeoref = Georeference::query()
            ->where('id', $validated['georeference_id'])
            ->firstOrFail();

        // Normalize points keys if provided as lat/lon
        $points = [];
        if (isset($validated['points'])) {
            foreach ($validated['points'] as $point) {
                $points[] = [
                    'latitude' => $point['latitude'] ?? ($point['lat'] ?? null),
                    'longitude' => $point['longitude'] ?? ($point['lon'] ?? null),
                ];
            }
        }

        if ($user->role === RoleEnum::FIELD_OFFICER) {
            $landManager = $user->landManagers()->findOrFail($validated['land_manager_id'] ?? 0);
            $outputId = $landManager->output_id;
        } else {
            $landManager = $user;
            $outputId = $user->output_id;
        }

        // Decide quick vs estimated map by presence of units
        if (! empty($validated['units'])) {
            // Estimated: ensure centre georef belongs to LM and is marked as centre if used that way
            $centre = $landManager->georeferences()
                ->where('id', $centreGeoref->id)
                ->firstOrFail();

            $landArea = $centre->hasLandArea()->updateOrCreate(
                ['georeference_id' => $centre->id],
                [
                    'land_manager_id' => $landManager->id,
                    'output_id' => $outputId,
                    'units' => $validated['units'],
                    'value' => (float) ($validated['value'] ?? 0),
                ]
            );

            // For estimated maps, clear any boundary georeferences
            if ($landArea->georeferences()->exists()) {
                $landArea->georeferences()->delete();
            }
        } else {
            // Quick map (boundary points): create land area placeholder with default units/value
            $landArea = $landManager->landAreas()->create([
                'georeference_id' => $centreGeoref->id,
                'output_id' => $outputId,
                'units' => 'hectares',
                'value' => 0,
            ]);

            // Replace existing boundary points
            if ($landArea->georeferences()->exists()) {
                $landArea->georeferences()->delete();
            }

            foreach ($points as $point) {
                if ($point['latitude'] === null || $point['longitude'] === null) {
                    continue;
                }
                $landArea->georeferences()->create([
                    'latitude' => $point['latitude'],
                    'longitude' => $point['longitude'],
                    'land_manager_id' => $landManager->id,
                    'output_id' => $outputId,
                    'name' => 'Boundary Point',
                ]);
            }
        }

        return response()->json([
            'land_area' => ['id' => $landArea->id],
        ], 201);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $user = $request->user();

        if ($user->role === RoleEnum::FIELD_OFFICER) {
            $landManagerId = (int) $request->query('land_manager_id');
            $landManager = $user->landManagers()->where('users.id', $landManagerId)->firstOrFail();
            $landArea = $landManager->landAreas()->findOrFail($id);
        } else {
            $landArea = $user->landAreas()->findOrFail($id);
        }

        return response()->json([
            'landArea' => [
                'id' => $landArea->id,
                'points' => $landArea->georeferences()->select(['latitude', 'longitude'])->get()->toArray(),
            ],
        ]);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $user = $request->user();

        if ($user->role === RoleEnum::FIELD_OFFICER) {
            $landManagerId = (int) $request->query('land_manager_id');
            $landManager = $user->landManagers()->findOrFail($landManagerId);
            $landArea = $landManager->landAreas()->findOrFail($id);
        } else {
            $landArea = $user->landAreas()->findOrFail($id);
        }

        $landArea->delete();

        return response()->json(['success' => 'Land area deleted']);
    }
} 