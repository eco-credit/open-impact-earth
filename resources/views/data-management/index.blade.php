@extends('layouts.app')

@section('content')
    <div class="container">
        @livewire('forms.update-organization-form', ['organization' => $organization])
    </div>
@endsection