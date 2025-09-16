@extends('layouts.app')

@php
    $ecoCreditModuleEnabled = env('ECO_CREDIT_MODULE');
@endphp

@section('content')
    <div class="container-fluid">
        @include('layouts.partials.breadcrumbs')
        <div class="row justify-content-center mb-4">
            <div class="col-md-12">
                <div class="card">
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
                                <a href="#transaction" id="transaction-tab" data-bs-toggle="tab"
                                    data-bs-target="#transaction" type="button" role="tab" aria-controls="transaction"
                                    class="nav-link">
                                    Transaction Record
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
                    <div class="card-body">
                        <div class="tab-content">
                            <div id="environmental" role="tabpanel" aria-labelledby="environmental-tab"
                                class="tab-pane fade show active">
                                <div class="row">
                                    <div class="col-6 has-border-right milestone-card">
                                        <div class="form-group is-marginless">
                                            <label for="name" class="is-marginless">
                                                Land Manager Name
                                            </label>
                                            <p class="form-control is-paddingless" id="name">
                                                {{ $landManager->name }}
                                            </p>
                                        </div>

                                        @if ($landManager->unique_identifier)
                                            <div class="form-group is-marginless">
                                                <label for="unique_identifier" class="is-marginless">
                                                    Unique Identifier:
                                                </label>
                                                <p class="form-control is-paddingless" id="unique_identifier">
                                                    {{ $landManager->unique_identifier }}
                                                </p>
                                            </div>
                                        @endif

                                        <div class="form-group is-marginless">
                                            <label for="hectares_under_management" class="is-marginless">
                                                Ha. Under Mgt:
                                            </label>

                                            <p class="form-control is-paddingless" id="hectares_under_management">
                                                <span id="size">{{ $landManager->hectaresUnderManagement }}</span>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-6 milestone-card milestones">
                                        @foreach ($landManager->output->milestones as $milestone)
                                            <div class="form-group is-marginless">
                                                <label for="mileStoneRequirement" class="is-marginless">
                                                    Milestone {{ $loop->iteration }} Requirement:
                                                </label>
                                                <p class="form-control is-paddingless milestone-content"
                                                    id="mileStoneRequirement">
                                                    {{ $milestone->requirement }}
                                                </p>
                                            </div>

                                            <div class="form-group is-marginless">
                                                <label for="mileStoneScore" class="is-marginless">
                                                    {{--   @php
                                            $score = $row->getReview($landManager, 'score');
                                        @endphp --}}
                                                    Milestone {{ $loop->iteration }} Score:
                                                </label>
                                                <p class="form-control is-paddingless milestone-content"
                                                    id="nmileStoneScore">
                                                    {{ $score ?? 'Not yet scored' }}
                                                </p>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            @if ($ecoCreditModuleEnabled)
                                <div id="transaction" role="tabpanel" aria-labelledby="transaction-tab"
                                    class="tab-pane fade">
                                    <div class="form-group is-marginless"><label for="noOfProjects" class="is-marginless">
                                            Land Manager Name
                                        </label>
                                        <p class="form-control is-paddingless">
                                            {{ $landManager->name }}
                                        </p>
                                    </div>
                                    <div class="row">
                                        <div class="col-12 col-md-6 has-border-right mb-3">
                                            @livewire('transactions-component', [
                                                'type' => 'loan',
                                                'userId' => $landManager->id,
                                            ])
                                        </div>
                                        <div class="col-12 col-md-6 mb-3">
                                            @livewire('transactions-component', [
                                                'type' => 'saving',
                                                'userId' => $landManager->id,
                                            ])
                                        </div>
                                    </div>
                                </div>
                                <div id="financial" role="tabpanel" aria-labelledby="financial-tab" class="tab-pane fade">
                                    <div class="form-group is-marginless">
                                        <label for="noOfProjects" class="is-marginless">
                                            Land Manager Name
                                        </label>
                                        <p class="form-control is-paddingless">
                                            {{ $landManager->name }}
                                        </p>
                                    </div>
                                    <div class="row">
                                        <div class="form-group is-marginless">
                                            @livewire('financial-record-component', ['userId' => $landManager->id, 'joinDate' => $landManager->created_at->format('d/m/Y')])
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <livewire:milestone-display-component :milestones="$landManager->output->milestones" :landManager="$landManager" />

    </div>
@endsection
