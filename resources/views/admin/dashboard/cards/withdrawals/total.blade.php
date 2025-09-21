<div class="col-xl-3 col-lg-6 col-sm-6 mb-30">
    <a href="{{route('admin.withdraw.approved')}}">
        <div class="dashboard-w1 bg--3 b-radius--10 box-shadow" >
            <div class="icon">
                <i class="fa fa-hand-holding-usd"></i>
            </div>
            <div class="details">
                <div class="numbers">
                    <span class="amount">{{\App\Http\Controllers\Admin\ReportsController::withdrawals_amount($start_date,$end_date)}}</span>
                    <span class="currency-sign">{{$general->cur_text}}</span>
                </div>
                <div class="desciption">
                    <span>@lang('Total Withdrawn')</span>
                </div>
            </div>
        </div>
    </a>
</div>
