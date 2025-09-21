<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    @include('partials.seo')
    <title>{{$general->sitename(trans($page_title))}}</title>
    <meta name="title" content="">
    <meta name="description" content="AlKhidmat is an organization that provides donations to helpless children, women, and poor people in order for them to become self-sufficient. AlKhidmat’s humanitarian projects are committed to helping around the world.">
    <meta name="keywords" content="">
    <meta name="copyright" content="Alkhidmat Foundation Pakistan.">
    <meta name="language" content="EN">
    <meta name="robots" content="index,follow">
    <meta name="Classification" content="Organization">
    <meta name="author" content="AlKhidmat, info@alkhidmat.org">
    <meta name="designer" content="Omer Shahzad">
    <meta name="reply-to" content="info@alkhidmat.org">
    <meta name="owner" content="AlKhidmat">
    <meta name="url" content="https://alkhidmat.org/">
    <meta name="identifier-URL" content="https://alkhidmat.org/">
    <meta name="directory" content="submission">
    <meta name="p:domain_verify" content="" />
    <meta name="google-site-verification" content="" />
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <!-- Mobile Specific Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <link rel="icon" type="image/png" href="{{get_image('assets/images/logoIcon/favicon.png')}}" sizes="16x16">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap">
    <!-- New Template CSS here -->
    <link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/line-awesome.min.css')}}">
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

<!-- New Header start -->
<header id="top-menu" class="transparent-head">
    <div class="header-top-area heding-bg pt-15 pb-15 d-none d-lg-block">
        <div class="container custom-container">
            <div class="row align-items-center">
                <div class="col-xl-6 col-lg-6 d-flex">
                    @guest
                        <div class="login-area">
                            <a class="media-link" href="{{ route('user.login')}}"><i class="far fa-lock-alt"></i> @lang('Login')</a>
                        </div>
                        <div class="login-area">
                            <a class="media-link" href="{{ route('user.register')}}"><i class="far fa-user-plus"></i> @lang('Registration')</a>
                        </div>
                    @endguest
                </div>
                <div class="col-xl-6 col-lg-6 d-flex justify-content-end">
                    <div class="top-right-nav">
                        <ul>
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
                                    @include($activeTemplate.'partials.menu.guest')
                                @endguest
                                @auth
                                    @include($activeTemplate.'partials.menu.' . auth()->user()->type)
                                @endauth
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
<!-- New Header end -->

<!-- side-mobile-menu start -->
<aside class="slide-bar">
    <div class="close-mobile-menu">
        <a href="javascript:void(0);"><i class="fas fa-times"></i></a>
    </div>
    <nav class="side-mobile-menu">
        <ul id="mobile-menu-active">
            <li><a href="{{route('home')}}">@lang('Home')</a></li>
            <li><a href="{{route('user.about')}}">@lang('About')</a></li>
            <li><a href="#">Projects <i class="far fa-chevron-down"></i></a>
                <ul class="submenu">
                    @foreach($allCategories as $localCategory)
                        <li><a href="{{ route('category.campaigns',['name' => strtolower($localCategory->name)]) }}">{{ $localCategory->name }}</a></li>
                    @endforeach
                </ul>
            </li>
            <li><a href="{{ route('regions') }}">Regions</a></li>
            <li><a href="{{route('blog.post.index')}}">@lang('Blog')</a></li>
            @guest
                <li><a href="{{route('contact')}}">@lang('Contact')</a></li>
            @endguest
            <li class="mr-0">
                <div class="quote-btn">
                    <a href="{{ route('category.campaigns',['name' => 'emergency']) }}" class="theme_btn theme_btn_bg">Emergency Appeals</a>
                </div>
            </li>

            <li  class="user-nav"><a href="{{ route('blogger.home') }}"> <i class="fa fa-user mr-2"></i>{{ @Auth::user()->fullname }}</a>
                <ul class="submenu">
                    <li><a class="dropdown-item" href="{{ route('blogger.change-password') }}">
                            @lang('Change Password')
                        </a></li>
                    <li><a class="dropdown-item" href="{{ route('blogger.profile-setting') }}">
                            @lang('Profile Setting')
                        </a></li>
                    <li><a class="dropdown-item" href="{{ route('blogger.blog.index') }}">
                            @lang('My Posts')
                        </a></li>
                    <li><a class="dropdown-item" href="{{ route('user.logout') }}">
                            {{ __('Logout') }}
                        </a></li>
                </ul>

            </li>
        </ul>
    </nav>
</aside>
<div class="body-overlay"></div>
<!-- side-mobile-menu end -->

<main>
    @if(request()->is('/'))

    @else
        @include($activeTemplate.'sections.breadcumb')
        @stack('breadcrumb-plugins')
    @endif

    @yield('content')
</main>

@include($activeTemplate.'sections.footer')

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

@stack('script')

@include('partials.analytics')
@include($activeTemplate.'partials.notify')

<script>
    'use strict';
    $('#languageSelection').on("change", function () {
        window.location.href = "{{url('/')}}/change/" + $(this).val();
    });
</script>

@php
    echo analytics();
@endphp
@include($activeTemplate . 'partials.reviews')
</body>
</html>
