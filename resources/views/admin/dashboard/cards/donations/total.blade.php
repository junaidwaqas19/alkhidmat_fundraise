<div class="col-sm-3 mb-30">
    <div class="widget-three box--shadow2 b-radius--5 bg--white">
        <div class="widget-three__icon b-radius--rounded bg--pink  box--shadow2">
            <i class="las la-money-bill "></i>
        </div>
        <div class="widget-three__content">
            <h2 class="numbers">{{ \App\Http\Controllers\Admin\ReportsController::donations_amount($start_date,$end_date) }} {{$general->cur_text}}</h2>
            <p class="text--small">@lang('Total Donation')</p>
        </div>
    </div><!-- widget-two end -->
</div>
