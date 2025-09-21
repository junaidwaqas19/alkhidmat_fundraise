@extends($activeTemplate.'layouts.frontend')

@section('content')
    <div class="container">
        <div class="row justify-content-center my-4">
            <div class="col-lg-6 col-md-6">
                @if(Auth::user()->ts)
                    <div class="card">
                        <div class="card-header bg-style">
                            <h5 class="card-title ">@lang('Waiting for admin approval')</h5>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

@endsection

@push('script')
    <script>
        'use strict';
        function myFunction() {
            var copyText = document.getElementById("referralURL");
            copyText.select();
            copyText.setSelectionRange(0, 99999);
            /*For mobile devices*/
            document.execCommand("copy");
            iziToast.success({message: "Copied: " + copyText.value, position: "topRight"});

        }
    </script>
@endpush

@push('style')
    <style>
        .bg-style{
            background: #3cc366 !important;
        }
    </style>
@endpush


