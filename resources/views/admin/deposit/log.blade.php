@extends('admin.layouts.app')

@section('panel')
    <div class="row">
        @if(request()->routeIs('admin.deposit.list') || request()->routeIs('admin.deposit.method') || request()->routeIs('admin.managers.deposits') || request()->routeIs('admin.deposit.dateSearch') || request()->routeIs('admin.managers.deposits.method'))
            <div class="col-xl-4 col-sm-6 mb-30">
                <div class="widget-two box--shadow2 b-radius--5 bg--success">
                    <div class="widget-two__content">
                        <h2 class="text-white">{{ $general->cur_sym }}{{ getAmount($deposits->where('status',1)->sum('amount')) }}</h2>
                        <p class="text-white">@lang('Successful Deposit')</p>
                    </div>
                </div><!-- widget-two end -->
            </div>
            <div class="col-xl-4 col-sm-6 mb-30">
                <div class="widget-two box--shadow2 b-radius--5 bg--6">
                    <div class="widget-two__content">
                        <h2 class="text-white">{{ $general->cur_sym }}{{ getAmount($deposits->where('status',2)->sum('amount')) }}</h2>
                        <p class="text-white">@lang('Pending Deposit')</p>
                    </div>
                </div><!-- widget-two end -->
            </div>
            <div class="col-xl-4 col-sm-6 mb-30">
                <div class="widget-two box--shadow2 b-radius--5 bg--pink">
                    <div class="widget-two__content">
                        <h2 class="text-white">{{ $general->cur_sym }}{{ getAmount($deposits->where('status',3)->sum('amount')) }}</h2>
                        <p class="text-white">@lang('Unapproved Deposit')</p>
                    </div>
                </div><!-- widget-two end -->
            </div>
        @endif
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-body p-0">
                    <div class="table-responsive--sm table-responsive">
                        <table class="table table-striped">
                            <thead>
                            <tr>
                                <th scope="col">@lang('Date')</th>
                                <th scope="col">@lang('Trx Number')</th>
                                <th scope="col">@lang('Campaign')</th>
                                <th scope="col">@lang('Donor UserName')</th>
                                <th scope="col">@lang('Donor Mobile')</th>
                                <th scope="col">@lang('Donor Email')</th>
                                <th scope="col">@lang('Method')</th>
                                <th scope="col">@lang('Amount')</th>
                                <th scope="col">@lang('Charge')</th>
                                <th scope="col">@lang('After Charge')</th>
                                <th scope="col">@lang('Payable')</th>

                                @if(request()->routeIs('admin.deposit.pending') || request()->routeIs('admin.deposit.approved'))
                                    <th scope="col">@lang('Action')</th>

                                @elseif(request()->routeIs('admin.deposit.list') || request()->routeIs('admin.deposit.search') || request()->routeIs('admin.managers.deposits') || request()->routeIs('admin.deposit.method') || request()->routeIs('admin.deposit.dateSearch') || request()->routeIs('admin.managers.deposits.method'))
                                    <th scope="col">@lang('Status')</th>
                                @endif
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($deposits as $deposit)

                                @php
                                    $details = ($deposit->detail != null) ? json_encode($deposit->detail) : null;
                                @endphp
                                <tr>
                                    <td data-label="@lang('Date')"> {{ showDateTime($deposit->created_at) }}</td>
                                    <td data-label="@lang('Trx Number')" class="font-weight-bold text-uppercase">{{ $deposit->trx }}</td>
                                    <td data-label="@lang('Campaign')">
                                        <a href="{{route('admin.fundrise.edit',['slug'=>@$deposit->campaign->slug,'id'=>@$deposit->campaign->id])}}">{{@$deposit->campaign->short_title}}</a>
                                    </td>
                                    <td data-label="@lang('Donor Username')"><a href="{{route('admin.donors.detail',['id'=>@$deposit->donor_id])}}">{{@$deposit->donor->username}}</a></td>
                                    <td data-label="@lang('Donor Mobile')"><a href="{{route('admin.donors.detail',['id'=>@$deposit->donor_id])}}">{{@$deposit->donor->mobile}}</a></td>
                                    <td data-label="@lang('Donor Email')"><a href="{{route('admin.donors.detail',['id'=>@$deposit->donor_id])}}">{{@$deposit->donor->email}}</a></td>
                                    <td data-label="@lang('Method')">
                                        {{$deposit->gateway->name}}

                                    </td>
                                    <td data-label="@lang('Amount')" class="font-weight-bold">{{ getAmount($deposit->amount ) }} {{ $general->cur_text }}</td>
                                    <td data-label="@lang('Charge')" class="text-success">{{ getAmount($deposit->charge)}} {{ $general->cur_text }}</td>
                                    <td data-label="@lang('After Charge')">
                                        {{ getAmount($deposit->amount+$deposit->charge) }} {{ $general->cur_text }}
                                    </td>
                                    <td data-label="@lang('Payable')" class="font-weight-bold">
                                        {{ getAmount($deposit->final_amo) }} {{$deposit->method_currency}}
                                    </td>

                                    @if(request()->routeIs('admin.deposit.approved') || request()->routeIs('admin.deposit.pending'))

                                        <td data-label="@lang('Action')">
                                            <a href="{{ route('admin.deposit.details', $deposit->id) }}"
                                               class="icon-btn ml-1 " data-toggle="tooltip" title="" data-original-title="Detail">
                                                <i class="la la-eye"></i>
                                            </a>
                                        </td>

                                    @elseif(request()->routeIs('admin.deposit.list')  || request()->routeIs('admin.deposit.search') || request()->routeIs('admin.managers.deposits') || request()->routeIs('admin.deposit.method') || request()->routeIs('admin.deposit.dateSearch') || request()->routeIs('admin.managers.deposits.method'))
                                        <td data-label="@lang('Status')">
                                            @if($deposit->status == 2)
                                                <span class="badge badge--warning">@lang('Pending')</span>
                                            @elseif($deposit->status == 1)
                                                <span class="badge badge--success">@lang('Approved')</span>
                                            @elseif($deposit->status == 3)
                                                <span class="badge badge--danger">@lang('Unapproved')</span>
                                            @endif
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
                    {{ $deposits->links('admin.partials.paginate') }}
                </div>
            </div><!-- card end -->
        </div>
    </div>



