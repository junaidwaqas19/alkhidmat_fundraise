<div class="row mb-none-30">
    @include('admin.dashboard.boxes.managers.active_count')
    @include('admin.dashboard.boxes.campaigns.approved_count')
    @include('admin.dashboard.boxes.donations.total')
    @include('admin.dashboard.boxes.donors.active_count')

</div><!-- row end-->

<div class="row mt-50 mb-none-30">

    <!-- Donation Report -->
    <div class="col-md-6 mb-30">
        @include('admin.dashboard.graphs.donations')
    </div>
    <!-- Old & New Donors Report -->
    <div class="col-xl-6 mb-30">
        @include('admin.dashboard.graphs.donors')
    </div>
    <!-- Campaigns Report -->
    <div class="col-md-6 mb-30">
        @include('admin.dashboard.graphs.campaigns')
    </div>
    <!-- Deposit & Withdraw Report -->
    <div class="col-xl-6 mb-30">
        @include('admin.dashboard.graphs.withdrawals')
    </div>
</div>


<div class="row mt-50 mb-none-30">
    <div class="col-xl-12 mb-30">
        <div class="row mb-none-30">
            @include('admin.dashboard.cards.donations.count')
            @include('admin.dashboard.cards.donations.total')
            @include('admin.dashboard.cards.donations.charged')
            @include('admin.dashboard.cards.donations.pending')
        </div>
    </div>
</div>
<div class="row mt-50 mb-none-30">
    @include('admin.dashboard.cards.withdrawals.count')
    @include('admin.dashboard.cards.withdrawals.total')
    @include('admin.dashboard.cards.withdrawals.charged')
    @include('admin.dashboard.cards.withdrawals.pending')
</div>
<!-- New Donors List -->
@include('admin.dashboard.lists.latest_donors')

<div class="row mb-none-30 mt-5">
    <!-- Donor Country login graph -->
@include('admin.dashboard.graphs.donors.country')
<!-- Donor Browser graph -->
@include('admin.dashboard.graphs.donors.browser')
<!-- Donor OS graph -->
    @include('admin.dashboard.graphs.donors.os')
</div>
