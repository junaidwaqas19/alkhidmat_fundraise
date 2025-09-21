<div class="col-xl-3 col-lg-6 col-sm-6 mb-30">
    <a href="{{route('admin.withdraw.method.index')}}">
    <div class="dashboard-w1 bg--19 b-radius--10 box-shadow" >
        <div class="icon">
            <i class="fa fa-wallet"></i>
        </div>
        <div class="details">
            <div class="numbers">
                <span class="amount">{{\App\Http\Controllers\Admin\ReportsController::withdrawals_count($start_date,$end_date)}}</span>
            </div>
            <div class="desciption">
                <span>@lang('Total Withdraw')</span>
            </div>
        </div>
    </div>
    </a>
</div>
