@extends('layouts.app')

@section('content')
<div class="container-fluid">
    @include('layouts.partials.breadcrumbs')
	<div class="row justify-content-center mb-5">
		<div class="col-md-12 d-flex justify-content-between">
			<h3 class="is-primary is-title">{{ __('Edit Boundary') }} </h3>

		</div>
	</div>

	<div class="row justify-content-center mt-4">
		<div class="col-12">
			<div class="map">
                @livewire('map-component', ['landManager' => $landManager, 'edit' => true])
            </div>
		</div>
	</div>
	<div class="row">&nbsp;</div>
    <form method="post" action="{{ route('land-areas.update', $landArea)}}">
        <input type="hidden" name="_method" value="put" />
        <input id="area"  type="hidden" name="area" value=""> 
        <input id="latitude" type="hidden" name="latitude" value=""> 
        <input id="longitude" type="hidden" name="longitude" value=""> 
        @csrf
        <button class="btn btn-primary" type="submit" value="Save Updated Boundary">Save Updated Boundary</button>
    </form>
</div>



@endsection