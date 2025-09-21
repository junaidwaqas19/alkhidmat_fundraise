@extends('admin.layouts.app')
@section('panel')

  <div class="row">
    <div class="col-lg-12">
      <div class="card">
          <div class="card-body">
            <form action="{{ route('admin.blog.post.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                  <div class="col-md-4">
                    <div class="form-group ">
                      <div class="image-upload">
                          <div class="thumb">
                              <div class="avatar-preview">
                                  <div class="row">
                                      <div class="col-sm-12">
                                          <div class="profilePicPreview logoPicPrev" style="background-size: 100%;background-image: url({{ getImage('image') }})">
                                              <button type="button" class="remove-image"><i class="fa fa-times"></i></button>
                                          </div>
                                      </div>

                                  </div>
                              </div>
                              <div class="avatar-edit">
                                  <input type="file" class="profilePicUpload" id="profilePicUpload1" accept=".png, .jpg, .jpeg" name="file" required>
                                  <label for="profilePicUpload1" class="bg-primary">@lang('Upload Blog Image') </label>
                              </div>
                          </div>
                      </div>

                  </div>
                  </div>



                  <div class="col-md-8">

                    <div class="form-group">
                      <label for="">@lang('Select Category For Blog')</label>
                      <select class="form-control" name="category" id="" required>
                          <option value="">--@lang('Select Category')--</option>
                        @foreach($category  as  $cat)
                            <option value="{{$cat->id}}" @if($cat->id == old('category')) selected @endif>{{$cat->name}}</option>
                        @endforeach
                      </select>
                    </div>

                      <div class="form-group">
                          <label for="">@lang('Select Blogger')</label>
                          <select class="form-control" name="blogger_id" id="" required>
                              <option value="">--@lang('Select Blogger')--</option>
                              @foreach($bloggers  as  $blogger)
                                  <option value="{{$blogger->id}}" @if($blogger->id == old('blogger_id')) selected @endif>{{$blogger->fullname}}</option>
                              @endforeach
                          </select>
                      </div>

                    <div class="form-group">
                      <label for="">@lang('Title')</label>
                      <input type="text" value="{{ old('title') }}" class="form-control" name="title" id="" aria-describedby="helpId" placeholder="Title for Blog" required>

                    </div>

                    <div class="form-group">
                      <label for="description">@lang('Short Description') <span id="char_count"></span></label>
                      <textarea maxlength="200" class="form-control" name="short_description" id="short_description" rows="5" placeholder="Short Description">{{ old('short_description') }}</textarea>
                    </div>

                    <div class="form-group">
                      <label for="description">@lang('Description')</label>
                      <textarea class="form-control nicEdit" name="description" id="" rows="8">{{ old('description') }}</textarea>
                    </div>
                      <div class="form-group">
                          <label for="">@lang('Status')</label>
                          <select class="form-control" name="status" required>
                              <option value="0" @if('0' == old('status')) selected @endif>Pending</option>
                              <option value="1" @if('1' == old('status')) selected @endif>Approved</option>
                              <option value="2" @if('2' == old('status')) selected @endif>Unapproved</option>
                          </select>

                      </div>

                  </div>
                </div>

                <div class="form-group">
                    <button type="submit" class="form-control btn btn--primary">@lang('Create Blog Post')</button>
                </div>

            </form>

          </div>
      </div><!-- card end -->
  </div>
  </div>



@endsection

@push('script')
    <script>
        (function($,document){
            $('body').on('keyup keydown focus','#short_description', function (event) {
                $('#char_count').html('Remaining: ' + (200 - $('#short_description').val().length));
            });
        })(jQuery, document);
    </script>
@endpush
