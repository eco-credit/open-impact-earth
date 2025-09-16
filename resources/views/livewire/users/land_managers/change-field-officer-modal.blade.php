<div>
    @php
        $ecoCreditModuleEnabled = env('ECO_CREDIT_MODULE');
    @endphp

    <div class="modal-body-image-wrapper mb-5">
        <img src="/images/system/modal-graphic-1.svg" class="mb-4">
        <h5 class="modal-title">
            Change {{ $ecoCreditModuleEnabled ? 'CBT' : 'Field Officer' }}
        </h5>
    </div>

    <div class="modal-body" id="">
        <div class="form-group">
            <select class="form-control custom-select mb-3" wire:model="fieldOfficerId">
                @foreach ($fieldOfficers as $fieldOfficer)
                    <option value="{{ $fieldOfficer->id }}">{{ $fieldOfficer->name }}</option>
                @endforeach
            </select>
            <div>
                @error('form.role')
                    <span class="help-block text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-row justify-content-center is-modal-foot">
            <div class="form-group">
                <input class="btn btn-primary" type="submit" value="Proceed" wire:click="updateFieldOfficer()">
            </div>

            <div class="form-group is-marginless">
                <a class="btn btn-light" @click.prevent="$dispatch(setShowPropertyTo(false))">Cancel</a>
            </div>
        </div>
