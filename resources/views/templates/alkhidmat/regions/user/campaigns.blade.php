@extends($activeTemplate.'layouts.frontend')
@php
    $data = getContent('campaign.content',true);

@endphp
@section('content')
    <!--Campaigns start-->
    <section class="project-01-area pt-125 pb-100">
        <div class="container">
            <div class="row">
                <div class="col-sm-12 mb-4">
                    <div class="author grey-bg wow fadeInUp2  animated" data-wow-delay=".1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp2;">
                        <div class="author__avatar manager-profile-img">
                            <img src="{{get_image(imagePath()['prof']['path'].$user->image)}}" alt="{{ $user->fullname }}">
                        </div>
                        <div class="author__text">
                            <h2>{{ $user->fullname }}</h2>
                            <!--@TODO Only show top editor when login-->
                            <address>
                                <a href="tel:{{ $user->mobile }}"><i class="far fa-phone text-primary"></i> {{ $user->mobile }}</a>  | <a href="mailto:{{ $user->email }}"><i class="far fa-envelope text-primary"></i> {{ $user->email }}</a>
                                <br/><span><i class="fa fa-map-marker-alt text-primary"></i> {{ $user->address->address }},</span>
                                <br/><span>{{ $user->address->city }}, {{ $user->address->state }}, {{ $user->address->country }}.</span>
                            </address>
                        </div>
                    </div>

                </div>
            </div>
            <div class="row">
                <div class="col-xl-10 offset-xl-1">
                    <div class="section-title text-center mb-85 wow fadeInUp2 animated" data-wow-delay='.1s'>
                        <h6 class="left-line pl-75 pr-75">All Campaigns in {{ $region->name }}</h6>
                        {{--<h2>We've Take A Mission To <br>
                            <span>Solve The Problems</span></h2>
                        <span>Full Name: {{ $user->fullname }}</span>
                        <span>email: {{ $user->email }}</span>
                        <span>Mobile: {{ $user->mobile }}</span>
                        <span>Address: {{ $user->address->address }}</span>
                        <span>City: {{ $user->address->city }}</span>
                        <span>State: {{ $user->address->state }}</span>
                        <span>Country: {{ $user->address->country }}</span>--}}
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-12">
                    <div class="row">
                        <div class="col-md-3 col-sm-6 offset-md-9 offset-sm-6 text-right">
                            <div class="d-inline-block w-100">
                                <form action="" method="get">
                                    <select class="form-control sort-area" name="category" onchange="this.form.submit()">
                                        <option value="">All</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->name }}" {{ $categoryFilter == $category->name ? 'selected' : '' }}>{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        @each(activeTemplate() . 'campaigns.single.all', $campaigns, 'campaign', activeTemplate() . 'campaigns.empty')
                    </div>

                    <!-- Pagination start -->
                    <div class="row">
                        <div class="col-sm-12 text-center">
                            <nav aria-label="Page navigation" class="d-inline-block">
                                <ul class="pagination">
                                    {{ $campaigns->links($activeTemplate . 'partials.paginate') }}
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <!-- Pagination end -->
                </div>
            </div>

        </div>
    </section>
    <!--Campaigns end-->



@endsection
