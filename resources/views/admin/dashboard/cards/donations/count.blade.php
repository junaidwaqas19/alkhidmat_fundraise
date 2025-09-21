<div class="col-sm-3 mb-30">
    <div class="widget-three box--shadow2 b-radius--5 bg--white">
        <div class="widget-three__icon b-radius--rounded bg--primary box--shadow2">
            <i class="las la-wallet "></i>
        </div>
        <div class="widget-three__content">
            <h2 class="numbers">{{\App\Http\Controllers\Admin\ReportsController::donations_count($start_date,$end_date)}}</h2>
            <p  class="text--small">@lang('Number Of Transactions')</p>
        </div>
    </div><!-- widget-two end -->
</div>
