@extends('admin.layouts.app')

@section('panel')
    <div class="row">
        @if(request()->routeIs('admin.withdraw.log') || request()->routeIs('admin.withdraw.method') || request()->routeIs('admin.managers.withdrawals') || request()->routeIs('admin.managers.withdrawals.method'))
            <div class="col-xl-4 col-sm-6 mb-30">
                <div class="widget-two box--shadow2 b-radius--5 bg--success">
                    <div class="widget-two__content">
                        <h2 class="text-white">{{ $general->cur_sym }}{{ getAmount($withdrawals->where('status',1)->sum('amount')) }}</h2>
                        <p class="text-white">@lang('Approved Withdrawals')</p>
                    </div>
                </div><!-- widget-two end -->
            </div>
            <div class="col-xl-4 col-sm-6 mb-30">
                <div class="widget-two box--shadow2 b-radius--5 bg--6">
                    <div class="widget-two__content">
                        <h2 class="text-white">{{ $general->cur_sym }}{{ getAmount($withdrawals->where('status',2)->sum('amount')) }}</h2>
                        <p class="text-white">@lang('Pending Withdrawals')</p>
                    </div>
                </div><!-- widget-two end -->
            </div>
            <div class="col-xl-4 col-sm-6 mb-30">
                <div class="widget-two box--shadow2 b-radius--5 bg--pink">
                    <div class="widget-two__content">
                        <h2 class="text-white">{{ $general->cur_sym }}{{ getAmount($withdrawals->where('status',3)->sum('amount')) }}</h2>
                        <p class="text-white">@lang('Rejected Withdrawals')</p>
                    </div>
                </div><!-- widget-two end -->
            </div>
        @endif
        <div class="col-lg-12">
            <div class="card b-radius--10 ">
                <div class="card-body p-0">

                    <div class="table-responsive--sm table-responsive">
                        <table class="table table-striped">
                            <thead>
                            <tr>
                                <th scope="col">@lang('Date')</th>
                                <th scope="col">@lang('Trx Number')</th>
                                @if(!request()->routeIs('admin.managers.withdrawals') && !request()->routeIs('admin.managers.withdrawals.method'))
                                    <th scope="col">@lang('Username')</th>
                                @endif
                                <th scope="col">@lang('Method')</th>
                                <th scope="col">@lang('Amount')</th>
                                <th scope="col">@lang('Charge')</th>
                                <th scope="col">@lang('After Charge')</th>
                                <th scope="col">@lang('Payable')</th>
                                @if(request()->routeIs('admin.withdraw.pending'))
                                    <th scope="col">@lang('Action')</th>
                                @elseif(request()->routeIs('admin.withdraw.log') || request()->routeIs('admin.withdraw.search')  || request()->routeIs('admin.managers.withdrawals') || request()->routeIs('admin.withdraw.method'))
                                    <th scope="col">@lang('Status')</th>
                                @endif

                                @if(request()->routeIs('admin.withdraw.completed') || request()->routeIs('admin.withdraw.processing') || request()->routeIs('admin.withdraw.approved') || request()->routeIs('admin.withdraw.rejected') || request()->routeIs('admin.managers.withdrawals.method'))
                                    <th scope="col">@lang('Info')</th>
                                @endif

                            </tr>
                            </thead>
                            <tbody>
                            @forelse($withdrawals as $withdraw)
                                @php
                                    $details = ($withdraw->withdraw_information != null) ? json_encode($withdraw->withdraw_information) : null;
                                @endphp
                                <tr>
                                    <td data-label="@lang('Date')">{{ showDateTime($withdraw->created_at) }}</td>
                                    <td data-label="@lang('Trx Number')" class="font-weight-bold">{{ strtoupper($withdraw->trx) }}</td>
                                    @if(!request()->routeIs('admin.managers.withdrawals') && !request()->routeIs('admin.managers.withdrawals.method'))
                                        <td data-label="@lang('Username')">
                                            <a href="{{ route('admin.managers.detail', $withdraw->user_id) }}">{{ optional($withdraw->user)->username }}</a>
                                        </td>
                                    @endif
                                    <td data-label="@lang('Method')">
                                        @if(request()->routeIs('admin.managers.withdrawals') || request()->routeIs('admin.managers.withdrawals'))
                                            <a href="{{ route('admin.managers.withdrawals.method',[$withdraw->method->id,@$type?$type:'all',$userId]) }}"> {{ optional($withdraw->method)->name }}</a>
                                        @else
                                            <a href="{{ route('admin.withdraw.method',[$withdraw->method->id,@$type]) }}"> {{ optional($withdraw->method)->name }}</a>
                                        @endif
                                    </td>
                                    <td data-label="@lang('Amount')" class="budget font-weight-bold">{{ getAmount($withdraw->amount) }} {{$general->cur_text}}</td>
                                    <td data-label="@lang('Charge')" class="budget text-danger">{{ getAmount($withdraw->charge) }} {{$general->cur_text}}</td>
                                    <td data-label="@lang('After Charge')" class="budget">{{ getAmount($withdraw->after_charge) }} {{$general->cur_text}}</td>

                                    <td data-label="@lang('Payable')" class="budget font-weight-bold">{{ getAmount($withdraw->final_amount) }} {{ $withdraw->currency }} </td>
                                    @if(request()->routeIs('admin.withdraw.pending'))

                                        <td data-label="@lang('Action')">
                                            <a href="{{ route('admin.withdraw.details', $withdraw->id) }}"
                                               class="icon-btn ml-1 " data-toggle="tooltip" title=""
                                               data-original-title="@lang('Detail')">
                                                <i class="la la-eye"></i>
                                            </a>
                                        </td>
                                    @elseif(request()->routeIs('admin.withdraw.log') || request()->routeIs('admin.withdraw.search') || request()->routeIs('admin.managers.withdrawals') || request()->routeIs('admin.withdraw.method') ||  request()->routeIs('admin.managers.withdrawals.method'))
                                        <td data-label="@lang('Status')">
                                            @if($withdraw->is_approved)
                                                <span class="badge badge-warning">@lang('Pending')</span>
                                            @elseif($withdraw->is_processing)
                                                <span class="badge badge-warning">@lang('In Process')</span>
                                            @elseif($withdraw->is_pending)
                                                <span class="badge badge-warning">@lang('Pending')</span>
                                            @elseif($withdraw->is_completed)
                                                <span class="badge badge-success">@lang('Completed')</span>
                                                <button class="btn btn-info btn-rounded badge approveBtn" data-admin_feedback="{{$withdraw->admin_feedback}}"><i class="fa fa-info"></i></button>
                                            @elseif($withdraw->is_rejected)
                                                <span class="badge badge-danger">@lang('Unapproved')</span>
                                                <button class="btn btn-info btn-rounded badge approveBtn" data-admin_feedback="{{$withdraw->admin_feedback}}"><i class="fa fa-fw fa-info"></i></button>
                                            @endif
                                        </td>
                                    @endif
                                    @if(request()->routeIs('admin.withdraw.completed') || request()->routeIs('admin.withdraw.processing') || request()->routeIs('admin.withdraw.approved') || request()->routeIs('admin.withdraw.rejected'))
                                        <td data-label="Info">
                                            <a href="{{ route('admin.withdraw.details', $withdraw->id) }}"
                                               class="icon-btn ml-1 " data-toggle="tooltip" title=""
                                               data-original-title="@lang('Detail')">
                                                <i class="la la-desktop"></i>
                                            </a>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-muted text-center" colspan="100%">{{ trans($empty_message) }}</td>
                                </tr>
                            @endforelse

                            </tbody>
                        </table><!-- table end -->
                    </div>
                </div>

                <div class="card-footer my-4 p-0 bg-white border-top-0">
                    {{ $withdrawals->links('admin.partials.paginate') }}
                </div>
            </div><!-- card end -->
        </div>
    </div>
    {{-- Detail MODAL --}}
    <div id="detailModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Details')</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">

                    <div class="withdraw-detail"></div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">@lang('Close')</button>
                </div>
            </div>
        </div>
    </div>
