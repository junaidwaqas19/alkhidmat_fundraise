@extends($activeTemplate.'layouts.frontend')
@php
    $data = getContent('campaign.content',true);


@endphp

@section('content')

    <!--Campaigns start-->
    <section class="project-01-area pt-125 pb-100">
        <div class="container">
            <div class="row">
                <div class="col-xl-10 offset-xl-1">
                    <div class="section-title text-center mb-85 wow fadeInUp2 animated" data-wow-delay='.1s'>
                        <h6 class="left-line pl-75 pr-75">All Campaigns in {{ $category->name }}</h6>
                        <h2>We've Take A Mission To <br>
                            <span>Solve The Problems</span></h2>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-12">
                    <div class="row">
                        <div class="col-md-3 col-sm-6 offset-md-9 offset-sm-6 text-right">
                            <div class="d-inline-block w-100">
                                <form action="" method="get">
                                    <select class="form-control sort-area" name="category" onchange="if(this.value !== ''){window.location.href='{{ route('category.campaigns',['name'=>'All']) }}'.replace('All',this.value)} else { window.location.href='{{ route('campaigns') }}' }">
                                        <option value="">All</option>

                                        @foreach($allCategories as $localCategory)
                                            <option value="{{ $localCategory->name }}" {{ strtolower($categoryFilter) == strtolower($localCategory->name) ? 'selected' : '' }}>{{ $localCategory->name }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        @each(activeTemplate() . 'campaigns.single.all', $campaigns, 'campaign', activeTemplate() . 'campaigns.empty')
                    </div>

                    <!-- Pagination start -->
                    <div class="row">
                        <div class="col-sm-12 text-center">
                            <nav aria-label="Page navigation" class="d-inline-block">
                                <ul class="pagination">
                                    {{ $campaigns->links($activeTemplate . 'partials.paginate') }}
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <!-- Pagination end -->
                </div>
            </div>

        </div>
    </section>
    <!--Campaigns end-->



@endsection
