<div class="col-xl-3 col-lg-4 col-sm-6 mb-30">
    <a href="{{route('admin.fundrise.approved')}}">
        <div class="dashboard-w1 bg--gradi-1 b-radius--10 box-shadow" >
            <div class="icon">
                <i class="fas fa-bullhorn"></i>
            </div>
            <div class="details">
                <div class="numbers">
                    <span class="status"></span>
                    <span class="amount">{{ \App\Http\Controllers\Admin\ReportsController::approvedCampaignsCount($start_date,$end_date) }}</span>
                    <span class="currency-sign"></span>
                </div>
                <div class="desciption">
                    <span class="text--small">@lang('Approved Campaigns')</span>
                </div>
            </div>
        </div>
    </a>
</div>
