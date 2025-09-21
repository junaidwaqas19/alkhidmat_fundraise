@php
    $deadline = new \Carbon\Carbon($campaign->deadline);
    $difference = $deadline->diffForHumans(null,true);
@endphp
<div class="col-xl-4 col-lg-4 col-md-6">
    <div class="projects projects-02 white-bg mb-30 wow fadeInUp2 animated" data-wow-delay='.1s'>
        <div class="projects__thumb pos-rel">
            <img src="{{ asset(imagePath()['campaign']['path'] . '/' . $campaign->image) }}" alt="">
            <a href="{{ route('category.campaigns',['name' => $campaign->category->name]) }}" class="projects-tag">{{ $campaign->category->name }}</a>
        </div>
        <div class="projects__content">
            <h5><a href="{{ route('user.campaign.details', ['slug' => $campaign->slug, 'id' => $campaign->id]) }}">{{ $campaign->short_title }}</a></h5>
            <div class="skill mb-30">
                <p class="mb-4">Raised <span>{{ $general->cur_sym }} {{ getAmount($campaign->donation->where('payment_status', 1)->sum('donation')) }}</span></p>
                <div class="progress">
                    <div class="progress-bar" style="width: <?php echo e($campaign->percent); ?>%" role="progressbar" aria-valuenow="{{ $campaign->percent }}"
                         aria-valuemin="0" aria-valuemax="{{ $campaign->percent }}">
                        <h5 style="left: calc(<?php echo e($campaign->percent); ?>% - 35px)">{{ number_format($campaign->percent > 100 ? '100' : $campaign->percent, 2) }}%</h5>
                    </div>
                </div>
            </div>
            <div class="projects__content--manager">
                <ul class="project-manager">
                    <li class="d-block">
                        <a href="{{ route('region.campaigns',['id'=>$campaign->region->id,'slug'=>$campaign->region->slug]) }}"><span>{{ $campaign->region->name }}</span></a>
                    </li>
                    <li class="d-block f-left">
                        <a href="{{ route('region.user.campaigns',['username'=>$campaign->user->username,'user_id'=>$campaign->user_id,'region_id'=>$campaign->region_id,'region_slug'=>$campaign->region->slug]) }}"><span>{{ $campaign->user->fullname }}</span></a>
                    </li>
                    <li class="d-block  f-right">
                        <p class="time"><i class="far fa-clock"></i> {{ $difference }} Left</p>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
