@php
    $data = getContent('footer.content',true);
    $icon = getContent('social_icon.element',false);
    $policy = getContent('terms.element',false);
    $newsletter = getContent('newsletter.content',true);

@endphp

<section class="cta-area theme-bg pt-55 pb-25">
    <div class="container">
        <div class="row align-items-md-center">
            <div class="col-xl-9 col-lg-9 col-md-8">
                <div class="cta-wrapper wow fadeInUp2 animated" data-wow-delay='.1s'>
                    <div class="section-title mb-30">
                        <h2>@lang('Be A Part Of ')<b>@lang('Humanity')</b>.</h2>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-3 col-md-4">
                <div class="cta-wrapper">
                    <div class="cta-btn text-md-right wow fadeInUp2 animated" data-wow-delay='.1s'>
                        <a class="theme_btn theme_btn_bg" href="{{route('campaigns')}}">@lang('Donate Now')<i class="far fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--footer-area start-->
<footer class="footer-area heding-bg pos-rel pt-100" style="background-image:url({{get_image('assets/img/bg/02.png')}})">
    <div class="container">
        <div class="footer-bottom-area">
            <div class="row mb-30">
                {{--<div class="col-md-6  wow fadeInUp2 animated" data-wow-delay='.5s'>
                    <div class="footer__widget mb-25 pl-85">
                        <ul class="fot-list address-list">
                            <li><a href="#"><i class="far fa-map-marker-alt"></i> Alkhidmat Complex, 3KM Khayaban-E-Jinnah, Lahore, Punjab, Pakistan.</a></li>
                            <li><a href="mailto:{{$general->email_from}}"><i class="far fa-envelope"></i> {{$general->email_from}}</a></li>
                            <li><a href="tel:{{$general->mobile}}"><i class="far fa-mobile"></i> {{$general->mobile}}</a></li>
                            --}}{{--<li><a href="tel:+9280044448"><i class="far fa-phone"></i> +92 800 44 44 8</a></li>--}}{{--
                        </ul>

                    </div>
                </div>--}}
                <div class="col-md-12">
                    <div class="footer__widget fot_abot mb-30 pl-85">
                        <div class="row">
                            <div class="col-sm-3">
                                <img src="{{get_image('assets/img/logo/footer-logo-01.png')}}">
                            </div>
                            <div class="col-sm-3">
                                <img src="{{get_image('assets/img/logo/footer-logo-02.png')}}">
                            </div>
                            <div class="col-sm-3">
                                <img src="{{get_image('assets/img/logo/footer-logo-03.png')}}">
                            </div>
                            <div class="col-sm-3">
                                <img src="{{get_image('assets/img/logo/footer-logo-04.png')}}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!--scroll-target-btn-->
        <div class="copy-right-area pt-30">
            <div class="row align-items-center">
                <div class="col-xl-12">
                    <div class="copyright mb-30 text-md-right">
                        <p class="text-center">© 2021 Alkhidmat Foundation Pakistan. All Rights Reserved | Made With Love <a href="https://ioscrum.com" target="_blank">iOScrum</a></p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</footer>
<!--footer-area end-->


@push('script')
    <script>
        'use strict';
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(function () {
            $('#subscribe').on('click', function (event) {
                event.preventDefault();
                var email = $('input[name=email]').val();
                $.ajax({
                    method: 'POST',
                    url: "{{route('user.subscribe')}}",
                    data: {email: email},
                    success: function (response) {
                        if (response.fails) {
                            iziToast.error({
                                message: response.errorMsg.email,
                                position: "topRight"
                            });
                        }
                        if (response.success) {
                            iziToast.success({
                                message: response.successMsg,
                                position: "topRight"
                            });
                        }
                    }
                })
            })
        })
    </script>
@endpush
