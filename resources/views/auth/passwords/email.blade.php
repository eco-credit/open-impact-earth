@extends('layouts.login')

@section('content')
<div class="container-fluid">

    <div class="row justify-content-center mb-5">
        <div class="col-12 text-center">
            <img src="{{asset('/images/system/OpenImpactLogo.png')}}" class="login-logo" style="height:auto; width:40%;"/>
        </div>
    </div>

    <div class="row justify-content-center mb-5">
        <div class="col-12 text-center">
            <h3> Please enter your email to reset your password</h3>
        </div>
    </div>


    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card is-transparent is-login-card">

                <div class="card-body is-paddingless">
                    @include('layouts.partials.flash_success')

                    @include('layouts.partials.flash_error')

                    <form method="POST" action="{{ route('password.email') }}" class="form-inline bg-white py-3 has-floating-button needs-validation">
                        @csrf

                        <div class="form-group is-full-flex px-3">
                            <input id="email" type="email" class="form-control is-borderless @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="Email" autofocus>

                        </div>

                        <button type="submit" class="btn btn-primary is-floating-button">
                            {{ __('Send Recovery Link') }}
                        </button>
                    </form>

                    <div class="row justify-content-center">
                        <div class="col-12 text-center">
                            <div class="form-group is-marginless">
                                <a class="btn btn-link" href="{{ route('login') }}">
                                    {{ __('Return to login') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
