<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GdprController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'data_processing' => ['required', 'boolean'],
            'data_sharing' => ['required', 'boolean'],
        ]);

        $request->user()->update([
            'consent' => true,
            'data_processing' => (bool) $validated['data_processing'],
            'data_sharing' => (bool) $validated['data_sharing'],
        ]);

        return response()->json(['success' => 'GDPR options submitted']);
    }
} 