@endsection


@push('breadcrumb-plugins')
    <div class="row">
        <form id="frmSearch" action="{{route('admin.deposit.search',$scope ?? str_replace('admin.deposit.', '', request()->route()->getName()))}}" method="GET" class="form-inline float-sm-right">
            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12">
                <div class="export-csv-button">
                    <button id="btnExport" class="btn btn--success" type="button">Export <i class="fas fa-file-excel"></i> </button>
                    <input type="hidden" name="export" value="0">
                </div>
            </div>

            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12">

                <div class="input-group has_append  mr-2">
                    <input name="date" type="text" data-range="true" data-multiple-dates-separator=" - " data-language="en" class="datepicker-here form-control" data-position='bottom right' placeholder="@lang('Min Date - Max date')" autocomplete="off" value="{{ @$dateSearch }}">
                    <div class="input-group-append">
                        <button class="btn btn--primary" type="submit"><i class="fa fa-search"></i></button>
                    </div>
                </div>



            </div>
            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12">
                <div class=" bd-highlight">
                    <div class="input-group has_append">
                        <input type="text" name="search" class="form-control" placeholder="@lang('Name, User, Title, Cate...')" value="{{ @$search }}"
                               id="myInput">
                        <div class="input-group-append">
                            <span class="bg--primary px-3"><i class="fa fa-search mt-2"></i></span>
                        </div>
                    </div>
                </div>

            </div>
        </form>
    </div>

@endpush


@push('script')
    <script src="{{ asset('assets/admin/js/vendor/datepicker.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/vendor/datepicker.en.js') }}"></script>
    <script>
        'use strict';
        // date picker

        $('#btnExport').on('click',function (e){
            e.preventDefault();
            let form = $('#frmSearch');
            $('input[name="export"]',form).val('1');
            $(form).attr('target','_blank').submit();
            $('input[name="export"]',form).val('0');
            $(form).attr('target','_self');
        });
    </script>
@endpush
