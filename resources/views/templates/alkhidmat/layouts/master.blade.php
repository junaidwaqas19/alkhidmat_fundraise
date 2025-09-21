<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">


    @include('partials.seo')


    <title>{{$general->sitename(trans($page_title))}}</title>

    <!-- Bootstrap CSS -->

<!-- dashdoard main css -->
    <link rel="stylesheet" href="{{asset($activeTemplateTrue.'/css/main.css')}}">
    <link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous">
    <link rel="stylesheet" href="{{asset($activeTemplateTrue.'/css/bootstrap-fileinput.css')}}">

    <!-- New Template CSS here -->
    <link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/owl.carousel.min.css')}}">
    <link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/animate.css')}}">
    <link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/magnific-popup.css')}}">
    <link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/all.min.css')}}">
    <link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/flaticon.css')}}">
    <link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/font.css')}}">
    <link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/themify-icons.css')}}">
    <link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/metisMenu.css')}}">
    <link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/nice-select.css')}}">
    <link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/slick.css')}}">
    <link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/main.css')}}">
    <!-- /-New Template CSS here -->

    @stack('style-lib')
    @stack('style')

</head>
<body>
{{-- preloder --}}
{{--<div class="preloader">
    <div class="dl">
        <div class="dl__container">
            <div class="dl__corner--top"></div>
            <div class="dl__corner--bottom"></div>
        </div>
        <div class="dl__square"></div>
    </div>
</div>--}}

<!--[if lte IE 9]>
<p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="https://browsehappy.com/">upgrade your browser</a> to improve your experience and security.</p>
<![endif]-->

<!-- Add your site or application content here -->
<!-- preloader -->
<div id="preloader">
    <div class="preloader">
        <span></span>
        <span></span>
    </div>
</div>
<!-- preloader end  -->

<header id="top-menu" class="transparent-head">
    <div class="header-top-area heding-bg pt-15 pb-15 d-none d-lg-block">
        <div class="container custom-container">
            <div class="row align-items-center">
                <div class="col-xl-6 col-lg-6 d-flex">
                    @auth
                        <div class="login-area">
                            <a class="media-link" href="{{ route(auth()->user()->isDonor() ? 'donor.home' :'user.home')}}"><i class="far fa-user-alt"></i> @lang('Dashboard')</a>
                        </div>
                    @endauth
                    @guest
                        <div class="login-area">
                            <a class="media-link" href="{{ route('user.login')}}"><i class="far fa-lock-alt"></i> @lang('Login')</a>
                        </div>
                        <div class="login-area">
                            <a class="media-link" href="{{ route('user.register')}}"><i class="far fa-user-plus"></i> @lang('Registration')</a>
                        </div>
                    @endguest
                    @auth
                        @if(auth()->user()->isManager())
                        <div class="login-area">
                            <a class="media-link" href="{{route('user.fundrise.create')}}"><i class="far fa-bullhorn"></i> @lang('Start a Campaign')</a>
                        </div>
                            @endif
                    @endauth
                </div>
                <div class="col-xl-6 col-lg-6 d-flex justify-content-end">
                    <div class="top-right-nav">
                        <ul>
                            {{--@foreach($icon as $ic)
                                <li><a href="{{$ic->data_values->url}}"><?= $ic->data_values->icon ?></a></li>
                            @endforeach--}}
                            <li><a href="https://facebook.com/alkhidmat.org" data-toggle="tooltip" data-placement="bottom" title="Facebook"><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href="https://twitter.com/AlkhidmatOrg" data-toggle="tooltip" data-placement="bottom" title="Twitter"><i class="fab fa-twitter"></i></a></li>
                            <li><a href="https://youtube.com/user/TheAlkhidmat" data-toggle="tooltip" data-placement="bottom" title="YouTube"><i class="fab fa-youtube"></i></a></li>
                            <li><a href="https://instagram.com/alkhidmatfoundationpakistan/" data-toggle="tooltip" data-placement="bottom" title="Instagram"><i class="fab fa-instagram"></i></a></li>
                            <li><a href="https://flickr.com/photos/al-khidmat/" data-toggle="tooltip" data-placement="bottom" title="Flickr"><i class="fab fa-flickr"></i></a></li>
                            <li><a href="https://pk.linkedin.com/company/alkhidmat-foundation-pakistan" data-toggle="tooltip" data-placement="bottom" title="Linkedin"><i class="fab fa-linkedin-in"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="main-header-area">
        <div class="container custom-container">
            <div class="row align-items-center justify-content-between">
                <div class="col-xl-3 col-lg-3 col-md-6 col-6">
                    <div class="logo">
                        <a class="logo-img" href="{{route('home')}}"><img src="{{ get_Image(imagePath()['logoIcon']['path'] .'/logo.png') }}" alt=""></a>
                    </div>
                </div>
                <div class="col-xl-9 col-lg-9 d-none d-lg-block text-lg-right text-xl-right d-none d-lg-block">
                    <div class="main-menu">
                        <nav id="navbarSupportedContent">
                            <ul>
                                @guest

                                @endguest
                                @auth
                                    @if(auth()->user()->isManager())

                            @endif
                            @if(auth()->user()->isDonor())

                            @endif
                            @endauth
                            @guest


                                @endguest
                                {{--<li><a href="{{route('user.campaigns')}}">@lang('Campaigns')</a>
                                <li><a href="{{route('volunteer.list')}}">@lang('Volunteers')</a></li>
                                <li><a href="{{route('blog.post.index')}}">@lang('Blog Post')</a></li>--}}
                                </ul>
                        </nav>
                    </div>
                </div>
                <div class="hamburger-menu text-right d-lg-block d-xl-none">
                    <a href="javascript:void(0);">
                        <i class="far fa-bars"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>

