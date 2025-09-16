<?php

namespace App\Livewire;

use App\Models\Milestone;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

class MilestoneDisplayComponent extends Component
{
    use WithPagination, WithoutUrlPagination;

    public Collection $milestones;

    public int $milestoneKey = 0;

    public User $landManager;

    protected $listeners = [
        'refresh' => 'handleRefresh'
    ];

    public function render()
    {
        // Check if milestones exist and the current milestone key is valid
        if ($this->milestones->isEmpty() || !$this->milestones->has($this->milestoneKey)) {
            return view('livewire.milestone-display-component',
                [
                    'milestoneFiles' => collect() // Return empty collection
                ]
            );
        }

        return view('livewire.milestone-display-component',
            [
                'milestoneFiles' => $this->milestones[$this->milestoneKey]
                    ->milestoneFiles()
                    ->where('land_manager_id', $this->landManager->id)
                    ->orderBy('created_at', 'DESC')
                    ->paginate(9)
            ]
        );
    }

    public function handleRefresh(): void
    {
        $this->resetPage();
    }

    public function updatedMilestoneKey(): void
    {
        $this->resetPage();
    }
}
