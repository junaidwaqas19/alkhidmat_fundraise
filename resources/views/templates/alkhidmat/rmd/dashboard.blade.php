@extends($activeTemplate.'layouts.frontend')
@section('content')

    <!-- dashboard section start -->
    <section class="project-01-area pt-125 pb-100">
        <div class="container">
            <div class="row mb-3">
                {{--<div class="col-xl-4 col-sm-6 mb-30">
                    <div class="widget-check-color crowd-box bg-primary">
                        <a href="{{ route('rmd.withdraw.approved') }}">
                            <div class="widget-contact-box">
                                <h2 class="text-white">{{ $approvedWithdrawRequests }}</h2>
                                <p class="text-white">@lang('Approved Withdrawals')</p>
                            </div>
                        </a>
                    </div><!-- widget-two end -->
                </div>--}}
                <div class="col-lg-4 col-sm-6 mb-30">
                    <a href="{{ route('rmd.withdraw.approved') }}" class="view-btn">
                        <div class="d-widget bg-one">
                            <div class="d-widget__icon">
                                <i class="fas fa-donate"></i>
                            </div>
                            <div class="d-widget__content">
                                <h2 class="d-widget__number text-white">{{ $approvedWithdrawRequests }}</h2>
                                <span class="caption text-white">@lang('Approved Withdrawals')</span>
                            </div>
                        </div>
                    </a>
                </div>


                {{--<div class="col-xl-4 col-sm-6 mb-30">
                    <div class="widget-check-color crowd-box bg-primary">
                        <a href="{{ route('rmd.withdraw.processing') }}">
                            <div class="widget-contact-box">
                                <h2 class="text-white">{{ $processingWithdrawRequests }}</h2>
                                <p class="text-white">@lang('Processing Withdrawals')</p>
                            </div>
                        </a>
                    </div>

                </div>--}}
                    <div class="col-lg-4 col-sm-6 mb-30">
                        <a href="{{ route('rmd.withdraw.processing') }}" class="view-btn">
                            <div class="d-widget bg-one">
                                <div class="d-widget__icon">
                                    <i class="fas fa-donate"></i>
                                </div>
                                <div class="d-widget__content">
                                    <h2 class="d-widget__number text-white">{{ $processingWithdrawRequests }}</h2>
                                    <span class="caption text-white">@lang('Processing Withdrawals')</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- widget-two end -->
                {{--<div class="col-xl-4 col-sm-6 mb-30">
                    <div class="widget-check-color crowd-box bg-primary">
                        <a href="{{ route('rmd.withdraw.completed') }}">
                            <div class="widget-contact-box">
                                <h2 class="text-white">{{ $completedWithdrawRequests }}</h2>
                                <p class="text-white">@lang('Completed Withdrawals')</p>
                            </div>
                        </a>
                    </div><!-- widget-two end -->
                </div>--}}
                <div class="col-lg-4 col-sm-6 mb-30">
                    <a href="{{ route('rmd.withdraw.completed') }}" class="view-btn">
                        <div class="d-widget bg-one">
                            <div class="d-widget__icon">
                                <i class="fas fa-donate"></i>
                            </div>
                            <div class="d-widget__content">
                                <h2 class="d-widget__number text-white">{{ $completedWithdrawRequests }}</h2>
                                <span class="caption text-white">@lang('Completed Withdrawals')</span>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- widget-two end -->
            </div>
        </div>
    </section>
    <!-- dashboard section end -->

@endsection
