@if ($message = Session::get('success'))
	<div class="alert alert-success alert-block my-4">
		<button type="button" class="close" data-dismiss="alert">×</button>
		{{ $message }}
	</div>
@endif

@if (session('status'))
	<div class="alert alert-success alert-block my-4">
		<button type="button" class="close" data-dismiss="alert">×</button>
		{{ session('status') }}
	</div>
@endif