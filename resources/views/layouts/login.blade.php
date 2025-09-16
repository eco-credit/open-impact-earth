<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
	@vite(['resources/sass/app.scss', 'resources/js/app.js'])
	<link rel="icon" type="image/png" href="{{ asset('/images/system/OpenImpactLogoSM.png') }}" />
</head>

<body>
	<div id="app">
        <main class="login">
       		@yield('content')
        </main>
    </div>
</body>