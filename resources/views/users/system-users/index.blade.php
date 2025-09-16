@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center mb-5">
            <div class="col-md-12 d-flex justify-content-between">
                <h3 class="is-primary is-title">{{ __('System Users') }} </h3>
                <a href="javascript:void(0)" onclick="Livewire.dispatch('openModal', {component: 'users.system-user-modal'})"
                    class="btn btn-primary modal-link ml-auto">
                    Add System User
                </a>
            </div>
        </div>
        {{--
    @include('partials.users.search') --}}

        <div class="row justify-content-center mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-white d-flex justify-content-end">
                        <div class="col-12 col-md-4">
                            <input id="system-users-search" type="text" class="form-control" placeholder="Search users...">
                        </div>
                    </div>
                    <table class="table auto-layout" id="users-table">
                        <thead>
                            <tr>
                                <th>{{ __('Contact First Name') }}</th>
                                <th>{{ __('Contact Last Name') }}</th>
                                <th>{{ __('Email') }}</th>
                                <th>{{ __('Role') }}</th>
                                <th>{{ __('Suspended') }}</th>
                                <th>&nbsp;</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white">
                            @foreach ($systemUsers as $systemUser)
                                <tr>
                                    <td>
                                        {{ $systemUser->first_name }}
                                    </td>
                                    <td>
                                        {{ $systemUser->last_name }}
                                    </td>
                                    <td>
                                        <a href="mailto:{{ $systemUser->email }}">
                                            {{ $systemUser->email }}
                                        </a>
                                    </td>

                                    <td>
                                        {{ $systemUser->role }}
                                    </td>

                                    <td>
                                        {{ $systemUser->suspended ? 'Yes' : 'No' }}
                                    </td>
                                    <td>
                                        <div class="dropdown">
                                            <a class="dropdown-toggle" href="javascript:void(0)" role="button"
                                                id="dropdownMenuLink" data-dropdown-menu aria-haspopup="true"
                                                aria-expanded="false">
                                                <span>
                                                    <img src="{{ asset('/images/system/overflow-icon.svg') }}" />
                                                </span>
                                            </a>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                                <a class="dropdown-item" href="javascript:void(0)"
                                                    onclick="Livewire.dispatch('openModal', {component: 'delete-modal',arguments: {'model': 'User', 'id': '{{ $systemUser->id }}' }})">
                                                    Delete
                                                </a>
                                                <a class="dropdown-item" href="javascript:void(0)"
                                                    onclick="Livewire.dispatch('openModal', {component: 'users.suspend-system-user-modal',arguments: {'systemUser': '{{ $systemUser->slug }}' }})">
                                                    {{ $systemUser->suspended ? 'Unsuspend' : 'Suspend' }}
                                                </a>
                                                <a class="dropdown-item" href="javascript:void(0)"
                                                    onclick="Livewire.dispatch('openModal', {component: 'users.system-user-modal',  arguments: {'systemUser': '{{ $systemUser->slug }}' }})">
                                                    Edit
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
    </div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var tableEl = document.getElementById('users-table');
        if (!tableEl || typeof DataTable === 'undefined') { return; }
        var dt = new DataTable(tableEl, {
            dom: 'lrtip',
            pageLength: 10,
            order: []
        });
        var input = document.getElementById('system-users-search');
        if (input) {
            input.addEventListener('keyup', function () {
                dt.search(this.value).draw();
            });
        }
    });
</script>
@endsection
