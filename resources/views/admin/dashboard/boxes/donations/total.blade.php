<div class="col-xl-3 col-lg-4 col-sm-6 mb-30">
    <a href="{{route('admin.deposit.list')}}">
        <div class="dashboard-w1 bg--gradi-8 b-radius--10 box-shadow" >
            <div class="icon">
                <i class="fas fa-donate"></i>
            </div>
            <div class="details">
                <div class="numbers">
                    <span class="status"></span>
                    <span class="amount"></span>
                    <span class="currency-sign">{{ \App\Http\Controllers\Admin\ReportsController::donations_amount($start_date,$end_date) }} {{ $general->cur_sym }}</span>
                </div>
                <div class="desciption">
                    <span class="text--small">@lang('Total Donation')</span>
                </div>
            </div>
        </div>
    </a>
</div>
