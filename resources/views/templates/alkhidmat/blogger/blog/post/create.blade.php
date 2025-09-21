@extends($activeTemplate.'layouts.frontend')
@section('content')

<div class="container mt-3">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('blogger.blog.post.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                <div class="form-group mb-5">
                                    {{--<label for="" class="pull-left">@lang('Select Category For Blog')</label>--}}
                                    <select class="form-control" name="category" id="" required>
                                        @foreach($category  as  $cat)
                                            <option value="{{$cat->id}}">{{$cat->name}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="">@lang('Title')</label>
                                    <input type="text" class="form-control" name="title" id="" aria-describedby="helpId" placeholder="Title for Blog" required>

                                </div>

                                <div class="form-group">
                                    <label for="description">@lang('Short Description') <span id="char_count"></span></label>
                                    <textarea maxlength="200" class="form-control" name="short_description" id="short_description" rows="5" placeholder="Short Description"></textarea>
                                </div>

                                <div class="form-group">
                                    <label for="description">@lang('Description')</label>
                                    <textarea class="form-control nicEdit" name="description" id="" rows="8"></textarea>
                                </div>

                                <div class="form-group ">
                                    <div class="image-upload">
                                        <div class="thumb">
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="profilePicUpload1" accept=".png, .jpg, .jpeg" name="file" onchange="previewFile(this);" required>
                                                <label for="profilePicUpload1" class="custom-file-label">@lang('Upload Blog Image') </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="previewImg" style="background-repeat:no-repeat;background-size: 100%;background-image:url('{{ getImage(imagePath()['blogPost']['path'],imagePath()['blogPost']['size']) }}')" ></div>
                                </div>

                            </div>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="form-control btn btn-primary">@lang('Create Blog Post')</button>
                        </div>

                    </form>

                </div>
            </div><!-- card end -->
        </div>
    </div>
</div>




@endsection

@push('script')
    <script>
        (function($,document){
            'use strict';
            $( ".nicEdit" ).each(function( index ) {
                $(this).attr("id","nicEditor"+index);
                new nicEditor({fullPanel : false}).panelInstance('nicEditor'+index,{hasPanel : true});
            });
            $('body').on('keyup keydown focus','#short_description', function (event) {
                $('#char_count').html('Remaining: ' + (200 - $('#short_description').val().length));
            });

        })(jQuery, document);
        function previewFile(){
            var file = $("input[type=file]").get(0).files[0];

            if(file){
                var reader = new FileReader();

                reader.onload = function(){
                    console.log('read file');
                    $("#previewImg").css("background-image", 'url(' + reader.result + ')').css('height','200px').css('width','200px');
                }

                reader.readAsDataURL(file);
            }
        }
    </script>
@endpush
