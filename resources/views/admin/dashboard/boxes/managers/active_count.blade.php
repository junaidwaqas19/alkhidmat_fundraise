<div class="col-xl-3 col-lg-4 col-sm-6 mb-30">
    <a href="{{route('admin.managers.all')}}">
        <div class="dashboard-w1 bg--gradi-3 b-radius--10 box-shadow">
            <div class="icon">
                <i class="fa fa-users"></i>
            </div>
            <div class="details">
                <div class="numbers">
                    <span class="amount">{{ \App\Http\Controllers\Admin\ReportsController::active_managers_count($start_date,$end_date) }}</span>
                </div>
                <div class="desciption">
                    <span class="text--small">@lang('Total Managers')</span>
                </div>
            </div>
        </div>
    </a>
</div>
