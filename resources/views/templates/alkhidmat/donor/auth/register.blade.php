@php
    $data = getContent('terms.element',false);
@endphp
@extends($activeTemplate.'layouts.frontend')
@section('content')

    <!-- registration section start -->
    <section class="pt-90 pb-90 bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 shadow p-5 bg-white">
                    <div class="login-area">
                        <h2 class="title mb-3">@lang('Hi. welcome to') {{$general->sitename}}</h2>
                        <p>@lang('Please provide your valid information to join us as a blogger.')</p>
                        <form class="action-form mt-50" action="" method="post" onsubmit="return submitUserForm();">
                            @csrf
                            <div class="row mb-3">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>@lang('Mr./Miss/Mrs.')</label>
                                        <div class="input-group mb-2">
                                            <select>
                                                <option>Select</option>
                                                <option>Mr.</option>
                                                <option>Mrs.</option>
                                                <option>Miss</option>
                                            </select>
                                        </div>
                                    </div><!-- form-group end -->
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>@lang('First name')</label>
                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text"><i class="fas fa-user"></i></div>
                                            </div>
                                            <input type="text" class="form-control" placeholder="@lang('First name')" name="firstname" required value="{{old('firstname')}}">
                                        </div>
                                    </div><!-- form-group end -->
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>@lang('Last name')</label>
                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text"><i class="fas fa-user"></i></div>
                                            </div>
                                            <input type="text" class="form-control" placeholder="@lang('Last name')" name="lastname" required value="{{old('lastname')}}">
                                        </div>
                                    </div><!-- form-group end -->
                                </div>

                            </div>

                            <div class="row mb-3">
                                <div class="col">
                                    <div class="form-group">
                                        <label>@lang('User name')</label>
                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text"><i class="fas fa-user-unlock"></i></div>
                                            </div>
                                            <input type="text" class="form-control" placeholder="@lang('User name')"
                                                   name="username" required value="{{old('username')}}">
                                        </div>
                                    </div><!-- form-group end -->
                                </div>
                                <div class="col">
                                    <div class="form-group">
                                        <label>@lang('Email address')</label>
                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text"><i class="fas fa-at"></i></div>
                                            </div>
                                            <input type="email" class="form-control"
                                                   placeholder="@lang('Email address')" name="email" required
                                                   value="{{old('email')}}">
                                        </div>
                                    </div><!-- form-group end -->
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="form-group col-md-6">

                                    <label for="mobile" class="text-md-right">{{ __('Mobile') }}</label>

                                    <div class=" country-code">
                                        <div class="input-group">
                                            <input type="tel" id="phone" name="mobile" value="{{ @old('mobile') }}">
                                            <input type="hidden" name="country_code">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group col-md-4 mt-0">
                                    <label for="email" class="text-md-right">{{ __('Country') }}</label>
                                    <input type="text" name="country" value="{{ $info['country'] }}"
                                           class="form-control" readonly>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>@lang('Gender')</label>
                                        <div class="input-group mb-2">
                                            <select>
                                                <option>Select</option>
                                                <option>Male</option>
                                                <option>Female</option>
                                            </select>
                                        </div>
                                    </div><!-- form-group end -->
                                </div>
                            </div>


                            <div class="row mb-3">
                                <div class="col">
                                    <div class="form-group">
                                        <label>@lang('Password')</label>
                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text"><i class="fas fa-key"></i></div>
                                            </div>
                                            <input type="password" class="form-control" placeholder="@lang('Password')"
                                                   name="password" required>
                                        </div>
                                    </div><!-- form-group end -->
                                </div>
                                <div class="col">
                                    <div class="form-group">
                                        <label>@lang('Confirm Password')</label>
                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text"><i class="fas fa-key"></i></div>
                                            </div>
                                            <input type="password" class="form-control"
                                                   placeholder="@lang('Confirm Password')" required
                                                   name="password_confirmation">
                                        </div>
                                    </div><!-- form-group end -->
                                </div>
                            </div>


                            @include($activeTemplate.'partials.recaptcha')
                            @include($activeTemplate.'partials.custom-captcha')

                            <div class="form-group">
                                <div class="input-group my-3 d-flex flex-wrap align-items-center">
                                    <input type="checkbox" placeholder="Checkbox" required name="check" id="check">
                                    <label for="" class="mt-2 ml-2">@lang('I Accept All')
                                        @foreach ($data as $item)
                                            <a href="{{route('user.site',$item->data_values->pagename)}}">{{$item->data_values->pagename}}</a>
                                            {{$loop->last ? '': '&'}}
                                        @endforeach
                                    </label>
                                </div>
                            </div><!-- form-group end -->

                            <div class="form-group text-center">
                                <button type="submit"
                                        class="btn btn-success rounded-5 w-100">@lang('Signup Now')</button>
                                <p class="mt-20">@lang('Already i have an account in here') <a
                                        href="{{route('user.login')}}">@lang('Sign In')</a></p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- registration section end -->




@endsection
@push('style-lib')
    <link rel="stylesheet"
          href="{{asset($activeTemplateTrue.'plugins/intl-tel-input-17.0.18/build/css/intlTelInput.css')}}">
@endpush
@push('style')

    <style>

        .iti__flag {
            background-image: url("{{asset($activeTemplateTrue.'plugins/intl-tel-input-17.0.18/build/img/flags.png')}}");
        }

        @media (-webkit-min-device-pixel-ratio: 2), (min-resolution: 192dpi) {
            .iti__flag {
                background-image: url("{{asset($activeTemplateTrue.'plugins/intl-tel-input-17.0.18/build/img/flags@2x.png')}}");
            }
        }

    </style>
@endpush


@push('script-lib')
    <script src="{{asset($activeTemplateTrue.'plugins/intl-tel-input-17.0.18/build/js/intlTelInput.js')}}"></script>
@endpush
@push('script')
    <script>
        'use strict';

        var mobile_number = document.querySelector("#phone");
        window.intlTelInput(mobile_number, {
            utilsScript: '{{asset($activeTemplateTrue.'plugins/intl-tel-input-17.0.18/build/js/utils.js')}}'
        });
        var phone_select = intlTelInput(mobile_number);
        phone_select.setCountry('{{ strtolower($info['code']) }}');
        window.setPhoneInfo = function () {

            var countryData = phone_select.getSelectedCountryData();
            console.log(countryData.dialCode, phone_select.getNumber());
            $('input[name="country_code"]').val(countryData.dialCode);
            //$('input[name="mobile"]').val(phone_select.getNumber());

        };
        //mobile_number.addEventListener("blur", setPhoneInfo());
        mobile_number.on

    </script>


    <script>
        'use strict';

        function submitUserForm() {
            setPhoneInfo();
            if ($('input[name="country_code"]').val() == '') {
                return false;
            }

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
