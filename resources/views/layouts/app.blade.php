<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>OpenImpact.earth</title>
    <link rel="icon" type="image/png" href="{{ asset('/images/system/OpenImpactLogoSM.png') }}" />

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    @livewireStyles
    <!-- Styles -->
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/v/bs5/dt-2.0.8/datatables.min.css">

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

</head>

<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <a class="navbar-brand" href="{{ auth()->check() && auth()->user()->role === \App\Enums\RoleEnum::COMPLIANCE_ANALYST ? route('compliance') : route('outputs.index') }}">
                <img src="{{ asset('/images/system/OpenImpactLogo.png') }}" style="height:auto; width:210px;" />
            </a>
            <div class="container-fluid is-paddingless">
                <button class="navbar-toggler" type="button" data-toggle="collapse"
                    data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                    aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ml-auto">
                        @if (auth()->user()->role !== \App\Enums\RoleEnum::ADMIN)
                            <li class="nav-item">
                                <a class="nav-link" href="{{ auth()->user()->role === \App\Enums\RoleEnum::COMPLIANCE_ANALYST ? route('compliance') : route('outputs.index') }}">{{ __('Dashboard') }}</a>
                            </li>
                        @endif

                        @if (auth()->user()->role === \App\Enums\RoleEnum::ADMIN)
                            <li class="nav-item">
                                <a class="nav-link"
                                    href="{{ route('admin.client-owners.index') }}">{{ __('Client Owners') }}</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/admin/logs">{{ __('Logs') }}</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/admin/login-attempts">{{ __('Login Attempts') }}</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/admin/tool-tips">{{ __('Tool Tips') }}</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/admin/developer-tools">{{ __('Developer Tools') }}</a>
                            </li>
                        @elseif (auth()->user()->role === \App\Enums\RoleEnum::CLIENT_OWNER)
                            <li class="nav-item">
                                <a class="nav-link"
                                    href="{{ route('system-users.index') }}">{{ __('System Users') }}</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link"
                                    href="{{ route('data-management.index') }}">{{ __('Data Management') }}</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('account') }}">{{ __('Account') }}</a>
                            </li>
                        @endif
                        <li class="nav-item">
                            <a class="px-4 d-flex is-full-width" href="{{ route('logout') }}"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <img src="{{ asset('/images/system/logout.svg') }}" />

                                <span class="d-none d-sm-block d-md-none d-lg-none">
                                    {{ __('Logout') }}
                                </span>
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                style="display: none;">
                                @csrf
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="main-layout">
            <main class="py-5 px-lg-5 px-md-3">
                @livewire('flash-component')
                @yield('content')
                {{-- Livewire full page component --}}
                {{ $slot ?? '' }}
            </main>
        </div>
    </div>
    @livewire('wire-elements-modal')

@if (config('google.maps_api_key'))
    <script async defer
        src="https://maps.googleapis.com/maps/api/js?key={{ config('google.maps_api_key') }}&libraries=maps,marker,geometry&v=beta">
    </script>
@endif
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/v/bs5/dt-2.0.8/datatables.min.js"></script>
    @yield('scripts')
    @livewireScripts
</body>

</html>
