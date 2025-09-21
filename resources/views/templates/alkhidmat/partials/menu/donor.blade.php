<li><a href="{{route('home')}}">@lang('Home')</a></li>
<li><a href="{{route('user.about')}}">@lang('About')</a></li>
<li><a href="{{route('campaigns')}}">Projects <i class="far fa-chevron-down"></i></a>
    <ul class="submenu">

        @foreach($allCategories as $localCategory)
            <li><a href="{{ route('category.campaigns',['name' => strtolower($localCategory->name)]) }}">{{ $localCategory->name }}</a></li>
        @endforeach
    </ul>
</li>
<li><a href="{{ route('regions') }}">Regions</a></li>
<li><a href="{{route('blog.post.index')}}">@lang('Blog')</a></li>
<li class="mr-0">
    <div class="quote-btn">
        <a href="{{ route('category.campaigns',['name' => 'emergency']) }}" class="theme_btn theme_btn_bg">Emergency Appeals</a>
    </div>
</li>
<li  class="user-nav"><a href="{{ route('donor.home') }}"> <i class="fa fa-user mr-2"></i>{{ @Auth::user()->fullname }}</a>
    <ul class="submenu">
        <li><a class="dropdown-item" href="{{ route('donor.change-password') }}">
                @lang('Change Password')
            </a></li>
        <li><a class="dropdown-item" href="{{ route('donor.profile-setting') }}">
                @lang('Profile Setting')
            </a></li>
        <li><a class="dropdown-item" href="{{ route('donor.support.ticket') }}">
                @lang('Support Ticket')
            </a></li>
        <li><a class="dropdown-item" href="{{ route('donor.deposit.history') }}">
                @lang('My Donations')
        </a></li>


        <li><a class="dropdown-item" href="{{ route('user.logout') }}">
                {{ __('Logout') }}
            </a></li>
    </ul>

</li>
<li class="ml-10 add-to-basket">
    <a data-toggle="tooltip" data-placement="bottom" title="Proceed to Donation" href="{{ route('donor.checkout') }}" class="basket"><i class="fas fa-shopping-cart basket-icon"></i><span class="cart-counter">@if(session('cart')){{ count(session('cart')) }}@endif</span></a>
</li>

