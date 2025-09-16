@if ($errors->any() || session('error'))
	<div class="alert alert-danger my-4">
		<div class="alert-body">
			@if (session('error'))
				{{ session('error') }}
			@else
				There was a problem, please check the form below for errors.
			@endif
		</div>
	</div>
@endif