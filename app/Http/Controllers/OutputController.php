<?php

namespace App\Http\Controllers;

use App\Models\Output;
use App\Services\OutputService;

class OutputController extends Controller
{
    public function index(OutputService $outputService)
    {
        $outputs = Output::where('organization_id', auth()->user()->organization_id)
            ->orderBy('created_at', 'desc')
            ->with(['landManagers', 'milestones', 'landAreas.centre'])
            ->withCount('landManagers')
            ->get();

        $landManagerCount = $outputService->getTotalLandManagerCount($outputs);
        $hectaresUnderManagement = $outputService->getHectaresUnderManagement($outputs);

        return view('outputs.index', compact('outputs', 'landManagerCount', 'hectaresUnderManagement'));
    }

    public function show(Output $output)
    {
        // Todo: Replace with custom middleware
        abort_if(auth()->user()->organization_id !== $output->organization_id, 403);

        $landManagerRelaionships = ['fieldOfficer'];

        if (env('ECO_CREDIT_MODULE')) {
            $landManagerRelaionships[] = 'transactions';
        }

        $landManagers = $output->landManagers()->with($landManagerRelaionships)->get();

        $fieldOfficers = $output->fieldOfficers()->get();

        return view('outputs.show', compact('output', 'landManagers', 'fieldOfficers'));
    }
}
