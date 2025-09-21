@extends($activeTemplate.'layouts.auth')

@php
    $params = ['type' => Request::has('type') ? Request::get('type') : 'blogger'];
@endphp
@section('content')

    <!-- login section start -->
    <section class="pt-90 pb-90 bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 shadow p-5 bg-white">
                    <div class="login-area text-center">
                        <h2 class="title mb-3">@lang('Hi. welcome to') {{__($general->sitename)}}</h2>
                        <p>@lang('Please Provide Your Valid Credentials')</p>
                        <form class="action-form mt-50" action="{{ route('user.login')}}" onsubmit="return submitUserForm()" method="POST">
                            @csrf
                            <div class="form-group">
                                <label class="text-left d-block mb-0">@lang('Username')</label>
                                <div class="input-group mb-2">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text"><i class="fas fa-user"></i></div>
                                    </div>
                                    <input type="text" class="form-control" placeholder="@lang('Username')" name="username" required value={{old('username')}}>
                                </div>
                            </div><!-- form-group end -->
                            <div class="form-group">
                                <label class="text-left d-block mb-0">@lang('Password')</label>
                                <div class="input-group mb-2">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text"><i class="fas fa-key"></i></div>
                                    </div>
                                    <input type="password" class="form-control" placeholder="@lang('Password')"
                                           name="password">
                                </div>
                            </div><!-- form-group end -->

                            @include($activeTemplate.'partials.recaptcha')
                            @include($activeTemplate.'partials.custom-captcha')

                            <div class="form-group row">
                                <div class="col-md-6">
                                    <div class="form-check text-left">
                                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="remember">
                                            {{ __('Remember Me') }}
                                        </label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    @if (Route::has('user.password.request'))
                                        <a class="btn btn-link float-right" href="{{route('user.password.request')}}">
                                            {{ __('Forgot Your Password?') }}
                                        </a>
                                    @endif
                                </div>
                            </div>
                            <div class="form-group text-center">
                                <button type="submit" class="btn btn-success rounded-5 w-100">@lang('Login Now')</button>
                                <p class="mt-20">@lang("Don't have an account?") <a href="{{route('user.register', $params)}}">@lang('Sign Up')</a></p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- login section end -->



@endsection

@push('script')

    <script>
      function preventBack() {
            window.history.forward();
        }

        setTimeout("preventBack()", 0);

        window.onunload = function () { null };

        'use strict';

        function submitUserForm() {
            var response = grecaptcha.getResponse();
            if (response.length == 0) {
                document.getElementById('g-recaptcha-error').innerHTML = '<span style="color:red;">@lang("Captcha field is required.")</span>';
                return false;
            }
            return true;
        }

        function verifyCaptcha() {
            document.getElementById('g-recaptcha-error').innerHTML = '';
        }
    </script>
@endpush


@push('style')
    <style>
        .content-area {
            z-index: -1;
            height: 100%;
        }

        .overlay {
            background: rgb(34 59 96 / .3);
            width: 100%;
            height: 100%;
            position: absolute;
            top: 0;
            left: 0;
            z-index: 1;
        }
    </style>
@endpush
