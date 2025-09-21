@extends($activeTemplate.'layouts.frontend')
@php
    $data = getContent('campaign.content',true);

@endphp

@section('content')
    <!--events-area start-->
    <section class="events-area pt-130 pb-45">
        <div class="container">
            <div class="row">
                @each(activeTemplate() . 'regions.single.index', $regions, 'region', activeTemplate() . 'regions.empty')


            </div>
        </div>
    </section>
    <!--events-area end-->

@endsection
