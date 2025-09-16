<?php

namespace App\Http\Controllers;

use App\Models\LandArea;
use Illuminate\Http\Request;

class LandAreaController extends Controller
{
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(LandArea $landArea)
    {
        abort_if($landArea->landManager->organization_id !== auth()->user()->organization_id, 403);

        return view('land-areas.edit', ['landArea' => $landArea, 'landManager' => $landArea->landManager]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, LandArea $landArea)
    {
        abort_if($landArea->landManager->organization_id !== auth()->user()->organization_id, 403);
        
        $landArea->units = 'hectares';

        if ($request->get('area')) {
            $landArea->value = (float) $request->get('area');
        }

        if ($request->get('latitude') && $request->get('longitude')) {
            $landArea->centre->latitude = $request->get('latitude');
            $landArea->centre->longitude = $request->get('longitude');

            $landArea->centre->save();
        }

        $landArea->save();

        return redirect(route('outputs.land-managers.show', ['land_manager' => $landArea->landManager, 'output' => $landArea->landManager->output]))->with('success', 'Land Area modified');
    }
}
