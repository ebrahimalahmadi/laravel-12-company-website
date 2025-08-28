@extends('backend.auth.master')
@section('title', __('keywords.login'))

@section('content')
    <div class="wrapper vh-100">
        <div class="row align-items-center h-100">

            <div class="position-absolute top-0 start-50 translate-middle-x px-3 py-2 bg-light rounded shadow-sm"
                style="top: 20px; left: 50%; transform: translateX(-50%);">
                @include('backend.partials.language')
            </div>




            {{-- <div class="position-absolute" style="top: 20px; right: 20px;">
                @include('backend.partials.language')
            </div> --}}


            {{-- <div class="position-absolute" style="top: 20px; left: 50%; transform: translateX(-50%);">
                @include('backend.partials.language')
            </div> --}}


            <form class="col-lg-3 col-md-4 col-10 mx-auto text-center" method="POST" action="{{ route('admin.login') }}">
                @csrf

                <a class="navbar-brand mx-auto mt-2 flex-fill text-center" href="{{ url('frontend') }}">
                    <svg version="1.1" id="logo" class="navbar-brand-img brand-md" xmlns="http://www.w3.org/2000/svg"
                        xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 120 120"
                        xml:space="preserve">
                        <g>
                            <polygon class="st0" points="78,105 15,105 24,87 87,87" />
                            <polygon class="st0" points="96,69 33,69 42,51 105,51" />
                            <polygon class="st0" points="78,33 15,33 24,15 87,15" />
                        </g>
                    </svg>
                </a>

                <h1 class="h6 mb-3">{{ __('keywords.sign_in') }}</h1>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <div class="form-group">
                    <label for="inputEmail" class="sr-only">{{ __('keywords.email') }}</label>
                    <input type="email" id="inputEmail" class="form-control form-control-lg"
                        placeholder="{{ __('keywords.email') }}" autofocus="" name="email" :value="old('email')">
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="form-group">
                    <label for="inputPassword" class="sr-only">{{ __('keywords.password') }}</label>
                    <input type="password" name="password" id="password" :value="__('Password')"
                        class="form-control form-control-lg" placeholder="{{ __('keywords.password') }}">
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="checkbox mb-3">
                    <label>
                        <input type="checkbox" value="remember-me" name="remember"> {{ __('keywords.remember') }}
                    </label>
                </div>

                <button class="btn btn-lg btn-primary btn-block" type="submit">{{ __('keywords.login') }}</button>

                <p class="mt-5 mb-3 text-muted">© 2020</p>
            </form>
        </div>
    </div>
@endsection
