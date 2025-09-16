<div class="container-fluid">
    {{-- @include('partials.layout.breadcrumbs') --}}

    <div class="row justify-content-center">
        @if (!$configuring)
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <h3>
                                    Please configure your impact report to get started
                                </h3>
                            </div>
                            <div class="col-md-4 text-right">
                                <a class="btn btn-primary text-white" wire:click='toggleConfiguring'>
                                    Configure Impact Report</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <form wire:submit.prevent="submit">
                <div class="col-12 d-flex justify-content-between main-heading mb-3">
                    <h3 class="is-primary">
                        Configure Impact Report
                    </h3>
                    <div class="form-group">
                        <div>
                            <input type="submit" value="Done" class="btn btn-primary">
                        </div>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row mb-4">
                                    <div class="col-12">
                                        <h5 class="card-title is-primary is-full-width mb-4">
                                            Preliminary Assumption
                                        </h5>
                                        <p class="is-grey is-full-width">
                                            Enter the rate at which land will be bought under environmental
                                            management measures. (must sum to 100%)
                                        </p>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    @foreach ($this->form->environmental_management as $i => $item)
                                        <div class="col-md-1 is-col-reverse">
                                            <div class="form-group">
                                                @error('environmentalManagement.' . $i)
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                                <label for="environmental_management_{{ $i }}"
                                                    class="control-label">Yr{{ $i }}</label>
                                                <div>
                                                    <input placeholder="0%" required="required"
                                                        id="environmental_management_{{ $i }}"
                                                        name="environmental_management_{{ $i }}"
                                                        type="number" class="form-control"
                                                        wire:model="form.environmental_management.{{ $i }}">
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                    @error('environmentalManagement.total')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-6 col-12">
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-12">
                                        <h5 class="card-title is-primary is-full-width">
                                            Basic Metrics
                                        </h5>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="checkbox">
                                        <label>
                                            <input name="land_indirectly_controlled" type="checkbox"
                                                wire:model="form.land_indirectly_controlled">
                                            Land indirectly Controlled / Sustainably Managed (ha) (IRIS PI6796)
                                        </label>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="checkbox">
                                        <label>
                                            <input name="area_of_trees_planted" type="checkbox"
                                                wire:model="form.area_of_trees_planted">
                                            Area of Trees Planted (ha) (IRIS PI4127)
                                        </label>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="checkbox">
                                        <label>
                                            <input name="ecological_restoration_management_area" type="checkbox"
                                                wire:model="form.ecological_restoration_management_area">
                                            Ecological Restoration Management Area (ha) (IRIS PI9556)
                                        </label>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="checkbox">
                                        <label>
                                            <input name="number_of_farmers_managing_land_sustainably" type="checkbox"
                                                wire:model="form.number_of_farmers_managing_land_sustainably">
                                            Number of Farmers Managing Land Sustainably
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-12">
                                        <h5 class="card-title is-primary is-full-width">
                                            Ecosystem Service Metric Reporting (IRIS: PD8494)
                                        </h5>
                                    </div>
                                </div>
                                @foreach (array_slice($this->form->datums, 4, count($this->form->datums)) as $type => $data)
                                    @include('livewire.impact-reports.partials.impact_report_checkbox', [
                                        'type' => $type,
                                        'label' => $data['label'],
                                        'years' => $data['years'],
                                    ])
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-12">
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-12">
                                        <h5 class="card-title is-primary is-full-width">
                                            Advanced Metrics
                                        </h5>
                                    </div>
                                </div>
                                @foreach (array_slice($this->form->datums, 0, 4) as $type => $data)
                                    @include('livewire.impact-reports.partials.impact_report_checkbox', [
                                        'type' => $type,
                                        'label' => $data['label'],
                                        'years' => $data['years'],
                                    ])
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        @endif

        <script>
            // window.addEventListener('beforeunload', function(e) {
            //var confirmationMessage = 'If you leave this page, your data will be lost.';
            //(e || window.event).returnValue = confirmationMessage; // Gecko, Trident, Chrome 34+
            //if (@json($configuring)) {
            //  return confirmationMessage; // Gecko, WebKit, Chrome <34
            //}
            //});
        </script>

    </div>
</div>
