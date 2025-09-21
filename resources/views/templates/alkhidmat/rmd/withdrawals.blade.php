@extends($activeTemplate.'layouts.frontend')
@section('content')
    <div class="container">
        <div class="row my-5">
            <div class="col-12 justify-content-right mb-3">
                <form id="frmSearch" action="{{route('rmd.withdraw.search',$scope ?? str_replace('rmd.withdraw.', '', request()->route()->getName()))}}" method="GET" class="form-inline float-sm-right">
                    <div class="input-group has_append">
                        <input type="text" name="search" class="form-control" placeholder="@lang('Trx Id/Username')"
                               value="{{ $search ?? '' }}">
                        <div class="input-group-append">
                            <button class="btn btn--primary" type="submit"><i class="fa fa-search"></i></button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-12">
                <div class="card b-radius--10 ">
                    <div class="card-body p-0">
                        <div class="table-responsive--sm table-responsive">
                            <table class="table table-bordered table--light">
                                <thead>
                                <tr>
                                    <th scope="col">@lang('Date')</th>
                                    <th scope="col">@lang('Campaign')</th>
                                    <th scope="col">@lang('Amount')</th>
                                    <th scope="col">@lang('Region')</th>
                                    <th scope="col">@lang('Email')</th>
                                    <th scope="col">@lang('Mobile')</th>
                                    <th scope="col">@lang('Bank Details')</th>
                                    <th scope="col">@lang('Status')</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse($withdrawals as $withdraw)
                                    @php
                                        $details = ($withdraw->withdraw_information != null) ? json_encode($withdraw->withdraw_information) : null;
                                    @endphp
                                    <tr>
                                        <td data-label="@lang('Date')">{{ showDateTime($withdraw->created_at) }}</td>
                                        <td data-label="@lang('Campaign')">
                                            {{ $withdraw->campaign->short_title }}
                                        </td>
                                        <td data-label="@lang('Amount')" class="budget font-weight-bold">{{ getAmount($withdraw->amount) }} {{$general->cur_text}}</td>
                                        <td data-label="@lang('Region')" class="budget text-danger">{{ $withdraw->user->region->name}}</td>
                                        <td data-label="@lang('Email')" class="budget text-danger">{{ $withdraw->user->email}}</td>
                                        <td data-label="@lang('Mobile')" class="budget">{{ $withdraw->user->mobile }}</td>
                                        <td data-label="@lang('Bank Details')" class="budget">{!! $withdraw->formatted_info !!}</td>
                                        <td data-label="@lang('Status')">
                                            <form action="{{route('rmd.withdraw.setStatus',['id'=>$withdraw->id])}}" method="post">
                                                @csrf
                                                <select name="status" id="status" onchange="this.form.submit();">
                                                    <option value="1" @if($withdraw->is_approved) selected @endif>@lang('Pending') </option>
                                                    <option value="4" @if($withdraw->is_processing) selected @endif>@lang('Processing') </option>
                                                    <option value="5" @if($withdraw->is_completed) selected @endif>@lang('Completed') </option>
                                                </select>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-muted text-center" colspan="100%">{{ trans($empty_message) }}</td>
                                    </tr>
                                @endforelse

                                </tbody>
                            </table><!-- table end -->
                        </div>
                        <div class="py-4">
                            {{ $withdrawals->links($activeTemplate . '.partials.paginate') }}
                        </div>
                    </div>
                </div><!-- card end -->
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script src="{{ asset($activeTemplateTrue . 'js/vendor/datepicker.min.js') }}"></script>
    <script src="{{ asset($activeTemplateTrue . 'js/vendor/datepicker.en.js') }}"></script>
    <script>
        'use strict';
        $('.datepicker-here').datepicker();
    </script>
@endpush
