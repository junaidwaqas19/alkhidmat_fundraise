<?php
$donations = \App\Http\Controllers\Admin\GraphsController::donations($start_date, $end_date);
?>
<div class="col-xl-12 mb-30">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">@lang('Donations History')</h5>
            <div id="donation-chart"></div>
            {{--<a href="#" class="btn btn--primary">Get Results <i class="fas fa-file-excel"></i></a>--}}
        </div>
    </div>
</div>
@push('script')
    <script>
        'use strict';
        // apex-line chart
        var donations_options = {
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
                    data: @json($donations['per_day_amount']->flatten())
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
                categories: @json($donations['per_day']->flatten())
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

        var donations_chart = new ApexCharts(document.querySelector("#donation-chart"), donations_options);

        donations_chart.render();

    </script>
@endpush
