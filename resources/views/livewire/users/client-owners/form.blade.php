<div>
	<div class="modal-body-image-wrapper">
        <img src="/images/system/modal-graphic-1.svg" class="mb-4">
        <h5 class="modal-title mb-2">
            {{ $form->clientOwner->id ? 'Edit' : 'Add New' }} Client
        </h5>
    </div>

	<form wire:submit="save">
        <div class="form-row is-full-width mb-3">
        	<div class="form-group">
        		<label for="organization_name" class="is-marginless">Organisation Name</label>
        		<div class="input-group">
        			<input placeholder="Enter here" class="form-control is-borderless" type="text" wire:model="form.organization_name">
        			<span class="bar"></span>
        			<div>
						@error('form.organization_name')
						   	<span class="help-block text-danger">{{ $message }}</span>
						@enderror
					</div>
        		</div>
        	</div>
    	</div>

    	<div class="form-row is-full-width mb-3">
        	<div class="form-group">
        		<label for="first_name" class="is-marginless">First Name</label>
        		<div class="input-group">
        			<input placeholder="Enter here" class="form-control is-borderless" type="text" wire:model="form.first_name">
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
        			<input placeholder="Enter here" class="form-control is-borderless" type="text" wire:model="form.last_name">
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
            <div class="form-group ">
                <label for="type" class="is-marginless">Client Type</label>
                <div class="input-group">
                    <select wire:model='form.organization_type' id="type" name="type" class="form-control is-borderless">
                        <option value="0">Standard</option>
                        <option value="1">Eco Credit</option>
                    </select>
                </div>
            </div>
        </div>

	    <div class="form-row is-full-width mb-3">
        	<div class="form-group">
        		<label for="email" class="is-marginless">E-Mail</label>
        		<div class="input-group">
        			<input placeholder="Enter here" class="form-control is-borderless" type="text" wire:model="form.email" type="email">
        			<span class="bar"></span>
        			<div>
						@error('form.email')
						   	<span class="help-block text-danger">{{ $message }}</span>
						@enderror
					</div>
        		</div>
        	</div>
    	</div>

    	<div class="form-row justify-content-center is-modal-foot">
    		<div class="form-group">
    			<div>
    				<input class="btn btn-primary" type="submit" value="Save Changes">
    			</div>
    		</div>

    		<div class="form-group">
				<a class="btn btn-light" @click.prevent="$dispatch(setShowPropertyTo(false))">Close</a>
        	</div>
		</div>
	</form>
</div>
