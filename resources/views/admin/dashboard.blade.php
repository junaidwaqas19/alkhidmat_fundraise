@extends('admin.layouts.app')
@push('script')

    <script src="{{asset('assets/admin/js/vendor/apexcharts.min.js')}}"></script>
    <script src="{{asset('assets/admin/js/vendor/chart.js.2.8.0.js')}}"></script>
@endpush
@section('panel')
    <section>
        <div class="row mb-20">
            <div class="col-xl-3 col-lg-4 col-sm-6 mb-20">
                <form action="{{route('admin.dashboard')}}" method="GET" class="form-inline float-sm-right">
                    <div class="input-group has_append  mr-2">
                        <input name="searchDate" type="text" data-range="true" data-multiple-dates-separator=" - " data-language="en" class="dateSearch form-control" data-position='bottom right' placeholder="@lang('Min Date - Max date')" autocomplete="off" value="{{ @$searchDate }}">
                        <div class="input-group-append">
                            <button class="btn btn--primary" type="submit"><i class="fa fa-search"></i></button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
    <section id="main-content">
        @include('admin.dashboard.main')
    </section>
@endsection

@push('script')
    <script src="{{ asset('assets/admin/js/vendor/datepicker.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/vendor/datepicker.en.js') }}"></script>

    <script>
        $('.dateSearch').datepicker({
            format: 'm/d/Y'
        });
    </script>
@endpush
