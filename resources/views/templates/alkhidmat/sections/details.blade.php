@extends($activeTemplate.'layouts.frontend')
@php
    $donation = $campaign->donation->where('payment_status',1)->sum('donation');
    $deadline = new \Carbon\Carbon($campaign->deadline);
    $difference = $deadline->diffForHumans(null,true);
@endphp
@section('content')

    <main>
        <!--project-area start-->
        <section class="project-image-area grey-bg pt-130 pb-100" style="background-image:url({{get_image('assets/img/shape/09.png')}})">
            <div class="container">
                <div class="row no-gutters mb-30">
                    <div class="col-xl-7 col-md-6 align-middle">
                        <div class="project-img wow fadeInUp2 animated" data-wow-delay='.1s'>
                            @if(!is_null($campaign->video))
                                <iframe src="{{ $campaign->video }}" type="text/html" width="100%" height="100%" frameborder="0" allowfullscreen></iframe>
                            @else
                                <img src="{{get_image(imagePath()['campaign']['path'].'/'.$campaign->image)}}"
                                    alt="@lang('image')" alt="">
                            @endif


                        </div>
                    </div>
                    <div class="col-xl-5 col-md-6 wow fadeInUp2 animated" data-wow-delay='.1s'>
                        <div class="projects project-cart white-bg">
                            <div class="projects__content">
                                @if($campaign->category->name === "Emergency")
                                    <a href="{{ route('category.campaigns',['name' => $campaign->category->name]) }}" class="new-tag-red">{{ $campaign->category->name }}</a>
                                @else
                                    <a href="{{ route('category.campaigns',['name' => $campaign->category->name]) }}" class="new-tag">{{ $campaign->category->name }}</a>
                                @endif
                                <h3>{{shortDescription($campaign->title,80)}}</h3>
                                <div class="projects__manager d-sm-flex align-items-center mb-40">
                                    <div class="manager-img mr-20 avatar-img">
                                        <img
                                            src="{{get_image(imagePath()['user_profile']['path'].'/'.$campaign->user->image)}}"
                                            alt="@lang('image')">
                                    </div>
                                    <div class="name">
                                        <a href="{{ route('region.user.campaigns',['username'=>$campaign->user->username,'user_id'=>$campaign->user_id,'region_id'=>$campaign->region_id,'region_slug'=>$campaign->region->slug]) }}">
                                            <h5>{{ $campaign->user->full_name }}</h5>
                                        </a>
                                        <address>
                                            <a href="#"><i
                                                    class="far fa-map-marker-alt"></i>{{ $campaign->user->address->city }}
                                                , {{ $campaign->user->address->country }}.</a>
                                        </address>
                                    </div>
                                </div>
                                <div class="skill mb-20">
                                    <p class="skill-para">@lang('Donated')
                                        <span>{{$general->cur_sym}} {{ getAmount($campaign->donation->where('payment_status',1)->sum('donation')) }}</span>
                                    </p>
                                    <div class="progress">
                                        <div class="progress-bar" style="width: <?php echo e($campaign->percent); ?>%" role="progressbar"
                                             aria-valuenow="{{$campaign->percent}}"
                                             aria-valuemin="{{$campaign->percent}}"
                                             aria-valuemax="{{$campaign->percent}}"
                                             data-perc="{{$campaign->percent}}%">
                                            <h5 style="left: calc(<?php echo e($campaign->percent); ?>% - 35px)">{{number_format(($campaign->percent),2)}}%</h5>
                                        </div>
                                    </div>
                                    <p class="skill-para">@lang('Goal')
                                        <span>{{$general->cur_sym}} {{ getAmount($campaign->goal) }}</span></p>
                                    <p class="time"><i class="far fa-clock"></i> {{ $difference }} Left</p>
                                </div>
                                    @if(auth()->check() && !auth()->user()->isDonor())
                                    @else

                                <form class="add-cart-form" method="POST" action="{{ route('cart.add',['id' => $campaign->id]) }}">
                                    @csrf
                                    <ul class="cart-list d-sm-flex align-items-center">
                                        <li>
                                                <div class="plus-minus pos-rel">
                                                    <input id="donateAmount" type="number" value="5" name="amount">
                                                    <div class="updown plus"><i class="far fa-chevron-left"></i>
                                                    </div>
                                                    <div class="updown minus"><i class="far fa-chevron-right"></i></div>
                                                </div>
                                        </li>
                                        <li>
                                            <button type="submit" class="theme_btn theme_btn_bg border-0"
                                               data-animation="fadeInLeft" data-delay=".5s">Donate now <i
                                                    class="far fa-arrow-right"></i></button>
                                        </li>
                                    </ul>
                                    <div class="row mt-20">
                                        <div class="col-sm-4">
                                            <a data-value="1000"
                                               class="PreDefinedAmount theme_btn theme-border-btn text-dark p-3 w-100 text-center"
                                               href="javascript: void();" data-animation="fadeInLeft" data-delay=".5s">1000</a>
                                        </div>
                                        <div class="col-sm-4">
                                            <a data-value="4000"
                                               class="PreDefinedAmount theme_btn theme-border-btn text-dark p-3 w-100 text-center"
                                               href="javascript: void();" data-animation="fadeInLeft" data-delay=".6s">4000</a>
                                        </div>
                                        <div class="col-sm-4">
                                            <a data-value="10000"
                                               class="PreDefinedAmount theme_btn theme-border-btn text-dark p-3 w-100 text-center"
                                               href="javascript: void();" data-animation="fadeInLeft" data-delay=".7s">10000</a>
                                        </div>
                                    </div>
                                </form>
                                    @endif
                                    <div class="donation-widget">
                                        <div class="link-copy copy mt-3">
                                            <form>
                                                <label class="d-block w-100 mb-0">Share Link</label>
                                                <input type="text" value="{{route('user.campaign.details',['slug'=> $campaign->slug,'id'=>$campaign->id])}}" class="form-control">
                                                <button type="button">@lang('Copy')</button>
                                            </form>
                                        </div>
                                        <ul class="social-links mt-1">
                                            <li class="facebook"><a href="https://www.facebook.com/sharer/sharer.php?u={{urlencode(url()->current()) }}"><i class="fab fa-facebook-f"></i></a></li>
                                            <li class="twitter"><a href="https://twitter.com/intent/tweet?text=Post and Share &amp;url={{urlencode(url()->current()) }}"><i class="fab fa-twitter"></i></a></li>
                                            <li class="linkedin"><a href="https://www.linkedin.com/shareArticle?mini=true&amp;url={{urlencode(url()->current()) }}"><i class="fab fa-linkedin-in"></i></a></li>
                                            <li class="whatsapp"><a href="https://api.whatsapp.com/send?text={{urlencode(url()->current()) }}"><i class="fab fa-whatsapp"></i></a></li>
                                        </ul>
                                    </div><!-- donation-widget end -->

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--project-area end-->

        <!--our-overview-area start-->
        <section class="our-overview-area pos-rel  wow fadeInUp2 animated" data-wow-delay='.1s'>
            <div class="container">
                <div class="row">
                    <div class="col-xl-12">
                        <ul class="nav nav-tabs nav-tabs-02" id="myTab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link theme_btn active" id="home-tab" data-toggle="tab" href="#description"
                                   role="tab" aria-controls="description" aria-selected="true">Description</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link theme_btn" id="profile-tab" data-toggle="tab" href="#updates"
                                   role="tab" aria-controls="updates" aria-selected="false">Updates</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link theme_btn" id="contact-tab" data-toggle="tab" href="#donors-list"
                                   role="tab" aria-controls="donors-list" aria-selected="false">@lang('Donors List')</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link theme_btn" id="contact2-tab" data-toggle="tab" href="#faqs"
                                   role="tab" aria-controls="faqs" aria-selected="false">FAQ's</a>
                            </li>
                        </ul>
                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="description" role="tabpanel"
                                 aria-labelledby="home-tab">
                                <section class="project-image-text-area pt-35 pb-90 wow fadeInUp animated"
                                         data-wow-delay='.3s'>
                                    <div class="container">
                                        <div class="row">
                                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                                <div class="image-content-left">
                                                    <div class="left-content-box mb-45">
                                                        <p class="mb-40 text-justify">{!!$campaign->description!!}</p>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </section>
                            </div>
                            <div class="tab-pane fade" id="updates" role="tabpanel" aria-labelledby="updates">
                                <section class="project-image-text-area pb-90 pt-25">
                                    <div class="container">
                                        <div class="row">
                                            <li class="col-xl-12 col-lg-12 col-md-12 col-sm-12">

                                                @if($update_dates && !is_null($update_dates) && (is_array($update_dates) && !is_null($update_titles[0])))
                                                    <ul class="timeline mb-100">
                                                        @foreach($update_titles as $update_title)
                                                            @php
                                                                $update_time = new \Carbon\Carbon($update_dates[$loop->index]);
                                                            @endphp
                                                            <li class="timeline-list wow fadeInUp2 animated"
                                                                data-wow-delay='.1s'>
                                                                <div class="update-content">
                                                                    <div class="update-meta">
                                                                        <span><i class="far fa-calendar-alt"></i> {{ $update_time->toDateString() }}</span>
                                                                    </div>
                                                                    <h4 class="left-line">{{ $update_title }}</h4>
                                                                    <p>{{ $update_descriptions[$loop->index] }}</p>
                                                                </div>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                @else
                                                    <ul class="mb-100">
                                                        <li class="wow fadeInUp2 animated"
                                                            data-wow-delay='.1s'>
                                                            <div class="update-content">
                                                                <h5 class="no-update">
                                                                    @lang('No updates found')
                                                                </h5>
                                                            </div>
                                                        </li>
                                                    </ul>
                                                @endif
                                            </li>

                                        </div>
                                    </div>
                                </section>
                            </div>
                            <div class="tab-pane fade" id="donors-list" role="tabpanel" aria-labelledby="donors-list">
                                <div class="backer-list-table pt-45 pb-130">
                                    <table class="table">
                                        <thead>
                                        <tr>
                                            <th scope="col" style="width: 250px">@lang('Date &nbsp; Time')</th>
                                            <th scope="col">@lang('Name')</th>
                                            <th scope="col" class="text-right">@lang('Donate Amount')</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @forelse($campaign->donation->where('payment_status',1)->take(5) as $donor)
                                            <tr>
                                                <td>{{$donor->created_at}}</td>
                                                <td>{{($donor->anonymous == '1') ? 'Anonymous' :$donor->fullname}}</td>
                                                <td class="text-right">{{ getAmount($donor->donation) }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td>@lang('No Donor Found')</td>
                                            </tr>
                                        @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="faqs" role="tabpanel" aria-labelledby="faqs">
                                <div class="row mt-50">
                                    <div class="col-xl-12">
                                        <div class="faq-content mb-30">
                                            <div id="accordion">
                                                {{-- {{ dd($faq_titles) }} --}}
                                                @if($faq_titles[0]== 'value')

                                                   <div class="card card-02 mb-15 wow fadeInUp2 animated shadow-sm" data-wow-delay='.1s'>
                                                        <div class="card-header">
                                                            <h5 >
                                                                @lang(' No FAQS Found')
                                                            </h5>
                                                        </div>
                                                    </div>
                                                    @else
                                                    @foreach($faq_titles as $faq_title)
                                                        <div class="card mb-15 wow fadeInUp2 animated shadow-sm" data-wow-delay='.1s'>
                                                            <div class="card-header p-0" id="heading{{ $loop->index+1 }}">
                                                                <h5 class="mb-0">
                                                                    <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapse{{ $loop->index+1 }}" aria-expanded="false" aria-controls="collapse{{ $loop->index+1 }}">
                                                                        {{ $faq_title }}
                                                                    </button>
                                                                </h5>
                                                            </div>
                                                            <div id="collapse{{ $loop->index+1 }}" class="collapse" aria-labelledby="heading{{ $loop->index+1 }}" data-parent="#accordion">
                                                                <div class="card-body">
                                                                    <p>{{ $faq_answers[$loop->index] }}</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach


                                                    {{-- <div>
                                                        <p> @lang('FAQ Not Found')</p>
                                                    </div> --}}
                                                @endif
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--our-overview-area end-->



    </main>

    <!-- New Campaign Detail End -->



    <!-- Modal -->
    <div class="modal fade" id="modelId" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('All Donor')</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">

                    <div class="donation-widget pb-5">
                        <ul class="donor-small-list">
                            @forelse($campaign->donation->where('payment_status',1) as $donor)
                                <li class="single">
                                    <div class="thumb feature-card__icon "><i class="fa fa-user"></i></div>
                                    <div class="content">
                                        <h6>{{$donor->fullname}}</h6>
                                        <p>@lang('Amount') : $ {{ getAmount($donor->donation) }}</p>
                                    </div>
                                </li>
                            @empty
                                <p>@lang('No Donor Found')</p>
                            @endforelse
                        </ul>
                    </div><!-- donation-widget end -->

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">@lang('Close')</button>

                </div>
            </div>
        </div>
    </div>


@endsection


@push('script')
    <script>
        'use strict';

        $(document).ready(function () {
            $(".PreDefinedAmount").each(function () {
                $(this).on('click', function () {
                    $('#donateAmount').val($(this).attr('data-value'));
                });
            });
        });


    </script>
@endpush
@push('script')
    <script>
        'use strict';
        var copyButton = document.querySelector('.copy button');
        var copyInput = document.querySelector('.copy input');
        copyButton.addEventListener('click', function(e) {
            e.preventDefault();
            var text = copyInput.select();
            document.execCommand('copy');
        });
        copyInput.addEventListener('click', function() {
            this.select();
        });


    </script>
@endpush
