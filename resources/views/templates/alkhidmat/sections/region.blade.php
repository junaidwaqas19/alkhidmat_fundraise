@php
    $data = getContent('region.content',true);
    $now = Carbon\Carbon::now();

    $regions = Region::where(['mode'=>1])->get();

@endphp
<!-- event section start -->
<section class="pt-150 pb-150 position-relative base--bg">
    <div class="section-img"><img src="{{get_image($activeTemplateTrue.'images/texture-3.jpg')}}" alt="@lang('image')">
    </div>
    <div class="bottom-shape"><img src="{{asset($activeTemplateTrue.'images/top-shape.png')}}" alt="@lang('image')">
    </div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-5 col-lg-8">
                <a href="{{route('region.campaigns',['slug' => $region->slug, 'id' => $region->id])}}"
                   class="item-link">
                <div class="section-header text-center">
                    <h2 class="section-title text-white">{{__($data->data_values->name)}}</h2>
                    <p class="text-white">{{__($data->data_values->description)}}</p>
                </div>
                </a>
            </div>
        </div><!-- row end -->

    </div>
</section>
<!-- event section end -->


@push('script')
    <script>

    </script>
@endpush


@push('style')

    <style>

        .btn--primary {
            background: #ffffff;
            margin-left: 50%;
            transform: translate(-50%, 30%);
        }

        h4.title {
            min-height: 60px;
        }

        .day {
            width: 50px;
            height: 50px;
            border: 2px dashed mediumseagreen;
            border-radius: 50%;
            margin-right: 4px;
            text-align: center;
            font-weight: bolder;
            color: mediumseagreen;
        }

        .hour {
            width: 50px;
            height: 50px;
            border: 2px dashed mediumseagreen;
            border-radius: 50%;
            margin-right: 4px;
            text-align: center;
            font-weight: bolder;
            color: mediumseagreen;
        }

        .minute {
            width: 50px;
            height: 50px;
            border: 2px dashed mediumseagreen;
            border-radius: 50%;
            margin-right: 4px;
            text-align: center;
            font-weight: bolder;
            color: mediumseagreen;
        }

        .sec {
            width: 50px;
            height: 50px;
            border: 2px dashed mediumseagreen;
            border-radius: 50%;
            margin-right: 4px;
            text-align: center;
            font-weight: bolder;
            color: mediumseagreen;
        }

        .days-left > span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
    </style>

@endpush
