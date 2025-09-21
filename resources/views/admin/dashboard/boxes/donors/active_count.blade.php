<div class="col-xl-3 col-lg-4 col-sm-6 mb-30">
    <a href="{{route('admin.donors.all')}}">
        <div class="dashboard-w1 bg--gradi-12  b-radius--10 box-shadow">
            <div class="icon">
                <i class="fas fa-hands-helping"></i>
            </div>
            <div class="details">
                <div class="numbers">
                    <span class="amount">{{ \App\Http\Controllers\Admin\ReportsController::active_donors_count($start_date,$end_date) }}</span>
                    <span class="currency-sign"></span>
                </div>
                <div class="desciption">
                    <span class="text--small">@lang('Total Donor')</span>
                </div>
            </div>
        </div>
    </a>
</div>
