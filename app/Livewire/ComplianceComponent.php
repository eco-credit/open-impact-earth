<?php

namespace App\Livewire;

use App\Enums\RoleEnum;
use App\Models\Milestone;
use App\Models\Output;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ComplianceComponent extends Component
{
    public array $verificationSets = [];
    public int $scoresToComplete = 0;

    public int $scoresThisWeek = 0;
    public int $scoresThisMonth = 0;
    public int $totalScores = 0;

    public int $currentVerificationSetKey = 0;
    public ?Milestone $milestone = null;
    public $landArea = null;
    public $centre = null;
    public array $reviews = [];

    public Collection $outputs;

    public function mount(): void
    {
        $user = Auth::user();
        abort_unless($user && $user->role === RoleEnum::COMPLIANCE_ANALYST, 403);

        $this->verificationSets = [];

        $this->currentVerificationSetKey = 0;

        $this->scoresToComplete = 0;

        $this->totalScores = 0;

        $this->scoresThisWeek = 0;

        $this->scoresThisMonth = 0;

        // Load all outputs for the analyst's organization with land areas and centres
        $this->outputs = Output::where('organization_id', $user->organization_id)
            ->with(['landAreas.centre'])
            ->get();

        $current = $this->verificationSets[$this->currentVerificationSetKey][0] ?? null;

        if ($current && isset($current['milestone_id'])) {
            $this->milestone = Milestone::find($current['milestone_id']);
        }
    }

    public function render(): View
    {
        return view('livewire.compliance-component');
    }

    public function loadVerificationSet(int $key): void
    {
        $this->currentVerificationSetKey = $key;

        $current = $this->verificationSets[$this->currentVerificationSetKey][0] ?? null;

        if ($current && isset($current['milestone_id'])) {
            $this->milestone = Milestone::find($current['milestone_id']);
        }

        $this->dispatch('postAdded');
    }

    public function updatedReviews($value, $key): void
    {
        $this->reviews[$key] = $value;
    }

    public function submitScores(): void
    {
        session()->flash('success', 'Scores submitted.');
    }
} 