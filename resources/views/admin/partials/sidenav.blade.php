<div class="sidebar {{ sidebarVariation()['selector'] }} {{ sidebarVariation()['sidebar'] }} overlay--primary">
    <button class="res-sidebar-close-btn"><i class="las la-times"></i></button>
    <div class="sidebar__inner">
        <div class="sidebar__logo">
            <a href="{{route('admin.dashboard')}}" class="sidebar__main-logo"><img
                    src="{{getImage(imagePath()['logoIcon']['path'] .'/logo.png')}}" alt="image"></a>
            <a href="{{route('admin.dashboard')}}" class="sidebar__logo-shape"><img
                    src="{{getImage(imagePath()['logoIcon']['path'] .'/favicon.png')}}" alt="image"></a>
            <button type="button" class="navbar__expand"></button>
        </div>

        <div class="sidebar__menu-wrapper" id="sidebar__menuWrapper">
            <ul class="sidebar__menu">
                <li class="sidebar-menu-item {{menuActive('admin.dashboard')}}">
                    <a href="{{route('admin.dashboard')}}" class="nav-link ">
                       <i class="menu-icon las la-home"></i>
                        <span class="menu-title">@lang('Dashboard')</span>
                    </a>
                </li>
                {{--<li class="sidebar-menu-item {{menuActive('admin.volunteer')}}">
                    <a href="{{route('admin.volunteer')}}" class="nav-link ">
                        <i class="menu-icon las la-hands-helping"></i>
                        <span class="menu-title">@lang('Manage Volunteer')</span>

                        @if($pending_volunteer > 0)
                            <span class="menu-badge pill bg--primary ml-auto">
                               {{$pending_volunteer}}
                            </span>
                        @endif
                    </a>
                </li>--}}
                <!-- Donors menu start -->
                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)" class="{{menuActive('admin.donors*',3)}}">
                        <i class="menu-icon fas fa-hand-holding-usd"></i>
                        <span class="menu-title">@lang('Manage Donors')</span>

                        @if($banned_donors_count > 0 || $email_unverified_donors_count > 0 || $sms_unverified_donors_count > 0)
                            <span class="menu-badge pill bg--primary ml-auto">
                                <i class="fa fa-exclamation"></i>
                            </span>
                        @endif
                    </a>
                    <div class="sidebar-submenu {{menuActive('admin.donors*',2)}} ">
                        <ul>
                            <li class="sidebar-menu-item {{menuActive('admin.donors.all')}} ">
                                <a href="{{route('admin.donors.all')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('All Donors')</span>
                                </a>
                            </li>

                            <li class="sidebar-menu-item {{menuActive('admin.donors.active')}} ">
                                <a href="{{route('admin.donors.active')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Active Donors')</span>
                                </a>
                            </li>

                            {{--<li class="sidebar-menu-item {{menuActive('admin.donors.banned')}} ">
                                <a href="{{route('admin.donors.banned')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Banned Donors')</span>
                                    @if($banned_donors_count)
                                        <span class="menu-badge pill bg&#45;&#45;primary ml-auto">{{$banned_donors_count}}</span>
                                    @endif
                                </a>
                            </li>--}}

                            {{--<li class="sidebar-menu-item  {{menuActive('admin.donors.emailUnverified')}}">
                                <a href="{{route('admin.donors.emailUnverified')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Email Unverified')</span>

                                    @if($email_unverified_donors_count)
                                        <span
                                            class="menu-badge pill bg--primary ml-auto">{{$email_unverified_donors_count}}</span>
                                    @endif
                                </a>
                            </li>--}}

                            <li class="sidebar-menu-item {{menuActive('admin.donors.smsUnverified')}}">
                                <a href="{{route('admin.donors.smsUnverified')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('SMS Unverified')</span>
                                    @if($sms_unverified_donors_count)
                                        <span
                                            class="menu-badge pill bg--primary ml-auto">{{$sms_unverified_donors_count}}</span>
                                    @endif
                                </a>
                            </li>


                            <li class="sidebar-menu-item {{menuActive('admin.donors.email.all')}}">
                                <a href="{{route('admin.donors.email.all')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Send Email')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{menuActive(['admin.report.donor.login.history','admin.report.donor.login.ipHistory'])}}">
                                <a href="{{route('admin.report.donor.login.history')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Login History')</span>
                                </a>
                            </li>

                        </ul>
                    </div>
                </li>
                <!-- Donors menu end -->

                <!-- Managers menu start -->
                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)" class="{{menuActive('admin.managers*',3)}}">
                        <i class="menu-icon fas fa-users"></i>
                        <span class="menu-title">@lang('Manage Managers')</span>

                        @if($banned_managers_count > 0 || $email_unverified_managers_count > 0 || $sms_unverified_managers_count > 0)
                            <span class="menu-badge pill bg--primary ml-auto">
                                <i class="fa fa-exclamation"></i>
                            </span>
                        @endif
                    </a>
                    <div class="sidebar-submenu {{menuActive('admin.managers*',2)}} ">
                        <ul>
                            <li class="sidebar-menu-item {{menuActive('admin.managers.create')}} ">
                                <a href="{{route('admin.managers.create')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Create Manager')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{menuActive('admin.managers.all')}} ">
                                <a href="{{route('admin.managers.all')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('All Managers')</span>
                                </a>
                            </li>

                            <li class="sidebar-menu-item {{menuActive('admin.managers.active')}} ">
                                <a href="{{route('admin.managers.active')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Active Managers')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{menuActive('admin.managers.banned')}} ">
                                <a href="{{route('admin.managers.banned')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Banned Managers')</span>
                                    @if($banned_managers_count)
                                        <span class="menu-badge pill bg--primary ml-auto">{{$banned_managers_count}}</span>
                                    @endif
                                </a>
                            </li>

                            {{--<li class="sidebar-menu-item  {{menuActive('admin.managers.emailUnverified')}}">
                                <a href="{{route('admin.managers.emailUnverified')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Email Unverified')</span>

                                    @if($email_unverified_managers_count)
                                        <span
                                            class="menu-badge pill bg--primary ml-auto">{{$email_unverified_managers_count}}</span>
                                    @endif
                                </a>
                            </li>

                            <li class="sidebar-menu-item {{menuActive('admin.managers.smsUnverified')}}">
                                <a href="{{route('admin.managers.smsUnverified')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('SMS Unverified')</span>
                                    @if($sms_unverified_managers_count)
                                        <span
                                            class="menu-badge pill bg--primary ml-auto">{{$sms_unverified_managers_count}}</span>
                                    @endif
                                </a>
                            </li>--}}


                            <li class="sidebar-menu-item {{menuActive('admin.managers.email.all')}}">
                                <a href="{{route('admin.managers.email.all')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Send Email')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{menuActive(['admin.report.manager.login.history','admin.report.manager.login.ipHistory'])}}">
                                <a href="{{route('admin.report.manager.login.history')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Login History')</span>
                                </a>
                            </li>

                        </ul>
                    </div>
                </li>
                <!-- Managers menu end -->

                <!-- Bloggers menu start -->
                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)" class="{{menuActive('admin.bloggers*',3)}}">
                        <i class="menu-icon fas fa-user-edit"></i>
                        <span class="menu-title">@lang('Manage Bloggers')</span>

                        @if($banned_bloggers_count > 0 || $email_unverified_bloggers_count > 0 || $sms_unverified_bloggers_count > 0)
                            <span class="menu-badge pill bg--primary ml-auto">
                                <i class="fa fa-exclamation"></i>
                            </span>
                        @endif
                    </a>
                    <div class="sidebar-submenu {{menuActive('admin.bloggers*',2)}} ">
                        <ul>
                            <li class="sidebar-menu-item {{menuActive('admin.bloggers.create')}} ">
                                <a href="{{route('admin.bloggers.create')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Create Blogger')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{menuActive('admin.bloggers.all')}} ">
                                <a href="{{route('admin.bloggers.all')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('All Bloggers')</span>
                                </a>
                            </li>

                            <li class="sidebar-menu-item {{menuActive('admin.bloggers.active')}} ">
                                <a href="{{route('admin.bloggers.active')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Active Bloggers')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{menuActive('admin.bloggers.banned')}} ">
                                <a href="{{route('admin.bloggers.banned')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Banned Bloggers')</span>
                                    @if($banned_bloggers_count)
                                        <span class="menu-badge pill bg--primary ml-auto">{{$banned_bloggers_count}}</span>
                                    @endif
                                </a>
                            </li>

                            <li class="sidebar-menu-item  {{menuActive('admin.bloggers.emailUnverified')}}">
                                <a href="{{route('admin.bloggers.emailUnverified')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Email Unverified')</span>

                                    @if($email_unverified_bloggers_count)
                                        <span
                                            class="menu-badge pill bg--primary ml-auto">{{$email_unverified_bloggers_count}}</span>
                                    @endif
                                </a>
                            </li>

                            <li class="sidebar-menu-item {{menuActive('admin.bloggers.smsUnverified')}}">
                                <a href="{{route('admin.bloggers.smsUnverified')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('SMS Unverified')</span>
                                    @if($sms_unverified_bloggers_count)
                                        <span
                                            class="menu-badge pill bg--primary ml-auto">{{$sms_unverified_bloggers_count}}</span>
                                    @endif
                                </a>
                            </li>


                            <li class="sidebar-menu-item {{menuActive('admin.bloggers.email.all')}}">
                                <a href="{{route('admin.bloggers.email.all')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Send Email')</span>
                                </a>
                            </li>

                            <li class="sidebar-menu-item {{menuActive(['admin.report.blogger.login.history','admin.report.blogger.login.ipHistory'])}}">
                                <a href="{{route('admin.report.blogger.login.history')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Login History')</span>
                                </a>
                            </li>

                        </ul>
                    </div>
                </li>
                <!-- Bloggers menu end -->

                <!-- Rmds menu start -->
                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)" class="{{menuActive('admin.rmds*',3)}}">
                        <i class="menu-icon fas fa-user-edit"></i>
                        <span class="menu-title">@lang('Manage RMDs')</span>

                        @if($banned_rmds_count > 0 || $email_unverified_rmds_count > 0 || $sms_unverified_rmds_count > 0)
                            <span class="menu-badge pill bg--primary ml-auto">
                                <i class="fa fa-exclamation"></i>
                            </span>
                        @endif
                    </a>
                    <div class="sidebar-submenu {{menuActive('admin.rmds*',2)}} ">
                        <ul>
                            <li class="sidebar-menu-item {{menuActive('admin.rmds.create')}} ">
                                <a href="{{route('admin.rmds.create')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Create RMD')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{menuActive('admin.rmds.all')}} ">
                                <a href="{{route('admin.rmds.all')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('All RMDs')</span>
                                </a>
                            </li>

                            <li class="sidebar-menu-item {{menuActive('admin.rmds.active')}} ">
                                <a href="{{route('admin.rmds.active')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Active RMDs')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{menuActive('admin.rmds.banned')}} ">
                                <a href="{{route('admin.rmds.banned')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Banned RMDs')</span>
                                    @if($banned_rmds_count)
                                        <span class="menu-badge pill bg--primary ml-auto">{{$banned_rmds_count}}</span>
                                    @endif
                                </a>
                            </li>

                            <li class="sidebar-menu-item  {{menuActive('admin.rmds.emailUnverified')}}">
                                <a href="{{route('admin.rmds.emailUnverified')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Email Unverified')</span>

                                    @if($email_unverified_rmds_count)
                                        <span
                                            class="menu-badge pill bg--primary ml-auto">{{$email_unverified_rmds_count}}</span>
                                    @endif
                                </a>
                            </li>

                            <li class="sidebar-menu-item {{menuActive('admin.rmds.smsUnverified')}}">
                                <a href="{{route('admin.rmds.smsUnverified')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('SMS Unverified')</span>
                                    @if($sms_unverified_rmds_count)
                                        <span
                                            class="menu-badge pill bg--primary ml-auto">{{$sms_unverified_rmds_count}}</span>
                                    @endif
                                </a>
                            </li>


                            <li class="sidebar-menu-item {{menuActive('admin.rmds.email.all')}}">
                                <a href="{{route('admin.rmds.email.all')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Send Email')</span>
                                </a>
                            </li>

                        </ul>
                    </div>
                </li>
                <!-- Rmds menu end -->

                  <li class="sidebar-menu-item  {{menuActive('admin.category')}}">
                    <a href="{{route('admin.category')}}" class="nav-link"
                       data-default-url="{{ route('admin.category') }}">
                        <i class="menu-icon las la-list"></i>
                        <span class="menu-title">@lang('Category')</span>
                            @if($inactive_category)
                                <span class="menu-badge pill bg--primary ml-auto">{{$inactive_category}}</span>
                            @endif
                    </a>
                </li>
                <li class="sidebar-menu-item  {{menuActive('admin.region')}}">
                    <a href="{{route('admin.region')}}" class="nav-link"
                       data-default-url="{{ route('admin.region') }}">
                        <i class="menu-icon fas fa-globe-asia"></i>
                        <span class="menu-title">@lang('Region')</span>
                        @if($inactive_region)
                            <span class="menu-badge pill bg--primary ml-auto">{{$inactive_region}}</span>
                        @endif
                    </a>
                </li>



                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)" class="{{menuActive('admin.fundrise*',3)}}">
                        <i class="menu-icon fas fa-bullhorn"></i>
                        <span class="menu-title">@lang('Campaign') </span>

                         @if($pending_campaigns > 0)
                            <span class="menu-badge pill bg--primary ml-auto">
                                <i class="fa fa-exclamation"></i>
                            </span>
                        @endif

                    </a>
                    <div class="sidebar-submenu {{menuActive('admin.fundrise*',2)}} ">
                        <ul>
                            <li class="sidebar-menu-item {{menuActive(['admin.fundrise.create'])}}">
                                <a href="{{route('admin.fundrise.create')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Create Campaign')</span>
                                </a>
                            </li>
                            {{--<li class="sidebar-menu-item {{menuActive(['admin.fundrise'])}}">
                                <a href="{{route('admin.fundrise')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('New Campaigns')</span>
                                    @if($pending_campaigns)
                                        <span class="menu-badge pill bg--primary ml-auto">{{$pending_campaigns}}</span>
                                    @endif
                                </a>
                            </li>--}}


                            <li class="sidebar-menu-item {{menuActive(['admin.fundrise.success'])}}">
                                <a href="{{route('admin.fundrise.success')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Completed Campaign')</span>
                                </a>
                            </li>

                            <li class="sidebar-menu-item {{menuActive(['admin.fundrise.approved'])}}">
                                <a href="{{route('admin.fundrise.approved')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Running Campaign')</span>
                                </a>
                            </li>

                            <li class="sidebar-menu-item {{menuActive(['admin.fundrise.pending'])}}">
                                <a href="{{route('admin.fundrise.pending')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Pending Campaign')</span>
                                    @if($pending_campaigns)
                                        <span class="menu-badge pill bg--primary ml-auto">{{$pending_campaigns}}</span>
                                    @endif
                                </a>
                            </li>

                            <li class="sidebar-menu-item {{menuActive(['admin.fundrise.rejected'])}}">
                                <a href="{{route('admin.fundrise.rejected')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Unapproved Campaign')</span>
                                </a>
                            </li>

                            {{--<li class="sidebar-menu-item {{menuActive(['admin.fundrise.request'])}}">
                                <a href="{{route('admin.fundrise.request')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Campaign Update')</span>
                                    @if($update_fund_request)
                                        <span class="menu-badge pill bg--primary ml-auto">{{$update_fund_request}}</span>
                                    @endif
                                </a>
                            </li>

                            <li class="sidebar-menu-item {{menuActive(['admin.fundrise.review'])}}">
                                <a href="{{route('admin.fundrise.review')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Campaign Review')</span>
                                    @if($campaign_review > 0)
                                        <span class="menu-badge pill bg--primary ml-auto">{{$campaign_review}}</span>
                                    @endif
                                </a>
                            </li>--}}

                        </ul>
                    </div>
                </li>


                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)" class="{{menuActive('admin.blog.*',3)}}">
                        <i class="menu-icon la la-blog"></i>
                        <span class="menu-title">@lang('Blog Posts') </span>
                        @if($blog_pending > 0)
                            <span class="menu-badge pill bg--primary ml-auto">
                                <i class="fa fa-exclamation"></i>
                            </span>
                        @endif
                    </a>

                    <div class="sidebar-submenu {{menuActive('admin.blog.*',2)}} ">
                        <ul>
                            <li class="sidebar-menu-item  {{menuActive('admin.blog.category')}}">
                                <a href="{{route('admin.blog.category')}}" class="nav-link"
                                   data-default-url="{{ route('admin.blog.category') }}">
                                    <i class="menu-icon las la-list"></i>
                                    <span class="menu-title">@lang('Category')</span>
                                    @if($inactive_blog_category)
                                        <span class="menu-badge pill bg--primary ml-auto">{{$inactive_blog_category}}</span>
                                    @endif
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{menuActive(['admin.blog.posts.all'])}}">
                                <a href="{{route('admin.blog.posts.all')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('All Posts')</span>

                                </a>
                            </li>
                            <li class="sidebar-menu-item {{menuActive(['admin.blog.posts.approved'])}}">
                                <a href="{{route('admin.blog.posts.approved')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Approved Posts')</span>

                                </a>
                            </li>
                            <li class="sidebar-menu-item {{menuActive(['admin.blog.posts.pending'])}}">
                                <a href="{{route('admin.blog.posts.pending')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Pending Posts')</span>

                                </a>
                            </li>
                            <li class="sidebar-menu-item {{menuActive(['admin.blog.posts.rejected'])}}">
                                <a href="{{route('admin.blog.posts.rejected')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Rejected Posts')</span>

                                </a>
                            </li>


                            <li class="sidebar-menu-item {{menuActive(['admin.blog.post.create'])}}">
                                <a href="{{route('admin.blog.post.create')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Create Blog Post')</span>

                                </a>
                            </li>

                            {{--<li class="sidebar-menu-item {{menuActive(['admin.blog.post.review'])}}">
                                <a href="{{route('admin.blog.post.review')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Review')</span>
                                    @if($blog_review > 0)
                                        <span class="menu-badge pill bg--primary ml-auto">{{$blog_review}}</span>
                                    @endif
                                </a>
                            </li>--}}
                        </ul>
                    </div>
                </li>
                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)" class="{{menuActive('admin.gateway*',3)}}">
                        <i class="menu-icon las la-credit-card"></i>
                        <span class="menu-title">@lang('Payment Gateways')</span>

                    </a>
                    <div class="sidebar-submenu {{menuActive('admin.gateway*',2)}} ">
                        <ul>

                            <li class="sidebar-menu-item {{menuActive('admin.gateway.automatic.index')}} ">
                                <a href="{{route('admin.gateway.automatic.index')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Automatic Gateways')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{menuActive('admin.gateway.manual.index')}} ">
                                <a href="{{route('admin.gateway.manual.index')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Manual Gateways')</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>


                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)" class="{{menuActive('admin.deposit*',3)}}">
                        <i class="menu-icon fas fa-wallet"></i>
                        <span class="menu-title">@lang('Donation log')</span>
                        @if(0 < $pending_deposits_count)
                            <span class="menu-badge pill bg--primary ml-auto">
                                <i class="fa fa-exclamation"></i>
                            </span>
                        @endif
                    </a>
                    <div class="sidebar-submenu {{menuActive('admin.deposit*',2)}} ">
                        <ul>
                            <li class="sidebar-menu-item {{menuActive('admin.deposit.list')}} ">
                                <a href="{{route('admin.deposit.list')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('All Donation')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{menuActive('admin.deposit.successful')}} ">
                                <a href="{{route('admin.deposit.successful')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Successful Donation')</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>



                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)" class="{{menuActive('admin.withdraw*',3)}}">
                        <i class="menu-icon la la-bank"></i>
                        <span class="menu-title">@lang('Withdrawals') </span>
                        @if(0 < $pending_withdraw_count)
                            <span class="menu-badge pill bg--primary ml-auto">
                                <i class="fa fa-exclamation"></i>
                            </span>
                        @endif
                    </a>
                    <div class="sidebar-submenu {{menuActive('admin.withdraw*',2)}} ">
                        <ul>

                            <li class="sidebar-menu-item {{menuActive('admin.withdraw.method.index')}}">
                                <a href="{{route('admin.withdraw.method.index')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Withdraw Methods')</span>
                                </a>
                            </li>

                            <li class="sidebar-menu-item {{menuActive('admin.withdraw.pending')}} ">
                                <a href="{{route('admin.withdraw.pending')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Pending Log')</span>

                                    @if($pending_withdraw_count)
                                        <span class="menu-badge pill bg--primary ml-auto">{{$pending_withdraw_count}}</span>
                                    @endif
                                </a>
                            </li>

                            <li class="sidebar-menu-item {{menuActive('admin.withdraw.approved')}} ">
                                <a href="{{route('admin.withdraw.approved')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Approved Log')</span>
                                </a>
                            </li>

                            <li class="sidebar-menu-item {{menuActive('admin.withdraw.rejected')}} ">
                                <a href="{{route('admin.withdraw.rejected')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Rejected Log')</span>
                                </a>
                            </li>

                            <li class="sidebar-menu-item {{menuActive('admin.withdraw.processing')}} ">
                                <a href="{{route('admin.withdraw.processing')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Processing Log')</span>

                                </a>
                            </li>
                            <li class="sidebar-menu-item {{menuActive('admin.withdraw.completed')}} ">
                                <a href="{{route('admin.withdraw.completed')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Completed Log')</span>
                                </a>
                            </li>

                            <li class="sidebar-menu-item {{menuActive('admin.withdraw.log')}} ">
                                <a href="{{route('admin.withdraw.log')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Withdrawals Log')</span>
                                </a>
                            </li>
                        </ul>
                    </div>

                </li>
                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)" class="{{menuActive('admin.supprot*',3)}}">
                        <i class="menu-icon la la-ticket"></i>
                        <span class="menu-title">@lang('supports') </span>
                        {{-- @if(0 < $pending_support_count) --}}
                            {{-- <span class="menu-badge pill bg--primary ml-auto">
                                <i class="fa fa-exclamation"></i>
                            </span> --}}
                        {{-- @endif --}}
                    </a>
                    <div class="sidebar-submenu {{menuActive('admin.support*',2)}} ">
                        <ul>

                            <li class="sidebar-menu-item {{menuActive('admin.support.ticket')}}">
                                <a href="{{route('admin.support.ticket')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Support Methods')</span>
                                </a>
                            </li>

                            <li class="sidebar-menu-item {{menuActive('admin.support.ticket.pending')}} ">
                                <a href="{{route('admin.support.ticket.pending')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Ticket Pending ')</span>

                                    {{-- @if($pending_withdraw_count)
                                        <span class="menu-badge pill bg--primary ml-auto">{{$pending_withdraw_count}}</span>
                                    @endif --}}
                                </a>
                            </li>

                            <li class="sidebar-menu-item {{menuActive('admin.support.ticket.closed')}} ">
                                <a href="{{route('admin.support.ticket.closed')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Ticket Closed')</span>
                                </a>
                            </li>



                            <li class="sidebar-menu-item {{menuActive('admin.support.ticket.answered')}} ">
                                <a href="{{route('admin.support.ticket.answered')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Ticket Answered')</span>

                                </a>
                            </li>

                        </ul>
                    </div>

                </li>


                <li class="sidebar__menu-header">@lang('Settings')</li>

                <li class="sidebar-menu-item {{menuActive('admin.setting.index')}}">
                    <a href="{{route('admin.setting.index')}}" class="nav-link">
                        <i class="menu-icon las la-life-ring"></i>
                        <span class="menu-title">@lang('General Setting')</span>
                    </a>
                </li>

                <li class="sidebar-menu-item {{menuActive('admin.setting.logo-icons')}}">
                    <a href="{{route('admin.setting.logo-icons')}}" class="nav-link">
                        <i class="menu-icon las la-images"></i>
                        <span class="menu-title">@lang('Logo Icon Setting')</span>
                    </a>
                </li>

                <li class="sidebar-menu-item {{menuActive('admin.extensions.index')}}">
                    <a href="{{route('admin.extensions.index')}}" class="nav-link">
                        <i class="menu-icon las la-cogs"></i>
                        <span class="menu-title">@lang('Extensions')</span>
                    </a>
                </li>

                <li class="sidebar-menu-item  {{menuActive(['admin.language-manage','admin.language-key'])}}">
                    <a href="{{route('admin.language-manage')}}" class="nav-link"
                       data-default-url="{{ route('admin.language-manage') }}">
                        <i class="menu-icon las la-language"></i>
                        <span class="menu-title">@lang('Language') </span>
                    </a>
                </li>

                <li class="sidebar-menu-item {{menuActive('admin.frontend.seo')}}">
                    <a href="{{route('admin.frontend.seo')}}" class="nav-link">
                        <i class="menu-icon las la-globe"></i>
                        <span class="menu-title">@lang('SEO Manager')</span>
                    </a>
                </li>

                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)" class="{{menuActive('admin.email-template*',3)}}">
                        <i class="menu-icon la la-envelope-o"></i>
                        <span class="menu-title">@lang('Email Manager')</span>
                    </a>
                    <div class="sidebar-submenu {{menuActive('admin.email-template*',2)}} ">
                        <ul>

                            <li class="sidebar-menu-item {{menuActive('admin.email-template.globals')}} ">
                                <a href="{{route('admin.email-template.globals')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Global Template')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{menuActive(['admin.email-template.index','admin.email-template.edit'])}} ">
                                <a href="{{ route('admin.email-template.index') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Email Templates')</span>
                                </a>
                            </li>

                            <li class="sidebar-menu-item {{menuActive('admin.email-template.settings')}} ">
                                <a href="{{route('admin.email-template.settings')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Email Configure')</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)" class="{{menuActive('admin.sms-template*',3)}}">
                        <i class="menu-icon la la-mobile"></i>
                        <span class="menu-title">@lang('SMS Manager')</span>
                    </a>
                    <div class="sidebar-submenu {{menuActive('admin.sms-template*',2)}} ">
                        <ul>
                            <li class="sidebar-menu-item {{menuActive('admin.sms-template.globals')}} ">
                                <a href="{{route('admin.sms-template.globals')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('API Setting')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{menuActive(['admin.sms-template.index','admin.sms-template.edit'])}} ">
                                <a href="{{ route('admin.sms-template.index') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('SMS Templates')</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="sidebar__menu-header">@lang('Frontend Manager')</li>

                <li class="sidebar-menu-item {{menuActive('admin.frontend.templates')}}">
                    <a href="{{route('admin.frontend.templates')}}" class="nav-link ">
                        <i class="menu-icon la la-html5"></i>
                        <span class="menu-title">@lang('Manage Templates')</span>
                    </a>
                </li>

                <li class="sidebar-menu-item {{menuActive('admin.frontend.manage.pages')}}">
                    <a href="{{route('admin.frontend.manage.pages')}}" class="nav-link ">
                        <i class="menu-icon la la-list"></i>
                        <span class="menu-title">@lang('Manage Pages')</span>
                    </a>
                </li>

                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)" class="{{menuActive('admin.frontend.sections*',3)}}">
                        <i class="menu-icon la la-html5"></i>
                        <span class="menu-title">@lang('Manage Section')</span>
                    </a>
                    <div class="sidebar-submenu {{menuActive('admin.frontend.sections*',2)}} ">
                        <ul>
                            @php
                               $lastSegment =  collect(request()->segments())->last();
                            @endphp
                            @foreach(getPageSections(true) as $k => $secs)
                                @if($secs['builder'])
                                    <li class="sidebar-menu-item  @if($lastSegment == $k) active @endif ">
                                        <a href="{{ route('admin.frontend.sections',$k) }}" class="nav-link">
                                            <i class="menu-icon las la-dot-circle"></i>
                                            <span class="menu-title">{{$secs['name']}}</span>
                                        </a>
                                    </li>
                                @endif
                            @endforeach


                        </ul>
                    </div>
                </li>
            </ul>

               <div class="text-center mb-3 text-uppercase side-nav-project-name">
                    <span class="text--primary">{{systemDetails()['name']}}</span>
                    <span class="text--success">V{{systemDetails()['version']}} </span>
                </div>

        </div>
    </div>
</div>
<!-- sidebar end -->
