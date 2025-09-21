<div class="row">


    <div class="col">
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
                        <option value="{{ $cat->id }}" @if($cat->id == old('category_id')) selected @endif>{{ $cat->name }}</option>
                    @endforeach
                </select>

            </div>
        </div><!-- form-group end -->
    </div>
    <div class="col">
        <div class="form-group create_fundrise">
            <label>@lang('Select Manager')</label>
            <div class="input-group mb-2">

                <div class="input-group-append">
                    <label class="input-group-text" for="inputGroupSelect02"><i
                            class="fas fa-globe-asia"></i></label>
                </div>

                <select name="user_id" id="create_fundrise" required>
                    <option value="">@lang('Select Manager')</option>
                    @foreach ($managers as $manager)
                        <option value="{{ $manager->id }}" @if($manager->id == old('user_id')) selected @endif>{{ $manager->fullname }}</option>
                    @endforeach
                </select>

            </div>
        </div><!-- form-group end -->
    </div>

    <div class="col">
        <div class="form-group">
            <label>@lang('Campaign Goal')</label>
            <div class="input-group mb-2">
                <div class="input-group-prepend">
                    <div class="input-group-text">{{ $general->cur_sym }}</div>
                </div>
                <input type="number" name="goal" required placeholder="@lang('Your goal')"
                       value="{{ old('goal') }}" class="form-control">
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
        <input type="text" name="title" required placeholder="@lang('Title')" value="{{ old('title') }}"
               class="form-control">
    </div>

</div><!-- form-group end -->

<div class="row mt-3">
    <div class="col">
        <div class="form-group">
            <label>@lang('Deadline')</label>
            <div class="input-group mb-2">
                <div class="input-group-prepend">
                    <div class="input-group-text"><i class="far fa-clock"></i></div>
                </div>
                <input type="date" name="deadline" required placeholder="@lang('Date')"
                       value="{{ old('date') }}" class="form-control">
            </div>
        </div><!-- form-group end -->
    </div>

</div>

<div class="form-group">
    <label>@lang('Description')</label>

    <textarea name="description" id="description" cols="30" rows="10" class="form-control nicEdit"
              placeholder="@lang('Write your Description for Fundrise')">{{ old('description') }}</textarea>

</div><!-- form-group end -->




<div class="row mt-3">

    <div class="col-md-5">
        <div class="form-group">
            <label>@lang('Image')</label>
            <div class="input-group mb-2">
                <div class="input-group-prepend">
                    <div class="input-group-text"><i class="fas fa-images"></i></div>
                </div>
                <div class="custom-file">
                    <input type="file" name="image" class="custom-file-input"
                           id="validatedCustomFile" required>
                    <label class="custom-file-label" for="validatedCustomFile">@lang('Choose
                                                    file')...</label>
                </div>
            </div>
        </div><!-- form-group end -->
    </div>

</div>
<div class="form-group mt-3">
    <label>@lang('Video')</label>
    <div class="input-group mb-2">
        <div class="input-group-prepend">
            <div class="input-group-text"><i class="fas fa-video"></i></div>
        </div>
        <input type="text" name="video" placeholder="@lang('Video')" value="{{ old('video') }}"
               class="form-control">
    </div>

</div>
