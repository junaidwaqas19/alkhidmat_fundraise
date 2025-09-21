@extends($activeTemplate.'layouts.frontend')

@section('content')
    <!--Blog start-->
    <div class="author grey-bg wow fadeInUp2 animated" data-wow-delay='.1s'>
        <div class="author__avatar">
            <img src="{{get_image(imagePath()['prof']['path'].$user->image)}}" alt="">
        </div>
        <div class="author__text">
            <h4>{{ $user->fullname }}</h4>
            <p>{{ $user->about }}</p>
        </div>
    </div>
    <section class="blog-area pt-130 pb-100">
        <div class="container">
            <div class="row">
                @forelse($blog as $bl)
                    <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp2 animated" data-wow-delay='.1s'>
                        <div class="blogs mb-30">
                            <div class="blogs__thumb pos-rel mb-45">
                                <div class="blogs__thumb--img">
                                    <img src="{{get_image(imagePath()['blogPost']['path'].'/'.$bl->image)}}" alt="">
                                </div>
                                <a class="blog-tag" href="{{route('blog.post.search',['slug'=>$bl->category->slug])}}">{{ $bl->category->name }}</a>
                            </div>
                            <div class="blogs__content">

                                <h4 class="mb-20"><a href="{{route('blog.post.details',['slug'=>$bl->slug,'id'=>$bl->id])}}">{!! $bl->short_title !!}</a></h4>
                                <div class="blogs__content--meta mb-15">
                                    <a href="{{ route('blog.post.byuser',['username'=>$bl->blogger->username]) }}"><img class="avatar-img" src="{{get_image(imagePath()['prof']['path'].'/'.$bl->blogger->image)}}" alt="@lang('image')">
                                        <span>{{ $bl->blogger->fullname }}</span></a>
                                </div>
                                <ul class="project-manager">
                                    <li>
                                        <i class="far fa-calendar-alt"></i> {{Carbon\Carbon::parse($bl->created_at)->toFormattedDateString()}}</span>
                                    </li>
                                    <li>
                                        <a class="more_btn_02" href="{{route('blog.post.details',['slug'=>$bl->slug,'id'=>$bl->id])}}">@lang('Read more ')<i class="far fa-arrow-right"></i></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-md-12 mb-30">
                        <div class="card">
                            <div class="card-body">
                                <p class="text-center text-danger">@lang('No Blog Post Found')</p>
                            </div>
                        </div>

                    </div>

                @endforelse
            </div>

            <!-- Pagination start -->
            <div class="row">
                <div class="col-sm-12 text-center">
                    <nav aria-label="Page navigation" class="d-inline-block">
                        <ul class="pagination">
                            {{ $blog->links($activeTemplate . 'partials.paginate') }}
                        </ul>
                    </nav>
                </div>
            </div>
            <!-- Pagination end -->

        </div>
    </section>
    <!--Blog end-->
@endsection

@push('style')
    <style>
        .widget-title{
            padding: 10px;
            background: #13c366;
            line-height: 1.5;
        }

        .widget-title h5{
            color:#fff;
        }
        .widget-body{
            padding: 30px;
        }
    </style>
@endpush

