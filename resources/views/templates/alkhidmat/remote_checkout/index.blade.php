@extends($activeTemplate.'layouts.remote')

@section('content')
<main id="app" style="background:#ffffff;">
    <div class="container">
        <div class="row mt-5">
        <div class="col-lg-6 col-md-6 col-sm-12">
            <div class="general-donation-logo" align="left">
                <img style="width:160px; height:auto;" src="https://fundraise.alkhidmat.org/assets/images/Alkhidmat_Foundation_Pakistan-logo.png" alt="ALkhidmat Foundation">
            </div>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-12" align="right">
            <a class="btn btn-primary" href="https://{{ $domain }}"><i class="fa fa-arrow-left"></i> Go Back</a>
        </div>
    </div>
    </div>

    <!-- Multisteps Donation Section Start -->
    <remote-checkout>


    </remote-checkout>
    <!-- Multisteps Donation Section End -->
</main><!-- End #main -->
@endsection
@push('script')

    <script>
        let cart = {};
        const URL_ORDER_CREATE = '@php echo route('remote_checkout.order_create',['domain'=>$domain]) @endphp';

        const programs = @json($programs);
        const icon_path = '/@php echo imagePath()['generalDonationProgram']['path'] @endphp/';
    </script>
    <script src="{{ $mcb_checkout_url }}"
            data-error="errorCallback"
            data-complete="@php echo route('remote_checkout.order_update') @endphp"
            data-cancel="cancelCallback">
    </script>
    <script>
        //MCB code start

        function errorCallback(error) {
            console.log(JSON.stringify(error));
        }
        function cancelCallback() {
            console.log('Payment cancelled');
        }
        //MCB code end
    </script>

    @vite('resources/js/app.js');
    <!--{{-- <script src="{{ asset('js/app.js') }}"></script> --}}-->
    <!--{{-- <script src="{{ asset('js/test.js') }}"></script> --}}-->

@endpush
@push('style')

    <link rel="stylesheet" href="{{asset('css/app.css') }}">
    <link rel="stylesheet" href="{{asset('assets/country/flags.min.css') }}">
    <link rel="stylesheet" href="{{asset('assets/country/flags-custom.css') }}">
@endpush
