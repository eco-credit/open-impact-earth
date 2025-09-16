@extends('layouts.app')

@php
    $ecoCreditModuleEnabled = env('ECO_CREDIT_MODULE');
@endphp

@section('content')
    <div class="container-fluid">
        @include('layouts.partials.breadcrumbs')
        <div class="row mb-4">
            <div class="col-12">
                <div class="card py-4 px-3 is-showcase has-map">
                    <div class="card-body">
                        @if ($ecoCreditModuleEnabled)
                        <ul id="myTab" role="tablist" class="nav nav-tabs mt-2 ml-2">
                            <li role="presentation" class="nav-item">
                                <a href="#environmental" id="environmental-tab" data-bs-toggle="tab" data-bs-target="#environmental" type="button" role="tab" aria-controls="environmental" class="nav-link active">
                                    Environmental Record
                                </a>
                            </li>
                            <li role="presentation" class="nav-item">
                                <a href="#financial" id="financial-tab" data-bs-toggle="tab" data-bs-target="#financial" type="button" role="tab" aria-controls="financial" class="nav-link">
                                    Financial Record
                                </a>
                            </li>
                        </ul>
                        @endif
                        <div class="tab-content">
                            <div id="environmental" role="tabpanel" aria-labelledby="environmental-tab" class="tab-pane fade show active">
                                <div class="row">
                                <div class="col-12 col-lg-7">
                                    <h5 class="card-title is-primary mb-5"> {{ $output->name }} Overview</h5>
                                    <div class="row">
                                        <div class="col-12 col-md-6 has-border-right mb-5">
                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="form-group">
                                                        <label for="location" class="is-marginless">
                                                            Area
                                                        </label>
                                                        <p class="form-control is-paddingless" id="location">
                                                            <span id="size"></span>
                                                        </p>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="fundBasis" class="is-marginless">
                                                            Basis of funding
                                                        </label>
                                                        <p class="form-control is-paddingless" id="fundBasis">
                                                            {{ $output->funding_basis }}
                                                        </p>
                                                    </div>
                                                </div>

                                                <div class="col-6">
                                                    <div class="form-group">
                                                        <label for="targetSector" class="is-marginless">
                                                            Target Sector
                                                        </label>
                                                        <p class="form-control is-paddingless" id="targetSector">
                                                            {{ $output->target_sector }}
                                                        </p>
                                                    </div>
                                                    @if ($output->projectManager)
                                                        <div class="form-group">
                                                            <label for="managerName" class="is-marginless">
                                                                Project Manager Name
                                                            </label>

                                                            <p class="form-control is-paddingless" id="managerName">
                                                                {{ $output->projectManager->name }}
                                                            </p>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 has-no-border-left mb-5 milestone-card milestones">
                                            @foreach ($output->milestones as $milestone)
                                                <div class="form-group">
                                                    <label for="milestoneName" class="is-marginless">
                                                        Milestone {{ $loop->iteration }}
                                                    </label>
                                                    <p class="milestone-content form-control is-paddingless h-auto"
                                                        id="milestoneName">
                                                        {{ $milestone->requirement }}
                                                    </p>
                                                </div>

                                                <div class="form-group">
                                                    <label for="milestoneTime" class="is-marginless">
                                                        Milestone Time {{ $loop->iteration }}
                                                    </label>
                                                    <p class="milestone-content form-control is-paddingless"
                                                        id="milestoneTime">
                                                        {{ $milestone->time }}
                                                    </p>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="row mt-5">
                                        @if (auth()->user()->role === App\Enums\RoleEnum::PROJECT_MANAGER ||
                                                auth()->user()->role === App\Enums\RoleEnum::CLIENT_OWNER)
                                            <div class="col-6 d-flex">
                                                <a href="javascript:void(0)" class="btn btn-primary mr-3"
                                                    onclick="Livewire.dispatch('openModal', {component: 'users.land-manager-modal', arguments: {'outputId': '{{ $output->id }}'}})">Add
                                                    Manually</a>
                                                <a href="" class="btn btn-primary modal-link">Upload Data</a>
                                            </div>
                                        @endif
                                       
                                    </div>
                                </div>
                                <div class="d-none d-lg-flex col-lg-5 map">
                                    @livewire('map-component', ['outputs' => [$output]])
                                </div>
                                </div>
                            </div>
                            @if ($ecoCreditModuleEnabled)
                            <div id="financial" role="tabpanel" aria-labelledby="financial-tab" class="tab-pane fade">
                                
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header bg-white d-flex justify-content-end">
                        <div class="col-12 col-md-4">
                            <input id="land-managers-search" type="text" class="form-control" placeholder="Search land managers...">
                        </div>
                    </div>
                    @include('users.land_managers.index')
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var tableEl = document.getElementById('land-managers-table');
        if (!tableEl || typeof DataTable === 'undefined') { return; }
        var dt = new DataTable(tableEl, {
            dom: 'lrtip',
            pageLength: 10,
            order: []
        });
        var input = document.getElementById('land-managers-search');
        if (input) {
            input.addEventListener('keyup', function () {
                dt.search(this.value).draw();
            });
        }
    });
</script>
@endsection
