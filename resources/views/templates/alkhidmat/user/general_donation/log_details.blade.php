@extends($activeTemplate.'layouts.frontend')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8 offset-2 py-5">
                <div class="card shadow-sm">
                    <div class="card-header mt-2 mb-3 text-center">
                        <h1 class="m-0">@lang('Donation Details')</h1>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-2">
                                <h3 class="float-left">@lang('Full Name') : </h3>
                            </div>
                            <div class="col-md-10">
                                <p>{{($generalDonationTransaction->fullname)}}</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <h3 class="float-left">@lang('Email') : </h3>
                            </div>
                            <div class="col-md-10">
                                <p>{{__($generalDonationTransaction->email)}}</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <h3 class="float-left">@lang('Address') : </h3>
                            </div>
                            <div class="col-md-10">
                                <p>{{ $generalDonationTransaction->address }}</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <h3 class="float-left">@lang('City') : </h3>
                            </div>
                            <div class="col-md-10">
                                <p>{{__($generalDonationTransaction->city)}}</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <h3 class="float-left">@lang('Country') : </h3>
                            </div>
                            <div class="col-md-10">
                                <p>{{__($generalDonationTransaction->country)}}</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <h3 class="float-left">@lang('Phone') : </h3>
                            </div>
                            <div class="col-md-10">
                                <p>{{$generalDonationTransaction->phone}}</p>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-2">
                                <h3 class="float-left">@lang('Amount') : </h3>
                            </div>
                            <div class="col-md-10">
                                <p>{{$general->cur_sym}} {{getAmount($generalDonationTransaction->total)}}</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <h3 class="float-left">@lang('Transaction ID') : </h3>
                            </div>
                            <div class="col-md-10">
                                <p>{{$generalDonationTransaction->order_id}}</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <h3 class="float-left">@lang('Donation Date') : </h3>
                            </div>
                            <div class="col-md-10">
                                <p>{{$generalDonationTransaction->created_at}}</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <h3 class="float-left">@lang('Purpose') : </h3>
                            </div>
                            <div class="col-md-10">
                                @include($activeTemplate.'remote_checkout.purpose')
                            </div>
                        </div>
                        <hr>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('style')
    <style>
        .font-style {
            font-size: 25px;
        }

        .card-header {
            background: #16C26B;
        }

        p {
            font-size: 18px;
        }

        h3 {
            text-align: right;
            font-size: 20px;
        }
    </style>
@endpush
