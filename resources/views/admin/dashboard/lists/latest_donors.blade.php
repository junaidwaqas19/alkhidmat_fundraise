<?php
$latestDonors = \App\Http\Controllers\Admin\ReportsController::latest_donors($start_date,$end_date);
?>
<div class="row mb-none-30 mt-5">
    <div class="col-xl-12 mb-30">
        <div class="card ">
            <div class="card-header">
                <h6 class="card-title mb-0">@lang('New Donors list')</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive--sm table-responsive">
                    <table class="table table-striped">
                        <thead>
                        <tr>
                            <th scope="col">@lang('Donor')</th>
                            <th scope="col">@lang('Username')</th>
                            <th scope="col">@lang('Email')</th>
                            <th scope="col">@lang('Action')</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($latestDonors as $donor)
                            <tr>
                                <td data-label="@lang('Donor')">
                                    <div class="user">
                                        <div class="thumb"><img src="{{ getImage(imagePath()['prof']['path']. $donor->image,'350x300')}}" alt="image"></div>
                                        <span class="name">{{$donor->fullname}}</span>
                                    </div>
                                </td>
                                <td data-label="@lang('Username')"><a href="{{ route('admin.donors.detail', $donor->id) }}">{{ $donor->username }}</a></td>
                                <td data-label="@lang('Email')">{{ $donor->email }}</td>
                                <td data-label="@lang('Action')">
                                    <a href="{{ route('admin.donors.detail', $donor->id) }}" class="icon-btn" data-toggle="tooltip" title="" data-original-title="@lang('Details')">
                                        <i class="las la-desktop text--shadow"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="text-muted text-center" colspan="100%">@lang('No donors found')</td>
                            </tr>
                        @endforelse

                        </tbody>
                    </table><!-- table end -->
                </div>
            </div>
        </div><!-- card end -->
    </div>
</div>
