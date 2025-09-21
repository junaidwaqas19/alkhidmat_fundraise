<!-- FAQ Start -->
<div class="row mt-3">

    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-header p-3 border-bottom">
                <h3>@lang('FAQ')</h3>
            </div>
            <div class="card-body p-3">
                @if($faq_titles)
                    @foreach(old('faq_titles',$faq_titles) as $faq)
                        <div class="faq row">
                            <div class="form-group col-md-10">
                                <input type="text" name="faq_titles[]" placeholder="@lang('FAQ Title')" value="{{ old('faq_titles',$faq_titles)[$loop->index] }}" class="form-control">
                            </div>
                            <div class="form-group col-sm-2">
                                <div class="btn btn-danger d-block removeFAQBtn"><i class="fas fa-trash"></i> @lang('Delete FAQ')</div>
                            </div>
                            <div class="form-group col-md-12">
                                <textarea name="faq_answers[]" id="" cols="30" rows="10" class="form-control mb-2" placeholder="@lang('Faq Answer')">{{ old('faq_answers',$faq_answers)[$loop->index] }}</textarea>
                            </div>
                        </div>
                    @endforeach
                @endif
                <div id="faqContainer"></div>
            </div>
        </div>
    </div>

    <div class="form-group col-sm-12 mt-15">
        <a href="javascript:void(0)" class="btn btn-success btn-round" onclick="extraFAQ()">
            <i class="fa fa-plus"></i> @lang('Add FAQ')
        </a>
    </div>
</div>
@push('script')
    <script>
        function extraFAQ() {
            $("#faqContainer").append(`
                <div class="col-sm-12"><hr></div>
                <div class="faq row">
                    <div class="form-group col-md-10">
                        <input type="text" name="faq_titles[]" placeholder="@lang('FAQ Title')" value="" class="form-control">
                    </div>
                    <div class="form-group col-sm-2">
                        <div class="btn btn-danger d-block removeFAQBtn"><i class="fas fa-trash"></i> @lang('Delete FAQ')</div>
                    </div>
                    <div class="form-group col-md-12">
                        <textarea name="faq_answers[]" id="" cols="30" rows="10" class="form-control mb-2" placeholder="@lang('FAQ Answer')"></textarea>
                    </div>
                </div>
            `);
        }
        $(document).on('click', '.removeFAQBtn', function () {
            $(this).closest('.faq').remove();
        });
    </script>
@endpush
<!-- FAQ End -->
