@extends('admin.layouts.app')

@section('panel')
    <div class="row">

        <div class="col-lg-12">
            <div class="card b-radius--10 ">
                <div class="card-body p-0">

                    <div class="table-responsive--sm table-responsive">
                        <table class="table table-striped">
                            <thead>
                            <tr>
                                <th scope="col">@lang('Date')</th>
                                <th scope="col">@lang('Username')</th>
                                <th scope="col">@lang('IP')</th>
                                <th scope="col">@lang('Location')</th>
                                <th scope="col">@lang('Browser')</th>
                                <th scope="col">@lang('OS')</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($login_logs as $log)
                                <tr>
                                    <td data-label="@lang('Date')">{{$log->created_at }}</td>
                                    <td data-label="@lang('Username')"><a href="{{ route('admin.bloggers.detail', ['id'=>$log->user_id])}}"> {{ ($log->user) ? $log->user->username : '' }}</a></td>
                                    <td data-label="@lang('IP')">
                                        <a href="{{route('admin.report.blogger.login.ipHistory',[$log->user_ip])}}">
                                            {{ $log->user_ip }}
                                        </a>
                                    </td>
                                    <td data-label="@lang('Location')">{{ $log->location }}</td>
                                    <td data-label="@lang('Browser')">{{ $log->browser }}</td>
                                    <td data-label="@lang('OS')">{{ $log->os }}</td>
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
                    {{ $login_logs->links('admin.partials.paginate') }}
                </div>
            </div><!-- card end -->
        </div>


    </div>
@endsection

@push('breadcrumb-plugins')
    <div class="row">
        <form id="frmSearch" action="{{route('admin.report.blogger.login.history.search',$scope ?? str_replace('admin.report.blogger.login.history.', '', request()->route()->getName()))}}" method="GET" class="form-inline float-sm-right">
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
