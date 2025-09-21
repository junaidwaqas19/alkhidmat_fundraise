@extends($activeTemplate.'layouts.frontend')
@section('content')

    <!-- dashboard section start -->
    <section class="pt-150 pb-150">
        <div class="container">
            <div class="row mb-none-30">

                @if ($campaign['expired'] > 0)
                    <div class="offset-lg-9 col-md-3">
                        <div class="alert alert-warning alert-dismissible fade show shadow text-center" role="alert">
                            <a href="{{route('user.fundrise.expired')}}" class="text-danger">
                                @lang('Campaign Expired') ({{ $campaign['expired'] }})
                            </a>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    </div>
                @endif

                <!-- Total Transaction -->
                <div class="col-lg-3 col-sm-6 mb-30">
                    <a href="{{ route('user.donation.log') }}" class="view-btn">
                        <div class="d-widget bg-one">
                            <div class="d-widget__icon">
                                <i class="fas fa-donate"></i>
                            </div>
                            <div class="d-widget__content">
                                <h2 class="d-widget__number text-white">{{ $campaign['donateLog'] }}</h2>
                                <span class="caption text-white">@lang('Total Transactions')</span>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- /-Total Transaction -->

                <!-- Total Collected Fund -->
                <div class="col-lg-3 col-sm-6 mb-30">
                    <div class="d-widget bg-two">
                        <div class="d-widget__icon">
                            <i class="fas fa-wallet"></i>
                        </div>
                        <div class="d-widget__content">
                            <h2 class="d-widget__number text-white">{{ $general->cur_sym }}
                                {{ number_format($campaign['collectedFund'], 2) }}</h2>
                            <span class="caption text-white">@lang('Total Collected Fund')</span>
                        </div>
                    </div>
                </div>
                <!-- /-Total Collected Fund -->

                <!-- Current Balance -->
                <div class="col-lg-3 col-sm-6 mb-30">
                    <div class="d-widget bg-three">
                        <div class="d-widget__icon">
                            <i class="fab fa-btc"></i>
                        </div>
                        <div class="d-widget__content">
                            <h2 class="d-widget__number text-white">{{ $general->cur_sym }}
                                {{ number_format(auth()->user()->balance, 2) }}</h2>
                            <span class="caption text-white">@lang('Current Balance')</span>
                        </div>
                    </div>
                </div>
                <!-- /-Current Balance -->

                <!-- Withdrawn -->
                <div class="col-lg-3 col-sm-6 mb-30">
                    <div class="d-widget bg-four">
                        <div class="d-widget__icon">
                            <i class="fab fa-btc"></i>
                        </div>
                        <div class="d-widget__content">
                            <h2 class="d-widget__number text-white">{{ $general->cur_sym }}
                                {{ number_format(auth()->user()->total_withdrawn, 2) }}</h2>
                            <span class="caption text-white">@lang('Withdrawn')</span>
                        </div>
                    </div>
                </div>
                <!-- /-Withdrawn -->

                <!-- Pending Campaign -->
                <div class="col-lg-3 col-sm-6 mb-30">
                    <a href="{{ route('user.fundrise.pending') }}" class="view-btn">
                        <div class="d-widget bg-five">
                            <div class="d-widget__icon">
                                <i class="fas fa-spinner"></i>
                            </div>
                            <div class="d-widget__content">
                                <h2 class="d-widget__number text-white">{{ $campaign['pending'] }}</h2>
                                <span class="caption text-white">@lang('Pending Campaigns')</span>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- /-Pending Campaign -->

                <!-- Total Campaign -->
                <div class="col-lg-3 col-sm-6 mb-30">
                    <a href="{{ route('user.fundrise.all') }}" class="view-btn">
                        <div class="d-widget bg-six">
                            <div class="d-widget__icon">
                                <i class="fas fa-hand-holding-usd"></i>
                            </div>
                            <div class="d-widget__content">
                                <h2 class="d-widget__number text-white">{{ $campaign['requested'] }}</h2>
                                <span class="caption text-white">@lang('Total Campaigns')</span>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- /-Total Campaign -->

                <!-- Campaign Completed -->
                <div class="col-lg-3 col-sm-6 mb-30">
                    <a href="{{ route('user.fundrise.complete') }}" class="view-btn">
                        <div class="d-widget bg-seven">
                            <div class="d-widget__icon">
                                <i class="fas fa-hand-holding-heart"></i>
                            </div>
                            <div class="d-widget__content">
                                <h2 class="d-widget__number text-white">{{ $campaign['completed'] }}</h2>
                                <span class="caption text-white">@lang('Campaigns Completed')</span>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- /-Campaign Completed -->

                <!-- Unapproved Campaign -->
                <div class="col-lg-3 col-sm-6 mb-30">
                    <a href="{{ route('user.fundrise.rejected') }}" class="view-btn">
                        <div class="d-widget bg-eight">
                            <div class="d-widget__icon">
                                <i class="fas fa-times"></i>
                            </div>
                            <div class="d-widget__content">
                                <h2 class="d-widget__number text-white">{{ $campaign['rejectLog'] }}</h2>
                                <span class="caption text-white">@lang('Unapproved Campaigns')</span>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- /-Unapproved Campaign -->

                <div class="col-md-6 mb-30">
                    <div class="card shadow-sm">
                        <div class="card-header"><?php echo app('translator')->get('Monthly Donation report'); ?></div>
                        <div class="card-body" style="position: relative;">
                            <div id="apex-line"></div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 mb-30">
                    <div class="card shadow-sm">
                        <div class="card-header">
                            @lang('Monthly Withdraw report')
                        </div>
                        <div class="card-body">
                            <div id="apex-line-withdraw"></div>
                        </div>
                    </div>
                </div>

                    <div class="col-md-6 mb-30">
                        <div class="card shadow-sm">
                            <div class="card-header">
                                @lang('Monthly Pending Campaigns')
                            </div>
                            <div class="card-body">
                                <div id="apex-line-pendingCampaigns"></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-30">
                        <div class="card shadow-sm">
                            <div class="card-header">
                                @lang('Monthly Completed Campaigns')
                            </div>
                            <div class="card-body">
                                <div id="apex-line-completedCampaigns"></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-30">
                        <div class="card shadow-sm">
                            <div class="card-header">
                                @lang('Monthly Running Campaigns')
                            </div>
                            <div class="card-body">
                                <div id="apex-line-runningCampaigns"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-30">
                        <div class="card shadow-sm">
                            <div class="card-header">
                                @lang('Monthly Unapproved Campaigns')
                            </div>
                            <div class="card-body">
                                <div id="apex-line-rejectedCampaigns"></div>
                            </div>
                        </div>
                    </div>


            </div>
        </div>
    </section>
    <!-- dashboard section end -->

