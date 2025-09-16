<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
{{--     @include('layouts.partials.meta_tags')

    @include('layouts.partials.title')

    <!-- Fonts -->
    @include('layouts.partials.fonts')

    <!-- Styles -->
    @include('layouts.partials.styles')
 --}}
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>

<body>
    <div id="app">
        <main class="login">
            @yield('content')
        </main>
    </div>

    <!-- Scripts -->
{{--     <script src="https://greenfiimpact.com/js/app.js"></script>
    <script src="https://greenfiimpact.com/js/script.js"></script>
    <script src="https://kit.fontawesome.com/fbaaf30ce8.js"></script> --}}

    @yield('scripts')
</body>

</html>