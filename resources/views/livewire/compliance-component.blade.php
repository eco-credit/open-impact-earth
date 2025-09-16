<div>
    <div>
        <div class="row mb-3">
            <div class="col">
                <strong>To complete:</strong> {{ $scoresToComplete }}
            </div>
            <div class="col">
                <strong>This week:</strong> {{ $scoresThisWeek }}
            </div>
            <div class="col">
                <strong>This month:</strong> {{ $scoresThisMonth }}
            </div>
            <div class="col">
                <strong>Total:</strong> {{ $totalScores }}
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Map</h5>
            </div>
            <div class="card-body">
                <div class="map">
                    <livewire:map-component :outputs="$outputs->all()" />
                </div>
            </div>
        </div>

        @if ($scoresToComplete > 0)
        <div class="d-flex align-items-center gap-2 mb-3">
            <button type="button" class="btn btn-outline-secondary" wire:click="loadVerificationSet({{ max(0, $currentVerificationSetKey - 1) }})">Prev</button>
            <span>Set {{ $currentVerificationSetKey + 1 }}</span>
            <button type="button" class="btn btn-outline-secondary" wire:click="loadVerificationSet({{ $currentVerificationSetKey + 1 }})">Next</button>
        </div>
        @endif

        @if ($milestone)
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="card-title mb-0">Milestone #{{ $milestone->id }}</h5>
                </div>
            </div>
        @endif

        @if ($scoresToComplete > 0)
        <form wire:submit.prevent="submitScores" class="card">
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Score</label>
                    <select class="form-select" wire:model.lazy="reviews.example">
                        <option value="Not Yet Scored">Not Yet Scored</option>
                        <option value="Compliant">Compliant</option>
                        <option value="Non-Compliant">Non-Compliant</option>
                        <option value="Photos Unclear">Photos Unclear</option>
                    </select>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">Submit scores</button>
            </div>
        </form>
        @endif
    </div>
</div> 