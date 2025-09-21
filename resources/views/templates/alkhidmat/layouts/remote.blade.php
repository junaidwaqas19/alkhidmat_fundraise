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
    {{-- <link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/line-awesome.min.css')}}" --}}
    <link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/bootstrap.min.css')}}">
    <!--{{-- <link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/owl.carousel.min.css')}}">-->
    <!--<link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/animate.css')}}">-->
    <!--<link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/magnific-popup.css')}}"> --}}-->
    <link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/all.min.css')}}">
    <!--{{-- <link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/flaticon.css')}}">-->
    <link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/font.css')}}">
    <!--<link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/themify-icons.css')}}">-->
    <!--<link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/metisMenu.css')}}">-->
    <!--<link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/nice-select.css')}}">-->
    <!--<link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/slick.css')}}"> --}}-->
    <link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/main.css')}}">
    <!-- /-New Template CSS here -->

    @stack('style-lib')
    @stack('style')
</head>
<body>
<main>
    @yield('content')
</main>

<!-- New Template JS -->
<!--{{-- <script src="{{asset($activeTemplateTrue.'js/vendor/modernizr-3.5.0.min.js')}}"></script>-->
<!--<script src="{{asset($activeTemplateTrue.'js/vendor/jquery-1.12.4.min.js')}}"></script>-->
<script src="{{asset($activeTemplateTrue.'js/popper.min.js')}}"></script>
<script src="{{asset($activeTemplateTrue.'js/bootstrap.min.js')}}"></script>
<!--<script src="{{asset($activeTemplateTrue.'js/owl.carousel.min.js')}}"></script>-->
<!--<script src="{{asset($activeTemplateTrue.'js/isotope.pkgd.min.js')}}"></script>-->
<!--<script src="{{asset($activeTemplateTrue.'js/slick.min.js')}}"></script>-->
<!--<script src="{{asset($activeTemplateTrue.'js/jquery.meanmenu.min.js')}}"></script>-->
<!--<script src="{{asset($activeTemplateTrue.'js/metisMenu.min.js')}}"></script>-->
<!--<script src="{{asset($activeTemplateTrue.'js/jquery.nice-select.js')}}"></script>-->
<script src="{{asset($activeTemplateTrue.'js/ajax-form.js')}}"></script>-->
<!--<script src="{{asset($activeTemplateTrue.'js/wow.min.js')}}"></script>-->
<!--<script src="{{asset($activeTemplateTrue.'js/jquery.counterup.min.js')}}"></script>-->
<!--<script src="{{asset($activeTemplateTrue.'js/waypoints.min.js')}}"></script>-->
<!--<script src="{{asset($activeTemplateTrue.'js/jquery.scrollUp.min.js')}}"></script>-->
<!--<script src="{{asset($activeTemplateTrue.'js/imagesloaded.pkgd.min.js')}}"></script>-->
<!--<script src="{{asset($activeTemplateTrue.'js/jquery.magnific-popup.min.js')}}"></script>-->
<!--<script src="{{asset($activeTemplateTrue.'js/jquery.easypiechart.js')}}"></script>-->
<!--<script src="{{asset($activeTemplateTrue.'js/tilt.jquery.js')}}"></script>-->
<!--<script src="{{asset($activeTemplateTrue.'js/plugins.js')}}"></script>-->
<!--<script src="{{asset($activeTemplateTrue.'js/nicEdit.js') }}"></script>-->
<!--<script src="{{asset($activeTemplateTrue.'js/main.js')}}"></script> --}}-->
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
