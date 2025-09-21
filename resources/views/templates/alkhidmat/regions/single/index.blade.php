<div class="col-xl-4 col-lg-4 col-md-6">
    <div class="events mb-85 wow fadeInUp2 animated" data-wow-delay=".1s">
        <a href="{{ route('region.campaigns',['slug' => $region->slug,'id' => $region->id]) }}">
            <span class="events_tag">{{ $region->name }}</span>
            <div class="events__img pos-rel">
                <img class="block-one" style="-webkit-filter: grayscale(1);" src="{{ get_image(imagePath()['prof']['path'].$region->user->image) }}" alt="{{ $region->name }}">
                <div class="events-back" style="-webkit-filter: grayscale(0);background-image:url({{ asset(imagePath()['region']['path'] . '/' . $region->icon) }});"></div>
            </div>
            <div class="events__content pos-abl">
                {{--<span class="d-block"><i class="far fa-phone"></i> {{ $region->phone }}</span>
                <span class="d-block"><i class="far fa-map-marker-alt"></i> {{ $region->address }}</span>--}}
                <span class="more_btn"><i class="far fa-arrow-right mr-0"></i></span>
            </div>
        </a>
    </div>
</div>
