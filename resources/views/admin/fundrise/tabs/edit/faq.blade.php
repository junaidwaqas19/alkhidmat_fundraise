<!-- FAQ Start -->
<div class="row mt-3">

    <div class="col-md-12">
        <div class="form-group">
            <label>@lang('Faq')</label>
            @if($faq_titles)
                @foreach(old('faq_title',$faq_titles) as $faq)
                    <div class="input-group mb-2 faq">
                        <div class="input-group mb-2">
                            <div class="input-group-prepend">
                                <div class="input-group-text removeFAQBtn"><i class="fas fa-trash"></i></div>
                                <div class="input-group-text"><i class="fas fa-heading"></i></div>
                            </div>
                            <input type="text" name="faq_title[]" placeholder="@lang('FAQ')" value="{{ old('faq_title',$faq_titles)[$loop->index] }}"
                                   class="form-control">
                        </div>
                        <label>@lang('Faq Answer')</label>
                        <div class="input-group mb-2">
                                                    <textarea name="faq_answer[]" id="" cols="30" rows="10" class="form-control mb-2"
                                                              placeholder="@lang('Faq Answer')">{{ old('faq_answer',$faq_answers)[$loop->index] }}</textarea>
                        </div>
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
@push('script')
    <script>

        function extraFAQ() {
            $("#faqContainer").append(`
                <div class="input-group mb-2 faq">
                    <div class="input-group mb-2">
                        <div class="input-group-prepend">
                            <div class="input-group-text removeFAQBtn"><i class="fas fa-trash"></i></div>
                            <div class="input-group-text"><i class="fas fa-heading"></i></div>
                        </div>
                        <input type="text" name="faq_title[]" placeholder="@lang('FAQ')" value=""
                               class="form-control">
                    </div>
                    <label>@lang('Faq Answer')</label>
                    <div class="input-group mb-2">
                        <textarea name="faq_answer[]" id="" cols="30" rows="10" class="form-control nicEdit mb-2"
                      placeholder="@lang('Faq Answer')"></textarea>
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