@endsection

@push('style')
    <style>
        .bttn {
            padding: 5px 35px;
            color: #16c26b;

        }

        .bttn:hover {
            background: #16c26b;
            padding: 5px 35px;
            border-radius: 5px;
            color: aliceblue;

        }

        .feature-card {
            min-width: 383px;
        }

        /* dashboard section css start */
        .d-widget {
            padding: 25px 20px;
            border-radius: 5px;
            -webkit-border-radius: 5px;
            -moz-border-radius: 5px;
            -ms-border-radius: 5px;
            -o-border-radius: 5px;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.05);
            position: relative;
            overflow: hidden;
        }

        .d-widget__icon {
            color: #ffffff;
            font-size: 46px;
            position: absolute;
            bottom: 10px;
            right: 10px;
            opacity: 0.25;
        }

        .d-widget__number {
            line-height: 1.1;
            margin-bottom: -10px;
            margin-top: 10px;
            word-break: break-all;
            font-size: 36px;
        }

        .d-widget .view-btn {
            font-size: 12px;
            padding: 4px 10px;
            background-color: #ffffff;
            color: #363636;
            border-radius: 3px;
            -webkit-border-radius: 3px;
            -moz-border-radius: 3px;
            -ms-border-radius: 3px;
            -o-border-radius: 3px;
            box-shadow: 0 5px 8px 2px rgba(0, 0, 0, 0.2);
            float: right;
            margin-top: -58px;
        }

        .d-widget.bg-one {
            background-color: #0836C1;
        }

        .d-widget.bg-two {
            background-color: #1D63DC;
        }

        .d-widget.bg-three {
            background-color: #2F7AE5;
        }

        .d-widget.bg-four {
            background-color: #3E88EF;
        }

        .d-widget.bg-five {
            background-color: #439CEF;
        }

        .d-widget.bg-six {
            background-color: #008CFF;
        }

        .d-widget.bg-seven {
            background-color: #00CFFB;
        }

        .d-widget.bg-eight {
            background-color: #00E6BF;
        }

        .table td, .table th {
            text-align: left;
            padding: 15px 25px;
        }

        .table td:first-child, .table th:first-child {
            text-align: left;
        }

        .table td:last-child, .table th:last-child {
            text-align: right !important;
        }

    </style>