@endsection




@push('breadcrumb-plugins')
    <div class="row">

        @if(!request()->routeIs('admin.managers.withdrawals') && !request()->routeIs('admin.managers.withdrawals.method'))
            <form id="frmSearch" action="{{route('admin.withdraw.search',$scope ?? str_replace('admin.withdraw.', '', request()->route()->getName()))}}" method="GET" class="form-inline float-sm-right">
                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12">
                    <div class="export-csv-button">
                        <button id="btnExport" class="btn btn--success" type="button">Export <i class="fas fa-file-excel"></i> </button>
                        <input type="hidden" name="export" value="0">
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12">
                    <div class="input-group has_append  mr-2">
                        <input name="date" type="text" data-range="true" data-multiple-dates-separator=" - " data-language="en" class="datepicker-here form-control" data-position='bottom right' placeholder="@lang('Min Date - Max date')" autocomplete="off" value="{{ @$dateSearch }}">
                        <input type="hidden" name="method" value="{{ @$method->id }}">
                        <div class="input-group-append">
                            <button class="btn btn--primary" type="submit"><i class="fa fa-search"></i></button>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12">
                    <div class="input-group has_append">
                        <input type="text" name="search" class="form-control" placeholder="@lang('Trx Id/Username')"
                               value="{{ $search ?? '' }}">
                        <div class="input-group-append">
                            <button class="btn btn--primary" type="submit"><i class="fa fa-search"></i></button>
                        </div>
                    </div>

                </div>
            </form>
        @endif
    </div>

@endpush
@push('script')
    <script src="{{ asset('assets/admin/js/vendor/datepicker.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/vendor/datepicker.en.js') }}"></script>
    <script>
        'use strict';
        $('#btnExport').on('click',function (e){
            e.preventDefault();
            let form = $('#frmSearch');
            $('input[name="export"]',form).val('1');
            $(form).attr('target','_blank').submit();
            $('input[name="export"]',form).val('0');
            $(form).attr('target','_self');
        });
        $('.approveBtn').on('click', function() {
            var modal = $('#detailModal');
            var feedback = $(this).data('admin_feedback');

            modal.find('.withdraw-detail').html(`<p> ${feedback} </p>`);
            modal.modal('show');
        });
    </script>
@endpush
