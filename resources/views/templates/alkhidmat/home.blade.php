{{-- Master Home Page --}}

@extends($activeTemplate.'layouts.frontend')

@section('content')
    @php
        $heroData = getContent('banner.element', false);
        $now = Carbon\Carbon::now();
        $categories = App\Models\Category::where('mode',1)->latest()->get();
        $newCampaigns = App\Models\Campaign::where('approval',1)->where('deadline','>', $now)->where('complete_status',0)->latest()->get();
        $featuredCampaigns = App\Models\Campaign::where('featured',1)->where('approval',1)->where('deadline','>', $now)->where('complete_status',0)->latest()->get();
    @endphp
    <!--slider-area start-->
    <div class="slider-area pos-rel">
        <div class="slider-active">
            @foreach ($heroData as $hero)
                <div class="single-slider slider-height pos-rel d-flex align-items-center"
                     style="background-image: url({{ asset('assets/images/frontend/banner/' . $hero->data_values->image) }});">
                    <div class="container">
                        <div class="row">
                            <div class="col-xl-7">
                                <div class="slider__content text-left">
                                    <span
                                        class="sub-title left-line pl-80 mb-35">{{ __($hero->data_values->description) }} </span>
                                    <h1 class="main-title mb-35" data-animation="fadeInUp2"
                                        data-delay=".2s">{{ __($hero->data_values->title) }}</h1>
                                    <ul class="btn-list">
                                        <li>
                                            <a class="theme_btn theme_btn_bg" href="{{ route('user.about') }}"
                                               data-animation="fadeInLeft" data-delay=".5s">
                                                @lang('Learn More') <i class="far fa-arrow-right"></i>
                                            </a>
                                        </li>
                                        <li>
                                            <a class="theme_btn theme-border-btn" href="{{ route('campaigns') }}"
                                               data-animation="fadeInLeft" data-delay=".5s">
                                                @lang('Explore Campaigns') <i class="far fa-arrow-right"></i>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <!--slider-area end-->

    <!--Features Campaigns start-->
    <section class="feature-project-area pt-125 pb-100">
        <div class="container">
            <div class="row">
                <div class="col-xl-10 offset-xl-1">
                    <div class="section-title text-center mb-85 wow fadeInUp2 animated" data-wow-delay='.1s'>
                        <h6 class="left-line pl-75 pr-75">@lang('Featured Campaigns')</h6>
                        <h2>@lang("We're On A Mission To ")<br>
                            <span>@lang('Solve The Problems')</span></h2>
                    </div>
                </div>
            </div>
            <div class="row">
                @each(activeTemplate() . 'campaigns.single.featured', $featuredCampaigns, 'campaign', activeTemplate() . 'campaigns.empty')
            </div>
        </div>
    </section>
    <!--Features Campaigns end-->

    <!--Category start-->
    <section class="feature-area grey-bg pos-rel pt-130 pb-100">
        <div class="round-shape">
            <img src="{{get_image('assets/img/shape/01.png')}}" alt="">
        </div>
        <div class="container">
            <div class="row">
                <div class="col-xl-10 offset-xl-1 wow fadeInUp2 animated" data-wow-delay='.1s'>
                    <div class="section-title text-center mb-85">
                        <h6 class="left-line pl-75 pr-75">@lang('Featured Categories')</h6>
                        <h2>@lang('Projects For The People & ')<br>
                            <span>@lang('Causes You Care About')</span></h2>
                    </div>
                </div>
            </div>
            <div class="row justify-content-lg-between">
                @foreach($categories as $category)

                    @if($category->name === "Emergency")
                        <div class="col-md-3 col-sm-6 wow fadeInUp2 emer-btn animated" data-wow-delay='.7s'>
                            <a href="{{ route('campaigns', ['category' => $category->slug]) }}">
                                <div class="features white-bg pos-rel text-center mb-30">
                                    <div class="features__icon mb-20">
                                        <img src="{{ asset(imagePath()['category']['path']) . '/' . $category->icon }}" />
                                    </div>
                                    <h6>{{ $category->name }}</h6>
                                </div>
                            </a>
                        </div>
                    @else
                        <div class="col-md-3 col-sm-6 wow fadeInUp2 animated" data-wow-delay='.7s'>
                            <a href="{{ route('campaigns', ['category' => $category->slug]) }}">
                                <div class="features white-bg pos-rel text-center mb-30">
                                    <div class="features__icon mb-20">
                                        <img src="{{ asset(imagePath()['category']['path']) . '/' . $category->icon }}" />
                                    </div>
                                    <h6>{{ $category->name }}</h6>
                                </div>
                            </a>
                        </div>
                    @endif

                    {{--<div class="col-md-3 col-sm-6 wow fadeInUp2 emer-btn animated" data-wow-delay='.7s'>
                        <div class="features white-bg pos-rel text-center mb-30">
                            <div class="features__icon mb-20">
                                <img src="{{ asset(imagePath()['category']['path']) . '/' . $category->icon }}"></img>
                            </div>
                            <h6><a href="{{ route('campaigns', ['region' => $category->name]) }}">{{ $category->name }}</a></h6>
                        </div>
                    </div>--}}
                @endforeach
            </div>
        </div>
    </section>
    <!--Category end-->

    <!--About Us start-->
    <section class="about-us-area">
        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-lg-6 col-md-12">
                    <div class="about-img mb-30">
                        <div class="about-img__thumb wow fadeInUp2 animated" data-wow-delay='.1s'>
                            <img src="{{get_image('assets/img/about/01.jpg')}}" alt="">
                        </div>
                        <div class="about-img__style-text wow fadeInUp2 animated" data-wow-delay='.3s'>
                            <img src="{{get_image('assets/img/about/01.png')}}" alt="">
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6 col-md-12 pb-30">
                    <div class="about__wrapper pl-85">
                        <div class="section-title text-left mb-35 wow fadeInUp2 animated" data-wow-delay='.1s'>
                            <h6 class="left-line pl-75">@lang('Who We Are')</h6>
                            <h2>@lang('Serving Humanity Since 1990 ')<br>
                                <span>@lang('With Integrity')</span></h2>
                        </div>
                        <div
                            class="partner-list d-sm-flex align-items-center justify-content-between mb-40 wow fadeInUp2 animated"
                            data-wow-delay='.1s'>
                            <div class="total-client">
                                <h4><span>@lang('20k+') </span> @lang('Our Global Donor')</h4>
                            </div>
                            <div class="joint-btn">
                                <a href="{{ route('user.register') }}" class="theme_btn theme_btn2 ">@lang('join us now') <i
                                        class="far fa-arrow-right"></i></a>
                            </div>
                        </div>
                        <div class="funding-list">
                            <div class="crowd-box d-flex align-items-center pb-30 mb-40 wow fadeInUp2 animated"
                                 data-wow-delay='.1s'>
                                <div class="crowd-box__icon">
                                    <i class="flaticon-investment"></i>
                                </div>
                                <div class="crowd-box__text">
                                    <h4>@lang('Dedicated To Humanitarian')</h4>
                                    <p>@lang('One of the leading, non-profit organization, fully dedicated to humanitarian services since 1990.')</p>
                                </div>
                            </div>
                            <div class="crowd-box d-flex align-items-center pb-30 mb-40 wow fadeInUp2 animated"
                                 data-wow-delay='.1s'>
                                <div class="crowd-box__icon">
                                    <i class="flaticon-crowdfunding-1"></i>
                                </div>
                                <div class="crowd-box__text">
                                    <h4>@lang('Working Tirelessly')</h4>
                                    <p>@lang('Workers and volunteers continue to work tirelessly for the relief of affected people across Pakistan and worldwide.')</p>
                                </div>
                            </div>
                            <a href="{{ route('user.about') }}" class="theme_btn theme_btn_bg wow fadeInUp2 animated"
                               data-wow-delay='.1s'>Learn more <i
                                    class="far fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--About Us end-->

    <!--Donation start-->
    <section class="donation-area pt-125 pb-100" style="background-image:url(assets/img/events/01.jpg)">
        <div class="container">
            <div class="row">
                <div class="col-xl-8 offset-xl-2">
                    <div class="donation-wrapper">
                        <div class="section-title white-title text-center mb-40 wow fadeInUp2 animated"
                             data-wow-delay='.1s'>
                            <h6 class="left-line pl-75 pr-75">@lang('What We Do')</h6>
                            <h2>@lang('Relief Of Affected People ')<br>
                                <span>@lang('Pakistan & Worldwide')</span></h2>
                        </div>
                        <ul class="btn-list text-center mb-30 wow fadeInUp2 animated" data-wow-delay='.3s'>
                            <li><a class="theme_btn theme_btn_bg" href="{{ route('campaigns') }}"
                                   data-animation="fadeInLeft" data-delay=".7s">@lang('explore more') <i
                                        class="far fa-arrow-right"></i></a>
                            </li>
                            {{--<li><a class="theme_btn theme-border-btn" href="contact.html"
                                   data-animation="fadeInLeft" data-delay=".7s">@lang('donate now') <i
                                        class="far fa-arrow-right"></i></a>
                            </li>--}}
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--Donation end-->

    <!--New Campaigns start-->
    <section class="project-area grey-bg pt-125 pb-100">
        <div class="container">
            <div class="row">
                <div class="col-xl-10 offset-xl-1">
                    <div class="section-title text-center mb-85 wow fadeInUp2 animated" data-wow-delay='.1s'>
                        <h6 class="left-line pl-75 pr-75">@lang('New Campaigns')</h6>
                        <h2>@lang('Our Workers & Volunteers') <br>
                            <span>@lang('Work Tirelessly')</span></h2>
                    </div>
                </div>
            </div>
            <div class="row">
                @each(activeTemplate() . 'campaigns.single.new', $newCampaigns, 'campaign', activeTemplate() . 'campaigns.empty')
                <div class="col-sm-12 text-center">
                    <a href="{{ route('campaigns') }}" class="theme_btn theme_btn_bg wow fadeInUp2  animated"
                       data-wow-delay=".1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp2;">View All <i class="far fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>
    <!--New Campaigns end-->

    <!--Counter start-->
    <section class="counter-area heding-bg pt-130 pb-100" style="background-image: url(assets/img/bg/03.png);">
        <div class="container">
            <div class="row">
                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6">
                    <div class="counetrs text-center mb-30 wow fadeInUp2 animated" data-wow-delay='.1s'>
                        <div class="counetrs__icon mb-30"><i class="far fa-gem"></i></div>
                        <h1><span class="counter">{{ \App\Models\Campaign::approved()->count('id') }}</span>+</h1>
                        <p>@lang('Active Campaigns')</p>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6">
                    <div class="counetrs text-center mb-30 wow fadeInUp2 animated" data-wow-delay='.3s'>
                        <div class="counetrs__icon mb-30"><i class="fal fa-gift"></i></div>
                        <h1><span class="counter">{{ getAmount(\App\Models\Deposit::success()->sum('amount')) }}</span>+</h1>
                        <p>@lang('Raised Fund')</p>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6">
                    <div class="counetrs text-center mb-30 wow fadeInUp2 animated" data-wow-delay='.5s'>
                        <div class="counetrs__icon mb-30"><i class="far fa-trophy-alt"></i></div>
                        <h1><span class="counter">{{ \App\Models\User::donor()->count('id') }}</span>+</h1>
                        <p>@lang('Global Donors')</p>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6">
                    <div class="counetrs text-center mb-30 wow fadeInUp2 animated" data-wow-delay='.7s'>
                        <div class="counetrs__icon mb-30"><i class="far fa-users"></i></div>
                        <h1><span class="counter">{{ \App\Models\User::blogger()->count('id') }}</span>+</h1>
                        <p>@lang('Active Volunteers')</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--Counter end-->

    <!--Testimonial start-->
    <section class="testimonial-area theme-bg2 pt-125 pb-130" style="background-image:url(assets/img/bg/04.png);">
        <div class="container">
            <div class="row">
                <div class="col-xl-10 offset-xl-1">
                    <div class="section-title white-title text-center mb-70 wow fadeInUp2 animated"
                         data-wow-delay='.1s'>
                        <h6 class="left-line pl-75 pr-75">@lang('Clients Feedback')</h6>
                        <h2>@lang('356754+ Peoples Say')<br>
                            <span>@lang('About Alkhidmat Foundation Pakistan ')</span></h2>
                    </div>
                </div>
            </div>
            <div class="testimonial-wrapper">
                <div id="google-reviews"></div>
            </div>
        </div>
    </section>
    <!--Testimonial end-->

    <!--Blog start-->
    <section class="blog-area pt-130 pb-100">
        <div class="container">
            <div class="row no-gutters">
                <div class="col-xl-4 col-lg-8 col-md-12">
                    <div class="blog-wrapper mb-30">
                        <div class="section-title text-left mb-70 wow fadeInUp2 animated" data-wow-delay='.1s'>
                            <h6 class="left-line pl-75 pr-75">Latest Articles</h6>
                            <h2>Every Update<br>
                                <span>News & Articles</span></h2>
                            <p>Sedut perspiciatis unde omnis iste natus error
                                sit voluptatem accse doloremque laudantium
                                totam rem aperiam eaque ipsa quae abillo</p>
                            <a href="{{ route('blog.post.index') }}" class="theme_btn theme_btn2 theme_btn_bg_02">view all <i
                                    class="far fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>

                @forelse($latestBlogPosts as $bl)
                    <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp2 animated" data-wow-delay='.1s'>
                        <div class="blogs mb-30">
                            <div class="blogs__thumb pos-rel mb-45">
                                <div class="blogs__thumb--img">
                                    <img src="{{get_image(imagePath()['success']['path'].'/'.$bl->image)}}" alt="">
                                </div>
                                <a class="blog-tag" href="{{route('blog.post.search',['slug'=>$bl->category->slug])}}">{{ $bl->category->name }}</a>
                            </div>
                            <div class="blogs__content">

                                <h4 class="mb-20"><a href="{{route('blog.post.details',['slug'=>$bl->slug,'id'=>$bl->id])}}">{!! $bl->short_title !!}</a></h4>
                                <div class="blogs__content--meta mb-15">
                                    <a href="{{ route('blog.post.byuser',['username'=>$bl->blogger->username]) }}"><img class="avatar-img" src="{{get_image(imagePath()['prof']['path'].'/'.$bl->blogger->image)}}" alt="@lang('image')">
                                        <span>{{ $bl->blogger->fullname }}</span></a>
                                </div>
                                <ul class="project-manager">
                                    <li>
                                        <i class="far fa-calendar-alt"></i> {{Carbon\Carbon::parse($bl->created_at)->toFormattedDateString()}}</span>
                                    </li>
                                    <li>
                                        <a class="more_btn_02" href="{{route('blog.post.details',['slug'=>$bl->slug,'id'=>$bl->id])}}">@lang('Read more ')<i class="far fa-arrow-right"></i></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-md-12 mb-30">
                        <div class="card">
                            <div class="card-body">
                                <p class="text-center text-danger">@lang('No Blog Post Found')</p>
                            </div>
                        </div>

                    </div>

                @endforelse
            </div>
        </div>
    </section>
    <!--Blog end-->



    @if ($sections->secs != null)
        @foreach (json_decode($sections->secs) as $sec)
            @include($activeTemplate.'sections.'.$sec)
        @endforeach
    @endif
@endsection
