<div class="row justify-content-center my-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body is-image-gallery">
                @if($milestones->isNotEmpty())
                <div class="row">
                    <div class="col-md-3 has-border-right is-aside">
                        <div class="form-group">
                            <div>
                                <select wire:model.live="milestoneKey" class="form-control custom-select">
                                    @foreach ($milestones as $row)
                                        <option value="{{ $loop->index }}">Milestone {{ $loop->iteration }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-sm-6 col-md-12">
                                <div class="form-group is-marginless">
                                    <label for="name" class="is-marginless">
                                        Milestone Requirement:
                                    </label>
                                    <p id="name" class="form-control h-auto">
                                        {{ $milestones[$milestoneKey]->requirement }}
                                    </p>
                                </div>

                                <div class="form-group is-marginless">
                                    <label for="timing" class="is-marginless">
                                        Milestone Timing:
                                    </label>
                                    <p id="timing" class="form-control is-paddingless">
                                        {{ $milestones[$milestoneKey]->time }}
                                    </p>
                                </div>

                                <div class="form-group">
                                    <label for="score" class="is-marginless">
                                        Score:
                                    </label>
                                    <p id="score" class="form-control is-paddingless">
                                        No Data
                                    </p>
                                </div>

                                <a href="javascript:void(0);" onclick="Livewire.dispatch('openModal', {component: 'upload-image-modal', arguments: {milestoneId: '{{ $milestones[$milestoneKey]->id }}', landManagerId: '{{ $landManager->id }}'}});" class="btn btn-primary is-full-width mb-3">Upload Files</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-9 is-gallery-container">
                        <div class="map">
                            @livewire('map-component', ['landManager' => $landManager, 'milestone' => $milestones[$milestoneKey]])
                        </div>

                        <br>
                        <div class="gallery">
                            @foreach ($milestoneFiles as $milestoneFile)
                                <a href="javascript:void(0)" onclick="Livewire.dispatch('openModal', {component: 'image-modal', arguments: {image: '{{ $milestoneFile->file }}'}});" class="gallery-item embed-responsive embed-responsive-16by9">
                                    <img src="/{{ $milestoneFile->file }}" class="gallery-image embed-responsive-item">
                                </a>
                            @endforeach
                        </div>
                        <div class="flex">
                            <div class="d-flex justify-content-center">
                                {{ $milestoneFiles->links(data: ['scrollTo' => false]) }}
                            </div>
                        </div>
                    </div>
                </div>
                @else
                <div class="row">
                    <div class="col-md-12 text-center">
                        <p class="text-muted">No milestones have been set up for this output yet.</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>