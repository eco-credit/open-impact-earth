@extends('layouts.login')

@section('content')

<div class="container-fluid">
    <div class="row justify-content-center mb-5">

        @error('email')
        <div class="row justify-content-center mb-5">
            <div class="col-12 text-center">
                <h1 class="text-danger" role="alert">
                    <strong>{{ $message }}</strong>
                </h1>
            </div>
        </div>
        @enderror
        <div class="col-12 text-center">
            <img src="{{asset('/images/system/OpenImpactLogo.png')}}" class="login-logo" style="height:auto; width:40%;"/>
        </div>
    </div>

    <div class="row justify-content-center mb-3">
        <div class="col-md-8">
            <div class="card is-login-card shadow-lg">
                <div class="card-body">
                    <form method="POST" action="{{ route('login') }}" class="has-floating-button needs-validation is-login">
                        @csrf
                        <div class="form-group is-marginless @error('email') is-invalid @enderror">
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror is-borderless is-paddingless" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="Email" tabindex="1">
                        </div>
                        <hr />
                        <div class="form-group is-floating-button is-login">
                            <button type="submit" class="btn btn-primary" tabindex="3">
                                {{ __('Login') }}
                            </button>
                        </div>
                        <div class="form-group is-marginless">
                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror is-borderless is-paddingless password" name="password" required autocomplete="current-password" placeholder="Password" tabindex="2">
                            <span toggle="#password-field" class="fa fa-fw fa-eye field-icon toggle-password" style="position: absolute; right: 3em; bottom:0.6em; color: #a4a4a4;"></span>
                            @error('password')

                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 text-center">
            <div class="form-group is-marginless">
                @if (Route::has('password.request'))
                <a class="btn btn-link" href="{{ route('password.request') }}">
                    {{ __('Forgot Your Password?') }}
                </a>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="bubble-wrapper">
    <img src="{{asset('/images/system/bubble-bg.svg')}}" />
</div>


@endsection
