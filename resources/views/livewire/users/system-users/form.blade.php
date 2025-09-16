<div>
	<div class="modal-body-image-wrapper">
        <img src="/images/system/modal-graphic-1.svg" class="mb-4">
        <h5 class="modal-title mb-2">
            {{ $form->systemUser->id ? 'Edit' : 'Add New' }} System User
        </h5>
    </div>

	<form wire:submit="save">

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

		<div class="form-group">
			<label for="" class="control-label">Role</label>
			<div>
				<select class="form-control custom-select mb-3" wire:model="form.role">
					<option selected="selected" value="">Select</option>
					@foreach ($roles as $role)
						<option value="{{ $role }}">{{ $role }}</option>
					@endforeach
				</select>
				<div>
					@error('form.role')
						<span class="help-block text-danger">{{ $message }}</span>
					@enderror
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

    {{-- <div class="form-row is-full-width mb-3">
        <div class="form-group "><label for="unique_identifier" class="is-marginless">Unique Identifier</label><div class="input-group"><input required="" placeholder="Enter here" class="form-control is-borderless" id="unique_identifier" name="unique_identifier" type="text" value="s"><span class="bar"></span></div></div>
    </div>

    <input name="id" type="hidden" value="1293">

    <div class="form-row is-full-width mb-3">
        <label>Optional Fields</label>
    </div>

    <div class="form-row is-full-width mb-3">
        <div class="form-group "><label for="email" class="is-marginless">Email</label><div class="input-group"><input placeholder="Enter here" class="form-control is-borderless" id="email" name="email" type="email"><span class="bar"></span></div></div>
    </div>
    <div class="form-row is-full-width mb-3">
        <div class="form-group "><label for="group" class="is-marginless">Group (if available)</label><div class="input-group"><input placeholder="Enter here" class="form-control is-borderless" id="group" name="group" type="text"><span class="bar"></span></div></div>
    </div>
    <div class="form-row is-full-width mb-3">
        <div class="form-group "><label for="product" class="is-marginless">Product (if available)</label><div class="input-group"><input class="form-control is-borderless" id="product" name="product" type="text"><span class="bar"></span></div></div>
    </div> --}}

