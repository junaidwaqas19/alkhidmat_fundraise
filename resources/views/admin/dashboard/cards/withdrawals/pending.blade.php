<div class="col-xl-3 col-lg-6 col-sm-6 mb-30">
    <a href="{{route('admin.withdraw.pending')}}">
    <div class="dashboard-w1 bg--6 b-radius--10 box-shadow">
        <div class="icon">
            <i class="fa fa-spinner"></i>
        </div>
        <div class="details">
            <div class="numbers">
                <span class="amount">{{\App\Http\Controllers\Admin\ReportsController::withdrawals_pending_count($start_date,$end_date)}}</span>
            </div>
            <div class="desciption">
                <span>@lang('Withdraw Pending')</span>
            </div>
        </div>
    </div>
    </a>
</div>