@endpush


@push('script')
    <script src="{{ asset($activeTemplateTrue . 'js/vendor/apexchart.js') }}" charset="utf-8"></script>
    <script>
        'use strict';
        // apex-line chart
        var options = {
            series: [{
                name: "{{ $general->cur_sym }}",
                data: @json($donations['per_day_amount'])
            }],
            chart: {
                type: 'bar',
                height: 350
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: '15%',
                }
            },
            dataLabels: {
                enabled: false
            },
            xaxis: {
                categories: @json($donations['per_day'])
            }
        };

        // withdraw Apex Chart

        var withdraw = {
            series: [{
                name: "{{ $general->cur_sym }}",
                data: @json($withdraws['per_day_amount'])
            }],
            chart: {
                type: 'bar',
                height: 350
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: '10%',
                }
            },
            dataLabels: {
                enabled: false
            },
            xaxis: {
                categories: @json($withdraws['per_day'])
            }
        };

        // pendingCampaigns Apex Chart

        var pendingCampaigns = {
            series: [{
                name: "Pending",
                data: @json($pendingCampaigns['per_day_pending'])
            }],
            chart: {
                type: 'line',
                height: 350
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: '10%',
                }
            },
            dataLabels: {
                enabled: false
            },
            xaxis: {
                categories: @json($pendingCampaigns['per_day'])
            }
        };

        // completedCampaigns Apex Chart

        var completedCampaigns = {
            series: [{
                name: "Completed",
                data: @json($completedCampaigns['per_day_completed'])
            }],
            chart: {
                type: 'line',
                height: 350
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: '10%',
                }
            },
            dataLabels: {
                enabled: false
            },
            xaxis: {
                categories: @json($completedCampaigns['per_day'])
            }
        };

        // runningCampaigns Apex Chart

        var runningCampaigns = {
            series: [{
                name: "Running",
                data: @json($runningCampaigns['per_day_running'])
            }],
            chart: {
                type: 'line',
                height: 350
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: '10%',
                }
            },
            dataLabels: {
                enabled: false
            },
            xaxis: {
                categories: @json($runningCampaigns['per_day'])
            }
        };

        // rejectedCampaigns Apex Chart

        var rejectedCampaigns = {
            series: [{
                name: "Unapproved",
                data: @json($rejectedCampaigns['per_day_rejected'])
            }],
            chart: {
                type: 'line',
                height: 350
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: '10%',
                }
            },
            dataLabels: {
                enabled: false
            },
            xaxis: {
                categories: @json($rejectedCampaigns['per_day'])
            }
        };

        var chart = new ApexCharts(document.querySelector("#apex-line"), options);
        var chart2 = new ApexCharts(document.querySelector("#apex-line-withdraw"), withdraw);
        var chart3 = new ApexCharts(document.querySelector("#apex-line-pendingCampaigns"), pendingCampaigns);
        var chart4 = new ApexCharts(document.querySelector("#apex-line-completedCampaigns"), completedCampaigns);
        var chart5 = new ApexCharts(document.querySelector("#apex-line-runningCampaigns"), runningCampaigns);
        var chart6 = new ApexCharts(document.querySelector("#apex-line-rejectedCampaigns"), rejectedCampaigns);

        chart.render();
        chart2.render();
        chart3.render();
        chart4.render();
        chart5.render();
        chart6.render();

    </script>
@endpush