@include($activeTemplate.'sections.breadcumb')




@yield('content')



@include($activeTemplate.'sections.footer')


<!-- Optional JavaScript -->



<!-- New Template JS -->
<script src="{{asset($activeTemplateTrue.'js/vendor/modernizr-3.5.0.min.js')}}"></script>
<script src="{{asset($activeTemplateTrue.'js/vendor/jquery-1.12.4.min.js')}}"></script>
<script src="{{asset($activeTemplateTrue.'js/popper.min.js')}}"></script>
<script src="{{asset($activeTemplateTrue.'js/bootstrap.min.js')}}"></script>
<script src="{{asset($activeTemplateTrue.'js/owl.carousel.min.js')}}"></script>
<script src="{{asset($activeTemplateTrue.'js/isotope.pkgd.min.js')}}"></script>
<script src="{{asset($activeTemplateTrue.'js/slick.min.js')}}"></script>
<script src="{{asset($activeTemplateTrue.'js/jquery.meanmenu.min.js')}}"></script>
<script src="{{asset($activeTemplateTrue.'js/metisMenu.min.js')}}"></script>
<script src="{{asset($activeTemplateTrue.'js/jquery.nice-select.js')}}"></script>
<script src="{{asset($activeTemplateTrue.'js/ajax-form.js')}}"></script>
<script src="{{asset($activeTemplateTrue.'js/wow.min.js')}}"></script>
<script src="{{asset($activeTemplateTrue.'js/jquery.counterup.min.js')}}"></script>
<script src="{{asset($activeTemplateTrue.'js/waypoints.min.js')}}"></script>
<script src="{{asset($activeTemplateTrue.'js/jquery.scrollUp.min.js')}}"></script>
<script src="{{asset($activeTemplateTrue.'js/imagesloaded.pkgd.min.js')}}"></script>
<script src="{{asset($activeTemplateTrue.'js/jquery.magnific-popup.min.js')}}"></script>
<script src="{{asset($activeTemplateTrue.'js/jquery.easypiechart.js')}}"></script>
<script src="{{asset($activeTemplateTrue.'js/tilt.jquery.js')}}"></script>
<script src="{{asset($activeTemplateTrue.'js/plugins.js')}}"></script>
<script src="{{asset($activeTemplateTrue.'js/nicEdit.js') }}"></script>
<script src="{{asset($activeTemplateTrue.'js/main.js')}}"></script>
<!-- /-New Template JS -->


@stack('script-lib')
@include($activeTemplate . 'partials.notify')
@stack('script')

<script>
    (function($,document){
        'use strict';
        $('#language').on("change", function () {
            window.location.href = "{{url('/')}}/change/" + $(this).val();
        });
    })(jQuery, document);
</script>

@php
    echo analytics();
@endphp


</body>
</html>
