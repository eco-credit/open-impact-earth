@extends('layouts.app')
@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center mb-5">
            <div class="col-md-6">
                <h3>
                    Impact Report
                </h3>
            </div>
            <div class="col-md-6 text-right">
                {{-- <a class="btn btn-primary" --}}
                {{-- href="{{ route('system-user.impact-report.create', ['id' => $project->id]) }}">Configure Impact --}}
                {{-- Report</a> --}}
            </div>
        </div>
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row mb-5">
                            <div class="col-md-4">
                                <h4 class="card-title is-primary mb-4">Basic Metrics</h4>
                                @if ($impactReport->land_indirectly_controlled)
                                    <div class="form-row mb-3">
                                        <div class="radio">
                                            <input name="basic_graph" class="basic-graph" type="radio"
                                                value="land_indirectly_controlled" checked>
                                            <label class="radio-label">
                                                Land Indirectly Controlled: Sustainably Managed (ha) (IRIS PI6796):
                                                {{ $output->sustainablyManaged() }}
                                            </label>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            {!! $chart->renderHtml() !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('scripts')
    {!! $chart->renderChartJsLibrary() !!}
    {!! $chart->renderJs() !!}
@endsection
