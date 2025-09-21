@extends($activeTemplate.'layouts.frontend')
@php
if(old('faq_title')){
    $faq_titles = old('faq_title');
    $faq_answers = old('faq_answer');
}
@endphp

@section('content')

    <section class="pt-90 pb-90">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7 shadow p-5">
                    <h3>@lang('Request Edit For This Campaign')</h3>
                    <div class="login-area">
                        <form action="" class="action-form mt-50" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">

                                <input type="hidden" value="{{$campaign->category_id}}" name="category_id">

                                <div class="col">
                                    <div class="form-group">
                                        <label>@lang('Goal')</label>
                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text"><i class="fas fa-money-check-alt"></i></div>
                                            </div>
                                            <input type="number" name="goal" required placeholder="@lang('Your goal')" value="{{$campaign->goal}}" class="form-control">
                                        </div>
                                    </div><!-- form-group end -->
                                </div>

                            </div>



                            <div class="form-group mt-3">
                                <label>@lang('Title')</label>
                                <div class="input-group mb-2">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text"><i class="fas fa-heading"></i></div>
                                    </div>
                                    <input type="text" name="title" required placeholder="@lang('Title')" value="{{$campaign->title}}" class="form-control">
                                </div>
                            </div><!-- form-group end -->



                            <div class="form-group">
                                <label>@lang('Description')</label>

                                <textarea name="description" id="" cols="30" rows="5" required class="form-control nicEdit mb-2" placeholder="@lang('Write your Description for Fundrise')">{{$campaign->description}}</textarea>

                            </div><!-- form-group end -->


                            <div class="row">
                                <div class="col">
                                    <div class="form-group mt-4">
                                        <label>@lang('Deadline')</label>
                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text"><i class="far fa-clock"></i></div>
                                            </div>
                                            <input type="date" name="deadline" required placeholder="@lang('Date')" value="{{explode(' ',$campaign->deadline)[0]}}" class="form-control">
                                        </div>
                                    </div><!-- form-group end -->
                                </div>

                            </div>

                            <div class="row mt-4">

                                <div class="col-md-5 ">
                                    <div class="form-group">
                                        <label>@lang('Image')</label>
                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text"><i class="fas fa-images"></i></div>
                                            </div>
                                            <div class="custom-file">
                                                <input type="file" name="image" class="custom-file-input" id="validatedCustomFile">
                                                <label class="custom-file-label" for="validatedCustomFile">@lang('Choose file')...</label>
                                            </div>
                                        </div>
                                    </div><!-- form-group end -->
                                </div>
                            </div>
                            <div class="row mt-3">

                                <div class="col-md-12">
                                    <div class="form-group">
                                        @if($faq_titles !== null)
                                            @foreach($faq_titles as $faq_title)
                                                <label>@lang('Faq')</label>
                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend">
                                                        <div class="input-group-text"><i class="fas fa-heading"></i></div>
                                                    </div>
                                                    <input type="text" name="faq_title[]" required placeholder="@lang('FAQ')" value="{{ $faq_title }}"
                                                           class="form-control">
                                                </div>
                                                <label>@lang('Faq Answer')</label>
                                                <div class="input-group mb-2">
                                        <textarea name="faq_answer[]" id="" cols="30" rows="10" required class="form-control nicEdit mb-2"
                                                  placeholder="@lang('Faq Answer')">{{ $faq_answers[$loop->index] }}</textarea>
                                                </div>
                                            @endforeach
                                        @endif
                                        <div id="faqContainer"></div>
                                    </div><!-- form-group end -->
                                </div>

                                <div class="col-md-1 mt-3">
                                    <a href="javascript:void(0)" class="btn btn-danger btn-round"
                                       onclick="extraFAQ()">
                                        <i class="fa fa-plus"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="form-group mt-4">
                                <input type="submit" value="Request For Update" class="form-control btn btn-success">
                            </div>

                        </form>
                    </div>
                </div>

                <div class="col-md-5 pl-md-5 text-center">
                    <div class="card shadow p-3">
                        <div class="card-body">
                            <h3>@lang('Current Image') :</h3>

                            <img src="{{asset(imagePath()['campaign']['path'].'/'.$campaign->image)}}" class="img-fluid ${3|rounded-top,rounded-right,rounded-bottom,rounded-left,rounded-circle,|}" alt="">


                        </div>

                    </div>
                    {{-- Card body End --}}
                </div>
            </div>
        </div>
    </section>


@endsection

@push('style')

    <style>
        .nice-select {
            width: 85%;
        }

        .custom-check{
            width: 20px;
        }

        .margin--top{
            margin-top: 1.9rem!important;
        }

        a.btn.btn-danger.btn-round {
            margin-top: 21px;
        }

        .custom-button{
            background: #109452;
            color:#ffffff;
            font-weight: 600;
        }
    </style>

@endpush


@push('script')
    <script>
        'use strict';
        $(".custom-file-input").on("change", function() {
            var fileName = $(this).val().split("\\").pop();
            $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
        });

        function extraFAQ() {
            $("#faqContainer").append(`
                <label>@lang('Faq')</label>
                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text"><i class="fas fa-heading"></i></div>
                                            </div>
                                            <input type="text" name="faq_title[]" required placeholder="@lang('FAQ')" value=""
                                                   class="form-control">
                                        </div>
                                        <label>@lang('Faq Answer')</label>
                                        <div class="input-group mb-2">
                                        <textarea name="faq_answer[]" id="" cols="30" rows="10" required class="form-control mb-2"
                                                  placeholder="@lang('Faq Answer')"></textarea>
                                        </div>
                `);


        }

        $('input[type=checkbox]').on('change',function(){
            if($(this).val() == 1){
                $(this).val(0);
            }else{
                $(this).val(1);
            }

        })
    </script>


@endpush
