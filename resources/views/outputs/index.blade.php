@extends('layouts.app')

@php
    $ecoCreditModuleEnabled = env('ECO_CREDIT_MODULE');
@endphp

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <div class="card px-2 py-2 is-showcase has-map mb-3">
                    @if ($ecoCreditModuleEnabled)
                        <ul id="myTab" role="tablist" class="nav nav-tabs mt-2 ml-2">
                            <li role="presentation" class="nav-item">
                                <a href="#environmental" id="environmental-tab" data-bs-toggle="tab"
                                    data-bs-target="#environmental" type="button" role="tab"
                                    aria-controls="environmental" class="nav-link active">
                                    Environmental Record
                                </a>
                            </li>
                            <li role="presentation" class="nav-item">
                                <a href="#financial" id="financial-tab" data-bs-toggle="tab" data-bs-target="#financial"
                                    type="button" role="tab" aria-controls="financial" class="nav-link">
                                    Financial Record
                                </a>
                            </li>
                        </ul>
                    @endif
                    <div class="tab-content">
                        <div id="environmental" role="tabpanel" aria-labelledby="environmental-tab"
                            class="tab-pane fade show active">
                            <div class="row">
                                <div class="col-md-12 col-lg-5">
                                    <div class="card-body">
                                        <h5 class="card-title is-primary mb-5"> Your Overview</h5>

                                        <div class="form-group is-marginless">
                                            <label for="noOfProjects" class="is-marginless">
                                                No. of Outputs
                                            </label>
                                            <p class="form-control is-paddingless" id="noOfProjects">
                                                {{ $outputs->count() }}
                                            </p>
                                        </div>
                                        <div class="form-group is-marginless">
                                            <label for="noOfLandManagers" class="is-marginless">
                                                No. of Land Managers
                                            </label>
                                            <p class="form-control is-paddingless" id="noOfLandManagers">
                                                {{ $landManagerCount }}
                                            </p>
                                        </div>
                                        <div class="form-group is-marginless">
                                            <label for="areaEnrolled" class="is-marginless">
                                                Area Enrolled (ha)
                                                <p class="form-control is-paddingless" id="areaEnrolled">
                                                    <span id="size">
                                                        {{ $hectaresUnderManagement }}
                                                    </span>
                                                </p>
                                            </label>
                                        </div>
                                        <div class="form-group mt-5">
                                            <a href="javascript:void(0)"
                                                onclick="Livewire.dispatch('openModal', {component: 'output-modal'})"
                                                class="btn btn-primary">Add Output</a>
                                            <a href="javascript:void(0)" class="btn btn-primary"
                                                onclick="Livewire.dispatch('openModal', {component: 'upload-data-modal'})">Upload
                                                Data</a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-7 map mr-3 ml-n3 mt-4 mb-4">
                                    @livewire('map-component', compact('outputs'))
                                </div>
                            </div>
                        </div>
                        @if ($ecoCreditModuleEnabled)
                            <div id="financial" role="tabpanel" aria-labelledby="financial-tab" class="tab-pane fade">
                                @livewire('group-financial-record-component', [
                                    'groupJoinDate' => $outputs->first()->created_at->format('d/m/Y'),
                                    'users' => $outputs->map(function ($output) {
                                            return $output->landManagers->map(function ($landManager) use ($output) {
                                                return $landManager;
                                            });
                                        })->flatten(1),
                                ])
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            @foreach ($outputs as $output)
                <div class="col-12 col-md-4 mb-3 d-flex align-items-stretch">
                    <div class="card w-100">
                        <div class="card-body">
                            <h5 class="card-title">{{ $output->name }}</h5>

                            <div class="form-group is-marginless">
                                <label for="basisOffunding" class="is-marginless">Basis of funding</label>
                                <p class="form-control is-paddingless" id="basisOffunding">
                                    {{ $output->funding_basis }}
                                </p>
                            </div>

                            <div class="form-group is-marginless">
                                <label for="referenceNumber" class="is-marginless">
                                    Grant/loan/equity name/reference number

                                </label>
                                <p class="form-control is-paddingless" id="referenceNumber">
                                    {{ $output->reference_number }}</p>
                            </div>

                            <div class="form-group is-marginless">
                                <label for="location" class="is-marginless is-paddingless">
                                    Location

                                </label>
                                <p class="form-control h-auto" id="location">
                                    {{ $output->location }}
                                </p>
                            </div>

                            <div class="form-group is-marginless">
                                <label for="targetSector" class="is-marginless">
                                    Target Sector

                                </label>
                                <p class="form-control is-paddingless" id="targetSector">
                                    {{ $output->target_sector }}
                                </p>
                            </div>
                        </div>
                        <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                            <div class="btn-group">
                                <a href="{{ route('outputs.show', ['output' => $output]) }}" class="btn btn-primary">View
                                    More</a>

                                <a href="javascript:void(0)" class="btn btn-transparent"
                                    onclick="Livewire.dispatch('openModal', {component: 'output-modal',  arguments: {'output': '{{ $output->slug }}' }})">
                                    <span>
                                        <img src="{{ asset('/images/system/edit-icon.svg') }}" />
                                    </span>
                                </a>

                                <a href="javascript:void(0)"
                                    onclick="Livewire.dispatch('openModal', {component: 'delete-modal',arguments: {'model': '{{ 'Output' }}', 'id': '{{ $output->id }}' }})"
                                    class="btn btn-transparent delete-modal-button">
                                    <span>
                                        <img src="{{ asset('/images/system/delete-icon.svg') }}" />
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
@endsection
