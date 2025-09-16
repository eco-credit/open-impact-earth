@php
    $ecoCreditModuleEnabled = env('ECO_CREDIT_MODULE');
@endphp

<style>
    .breadcrumb-link {
        color: #686868;
        font-size: 13px;
    }
</style>
<div class="row mb-4">
    <div class="col-12">
        <div class="card py-4 px-3 is-showcase has-map" style="display:flex;">
            <div class="breadcrumb-link">
                <a href="{{ route('outputs.index') }}">
                    {{ $ecoCreditModuleEnabled ? 'Groups' : 'Outputs' }}
                </a>
                >>
                @if (Route::current()->getName() === 'outputs.show')
                    {{ $output->name }}
                @elseif (Route::current()->getName() === 'outputs.land-managers.show')
                    <a href="{{ route('outputs.show', $landManager->output->slug) }}">{{ $landManager->output->name }}
                    </a> >>
                    {{ $landManager->name }}
                @endif
                {{-- Impact Report --}}
                {{-- Client owner are links --}}
            </div>
        </div>
    </div>
</div>
