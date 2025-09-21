@extends('admin.layouts.app')

@section('panel')
    <div class="row mb-none-30">

            <div class="card mt-50">
                <div class="card-body">
                    <form action="{{route('admin.managers.store')}}" method="POST"
                          enctype="multipart/form-data">
                        @csrf
                        <div class="col">
                            <div class="form-group create_fundrise">
                                <label>@lang('Select Region')</label>
                                <div class="input-group mb-2">

                                    <div class="input-group-append">
                                        <label class="input-group-text" for="inputGroupSelect02"><i
                                                class="fas fa-globe-asia"></i></label>
                                    </div>

                                    <select name="region_id" id="create_manager" required>
                                        <option value="">@lang('Select Region')</option>
                                        @foreach ($regions as $region)
                                            <option value="{{ $region->id }}" @if($region->id == old('region_id')) selected @endif>{{ $region->name }}</option>
                                        @endforeach
                                    </select>

                                </div>
                            </div><!-- form-group end -->
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group ">
                                    <label class="form-control-label font-weight-bold">@lang('First Name')<span
                                            class="text-danger">*</span></label>
                                    <input class="form-control" required type="text" name="firstname"
                                           value="{{old('firstname')}}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label  font-weight-bold">@lang('Last Name') <span
                                            class="text-danger">*</span></label>
                                    <input class="form-control" required type="text" name="lastname" value="{{ old('lastname') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label  font-weight-bold">@lang('User Name') <span
                                            class="text-danger">*</span></label>
                                    <input class="form-control" required type="text" name="username" value="{{ old('username') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label  font-weight-bold">@lang('password') <span
                                            class="text-danger">*</span></label>
                                    <input class="form-control" required type="password" name="password" value="">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group ">
                                    <label class="form-control-label font-weight-bold">@lang('Email') <span
                                            class="text-danger">*</span></label>
                                    <input class="form-control" type="email" name="email" value="{{ old('email') }}">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-control-label  font-weight-bold">@lang('Mobile Number') <span
                                            class="text-danger">*</span></label>
                                    <input class="form-control" type="text" name="mobile" value="{{ old('mobile') }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-control-label  font-weight-bold">@lang('Domain') </label>
                                    <input class="form-control" type="text" name="domain" value="{{ old('domain') }}">
                                </div>
                            </div>
                        </div>


                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="form-group ">
                                    <label class="form-control-label font-weight-bold">@lang('Address') </label>
                                    <input class="form-control" type="text" name="address"
                                           value="{{ old('address') }}">
                                    <small class="form-text text-muted"><i class="las la-info-circle"></i> @lang('House number, street address')
                                    </small>
                                </div>
                            </div>

                            <div class="col-xl-3 col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label font-weight-bold">@lang('City') </label>
                                    <input class="form-control" type="text" name="city"
                                           value="{{old('city')}}">
                                </div>
                            </div>

                            <div class="col-xl-3 col-md-6">
                                <div class="form-group ">
                                    <label class="form-control-label font-weight-bold">@lang('State') </label>
                                    <input class="form-control" type="text" name="state"
                                           value="{{old('state')}}">
                                </div>
                            </div>

                            <div class="col-xl-3 col-md-6">
                                <div class="form-group ">
                                    <label class="form-control-label font-weight-bold">@lang('Zip/Postal') </label>
                                    <input class="form-control" type="text" name="zip"
                                           value="{{old('zip')}}">
                                </div>
                            </div>

                            <div class="col-xl-3 col-md-6">
                                <div class="form-group ">
                                    <label class="form-control-label font-weight-bold">@lang('Country') </label>
                                    <select name="country" class="form-control"> @include('partials.country') </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                <div class="form-group">
                                    <div class="fileinput fileinput-new " data-provides="fileinput">
                                        <div class="fileinput-new thumbnail" style=""
                                             data-trigger="fileinput">
                                            <img  src="" alt="@lang('image')">

                                        </div>
                                        <div class="fileinput-preview thumbnail"></div>

                                        <div class="img-input-div">
                                            <span class="btn btn-info btn-file">
                                                <span class="fileinput-new "> @lang('Select image')</span>
                                                <input type="file" name="image" accept="image/*">
                                            </span>
                                            <a href="#" class="btn btn-danger fileinput-exists"
                                               data-dismiss="fileinput"> @lang('Remove')</a>
                                        </div>

                                        <code>@lang('Image size 800*800')</code>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-xl-4 col-md-6  col-sm-3 col-12">
                                <label class="form-control-label font-weight-bold">@lang('Status') </label>
                                <input type="checkbox" data-width="100%" data-onstyle="-success" data-offstyle="-danger"
                                       data-toggle="toggle" data-on="Active" data-off="Banned" data-width="100%"
                                       name="status"
                                       @if(old('status')) checked @endif>
                            </div>
                            <div class="form-group col-xl-4 col-md-6  col-sm-3 col-12">
                                <label class="form-control-label font-weight-bold">@lang('Allow General Donations') </label>
                                <input type="checkbox" data-width="100%" data-onstyle="-success" data-offstyle="-danger"
                                       data-toggle="toggle" data-on="Enabled" data-off="Disabled" data-width="100%"
                                       name="allow_general_donations"
                                       @if(old('allow_general_donations')) checked @endif>
                            </div>
                        </div>


                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <button type="submit" class="btn btn--primary btn-block btn-lg">@lang('Create Manager')
                                    </button>
                                </div>
                            </div>

                        </div>
                    </form>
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
        'use strict';

        $("select[name=country]").val("{{ @old('country') }}");
    </script>
@endpush
