@extends('admin.layouts.app')

@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">

                    <h2 class="text-center mb-5">@lang('Edit Your Campaign')</h2>
                    <div class="login-area mt-3">
                        <form action="{{ route('admin.fundrise.update',['slug'=>$campaign->slug,'id'=>$campaign->id]) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @include('admin.fundrise.tabs.edit.description')
                            @include('admin.fundrise.tabs.edit.faq')
                            @include('admin.fundrise.tabs.edit.updates')

                            <div class="form-group mt-4">
                                <input type="submit" value="@lang('Update Campaign')" class="form-control btn btn--primary" id="btnSubmit">
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


@stop
@push('breadcrumb-plugins')
    <div class="d-flex flex-row-reverse bd-highlight ">
        <div class="p-2 bd-highlight">
            <a href="{{ url()->previous() }}" class="btn btn--primary"> <i class="fas fa-reply"></i> @lang('Back')</a>
        </div>

    </div>
@endpush
@push('style')
    <link rel="stylesheet" href="{{ asset('assets/admin/css/vendor/lightcase.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/vendor/animate.css') }}">
    <style>
        .image-upload .thumb .profilePicPreview {
            width: 100%;
            height: 192px;
            display: block;
            border: 3px solid #f1f1f1;
            box-shadow: 0 0 5px 0 rgba(0, 0, 0, 0.25);
            border-radius: 10px;
            background-size: cover!important;
            background-position: top;
            background-repeat: no-repeat;
            position: relative;
            overflow: hidden;
        }
        .btn-primary {
            background: #0061af;
            border: 1px solid #0061af;
            margin-top: 10px;
        }

        .btn-primary:hover {
            background: #0061af;
            border: 1px solid #0061af;
        }

        .badge-danger {
            padding: 8px 10px;
            border-radius: 10px;
        }

        .progressbar {
            position: relative;
            display: block;
            width: 100%;
            height: 10px;
            background-color: #eeeeee;
            border-radius: 999px;
            -webkit-border-radius: 999px;
            -moz-border-radius: 999px;
            -ms-border-radius: 999px;
            -o-border-radius: 999px;
        }

        .progressbar .bar {
            position: absolute;
            width: 0px;
            height: 100%;
            top: 0;
            left: 0;
            background: #13c366;
            overflow: hidden;
            border-radius: 999px;
            -webkit-border-radius: 999px;
            -moz-border-radius: 999px;
            -ms-border-radius: 999px;
            -o-border-radius: 999px;
        }

        .progressbar .label {
            position: absolute;
            top: -40px;
            left: 0;
            padding: 2px 8px;
            height: 30px;
            display: block;
            background-color: #ffffff;
            line-height: 28px;
            text-align: center;
            color: #0061af;
            font-size: 14px;
            -webkit-transform: translateX(-22px);
            -ms-transform: translateX(-22px);
            transform: translateX(-22px);
            border-radius: 3px;
            -webkit-border-radius: 3px;
            -moz-border-radius: 3px;
            -ms-border-radius: 3px;
            -o-border-radius: 3px;
        }

        .progressbar .label::before {
            position: absolute;
            content: '';
            bottom: -10px;
            left: 50%;
            -webkit-transform: translateX(-50%);
            -ms-transform: translateX(-50%);
            transform: translateX(-50%);
            width: 10px;
            height: 10px;
            border-top: 6px solid #ffffff;
            border-bottom: 5px solid transparent;
            border-right: 5px solid transparent;
            border-left: 5px solid transparent;
            font-weight: 800;
        }

        /* event details css start */
        .event-details-wrapper {
            width: 75%;
            padding: 30px;
            background-color: #ffffff;
            border: 5px solid #f1f1f1;
        }

        @media (max-width: 767px) {
            .event-details-wrapper {
                padding: 15px;
            }
        }

        .event-details-thumb img {
            width: 100%;

        }

        .vent-details-form label {
            font-size: 14px;
            text-transform: uppercase;
        }

        .text-small {
            font-size: 12px !important;
        }

        .single-review {
            padding: 15px 0;
            display: -ms-flexbox;
            display: flex;
            -ms-flex-wrap: wrap;
            flex-wrap: wrap;
            border-bottom: 1px solid #e5e5e5;
        }

        .single-review:first-child {
            padding-top: 0;
        }

        .single-review:last-child {
            padding-bottom: 0;
            border-bottom: none;
        }

        .single-review .thumb {
            width: 120px;
        }

        .single-review .content {
            width: calc(100% - 120px);
            padding-left: 20px;
        }

        @media (max-width: 575px) {
            .single-review .content {
                width: 100%;
                padding-left: 0;
                margin-top: 20px;
            }
        }

        .single-review .ratings {
            float: right;
            margin-top: -28px;
        }

        @media (max-width: 575px) {
            .single-review .ratings {
                float: none;
                margin-top: 10px;
            }
        }

        .single-review .ratings i {
            color: #ffb560;
            font-size: 13px;
        }

        .single-review .date {
            font-size: 14px;
            font-style: italic;
        }

        .nav-tabs--style {
            border: none;
            margin: -3px -10px;
        }

        .nav-tabs--style .nav-item {
            margin: 3px 10px;
        }

        .nav-tabs--style .nav-item .nav-link {
            padding: 14px 30px;
            border: none;
            color: #6f6f6f;
            border-radius: 0;
            -webkit-border-radius: 0;
            -moz-border-radius: 0;
            -ms-border-radius: 0;
            -o-border-radius: 0;
            position: relative;
            background-color: #f1f1f1;
        }

        .nav-tabs--style .nav-item .nav-link.active {
            background-color: #0061af;
            color: #ffffff;
        }

        .donation-widget+.donation-widget {
            margin-top: 15px;
        }

        .donation-widget {
            padding: 40px 30px;
            background-color: #0061af;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
            color: #ffffff;
        }

        .donation-widget h3 {
            color: #ffffff !important;
        }

        .donation-widget .donate-item {
            border-right: 1px solid #e5e5e5;
        }

        .donation-widget .donate-item:last-child {
            border-right: none;
        }

        .donation-widget .donate-item .amount {
            line-height: 1;
        }

        .donation-widget.offline-donate .mail-address {
            font-size: 24px;
        }

        .donor-small-list .single {
            display: -ms-flexbox;
            display: flex;
            -ms-flex-wrap: wrap;
            flex-wrap: wrap;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #e5e5e5;
        }

        .donor-small-list .single:first-child {
            padding-top: 0;
        }

        .donor-small-list .single:last-child {
            padding-bottom: 0;
            border-bottom: none;
        }

        .donor-small-list .single .thumb {
            width: 70px;
        }

        .donor-small-list .single .thumb img {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            -webkit-border-radius: 50%;
            -moz-border-radius: 50%;
            -ms-border-radius: 50%;
            -o-border-radius: 50%;
            object-fit: cover;
            -o-object-fit: cover;
            object-position: center;
            -o-object-position: center;
        }

        .donor-small-list .single .content {
            width: calc(100% - 70px);
            padding-left: 20px;
        }

        .donor-small-list .single .content p {
            color: #13c366;
            font-size: 14px;
            text-transform: uppercase;
        }

        .gallery-card {
            position: relative;
        }

        .gallery-card:hover .view-btn {
            opacity: 1;
            visibility: visible;
        }

        .gallery-card .view-btn {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.65);
            color: #ffffff;
            display: -ms-flexbox;
            display: flex;
            -ms-flex-wrap: wrap;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
            font-size: 42px;
            opacity: 0;
            visibility: none;
            -webkit-transition: all 0.3s;
            -o-transition: all 0.3s;
            transition: all 0.3s;
        }

        .thumb i {
            color: #ffffff;
            font-size: 32px;
        }


        /* event details css end */
        #create_fundrise{
            width: 80% !important;
        }
        .nice-select {
            width: 85%;
        }

        .custom-check {
            width: 20px;
        }

        .margin--top {
            margin-top: 1.9rem !important;
        }

        a.btn.btn-danger.btn-round {
            margin-top: 21px;
        }

        .custom-button {
            background: #109452;
            color: #ffffff;
            font-weight: 600;
        }

    </style>

@endpush


@push('script')
    <script>
        'use strict';

        $('input[type=checkbox]').val(0);
        $(document).on("change", '.custom-file-input', function() {
            var fileName = $(this).val().split("\\").pop();
            $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
        });

        $('input[type=checkbox]').on('change', function() {
            if ($(this).val() == 1) {
                $(this).val(0);
            } else {
                $(this).val(1);
            }

        });
        // Image Preview
        function showImagePreview(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function (e) {
                    $(".profilePicPreview").attr('style',"background-image:url("+ e.target.result +")")

                }

                reader.readAsDataURL(input.files[0]);
            }
        }

        $(".profilePicUpload").change(function(){
            showImagePreview(this);
        });

    </script>


@endpush
