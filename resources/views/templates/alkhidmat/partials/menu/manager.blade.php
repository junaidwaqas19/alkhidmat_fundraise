
<li><a href="javascript:void(0)">@lang('General Donations') <i class="far fa-chevron-down"></i></a>
    <ul class="submenu">
        <li><a class="dropdown-item"
               href="{{route('user.general_donation.program.index')}}">@lang('Programs')</a></li>
        <li><a class="dropdown-item"
               href="{{route('user.general_donation.logs')}}">@lang('Logs')</a></li>
    </ul>
</li>
<li><a href="javascript:void(0)">@lang('Campaign') <i class="far fa-chevron-down"></i></a>
    <ul class="submenu">
        <li><a class="dropdown-item"
               href="{{route('user.fundrise.all')}}">@lang('All Campaigns')</a></li>
        <li><a class="dropdown-item"
               href="{{route('user.fundrise.create')}}">@lang('Create Campaign')</a></li>
        <li><a class="dropdown-item"
               href="{{route('user.fundrise.approved')}}">@lang('Approved Campaign')</a></li>
        <li><a class="dropdown-item"
               href="{{route('user.fundrise.paused')}}">@lang('Paused Campaign')</a></li>
        <li><a class="dropdown-item"
               href="{{route('user.fundrise.pending')}}">@lang('Pending Campaign')</a></li>
        <li><a class="dropdown-item"
               href="{{route('user.fundrise.rejected')}}">@lang('Unapproved Campaign')</a></li>
        <li><a class="dropdown-item"
               href="{{route('user.fundrise.complete')}}">@lang('Completed Campaign')</a></li>
    </ul>
</li>
{{--<li><a href="#0">@lang('Ticket')</a> <i class="far fa-chevron-down"></i>
    <ul class="submenu">
        <li><a class="dropdown-item" href="{{route('ticket.open')}}">@lang('Create New')</a></li>
        <li><a class="dropdown-item" href="{{route('ticket')}}">@lang('My Ticket')</a></li>
    </ul>
</li>--}}
<li>
    <a href="{{ route('user.donation.log') }}">@lang('Donations Log')</a>
</li>
<li>
    <a href="{{ route('user.withdraw.history.all') }}">@lang('Withdraw Log')</a>
</li>
<?php
/*
<li><a href="#0">@lang('Withdraw Money')</a> <i class="far fa-chevron-down"></i>
    <ul class="submenu">
        <li><a class="dropdown-item"
               href="{{route('user.withdraw')}}">@lang('Withdraw Money')</a></li>
        <li><a class="dropdown-item"
               href="{{route('user.withdraw.history')}}">@lang('Withdraw Log')</a></li>
    </ul>
</li>
*/
?>

{{--<li><a href="{{route('blog.post.index')}}">@lang('Blog')</a></li>--}}
<li class="user-nav"><a href="{{ route('user.home') }}"> <i class="fa fa-user mr-2"></i>{{ @Auth::user()->fullname }}</a>
    <ul class="submenu">
        <li><a class="dropdown-item" href="{{ route('user.change-password') }}">
                @lang('Change Password')
            </a></li>
        <li><a class="dropdown-item" href="{{ route('user.profile-setting') }}">
                @lang('Profile Setting')
            </a>
        </li>
        <li><a class="dropdown-item" href="{{ route('user.withdraw.settings') }}">
                @lang('Withdraw Setting')
            </a>
        </li>

        <li><a class="dropdown-item" href="{{ route('user.support.ticket') }}">
            @lang('Support Ticket')
            </a>
        </li>
        {{--<li><a class="dropdown-item" href="{{ route('user.twofactor') }}">
                @lang('2FA Setting')
            </a></li>--}}
        <li><a class="dropdown-item" href="{{ route('user.logout') }}">
                {{ __('Logout') }}
            </a></li>
    </ul>
</li>
