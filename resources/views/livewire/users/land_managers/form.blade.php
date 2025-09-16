<div>
    <div class="modal-body-image-wrapper">
        <img src="/images/system/modal-graphic-1.svg" class="mb-4">
        <h5 class="modal-title mb-2">
            {{ $form->landManager->id ? 'Edit' : 'Add New' }} Land Manager
        </h5>
    </div>

    <form wire:submit="save">
        <div class="form-group">
            <label for="field_officer_id" class="control-label">Field Officer</label>
            <div>
                <select class="form-control custom-select mb-3" wire:model="form.field_officer_id">
                    <option selected="selected" value="">Select</option>
                    @foreach ($fieldOfficers as $fieldOfficer)
                        <option value="{{ $fieldOfficer->id }}">{{ $fieldOfficer->name }}</option>
                    @endforeach
                </select>
                <div>
                    @error('form.field_officer_id')
                        <span class="help-block text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <div class="form-row is-full-width mb-3">
            <div class="form-group">
                <label for="first_name" class="is-marginless">First Name</label>
                <div class="input-group">
                    <input placeholder="Enter here" class="form-control is-borderless" type="text"
                        wire:model="form.first_name">
                    <span class="bar"></span>
                    <div>
                        @error('form.first_name')
                            <span class="help-block text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="form-row is-full-width mb-3">
            <div class="form-group">
                <label for="last_name" class="is-marginless">Last Name</label>
                <div class="input-group">
                    <input placeholder="Enter here" class="form-control is-borderless" type="text"
                        wire:model="form.last_name">
                    <span class="bar"></span>
                    <div>
                        @error('form.last_name')
                            <span class="help-block text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="form-row is-full-width mb-3">
            <div class="form-group">
                <label for="unique_identifier" class="is-marginless">Unique Identifier</label>
                <div class="input-group">
                    <input placeholder="Enter here" class="form-control is-borderless" type="text"
                        wire:model="form.unique_identifier">
                    <span class="bar"></span>
                    <div>
                        @error('form.unique_identifier')
                            <span class="help-block text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="form-row is-full-width mb-3">
            <label>Optional Fields</label>
        </div>

        <div class="form-row is-full-width mb-3">
            <div class="form-group">
                <label for="email" class="is-marginless">E-Mail</label>
                <div class="input-group">
                    <input placeholder="Enter here" class="form-control is-borderless" type="text"
                        wire:model="form.email" type="email">
                    <span class="bar"></span>
                    <div>
                        @error('form.email')
                            <span class="help-block text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="form-row is-full-width mb-3">
            <div class="form-group">
                <label for="group" class="is-marginless">Group (if available)</label>
                <div class="input-group">
                    <input placeholder="Enter here" class="form-control is-borderless" type="text"
                        wire:model="form.group">
                    <span class="bar"></span>
                </div>
            </div>
        </div>

        <div class="form-row is-full-width mb-3">
            <div class="form-group">
                <label for="product" class="is-marginless">Product (if available)</label>
                <div class="input-group">
                    <input placeholder="Enter here" class="form-control is-borderless" type="text"
                        wire:model="form.product">
                    <span class="bar"></span>
                </div>
            </div>
        </div>

        <div class="form-row justify-content-center is-modal-foot">
            <div class="form-group">
                <div>
                    <input class="btn btn-primary" type="submit" value="Save Changes">
                </div>
            </div>

            <div class="form-group mr-auto">
                <a class="btn btn-light" @click.prevent="$dispatch(setShowPropertyTo(false))">Close</a>
            </div>
        </div>
    </form>
</div>
