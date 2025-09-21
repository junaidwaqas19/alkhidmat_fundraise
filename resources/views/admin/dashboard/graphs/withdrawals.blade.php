<?php
$withdrawals = \App\Http\Controllers\Admin\GraphsController::withdrawals($start_date, $end_date);
?>
<div class="col-xl-12 mb-30">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">@lang('Withdraw History')</h5>
            <div id="withdrawals-chart"></div>
            {{--<a href="#" class="btn btn--primary">Get Results <i class="fas fa-file-excel"></i></a>--}}
        </div>
    </div>
</div>
@push('script')
    <script>
        'use strict';
        // apex-line chart
        var withdrawals_options = {
            chart: {
                height: 430,
                type: "area",
                toolbar: {
                    show: false
                },
                dropShadow: {
                    enabled: true,
                    enabledSeries: [0],
                    top: -2,
                    left: 0,
                    blur: 10,
                    opacity: 0.08
                },
                animations: {
                    enabled: true,
                    easing: 'linear',
                    dynamicAnimation: {
                        speed: 1000
                    }
                },
            },
            dataLabels: {
                enabled: false
            },
            series: [
                {
                    name: "Per day amount",
                    data: @json($withdrawals['per_day_amount']->flatten())
                }
            ],
            fill: {
                type: "gradient",
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.7,
                    opacityTo: 0.9,
                    stops: [0, 90, 100]
                }
            },
            xaxis: {
                categories: @json($withdrawals['per_day']->flatten())
            },
            grid: {
                padding: {
                    left: 5,
                    right: 5
                },
                xaxis: {
                    lines: {
                        show: false
                    }
                },
                yaxis: {
                    lines: {
                        show: false
                    }
                },
            },
        };

        var withdrawals_chart = new ApexCharts(document.querySelector("#withdrawals-chart"), withdrawals_options);

        withdrawals_chart.render();

    </script>
@endpush
