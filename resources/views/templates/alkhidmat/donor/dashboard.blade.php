@extends($activeTemplate.'layouts.frontend')
@section('content')

    <!-- dashboard section start -->
    <section class="project-01-area pt-125 pb-100">
        <div class="container">
            <div class="row mb-3">
                <div class="col-sm-6">
                    <div class="name">
                        <h2>{{ @Auth::user()->fullname }}</h2>
                        <h5><small>{{ $campaigns_count }} @lang('Campaigns') | @lang('PKR') {{ getAmount($total) }} @lang('Donated')</small></h5>
                        <address>
                            <span><i class="far fa-phone text-primary"></i> {{ auth()->user()->mobile }}</span> | <span><i class="far fa-envelope text-primary"></i> {{ auth()->user()->email }}</span>  | <span><i class="far fa-map-marker-alt text-primary"></i> {{ auth()->user()->address->country }}</span>
                        </address>
                    </div>
                </div>
                <div class="col-sm-6 text-right">
                    <a class="theme_btn theme_btn_bg" href="{{ route('donor.profile-setting') }}" data-animation="fadeInLeft" data-delay=".5s">@lang('Edit Profile') <i class="far fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="row">
                <div class="col-xl-12">
                    <table class="table table-striped w-100">
                        <thead>
                        <tr>
                            <th style="width: 120px">@lang('Date')</th>
                            <th>@lang('Campaign Category')</th>
                            <th>@lang('Campaign Title')</th>
                            <th class="text-center" style="width: 160px">@lang('Donation (PKR)')</th>
                            <th class="text-center" style="width: 160px">@lang('Status')</th>
                            <th class="text-right" style="width: 160px">@lang('Action')</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($donations as $donation)
                        <tr>
                            <td class="align-middle">{{ \Carbon\Carbon::parse($donation->created_at)->toDateString() }}</td>
                            <td class="align-middle">{{ $donation->campaign->category->name }}</td>
                            <td class="align-middle">{{ $donation->campaign->title }}</td>
                            <td class="text-center align-middle">{{ getAmount($donation->donation) }}</td>
                            <td class="text-center align-middle">{{ $donation->payment_status == 0 ? 'Pending' : 'Approved' }}</td>
                            <td class="text-right align-middle">
                                @if($donation->campaign->is_donatable)
                                    <a href="{{ route('user.campaign.details',['slug' => $donation->campaign->slug, 'id' => $donation->campaign->id]) }}" class="btn btn-outline-primary" data-toggle="tooltip" data-placement="top" title="View Campaign"><i class="far fa-eye"></i></a>
                                    <a href="{{ route('user.campaign.details',['slug' => $donation->campaign->slug, 'id' => $donation->campaign->id]) }}" class="btn btn-outline-success" data-toggle="tooltip" data-placement="top" title="Donate More"><i class="far fa-donate"></i></a>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </section>
    <!-- dashboard section end -->

@endsection
