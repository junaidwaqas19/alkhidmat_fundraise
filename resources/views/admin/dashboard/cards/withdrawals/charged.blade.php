<div class="col-xl-3 col-lg-6 col-sm-6 mb-30">
    <a href="{{route('admin.withdraw.approved')}}">
        <div class="dashboard-w1 bg--12 b-radius--10 box-shadow" >
            <div class="icon">
                <i class="fa fa-money-bill-alt"></i>
            </div>
            <div class="details">
                <div class="numbers">
                    <span class="amount">{{\App\Http\Controllers\Admin\ReportsController::withdrawals_charged($start_date,$end_date)}} </span>
                    <span class="currency-sign">{{$general->cur_text}}</span>
                </div>
                <div class="desciption">
                    <span>@lang('Total Withdraw Charge')</span>
                </div>
            </div>
        </div>
    </a>
</div>
