@extends($activeTemplate.'layouts.frontend')

@section('content')

        <main>
            W<!--contact-box-area start-->
            <section class="contact-box-area pt-125">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-10 offset-xl-1">
                            <div class="section-title text-center mb-85 wow fadeInUp2 animated" data-wow-delay='.1s'>
                                <h6 class="left-line pl-75 pr-75">Features Projects</h6>
                                <h2>We're On A Mission To <br>
                                    <span>Solve The Project</span></h2>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                            <div class="contact-box d-lg-flex mb-50 wow fadeInUp2 animated" data-wow-delay='.1s'>
                                <div class="contact-box__icon">
                                    <i class="far fa-map-marker-alt"></i>
                                </div>
                                <div class="contact-box__content">
                                    <h4>@lang('Locations')</h4>
                                    <h5><a href="https://goo.gl/maps/P5XV8oLTnzBpDDzx6" target="_blank"><i class="far fa-map-marker-alt"></i> Alkhidmat Complex, 3KM Khayaban-E-Jinnah, Lahore, Punjab, Pakistan.</a></h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                            <div class="contact-box d-lg-flex mb-50 wow fadeInUp2 animated" data-wow-delay='.3s'>
                                <div class="contact-box__icon">
                                    <i class="fal fa-envelope"></i>
                                </div>
                                <div class="contact-box__content">
                                    <h4>@lang('Email Us')</h4>
                                    <h5><a href="mailto:{{$general->email_from}}"><i class="far fa-envelope"></i> {{$general->email_from}}</a></h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                            <div class="contact-box d-lg-flex mb-50 wow fadeInUp2 animated" data-wow-delay='.5s'>
                                <div class="contact-box__icon">
                                    <i class="fal fa-phone"></i>
                                </div>
                                <div class="contact-box__content">
                                    <h4>@lang('Phone Us')</h4>
                                    <h5><a href="tel:{{$general->mobile}}"><i class="far fa-mobile"></i> {{$general->mobile}}</a></h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!--contact-box-area end-->

            <!--contact-area start-->
            <section class="contact-details-area pb-120 wow fadeInUp2 animated" data-wow-delay='.3s'>
                <form method="post" action="">
                    @csrf
                    <div class="container">
                        <div class="row">
                            <div class="col-xl-12">
                                <div class="post-form-area contact-form pt-50">
                                    <div class="row">
                                        <div class="col-xl-6 col-lg-6 col-md-6">
                                            <div class="input-box">
                                                <h5>@lang('Your Full Name')</h5>
                                                <div class="input-text mb-35">
                                                    <input name="name" type="text" placeholder="@lang('Full Name Here')" class="form-control"
                                                           value="{{old('name')}}" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-lg-6 col-md-6">
                                            <div class="input-box mb-35">
                                                <h5>@lang('Your Email Address')</h5>
                                                <div class="input-text input-mail">
                                                    <input name="email" type="text" placeholder="@lang('Email Here')" class="form-control"
                                                           value="{{old('email')}}" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-lg-6 col-md-6">
                                            <div class="input-box mb-35">
                                                <h5>@lang('Phone Number')</h5>
                                                <div class="input-text input-phone">
                                                    <input name="phone" type="number" placeholder="@lang('Write Your Phone Number')" class="form-control"
                                                           value="{{old('phone')}}" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-lg-6 col-md-6">
                                            <div class="input-box mb-35">
                                                <h5>@lang('Subject')</h5>
                                                <div class="input-text input-sub">
                                                    <input name="subject" type="text" placeholder="@lang('I Would LIke To')" class="form-control"
                                                           value="{{old('subject')}}" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-12 col-lg-12 col-md-12">
                                            <div class="input-box mb-35">
                                                <h5>@lang('Leave A Message')</h5>
                                                <div class="input-text input-message">
                                                    <textarea name="message" id="message" cols="30" rows="10" placeholder="@lang('Write Your Message')"
                                                              class="form-control">{{old('message')}}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-12 col-lg-12 col-md-6">
                                            <div class="msg-btn text-md-center">
                                                <a class="theme_btn theme_btn_bg" href="#">@lang('send  message') <i class="far fa-arrow-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </section>
            <!--contact-area end-->

            <!--map-area start-->
            <section class="contact-map-area">
                <div class="container-fluid pl-0 pr-0">
                    <div class="row no-gutters map-row">
                        <div class="col-xl-12">
                            <div class="map-area map-02  wow fadeInUp2 animated" data-wow-delay='.1s'>
                                <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d13618.05843225417!2d74.2508149!3d31.4274969!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0xfb1d70eecf964889!2sAlkhidmat%20Complex!5e0!3m2!1sen!2s!4v1618605240379!5m2!1sen!2s"></iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!--map-area end-->


        </main>
@endsection
