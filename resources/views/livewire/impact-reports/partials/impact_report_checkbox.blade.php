<div x-data="{ {{ $type }}: {{ $this->form->$type ? 1 : 0 }} }">
    <div class="form-group">
        <div>
            <div class="checkbox">
                <label>
                    <input type="checkbox" x-model="{{ $type }}" wire:model='form.{{ $type }}'>
                    {{ $label }}
                </label>
            </div>
        </div>
    </div>

    <div x-show="{{ $type }}" style="display:none;">
        <div class="form-row mb-3">
            <div class="form-group">
                <label for="{{ $type }}" class="is-marginless">
                    @if ($type == 'number_of_trees_added')
                        Number of trees
                        @php
                            $model = 'number_of_trees';
                        @endphp
                    @elseif ($type == 'people_benefiting')
                        People Benefiting
                        @php
                            $model = 'number_of_people';
                        @endphp
                    @else
                        Co2 / Ha
                        @php
                            $model = 'co2_ha';
                        @endphp
                    @endif
                </label>
                <div class="input-group">
                    <input placeholder="Value (ha)" id="data[{{ $type }}][{{ $model }}]"
                        name="data[{{ $type }}][{{ $model }}]" type="number"
                        class="form-control is-borderless"
                        wire:model='form.datums.{{ $type }}.{{ $model }}'>
                    <span class="bar"></span>
                    @error("form.datums.$type.$model")
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>
        <div class="form-row is-full-width mb-3 has-dropdown-icon">
            <div class="form-group">
                <label for="data[{{ $type }}][basis_of_assumption]" class="is-marginless">
                    Enter basis ofassumption
                </label>
                <div class="input-group">
                    <input placeholder="Your Assumption" id="data[{{ $type }}][basis_of_assumption]"
                        name="data[{{ $type }}][basis_of_assumption]" type="text"
                        class="form-control is-borderless"
                        wire:model='form.datums.{{ $type }}.basis_of_assumption'>
                    <span class="bar"></span>
                    @error("form.datums.$type.basis_of_assumption")
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>
        <p class="is-grey mb-3">
            Rate of accrual
        </p>
        <div class="row">
            @foreach ($years as $key => $year)
                <div class="col-md-2 is-col-reverse">
                    <div class="form-group">
                        <label for="data[co2_sequestered][year_{{ $key }}]" class="control-label">
                            Yr{{ $key }}
                        </label>
                        <div>
                            <input placeholder="0%" id="data[{{ $type }}][year_{{ $key }}]"
                                name="data[co2_sequestered][year_{{ $key }}]" type="number"
                                class="form-control"
                                wire:model='form.datums.{{ $type }}.years.{{ $key }}'>
                        </div>
                    </div>
                </div>
            @endforeach
            @error("form.datums.$type.years")
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>
</div>
