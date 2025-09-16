@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-md-12 d-flex justify-content-between">
                <h3 class="is-primary is-title">{{ __('Clients') }} </h3>
                <a 
                    href="javascript:void(0);" 
                    class="btn btn-primary ml-auto" 
                    onclick="Livewire.dispatch('openModal', {component: 'users.client-owner-modal'})"
                >
                    Add Client
                </a>
            </div>
        </div>
        <div class="row justify-content-center mt-4">
            <div class="col-12">
                <table class="table auto-layout" id="users-table">
                    <thead>
                        <tr>
                            <th>Client Organisation}</th>
                            <th>Contact First Name</th>
                            <th>Contact Last Name</th>
                            <th>Email</th>
                            <th>Type</th>
                            <th>Suspended</th>
                            <th>&nbsp;</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white">

                        @foreach ($clientOwners as $clientOwner)
                        <tr>
                            <td>
                                {{ $clientOwner->organization ? $clientOwner->organization->name : null }}
                            </td>
                            <td>
                                {{ $clientOwner->first_name }}
                            </td>
                            <td>
                                {{ $clientOwner->last_name }}
                            </td>
                            <td>
                                <a href="mailto:{{ $clientOwner->email }}">
		                    	          {{ $clientOwner->email }}
		                            </a>
                            </td>
                            <td>
                                {{ $clientOwner->organization && !$clientOwner->organization->type ? 'Standard' : 'Eco Credit' }}
                            </td>
                            <td>
                                {{ $clientOwner->suspended ? 'Yes' : 'No' }}
                            </td>
                            <td>
                                <div class="dropdown">
                                    <a href="javascript:void(0)" class="dropdown-toggle" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <span>
                                            <img src="{{asset('/images/system/overflow-icon.svg')}}" />
                                        </span>
                                    </a>

                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <a
                                            class="dropdown-item"
                                            href="javascript:void(0)"
                                            onclick="Livewire.dispatch('openModal', {component: 'users.client-owner-modal',  arguments: {'clientOwner': '{{ $clientOwner->slug }}' }})"
                                        >
                                            Edit
                                        </a>
                                        <a
										                          class="dropdown-item"
										                          href="javascript:void(0)"
										                          onclick="Livewire.dispatch('openModal', {component: 'delete-modal',arguments: {'model': 'User', 'id': '{{ $clientOwner->id }}' }})"
                                        >
                                            Delete
                                        </a>
                                        <a
                                            class="dropdown-item"
                                            href="javascript:void(0)"
                                            onclick="Livewire.dispatch('openModal', {component: 'users.suspend-system-user-modal',arguments: {'systemUser': '{{ $clientOwner->slug }}' }})"
                                        >
                                            {{ $clientOwner->suspended ? 'Unsuspend' : 'Suspend' }}
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection