@extends($activeTemplate.'layouts.remote')

@section('content')
<main id="app">
    <div class="">
        <div class="default">
            <section class="block  ">
                <div class="container">
                    <div class="row mt-5">
                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <div class="general-donation-logo" align="left">
                                <img style="width:160px; height:auto;" src="https://fundraise.alkhidmat.org/assets/images/Alkhidmat_Foundation_Pakistan-logo.png" alt="ALkhidmat Foundation">
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12"  align="right">
                            <a class="btn btn-primary mt-5" href="https://{{ $generalDonationTransaction->region->domain }}"><i class="fa fa-arrow-left"></i> Go Back</a>    
                        </div>
                    </div>
                    <div class="row mt-5">
                        <div class="col-md-12 column">
                            <div class="wpb_raw_code wpb_content_element wpb_raw_html">
                                <div class="wpb_wrapper">
                                    <p>Assalam-Alaikum!</p>
                                    <strong>Dear {{ $generalDonationTransaction->first_name }} {{ $generalDonationTransaction->last_name }},</strong>

                                    <p style="text-align:justify;">We are pleased to inform you that we have successfully received your generous donation of <b>PKR {{ number_format( $generalDonationTransaction->total) }}</b>. We thank you very much for considering Alkhidmat Foundation as a trustworthy charity and ensure you that your donation will only be used for the social cause of your choice. It is only the continuous support from the well-wishers like you that we have been able to provide best humanitarian aid services to needy people of Pakistan and abroad. Please feel free to contact us in case you have any query regarding your donation.</p>

                                    <p>JazakAllah,</p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>
        </div>
    </div>
</main><!-- End #main -->
@endsection
