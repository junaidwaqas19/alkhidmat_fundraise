<!-- Update Start -->
<div class="row mt-3">

    <div class="col-md-12">
        <div class="form-group">
            <label>@lang('Update')</label>
            @foreach(old('update_title', ['value']) as $update)
                <div class="input-group mb-2 update">

                    <div class="input-group mb-2">
                        <div class="input-group-prepend">
                            <div class="input-group-text removeUpdateBtn"><i class="fas fa-trash"></i></div>
                            <div class="input-group-text"><i class="fas fa-heading"></i></div>
                        </div>
                        <input type="text" name="update_title[]" placeholder="@lang('Update')" value="{{ old('update_title', ['value'])[$loop->index] }}"
                               class="form-control">
                    </div>
                    <label>@lang('Update Date')</label>
                    <div class="input-group mb-2">
                        <input type="date" name="update_date[]" placeholder="@lang('Date')" value="{{ old('update_date', ['value'])[$loop->index] }}" class="form-control">
                    </div>
                    <label>@lang('Update Description')</label>
                    <div class="input-group mb-2">
                                                    <textarea name="update_description[]" id="" cols="30" rows="10" class="form-control mb-2"
                                                              placeholder="@lang('Update Description')">{{ old('update_description', ['value'])[$loop->index] }}</textarea>
                    </div>
                </div>
            @endforeach
            <div id="updateContainer"></div>
        </div><!-- form-group end -->
    </div>

    <div class="col-md-1 mt-3">
        <a href="javascript:void(0)" class="btn btn-danger btn-round"
           onclick="extraUpdate()">
            <i class="fa fa-plus"></i>
        </a>
    </div>
</div>
@push('script')
    <script>

        function extraUpdate() {
            $("#updateContainer").append(`
                <div class="input-group mb-2 update">

                    <div class="input-group mb-2">
                        <div class="input-group-prepend">
                        <div class="input-group-text removeUpdateBtn"><i class="fas fa-trash"></i></div>
                            <div class="input-group-text"><i class="fas fa-heading"></i></div>
                        </div>
                        <input type="text" name="update_title[]" placeholder="@lang('Update')" value=""
                               class="form-control">
                    </div>
                    <label>@lang('Update Date')</label>
                    <div class="input-group mb-2">
                        <input type="date" name="update_date[]" placeholder="@lang('Date')" value="" class="form-control">
                    </div>
                    <label>@lang('Update Description')</label>
                    <div class="input-group mb-2">
                        <textarea name="update_description[]" id="" cols="30" rows="10" class="form-control mb-2"
                      placeholder="@lang('Update Description')"></textarea>
                    </div>
                </div>


                `);


        }
        $(document).on('click', '.removeUpdateBtn', function () {
            $(this).closest('.update').remove();
        });

    </script>


@endpush
<!-- Update End -->
