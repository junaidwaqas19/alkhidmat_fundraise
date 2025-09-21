@extends($activeTemplate.'layouts.frontend')
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-8 offset-2 py-5">
                <div class="card shadow-sm">
                    <div class="card-header mt-2 mb-3 text-center">
                        <h1 class="m-0">@lang('Donation Details')</h1>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <h3>@lang('Campaign') : </h3>
                            </div>
                            <div class="col-md-8">
                                <p>
                                    <a href="{{route('user.campaign.details',['slug'=>$deposit->campaign->slug,'id'=>$deposit->campaign->id])}}">{{__($deposit->campaign->title)}}</a>
                                </p>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-4">
                                <h3>@lang('Full Name') : </h3>
                            </div>
                            <div class="col-md-8">
                                <p>{{($deposit->donor->fullname)}}</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <h3>@lang('Email') : </h3>
                            </div>
                            <div class="col-md-8">
                                <p>{{__($deposit->donor->email)}}</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <h3>@lang('Address') : </h3>
                            </div>
                            <div class="col-md-8">
                                <p>{{ $deposit->donor->address->address }}</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <h3>@lang('Country') : </h3>
                            </div>
                            <div class="col-md-8">
                                <p>{{__($deposit->donor->address->country)}}</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <h3>@lang('Mobile') : </h3>
                            </div>
                            <div class="col-md-8">
                                <p>{{$deposit->donor->mobile}}</p>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-4">
                                <h3>@lang('Amount') : </h3>
                            </div>
                            <div class="col-md-8">
                                <p>{{$general->cur_sym}} {{getAmount($deposit->amount)}}</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <h3>@lang('Deposit ID') : </h3>
                            </div>
                            <div class="col-md-8">
                                <p>{{$deposit->trx}}</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <h3>@lang('Payment Method') : </h3>
                            </div>
                            <div class="col-md-8">
                                <p class="uppercase">{{$deposit->gateway->alias}}</p>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-4">
                                <h3>@lang('Payment Date') : </h3>
                            </div>
                            <div class="col-md-8">
                                <p>{{$deposit->created_at}}</p>
                            </div>
                        </div>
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
