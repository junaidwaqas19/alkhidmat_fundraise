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
<li class="ml-10 add-to-basket">
    <a data-toggle="tooltip" data-placement="bottom" title="Proceed to Donation" href="{{ route('donor.checkout') }}" class="basket"><i class="fas fa-shopping-cart basket-icon"></i><span class="cart-counter">@if(session('cart')){{ count(session('cart')) }}@endif</span></a>
</li>
