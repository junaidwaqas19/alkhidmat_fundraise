@extends($activeTemplate.'layouts.frontend')
@php
    $about = getContent('about.content','true');
    $aboutel = getContent('about.element',false);
    $team = getContent('team.content',true);
@endphp

@section('content')

    <!--about-us-area start-->
    <section class="about-us-area-03 pt-130 pb-85">
        <div class="container">
            <div class="row">
                <div class="col-xl-5 col-lg-6 col-md-12">
                    <div class="about-img mb-50">
                        <div class="about-img__thumb wow fadeInUp2 animated" data-wow-delay='.1s'>
                            <img src="{{asset('assets/img/about/01.jpg')}}" alt="">
                            {{--<img src="{{asset('assets/images/frontend/about/'.$about->data_values->image)}}" alt="">--}}
                        </div>
                        <div class="about-img__style-text wow fadeInUp2 animated" data-wow-delay='.3s'>
                            <img src="{{asset('assets/img/about/02.png')}}" alt="">
                        </div>
                        <div class="about-img__style-shape wow fadeInUp2 animated" data-wow-delay='.4s'>
                            <img src="{{asset('assets/img/shape/07.png')}}" alt="">
                        </div>
                    </div>
                </div>
                <div class="col-xl-7 col-lg-6 col-md-12">
                    <div class="about__wrapper about__wrap__03 pl-65 wow fadeInUp2 animated" data-wow-delay='.3s'>
                        <div class="section-title text-left mb-35">
                            <h6 class="left-line pl-75">Who We Are</h6>
                            <h2>{{__($about->data_values->heading)}}</h2>
                        </div>
                        <p><?php echo __($about->data_values->description) ?></p>
                        <a href="{{route('user.about')}}" class="theme_btn theme_btn_bg mt-25">@lang('Learn More') <i
                                class="far fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--about-us-area end-->

    <!--feature-project-area start-->
    {{--<section class="about-feature-project pb-25">
        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-lg-6 col-md-12">
                    <div class="about__wrapper feature__wrapper mb-30 wow fadeInUp2 animated" data-wow-delay='.1s'>
                        <div class="section-title text-left mb-25">
                            <h6 class="left-line pl-75">Features Projects</h6>
                            <h2>We Offer Awesome<br>
                                <span>Product For Business</span></h2>
                        </div>
                        <p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusante
                            um doloremque laudantium totam rem aperiam, eaque ipsa quis autem vel eum iure reprehenderit qui in ea voluptate velit esse autem vel eum iure reprehenderit qui in ea voluptate velit esse quam </p>
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-6 wow fadeInUp2 animated" data-wow-delay='.2s'>
                                <div class="single-feature mb-30">
                                    <div class="single-feature__icon mr-20">
                                        <i class="flaticon-dish"></i>
                                    </div>
                                    <div class="single-feature__content">
                                        <h5><a href="project-video.html">Raising Food</a></h5>
                                        <p>Sed ut perspiciatis unde omnis iste natus error </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6 wow fadeInUp2 animated" data-wow-delay='.3s'>
                                <div class="single-feature mb-30">
                                    <div class="single-feature__icon mr-20">
                                        <i class="flaticon-computer"></i>
                                    </div>
                                    <div class="single-feature__content">
                                        <h5><a href="project-video.html">Web Design</a></h5>
                                        <p>Sed ut perspiciatis unde omnis iste natus error </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6 wow fadeInUp2 animated" data-wow-delay='.4s'>
                                <div class="single-feature mb-30">
                                    <div class="single-feature__icon mr-20">
                                        <i class="flaticon-stethoscope"></i>
                                    </div>
                                    <div class="single-feature__content">
                                        <h5><a href="project-video.html">Medical & Health</a></h5>
                                        <p>Sed ut perspiciatis unde omnis iste natus error </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6 wow fadeInUp2 animated" data-wow-delay='.8s'>
                                <div class="single-feature mb-30">
                                    <div class="single-feature__icon mr-20">
                                        <i class="flaticon-project-management"></i>
                                    </div>
                                    <div class="single-feature__content">
                                        <h5><a href="project-video.html">Technology</a></h5>
                                        <p>Sed ut perspiciatis unde omnis iste natus error </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6 col-md-12">
                    <div class="about-img feature__img__box pl-65 mb-50 wow fadeInUp2 animated" data-wow-delay='.3s'>
                        <div class="about-img__thumb">
                            <img src="{{asset('assets/images/frontend/about/'.$about->data_values->image)}}" alt="">
                        </div>
                        <div class="about-img__style-text d-none d-md-block wow fadeInUp2 animated" data-wow-delay='.5s'>
                            <img src="{{asset('assets/img/project/02.png')}}" alt="">
                        </div>
                        <div class="about-img__style-shape">
                            <img src="{{asset('assets/img/shape/07.png')}}" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>--}}
    <!--feature-project-area end-->

    <!-- mission vission section start -->
    <section class="pt-150 pb-150 section--bg">
        <div class="container">
            @foreach($aboutel as $about)
                <div class="row">
                    <div class="{{$loop->odd ? 'col-lg-6 order-lg-2 order-2 mt-lg-0':'col-lg-6 order-lg-2 order-1'}}">
                        <div class="{{$loop->odd ? 'section-content pl-lg-4':'section-content pl-lg'}}">
                            <h2 class="section-title mb-20">{{__($about->data_values->heading)}}</h2>
                            <p class="text-justify"> @php echo  __($about->data_values->description) @endphp </p>
                        </div>
                    </div>
                    <div class="{{$loop->odd ? 'col-lg-6 order-lg-2 order-1':'col-lg-6 order-1'}}">
                        <img src="{{get_image('assets/images/frontend/about/'.$about->data_values->image)}}"
                             alt="@lang('image')" class="w-100">
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    <!-- mission vission section end -->

@endsection
