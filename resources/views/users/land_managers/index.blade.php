@php
    $ecoCreditModuleEnabled = env('ECO_CREDIT_MODULE');
@endphp

@if (count($landManagers))
    <div class="table-responsive">
        <table id="land-managers-table" class="table auto-layout">
            <thead>
                <tr>
                    <th>Contact First Name</th>
                    <th>Contact Last Name</th>
                    <th>Unique Identifier</th>
                    <th>{{ $ecoCreditModuleEnabled ? 'Outstanding Loan Amount' : 'Email' }}</th>
                    @if ($ecoCreditModuleEnabled)
                        <th>Savings</th>
                    @endif
                    <th>{{ $ecoCreditModuleEnabled ? 'CBT' : 'Field Officer' }}</th>
                    <th>&nbsp;</th>
                </tr>
            </thead>

            <tbody class="bg-white">
                @foreach ($landManagers as $landManager)
                    <tr>
                        <td>
                            <a
                                href="{{ route('outputs.land-managers.show', ['output' => $output, 'land_manager' => $landManager]) }}">
                                {{ $landManager->first_name }}
                            </a>
                        </td>
                        <td>
                            <a
                                href="{{ route('outputs.land-managers.show', ['output' => $output, 'land_manager' => $landManager->slug]) }}">
                                {{ $landManager->last_name }}
                            </a>
                        </td>
                        <td>
                            {{ $landManager->unique_identifier }}
                        </td>
                        <td>
                            @if ($ecoCreditModuleEnabled)
                                {{ $landManager->loan_balance }}
                            @else
                                <a href="mailto:{{ $landManager->email }}">
                                    {{ $landManager->email }}
                                </a>
                            @endif
                        </td>
                        @if ($ecoCreditModuleEnabled)
                            <td>
                                {{ $landManager->savings_balance }}
                            </td>
                        @endif
                        <td>
                            {{ $landManager->fieldOfficer->name }}
                        </td>
                        <td>
                            <div class="dropdown">
                                <a class="dropdown-toggle" href="javascript:void(0)" role="button" id="dropdownMenuLink"
                                    data-toggle="dropdown-menu" aria-haspopup="true" aria-expanded="false">
                                    <span>
                                        <img src="{{ asset('/images/system/overflow-icon.svg') }}" />
                                    </span>
                                </a>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                    <a class="dropdown-item" href="javascript:void(0)"
                                        onclick="Livewire.dispatch('openModal', {component: 'delete-modal',arguments: {'model': 'User', 'id': '{{ $landManager->id }}' }})">
                                        Delete
                                    </a>
                                    <a class="dropdown-item" href="javascript:void(0)"
                                        onclick="Livewire.dispatch('openModal', {component: 'users.land-manager-modal',  arguments: {'outputId': '{{ $output->id }}', 'landManager': '{{ $landManager->slug }}' }})">
                                        Edit
                                    </a>
                                    <a class="dropdown-item" href="javascript:void(0)"
                                        onclick="Livewire.dispatch('openModal', {component: 'users.change-field-officer-modal',  arguments: {'landManager': '{{ $landManager->slug }}'}})">
                                        Change {{ $ecoCreditModuleEnabled ? 'CBT' : 'Field Officer' }}
                                    </a>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
