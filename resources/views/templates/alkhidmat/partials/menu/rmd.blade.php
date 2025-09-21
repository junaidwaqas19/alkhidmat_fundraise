<li><a href="{{route('home')}}">@lang('Home')</a></li>
<li><a href="{{route('user.about')}}">@lang('About')</a></li>
<li><a href="{{route('campaigns')}}">Withdrawals <i class="far fa-chevron-down"></i></a>
    <ul class="submenu">

        <li><a class="dropdown-item"
               href="{{route('rmd.withdraw.all')}}">@lang('All')</a></li>
        <li>

        <li><a class="dropdown-item"
               href="{{route('rmd.withdraw.approved')}}">@lang('Approved')</a></li>
        <li>
        <li><a class="dropdown-item"
               href="{{route('rmd.withdraw.processing')}}">@lang('Processing')</a></li>
        <li>
        <li><a class="dropdown-item"
               href="{{route('rmd.withdraw.completed')}}">@lang('Completed')</a></li>
        <li>
    </ul>
</li>

{{--<li class="mr-0">
    <div class="quote-btn">
        <a href="{{ route('category.campaigns',['name' => 'emergency']) }}" class="theme_btn theme_btn_bg">Emergency Appeals</a>
    </div>
</li>--}}
<li  class="user-nav"><a href="{{ route('rmd.home') }}"> <i class="fa fa-user mr-2"></i>{{ @Auth::user()->fullname }}</a>
    <ul class="submenu">
        <li><a class="dropdown-item" href="{{ route('rmd.change-password') }}">
                @lang('Change Password')
            </a></li>
        <li><a class="dropdown-item" href="{{ route('rmd.profile-setting') }}">
                @lang('Profile Setting')
            </a></li>
        <li><a class="dropdown-item" href="{{ route('user.logout') }}">
                {{ __('Logout') }}
            </a></li>
    </ul>

</li>

