<?php

namespace App\Http\Controllers\Api;

use App\Enums\RoleEnum;
use App\Http\Controllers\Controller;
use App\Models\Output;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OutputController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user->role === RoleEnum::FIELD_OFFICER) {
            $outputs = Output::where('organization_id', $user->organization_id)
                ->orderByDesc('created_at')
                ->get();
        } elseif ($user->role === RoleEnum::LAND_MANAGER) {
            $outputs = collect();
            if ($user->output) {
                $outputs->push($user->output);
            }
        } else {
            $outputs = Output::where('organization_id', $user->organization_id)
                ->orderByDesc('created_at')
                ->get();
        }

        return response()->json([
            'outputs' => $outputs->values(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'funding_basis' => ['nullable', 'string'],
            'reference_number' => ['nullable', 'string', 'max:255'],
            'project_manager_id' => ['nullable', 'integer', 'exists:users,id'],
            'location' => ['nullable', 'string', 'max:255'],
            'target_sector' => ['nullable', 'string', 'max:255'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'land_indirectly_controlled' => ['nullable', 'numeric'],
            'organization_id' => ['nullable', 'integer', 'exists:organizations,id'],
            'impact_report_id' => ['nullable', 'integer', 'exists:impact_reports,id'],
        ]);

        $output = Output::create($validated);

        return response()->json($output, 201);
    }

    public function show(Request $request, Output $output): JsonResponse
    {
        $user = $request->user();

        if ($user->role === RoleEnum::FIELD_OFFICER) {
            abort_if($user->organization_id !== $output->organization_id, 403);
        } elseif ($user->role === RoleEnum::LAND_MANAGER) {
            abort_unless($user->output && $user->output->is($output), 403);
        } else {
            abort_if($user->organization_id !== $output->organization_id, 403);
        }

        return response()->json([
            'output' => $output,
        ]);
    }

    public function update(Request $request, Output $output): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'funding_basis' => ['nullable', 'string'],
            'reference_number' => ['nullable', 'string', 'max:255'],
            'project_manager_id' => ['nullable', 'integer', 'exists:users,id'],
            'location' => ['nullable', 'string', 'max:255'],
            'target_sector' => ['nullable', 'string', 'max:255'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'land_indirectly_controlled' => ['nullable', 'numeric'],
            'organization_id' => ['nullable', 'integer', 'exists:organizations,id'],
            'impact_report_id' => ['nullable', 'integer', 'exists:impact_reports,id'],
        ]);

        $output->update($validated);

        return response()->json($output);
    }

    public function destroy(Output $output): JsonResponse
    {
        $output->delete();

        return response()->json(null, 204);
    }
} 