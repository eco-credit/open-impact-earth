@extends('layouts.login')

@section('content')

<div class="container-fluid">
    <div class="row justify-content-center mb-5">
        <div class="col-12 text-center">
            <img src="{{ asset('/images/system/OpenImpactLogo.png') }}" class="login-logo" style="height:auto; width:40%;" />
        </div>
    </div>

    <div class="row justify-content-center mb-5">
        <div class="col-12 text-center">
            @error('password')
                <h1 class="text-danger" role="alert">
                    <strong>{{ $message }}</strong>
                </h1>
            @enderror

            <h1>Reset Password</h1>

        </div>
    </div>
    <div class="row justify-content-center mb-3">
        <div class="col-md-5">
            <div class="card is-login-card shadow-lg">
                <div class="card-body">
                    @include('layouts.partials.flash_success')

                    @include('layouts.partials.flash_error')

                    <form method="POST" action="{{ route('password.update') }}" class="has-floating-button needs-validation is-login">
                        @csrf

                        <input type="hidden" name="token" value="{{ $token }}">
                        <input type="hidden" value="{{ urldecode(request()->get('email')) }}" name="email">


                        <div class="form-group is-marginless">
                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror is-borderless is-paddingless" name="password" required autocomplete="current-password" placeholder="Password">
                            <span toggle="#password-field" class="fa fa-fw fa-eye field-icon toggle-password"></span>

                            @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>

                        <hr />
                        <div class="form-group is-floating-button is-login">
                            <button type="submit" class="btn btn-primary">
                                {{ __('Reset') }}
                            </button>
                        </div>

                        <div class="form-group is-marginless">
                            <input id="password-confirm" type="password" class="form-control" name="password_confirmation password" required autocomplete="new-password" placeholder="Confirm Password">
                            <span toggle="#password-field" class="fa fa-fw fa-eye field-icon toggle-password confirm"></span>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection