@extends($activeTemplate.'layouts.frontend')


@section('content')
    <main>
        <section class="our-overview-area pos-rel  wow fadeInUp2 animated" data-wow-delay='.1s'>
            <div class="container">
                <form action="{{ route('user.fundrise.edit',['slug'=>$campaign->slug,'id'=>$campaign->id]) }}" class="action-form" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-xl-12"><!-- Tab Area Start -->
                            <ul class="nav nav-tabs nav-tabs-02" id="myTab" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link theme_btn active" id="home-tab" data-toggle="tab" href="#description"
                                       role="tab" aria-controls="description" aria-selected="true">Description</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link theme_btn" id="profile-tab" data-toggle="tab" href="#updates"
                                       role="tab" aria-controls="updates" aria-selected="false">Updates</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link theme_btn" id="contact2-tab" data-toggle="tab" href="#faqs"
                                       role="tab" aria-controls="faqs" aria-selected="false">FAQ's</a>
                                </li>
                            </ul>
                            <div class="tab-content" id="myTabContent">
                                <div class="tab-pane fade show active" id="description" role="tabpanel"
                                     aria-labelledby="home-tab">
                                    <!-- Description Tab Content Start -->
                                    @include(activeTemplate() . 'user.campaign.tabs.edit.description')
                                </div>
                                <!-- Description Tab Content End -->
                                <div class="tab-pane fade" id="updates" role="tabpanel" aria-labelledby="updates">
                                    <!-- Updates Tab Content Start -->
                                @include(activeTemplate() . 'user.campaign.tabs.edit.updates')
                                    <!-- Updates Tab Content End -->
                                </div>
                                <div class="tab-pane fade" id="faqs" role="tabpanel" aria-labelledby="faqs">
                                    <!-- FAQ Tab Content Start -->
                                @include(activeTemplate() . 'user.campaign.tabs.edit.faq')
                                    <!-- FAQ Tab Content End -->
                                </div>
                            </div>

                            <div class="form-group mt-4">
                                <input type="submit" value="@lang('Update Campaign')" class="form-control btn btn-success">
                            </div>
                        </div><!-- Tab Area End -->
                    </div><!-- row End -->
            </form>
            </div><!-- Container End -->

        </section>
    </main><!-- main end -->


@endsection

@push('style')

    <style>
        #create_fundrise{
            width: 86% !important;
        }
        .nice-select {
            width: 85%;
        }

        .custom-check {
            width: 20px;
        }

        .margin--top {
            margin-top: 1.9rem !important;
        }

        a.btn.btn-danger.btn-round {
            margin-top: 21px;
        }

        .custom-button {
            background: #109452;
            color: #ffffff;
            font-weight: 600;
        }

    </style>

@endpush


@push('script')
    <script>
        'use strict';

        $('input[type=checkbox]').val(0);
        $(document).on("change", '.custom-file-input', function() {
            var fileName = $(this).val().split("\\").pop();
            $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
        });

        $('input[type=checkbox]').on('change', function() {
            if ($(this).val() == 1) {
                $(this).val(0);
            } else {
                $(this).val(1);
            }

        });
        (function($,document){
            'use strict';
            $( ".nicEdit" ).each(function( index ) {
                $(this).attr("id","nicEditor"+index);
                new nicEditor({fullPanel : false}).panelInstance('nicEditor'+index,{hasPanel : true});
            });
        })(jQuery, document);
    </script>


@endpush
