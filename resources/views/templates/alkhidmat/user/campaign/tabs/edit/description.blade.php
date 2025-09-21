@php
    $deadline = new \Carbon\Carbon($campaign->deadline);
@endphp
<section class="project-image-text-area pt-35 pb-90 wow fadeInUp animated"
         data-wow-delay='.3s'>
    <div class="container">
        <h2 class="text-center mb-5">@lang('Create Your Campaign')</h2>

        @csrf
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="form-group create_fundrise">
                    <label>@lang('Select Category')</label>
                    <div class="input-group mb-2">

                        <div class="input-group-append">
                            <label class="input-group-text" for="inputGroupSelect02"><i
                                    class="fas fa-align-justify"></i></label>
                        </div>

                        <select name="category_id" id="create_fundrise" required>
                            <option value="">@lang('Select Category')</option>
                            @foreach ($category as $cat)
                                <option value="{{ $cat->id }}" @if($cat->id == old('category_id',$campaign->category->id)) selected @endif>{{ $cat->name }}</option>
                            @endforeach
                        </select>

                    </div>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label>@lang('Campaign Goal')</label>
                    <div class="input-group mb-2">
                        <div class="input-group-prepend">
                            <div class="input-group-text">{{ $general->cur_sym }}</div>
                        </div>
                        <input type="number" name="goal" required placeholder="@lang('Your goal')"
                               value="{{ old('goal',$campaign->goal) }}" class="form-control">
                    </div>
                </div><!-- form-group end -->
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-md-12 col-sm-12">
                <div class="form-group">
                    <label>@lang('Deadline')</label>
                    <div class="input-group mb-2">
                        <div class="input-group-prepend">
                            <div class="input-group-text"><i class="far fa-clock"></i></div>
                        </div>
                        <input type="date" name="deadline" required placeholder="@lang('Date')" value="{{ old('deadline',$deadline->toDateString()) }}" class="form-control">
                    </div>
                </div><!-- form-group end -->
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 col-sm-12 form-group mt-3">
                <label>@lang('Campaign Title')</label>
                <div class="input-group mb-2">
                    <div class="input-group-prepend">
                        <div class="input-group-text"><i class="fas fa-heading"></i></div>
                    </div>
                    <input type="text" name="title" required placeholder="@lang('Title')" value="{{ old('title',$campaign->title) }}" class="form-control">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 col-sm-12 form-group">
                <label>@lang('Campaign Description')</label>
                <textarea name="description" id="" cols="30" rows="10" class="form-control nicEdit mb-2" placeholder="@lang('Write your Campaign Description')">{{ old('description',$campaign->description) }}</textarea>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label>@lang('Featured Image')</label>
                    <img style="width:100%; height:auto;" src="{{asset(imagePath()['campaign']['path'].'/'.$campaign->image)}}" alt="@lang('image')">
                    <div class="input-group mb-2 mt-2">
                        <div class="input-group-prepend">
                            <div class="input-group-text"><i class="fas fa-images"></i></div>
                        </div>
                        <div class="custom-file">
                            <input type="file" name="image" class="custom-file-input"
                                   id="validatedCustomFile" >
                            <label class="custom-file-label" for="validatedCustomFile">@lang('Choose file')...</label>
                        </div>
                    </div>
                </div><!-- form-group end -->
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label>@lang('Featured Video')</label>
                    <div class="input-group mb-2">
                        <div class="input-group-prepend">
                            <div class="input-group-text"><i class="far fa-video"></i></div>
                        </div>
                        <input type="text" name="video" placeholder="@lang('Video')" value="{{ old('video',$campaign->video) }}" class="form-control">
                    </div>
                </div><!-- form-group end -->
            </div>
        </div>
    </div>
</section>
