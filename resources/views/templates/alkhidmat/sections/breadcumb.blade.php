@php
    $data = getContent('breadcumb.content',true);
    $texture = getContent('breadcumb.element',true);

@endphp
<!-- inner-page-hero start -->
{{--<section class="inner-page-hero bg_img" data-background="{{get_image('assets/images/frontend/breadcumb/'.@$data->data_values->image)}}">
    <div class="bottom-shape"><img src="{{asset($activeTemplateTrue.'images/top-shape.png')}}" alt="@lang('image')">
    </div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 text-center">
                <h2 class="page-title">{{__($page_title)}}</h2>
                <ul class="page-list justify-content-center">
                    <li><a href="{{route('user.home')}}">@lang('Home')</a></li>
                    <li class="active">{{__($page_title)}}</li>
                </ul>
            </div>
        </div>
    </div>
</section>--}}
<!-- inner-page-hero end -->

<!--page-title-area start-->
<section class="page-title-area"
         style="background-image:url({{get_image('assets/images/frontend/breadcumb/'.@$data->data_values->image)}});">
    <div class="right-border-shape">
        <img src="{{get_image('assets/img/shape/02.png')}}" alt="">
    </div>
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="page-title-wrapper">
                    <h1 class="page-title wow fadeInUp2 animated" data-wow-delay='.1s'>{{__($page_title)}}</h1>
                </div>
            </div>
        </div>
    </div>
</section>
<!--page-title-area area-->
