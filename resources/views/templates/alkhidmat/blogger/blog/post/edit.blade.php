@extends($activeTemplate.'layouts.frontend')
@section('content')

    <div class="container mt-3">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <form action="" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="success" value="{{$blog_post->id}}">
                            <div class="row">
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">

                                    <div class="form-group">
                                        <label for="">@lang('Select Category For Blog')</label>
                                        <select class="form-control" name="category" id="" required>

                                            @foreach($category  as  $cat)
                                                <option value="{{$cat->id}}" {{$cat->id == $blog_post->category_id ? 'selected':''}}>{{$cat->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>


                                    <div class="form-group">
                                        <label for="">@lang('Title For Success')</label>
                                        <input type="text" class="form-control" name="title" id="" aria-describedby="helpId" placeholder="Title for Blog" value="{{$blog_post->title}}">

                                    </div>

                                    <div class="form-group">
                                        <label for="description">@lang('Short Description') <span id="char_count"></span></label>
                                        <textarea class="form-control" name="short_description" id="short_description" rows="5" placeholder="Short Description">{{$blog_post->short_description}}</textarea>
                                    </div>

                                    <div class="form-group">
                                        <label for="description">@lang('Description')</label>
                                        <textarea class="form-control nicEdit" name="description" id="">{{$blog_post->details}}</textarea>
                                    </div>

                                    <div class="form-group ">
                                        <div class="image-upload">
                                            <div class="thumb">
                                                <div class="avatar-preview">
                                                    <div class="row">
                                                        <div class="col-sm-12">
                                                            <div id="previewImg" style="width: 701px; height: 400px; background-repeat: no-repeat;background-image:url('{{ getImage(imagePath()['blogPost']['path'].'/'.$blog_post->image,imagePath()['blogPost']['size']) }}')" >
                                                            </div>

                                                        </div>

                                                    </div>
                                                </div>
                                                <div class="avatar-edit">
                                                    <input type="file" class="profilePicUpload" id="profilePicUpload1" accept=".png, .jpg, .jpeg" name="file"  onchange="previewFile(this);">
                                                    <label for="profilePicUpload1" class="bg-primary">@lang('Update Blog Post Image') </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="form-group">
                                <button type="submit" class="form-control btn btn-primary">@lang('Update Blog Post')</button>
                            </div>

                        </form>

                    </div>
                </div><!-- card end -->
            </div>
        </div>
    </div>



@endsection

@push('style')
    <style>
        .niceEdit-main{
            width: 1028px;
            margin: 4px;
            max-height: 175px !important;
            overflow: scroll !important;
        }
    </style>
@endpush


@push('script')
    <script>
        'use strict';
        (function($,document){
            'use strict';
            $( ".nicEdit" ).each(function( index ) {
                $(this).attr("id","nicEditor"+index);
                new nicEditor({fullPanel : false}).panelInstance('nicEditor'+index,{hasPanel : true});
                $('body').on('keyup keydown focus','#short_description', function (event) {
                    $('#char_count').html('Remaining: ' + (200 - $('#short_description').val().length));
                });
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

        $(".custom-file-input").on("change", function() {
            var fileName = $(this).val().split("\\").pop();
            $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
        });
    </script>


@endpush
