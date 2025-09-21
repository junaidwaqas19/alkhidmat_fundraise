<div class="col-sm-3 mb-30">
    <div class="widget-three box--shadow2 b-radius--5 bg--white">
        <div class="widget-three__icon b-radius--rounded bg--teal box--shadow2">
            <i class="las la-money-check"></i>
        </div>
        <div class="widget-three__content">
            <h2 class="numbers">{{ \App\Http\Controllers\Admin\ReportsController::donations_charged($start_date,$end_date) }} {{$general->cur_text}}</h2>
            <p class="text--small">@lang('Total Donation Charges')</p>
        </div>
    </div><!-- widget-two end -->
</div>
