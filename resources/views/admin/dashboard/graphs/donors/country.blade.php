<?php
$donorCountry = \App\Http\Controllers\Admin\GraphsController::donor_country($start_date, $end_date);
?>
<div class="col-xl-4 col-lg-6 mb-30">
    <div class="card overflow-hidden">
        <div class="card-body">
            <h5 class="card-title">@lang('Top Donor Countries')</h5>
            <canvas id="donor-country-chart"></canvas>
        </div>
    </div>
</div>
@push('script')
    <script>
        // Donut chart
        var dcc = document.getElementById('donor-country-chart');
        var donorCountryChart = new Chart(dcc, {
            type: 'doughnut',
            data: {
                labels: @json($donorCountry['country_counter']->keys()),
                datasets: [{
                    data: {{ $donorCountry['country_counter']->flatten() }},
                    backgroundColor: [
                        '#ff7675',
                        '#6c5ce7',
                        '#ffa62b',
                        '#ffeaa7',
                        '#D980FA',
                        '#fccbcb',
                        '#45aaf2',
                        '#05dfd7',
                        '#FF00F6',
                        '#1e90ff',
                        '#2ed573',
                        '#eccc68',
                        '#ff5200',
                        '#cd84f1',
                        '#7efff5',
                        '#7158e2',
                        '#fff200',
                        '#ff9ff3',
                        '#08ffc8',
                        '#3742fa',
                        '#1089ff',
                        '#70FF61',
                        '#bf9fee',
                        '#574b90'
                    ],
                    borderColor: [
                        'rgba(231, 80, 90, 0.75)'
                    ],
                    borderWidth: 0,

                }]
            },
            options: {
                aspectRatio: 1,
                responsive: true,
                elements: {
                    line: {
                        tension: 0 // disables bezier curves
                    }
                },
                scales: {
                    xAxes: [{
                        display: false
                    }],
                    yAxes: [{
                        display: false
                    }]
                },
                legend: {
                    display: false,
                }
            }
        });
    </script>
@endpush
