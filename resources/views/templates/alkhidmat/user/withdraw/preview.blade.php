@extends($activeTemplate.'layouts.frontend')

@section('content')
    <div class="container">
        <div class="row justify-content-center my-4">
            <div class="col-lg-12 ">
                <div class="row">

                    <div class="col-md-3 col-sm-6 mb-30">
                        <div class="d-widget bg-six">
                            <div class="d-widget__icon">
                                <i class="fas fa-hand-holding-usd"></i>
                            </div>
                            <div class="d-widget__content">
                                <h2 class="d-widget__number text-white">{{ getAmount($campaign->balance)}}  {{ $general->cur_text }}</h2>
                                <span class="caption text-white">@lang('Current Balance')</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6 mb-30">
                        <div class="d-widget bg-one">
                            <div class="d-widget__icon">
                                <i class="fas fa-hand-holding-usd"></i>
                            </div>
                            <div class="d-widget__content">
                                <h2 class="d-widget__number text-white">{{getAmount($withdraw->amount)  }} {{$general->cur_text }}</h2>
                                <span class="caption text-white">@lang('Request Amount')</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6 mb-30">
                        <div class="d-widget bg-two">
                            <div class="d-widget__icon">
                                <i class="fas fa-hand-holding-usd"></i>
                            </div>
                            <div class="d-widget__content">
                                <h2 class="d-widget__number text-white">{{getAmount($withdraw->charge) }} {{$general->cur_text }}</h2>
                                <span class="caption text-white">@lang('Withdrawal Charge')</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-12 mb-30">
                        <div class="d-widget bg-three">
                            <div class="d-widget__icon">
                                <i class="fas fa-hand-holding-usd"></i>
                            </div>
                            <div class="d-widget__content">
                                <h2 class="d-widget__number text-white">{{getAmount($withdraw->final_amount) - getAmount($withdraw->charge) }} PKR</h2>
                                <span class="caption text-white">@lang('You Will Get')</span>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="col-md-12">
                    <form action="{{route('user.withdraw.submit',['campaign_id' => $campaign->id])}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <button type="submit" class="btn btn--success btn-block btn-lg mt-4 text-center">@lang('Confirm')</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-12 " style="display: none !important;">
                <div class="card card-deposit shadow">
                    <div class="card-body mt-4">
                        <div class="row">
                            <div class="col-md-4">

                                <div class="withdraw-details">
                                    <span class="font-weight-bold">@lang('Request Amount'):</span>
                                    <span class="font-weight-bold pull-right">{{getAmount($withdraw->amount)  }} {{$general->cur_text }}</span>
                                </div>

                                <div class="withdraw-details text-danger">
                                    <span class="font-weight-bold">@lang('Withdrawal Charge'):</span>
                                    <span class="font-weight-bold pull-right">{{getAmount($withdraw->charge) }} {{$general->cur_text }}</span>
                                </div>

                                <div class="withdraw-details text-info">
                                    <span class="font-weight-bold">@lang('After Charge'):</span>
                                    <span class="font-weight-bold pull-right">{{getAmount($withdraw->after_charge) }} {{$general->cur_text }}</span>
                                </div>

                                <div class="withdraw-details">
                                    <span class="font-weight-bold">@lang('Conversion Rate'): <br>1 {{$general->cur_text }} = </span>
                                    <span class="font-weight-bold pull-right">  {{getAmount($withdraw->rate)  }} {{$withdraw->currency }}</span>
                                </div>

                                <div class="withdraw-details text-success">
                                    <span class="font-weight-bold">@lang('You Will Get'):</span>
                                    <span class="font-weight-bold pull-right">{{getAmount($withdraw->final_amount) }} {{$withdraw->currency }}</span>
                                </div>

                                <div class="form-group mt-5">
                                    <label class="font-weight-bold">@lang('Balance Will be'): </label>
                                    <div class="input-group">
                                        <input type="text" value="{{getAmount($campaign->balance - ($withdraw->amount))}}"  class="form-control form-control-lg" placeholder="@lang('Enter Amount')" required readonly>
                                        <div class="input-group-prepend">
                                            <span class="input-group-text ">{{ $general->cur_text }} </span>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="col-md-12">
                                <form action="{{route('user.withdraw.submit',['campaign_id' => $campaign->id])}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="form-group">
                                        <button type="submit" class="btn btn--success btn-block btn-lg mt-4 text-center">@lang('Confirm')</button>
                                    </div>
                                </form>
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
        .custom-bg{
            background: #16C26B;
        }
        .img-custom{
            max-width: 220px;
        }
        .btn--success{
            background: #16C26B !important;
            color: aliceblue;
        }

        .btn--info{
            background: #16C26B !important;
        }

        span.fileinput-new {
            color: aliceblue;
        }

    </style>
@endpush
