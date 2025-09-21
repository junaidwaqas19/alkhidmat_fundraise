@extends($activeTemplate.'layouts.frontend')

@section('content')
    <div class="container">
        <div class="row justify-content-center my-4">
            <div class="col-md-12">

                <div class="card shadow-sm">

                    <div class="card-body">

                        <form class="register" action="" method="post" enctype="multipart/form-data">
                            @csrf


                            <div class="row">
                                <div class="form-group col-sm-6">
                                    <label for="InputFirstname" class="col-form-label">@lang('First Name:')</label>
                                    <input type="text" class="form-control" id="InputFirstname" name="firstname"
                                           placeholder="@lang('First Name')" value="{{$user->firstname}}" >
                                </div>

                                <div class="form-group col-sm-6">
                                    <label for="lastname" class="col-form-label">@lang('Last Name:')</label>
                                    <input type="text" class="form-control" id="lastname" name="lastname"
                                           placeholder="@lang('Last Name')" value="{{$user->lastname}}">
                                </div>

                                <div class="form-group col-sm-6">
                                    <label for="email" class="col-form-label">@lang('E-mail Address:')</label>
                                    <input type="email" class="form-control" id="email" name="email" placeholder="@lang('E-mail Address')" value="{{$user->email}}" required="" readonly>
                                </div>

                                <div class="form-group col-sm-6">
                                    <input type="hidden" id="track" name="country_code">
                                    <label for="phone" class="col-form-label">@lang('Mobile Number')</label>
                                    <input type="tel" class="form-control pranto-control" id="phone" name="mobile" value="{{$user->mobile}}" placeholder="@lang('Your Contact Number')" required readonly>
                                </div>
                                <input type="hidden" name="country" id="country" class="form-control d-none" value="{{$user->address->country}}" >

                                <div class="form-group col-sm-6">
                                    <label for="address" class="col-form-label">@lang('Address:')</label>
                                    <input type="text" class="form-control" id="address" name="address"
                                           placeholder="@lang('Address')" value="{{$user->address->address}}" required="">
                                </div>

                                <div class="form-group col-sm-6">
                                    <label for="state" class="col-form-label">@lang('State:')</label>
                                    <input type="text" class="form-control" id="state" name="state" placeholder="@lang('state')" value="{{$user->address->state}}" required="">
                                </div>

                                <div class="form-group col-sm-6">
                                    <label for="zip" class="col-form-label">@lang('Zip Code:')</label>
                                    <input type="text" class="form-control" id="zip" name="zip" placeholder="@lang('Zip Code')" value="{{$user->address->zip}}">
                                </div>

                                <div class="form-group col-sm-6">
                                    <label for="city" class="col-form-label">@lang('City:')</label>
                                    <input type="text" class="form-control" id="city" name="city"
                                           placeholder="@lang('City')" value="{{$user->address->city}}" required="">
                                </div>

                            </div>

                            <div class="row">
                                <div class="col-md-8 col-sm-12">
                                    <div class="form-group">
                                        <label for="InputAboutMe" class="col-form-label">@lang('About Me:') <span id="char_count"></span></label>
                                        <textarea maxlength="200" type="text" class="form-control" id="InputAboutMe" name="about"
                                                  placeholder="@lang('About Me')">{{$user->about}}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label class="col-form-label">@lang('Profile Image')</label>
                                        <div class="fileinput fileinput-new " data-provides="fileinput">
                                            <div class="fileinput-new thumbnail" style="width: 290px; height: 290px; margin: 0 auto; overflow: hidden"
                                                 data-trigger="fileinput">
                                                <img style="width: 100%;height: 100%; object-fit: cover;object-position: center;" src="{{ getImage(imagePath()['prof']['path'] . '/' . $user->image,'400x400') }}" alt="@lang('image')">

                                            </div>
                                            <div class="fileinput-preview fileinput-exists thumbnail" style="display: none"></div>

                                            <div class="img-input-div my-2">
                                                <span class="btn btn-info btn-file">
                                                    <span class="fileinput-new " style="display: none"> @lang('Select image')</span>
                                                    <span class="fileinput-exists" style="display: none"> @lang('Change')</span>
                                                    <input type="file" name="image" accept="image/*" style="width: 100%">
                                                </span>
                                                <a href="#" class="btn btn-danger fileinput-exists my-2"
                                                   data-dismiss="fileinput"> @lang('Remove')</a>
                                            </div>

                                            <code>@lang('Image size 800*800')</code>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="form-group row pt-5">
                                <div class="col-sm-12 text-center">
                                    <button type="submit" class="btn btn-block btn-success btn-custom">@lang('Update Profile')</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection


@push('style')

    <style>
        .thumbnail{
            width: 200px;
            height: 150px;
        }

        .fileinput-preview.thumbnail{
            max-width: 200px;
            max-height: 150px
        }
        span.btn.btn-info.btn-file {
            background: #16C26B;
            border: none;
        }

        span.fileinput-new {
            color: #fff;
        }
        .btn-custom{
            background:#16C26B;
            border:none;
        }
    </style>

@endpush

@push('script')
    <script>
        (function($,document){
            $('body').on('keyup keydown focus','#InputAboutMe', function (event) {
                $('#char_count').html('Remaining: ' + (200 - $('#InputAboutMe').val().length));
            });
        })(jQuery, document);
    </script>
@endpush
