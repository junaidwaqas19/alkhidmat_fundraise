<!-- Update Start -->
<div class="row mt-3">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-header p-3 border-bottom">
                <h3>@lang('Campaign Update')</h3>
            </div>
            <div class="card-body p-3">
                @if($update_titles)
                    @foreach(old('update_title',$update_titles) as $update)
                        <div class="update row">
                            <div class="form-group col-md-6">
                                <input type="text" name="update_title[]" placeholder="@lang('Update Title')" value="{{ old('update_title',$update_titles)[$loop->index] }}" class="form-control">
                            </div>
                            <div class="form-group col-md-4">
                                <input type="date" name="update_date[]" placeholder="@lang('Date')" value="{{ old('update_date',$update_dates)[$loop->index] }}" class="form-control">
                            </div>
                            <div class="form-group col-sm-2">
                                <div class="btn btn-danger d-block removeUpdateBtn"><i class="fas fa-trash"></i> @lang('Delete Update')</div>
                            </div>
                            <div class="form-group col-md-12">
                                <textarea name="update_description[]" id="" cols="30" rows="10" class="form-control mb-2" placeholder="@lang('Update Description')">{{ old('update_description',$update_descriptions)[$loop->index] }}</textarea>
                            </div>
                        </div>
                    @endforeach
                @endif
                <div id="updateContainer"></div>
            </div>
        </div>
    </div>

    <div class="form-group col-sm-12 mt-15">
        <a href="javascript:void(0)" class="btn btn-success btn-round" onclick="extraUpdate()">
            <i class="fa fa-plus"></i> @lang('Add Update')
        </a>
    </div>
</div>
@push('script')
    <script>
        function extraUpdate() {
            $("#updateContainer").append(`
                <div class="update row">
                    <div class="form-group col-md-6">
                        <input type="text" name="update_title[]" placeholder="@lang('Update Title')" value="" class="form-control">
                    </div>
                    <div class="form-group col-md-4">
                        <input type="date" name="update_date[]" placeholder="@lang('Date')" value="" class="form-control">
                    </div>
                    <div class="form-group col-sm-2">
                        <div class="btn btn-danger d-block removeUpdateBtn"><i class="fas fa-trash"></i> @lang('Delete Update')</div>
                    </div>
                    <div class="form-group col-md-12">
                        <textarea name="update_description[]" id="" cols="30" rows="10" class="form-control mb-2" placeholder="@lang('Update Description')"></textarea>
                    </div>
                    <div class="col-sm-12"><hr></div>
                </div>
            `);
        }
        $(document).on('click', '.removeUpdateBtn', function () {
            $(this).closest('.update').remove();
        });
    </script>
@endpush
<!-- Update End -->
