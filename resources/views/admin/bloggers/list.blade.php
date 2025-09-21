@extends('admin.layouts.app')

@section('panel')

    <div class="row">

        <div class="col-lg-12">
            <div class="card b-radius--10 ">
                <div class="card-body p-0">
                    <div class="table-responsive--md  table-responsive">
                        <table class="table table-striped">
                            <thead>
                            <tr>
                                <th scope="col">@lang('Blogger')</th>
                                <th scope="col">@lang('Username')</th>
                                <th scope="col">@lang('Email')</th>
                                <th scope="col">@lang('Phone')</th>
                                <th scope="col">@lang('Joined At')</th>
                                <th scope="col">@lang('2FA Status')</th>
                                <th scope="col">@lang('Action')</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($bloggers as $blogger)
                            <tr>
                                <td data-label="@lang('Blogger')">
                                    <div class="blogger">
                                        <div class="thumb">
                                            <img src="{{ getImage(imagePath()['prof']['path']. $blogger->image,'100x100')}}" alt="image">
                                        </div>
                                        <span class="name">{{$blogger->fullname}}</span>
                                    </div>
                                </td>
                                <td data-label="@lang('Username')"><a href="{{ route('admin.bloggers.detail', $blogger->id) }}">{{ $blogger->username }}</a></td>
                                <td data-label="@lang('Email')">{{ $blogger->email }}</td>
                                <td data-label="@lang('Phone')">{{ $blogger->mobile }}</td>
                                <td data-label="@lang('Joined At')">{{ showDateTime($blogger->created_at) }}</td>
                                <td data-label="@lang('2FA Status')">@if($blogger->ts) On @else Off @endif</td>
                                <td data-label="@lang('Action')">
                                    <a href="{{ route('admin.bloggers.detail', $blogger->id) }}" class="icon-btn m-1" data-toggle="tooltip" title="" data-original-title="Details">
                                        <i class="las la-desktop text--shadow"></i>
                                    </a>
                                    <a href="{{ route('admin.bloggers.email.single', $blogger->id) }}" class="icon-btn m-1" data-toggle="tooltip" title="" data-original-title="Details">
                                        <i class="las la-envelope text--shadow"></i>
                                    </a>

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
                </div>
                <div class="card-footer my-4 p-0 bg-white border-top-0">
                    {{ $bloggers->links('admin.partials.paginate') }}
                </div>
            </div><!-- card end -->
        </div>


    </div>
@endsection



@push('breadcrumb-plugins')
    <div class="row">
        <form id="frmSearch" action="{{route('admin.bloggers.search',$scope ?? str_replace('admin.bloggers.', '', request()->route()->getName()))}}" method="GET" class="form-inline float-sm-right">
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
                    <input type="text" name="search" class="form-control" placeholder="Username, Email, Phone" value="{{ $search ?? '' }}">
                    <div class="input-group-append">
                        <button class="btn btn--primary" type="submit"><i class="fa fa-search"></i></button>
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
