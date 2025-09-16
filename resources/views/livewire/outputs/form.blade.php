<div>
	<div class="modal-body-image-wrapper">
        <img src="/images/system/modal-graphic-1.svg" class="mb-4">
        <h5 class="modal-title mb-2">
            Output
        </h5>
    </div>

	<form wire:submit="save">
		@if (!$form->output->id)
			<ul class="progressbar-steps">
				<li @if($step === 1) class="is-active" @endif>
					<a href="javascript:void(0)" data-step="1" class="step" wire:click="stepOne">1</a>
				</li>
				<li @if($step === 2) class="is-active" @endif>
					<a href="javascript:void(0)" data-step="2" wire:click="stepTwo">2</a>
				</li>
			</ul>
		@endif

		@if($step === 1)
			<div id="step1" class="step-content">
				<div class="form-row is-full-width mb-3">
					<div class="form-group">
						<label for="name" class="is-marginless">Output Name/Description</label>
						<div class="input-group">
							<input required class="form-control is-borderless" wire:model="form.name" type="text">
							<span class="bar"></span>
							<div>
						        @error('form.name')
						        	<span class="help-block text-danger">{{ $message }}</span>
						        @enderror
						    </div>
						</div>
					</div>
				</div>

				<div class="form-row mb-3">
					<div class="col-12">
						<div class="form-group is-marginless">
							<label>Funding Basis</label>
						</div>
					</div>
					@foreach(\App\Enums\FundingBasisEnum::values() as $value)
				        <div class="form-check form-check-inline">
				            <div class="radio">
				                <input id="funding_basis-{{ $value }}" name="funding_basis" type="radio" value="{{ $value }}" wire:model="form.funding_basis" required>
				                <label for="funding_basis-{{ $value }}" class="radio-label">{{ $value }}</label>
				            </div>
				        </div>
				    @endforeach
					<div>
						@error('form.funding_basis')
							<br>
						   	<span class="help-block text-danger">{{ $message }}</span>
						@enderror
					</div>
				</div>

				<div class="form-row is-full-width mb-3">
					<div class="form-group">
						<label for="reference_number" class="is-marginless">Gran/Loan/Equity or Reference Number</label>
						<div class="input-group">
							<input type="text" class="form-control is-borderless" wire:model="form.reference_number" required>
							<span class="bar"></span>
							@error('form.reference_number')
						        <span class="help-block text-danger">{{ $message }}</span>
						    @enderror
						</div>
					</div>
				</div>

				<div class="form-row is-full-width mb-3">
					<div class="form-group">
						<label for="location" class="is-marginless">Location</label>
						<div class="input-group">
							<input type="text" class="form-control is-borderless" wire:model="form.location" required>
							<span class="bar"></span>
							@error('form.location')
						        <span class="help-block text-danger">{{ $message }}</span>
						    @enderror
						</div>
					</div>
				</div>

				<div class="form-row is-full-width mb-3">
					<div class="form-group">
						<label for="location" class="is-marginless">Target Sector</label>
						<div class="input-group">
							<input type="text" class="form-control is-borderless" wire:model="form.target_sector" required>
							<span class="bar"></span>
							@error('form.location')
						        <span class="help-block text-danger">{{ $message }}</span>
						    @enderror
						</div>
					</div>
				</div>
			</div>
		@endif
		@if($step === 2)
			<div id="step2" class="step-content">
				@foreach($form->milestones as $milestone)
					<div class="form-row is-full-width mb-3">
						<div class="form-group">
							<label for="requirement" class="is-marginless">Milestone {{ $loop->iteration }}</label>
							<div class="input-group">
								<input type="text" wire:model="form.milestones.{{ $loop->index }}.requirement" class="form-control is-borderless">
								<span class="bar"></span>
							</div>
						</div>
					</div>

					<div class="form-row is-full-width mb-3">
						<div class="form-group">
							<label for="time" class="is-marginless">Milestone {{ $loop->iteration }} Time</label>
							<div class="input-group">
								<input type="text" wire:model="form.milestones.{{ $loop->index }}.time" class="form-control is-borderless">
								<span class="bar"></span>
							</div>
						</div>
					</div>
		        @endforeach

		        <div class="form-row mb-4 is-full-width">
		            <a href="javascript:void(0);" id="add-milestone" wire:click="addMilestone" class="btn btn-milestone">
		                +
		                <span>Add Milestone</span>
		            </a>
		        </div>
			</div>
		@endif
		<div class="form-row justify-content-center is-modal-foot">
			@if ($step === 1 && !$form->output->id)
				<a href="javascript:void(0)" class="btn btn-primary step" wire:click="stepTwo">Next Step</a>
			@else
				<input class="btn btn-primary" type="submit" value="{{ $form->output->id ? 'Update' : 'Save' }} Output">
			@endif
			<a class="btn btn-light" @click.prevent="$dispatch(setShowPropertyTo(false))">Close</a>
		</div>
	</form>
</div>