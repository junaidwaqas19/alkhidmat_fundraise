@extends($activeTemplate.'layouts.frontend')

@section('content')
    <div class="container" id="app">
        <form class="register" action="" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row my-5">
                <div class="col-md-8">
                    <div class="card shadow-sm">
                        <div class="card-body p-3">
                            <div class="row">
                                <div class="form-group col-sm-6">
                                    <label for="InputFirstname" class="col-form-label">@lang('First Name:')</label>
                                    <input type="text" class="form-control" id="InputFirstname" name="firstname" placeholder="@lang('First Name')" value="{{$user->firstname}}">
                                </div>
                                <div class="form-group col-sm-6">
                                    <label for="lastname" class="col-form-label">@lang('Last Name:')</label>
                                    <input type="text" class="form-control" id="lastname" name="lastname" placeholder="@lang('Last Name')" value="{{$user->lastname}}">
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

                                <div class="form-group col-sm-12">
                                    <label for="address" class="col-form-label">@lang('Address:')</label>
                                    <input type="text" class="form-control" id="address" name="address" placeholder="@lang('Address')" value="{{$user->address->address}}" required="">
                                </div>

                                <div class="form-group col-sm-4">
                                    <label for="state" class="col-form-label">@lang('State:')</label>
                                    <input type="text" class="form-control" id="state" name="state" placeholder="@lang('state')" value="{{$user->address->state}}" required="">
                                </div>

                                <div class="form-group col-sm-4">
                                    <label for="zip" class="col-form-label">@lang('Zip Code:')</label>
                                    <input type="text" class="form-control" id="zip" name="zip" placeholder="@lang('Zip Code')" value="{{$user->address->zip}}">
                                </div>

                                <div class="form-group col-sm-4">
                                    <label for="city" class="col-form-label">@lang('City:')</label>
                                    <input type="text" class="form-control" id="city" name="city" placeholder="@lang('City')" value="{{$user->address->city}}" required="">
                                </div>

                                <input type="hidden" name="country" id="country" class="form-control d-none" value="{{$user->address->country}}">

                                <div class="form-group col-sm-12 text-right mb-0">
                                    <button type="submit" class="btn btn-success btn-custom">@lang('Update Profile')</button>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-body p-3">
                            <div class="form-group text-center">
                                <div class="fileinput fileinput-new " data-provides="fileinput">
                                    <div class="fileinput-new" style="" data-trigger="fileinput">
                                        <img class="w-100 rounded" src="{{ getImage(imagePath()['prof']['path']. $user->image,'400x400') }}" alt="@lang('image')">
                                    </div>
                                    <div class="img-input-div mt-15">
                                        <div class="form-group text-center">
                                            <input type="file" class="form-control p-1" style="padding:3px !important;" name="image" accept="image/*">
                                        </div>
                                        <div class="clearfix"></div>
                                        <span class="float-left">@lang('Image size 800*800')</span>
                                        <a href="#" class="btn btn-danger fileinput-exists float-right" data-dismiss="fileinput"> @lang('Remove')</a>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
@push('script')
    <script src="/js/app.js"></script>
    @endpush

@push('style')

    <style>
        .thumbnail {
            width: 200px;
            height: 150px;
        }

        .fileinput-preview.thumbnail {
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

        .btn-custom {
            background: #16C26B;
            border: none;
        }
    </style>

@endpush
