@extends('admin.layouts.app')
@section('panel')

    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-body p-0">

                    <div class="table-responsive--md table-responsive">
                        <table class="table table-striped" id="myTable">
                            <thead>
                                <tr>
                                    <th scope="col">@lang('User')</th>
                                    <th scope="col">@lang('Category')</th>
                                    <th scope="col">@lang('Title')</th>
                                    <th scope="col">@lang('Goal')</th>
                                    <th scope="col">@lang('Deadline')</th>
                                    <th scope="col">@lang('Status')</th>
                                    <th scope="col">@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody class="list">
                                @forelse($campaign as $key => $camp)
                                    <tr class="filt">

                                        <td data-label="@lang('User')">
                                            <a href="{{ route('admin.managers.detail', $camp->user->id) }}">{{ @$camp->user->firstname }}
                                                {{ $camp->user->lastname }}</a>
                                        </td>
                                        <td data-label="@lang('Category')">{{ @$camp->category->name }}</td>
                                        <td data-label="@lang('Title')">{{ shortDescription($camp->title, 30) }}</td>
                                        <td data-label="@lang('Goal')">{{ $general->cur_sym }} {{ getAmount($camp->goal) }}</td>
                                        <td data-label="@lang('Deadline')">{{ $camp->deadline }}</td>
                                        <td data-label="@lang('Status')">
                                            <span
                                                class="text--small badge font-weight-normal {{ $camp->status_class }}">{{ $camp->status_text }}</span>

                                        </td>
                                        <td data-label="@lang('Action')">
                                            <a href="{{ route('admin.fundrise.edit', ['slug' => $camp->slug, 'id' => $camp->id]) }}"
                                                class="icon-btn">
                                                <i class="las la-edit text--shadow"></i>
                                            </a>
                                            <a href="{{ route('admin.fundrise.editApprove', ['slug' => $camp->slug, 'id' => $camp->id]) }}"
                                               class="icon-btn  ml-1">
                                                <i class="fas fa-eye text--shadow"></i>
                                            </a>
                                            @if ($camp->approval != 1)
                                                <a href="javascript:void(0)" class="icon-btn btn--danger deactivateBtn  ml-1"
                                                    data-toggle="tooltip" title="" data-original-title="delete"
                                                    data-src={{ route('admin.fundrise.delete', ['slug' => $camp->slug, 'id' => $camp->id]) }}>
                                                    <i class="la la-trash"></i>
                                                </a>
                                            @endif

                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="100%" class="text-muted text-center">@lang($empty_message)</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>


                    </div>
                </div>
 @if($campaign->hasPages())
                <div class="card-footer my-4 p-0 bg-white border-top-0">
                    {{ $campaign->links('admin.partials.paginate') }}
                </div>
            @endif
            </div><!-- card end -->
        </div>
    </div>


    <div class="modal fade" tabindex="-1" role="dialog" id="modalDelete">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Delete Fund Request')</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p class="font-weight-bold">@lang('Are you Sure to delete ?')</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn--dark" data-dismiss="modal">@lang('Close')</button>
                    <a class="btn btn--danger text-light">@lang('Delete')</a>
                </div>
            </div>
        </div>
    </div>


@endsection

@push('breadcrumb-plugins')
    <div class="row">
        <form id="frmSearch" action="{{route('admin.fundrise.search',$scope ?? str_replace('admin.findrise.', '', request()->route()->getName()))}}" method="GET" class="form-inline float-sm-right">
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

    <script>
        'use strict';

        $('.deactivateBtn').on('click', function() {
            $('#modalDelete').find('a').attr('href', $(this).data('src'));
            $('#modalDelete').modal('show');

        });


        $("#myInput").on("keyup", function() {

            var value = $(this).val().toLowerCase();

            $("#myTable .filt").filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });

    </script>
        <script src="{{ asset('assets/admin/js/vendor/datepicker.min.js') }}"></script>
        <script src="{{ asset('assets/admin/js/vendor/datepicker.en.js') }}"></script>
        <script>
            'use strict';
            $('#btnExport').click(function (e){
                e.preventDefault();
                let form = $('#frmSearch');
                $('input[name="export"]',form).val('1');
                $(form).attr('target','_blank').submit();
                $('input[name="export"]',form).val('0');
                $(form).attr('target','_self');
            });
        </script>

@endpush
