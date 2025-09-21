@extends($activeTemplate.'layouts.frontend')

@section('content')
    <div class="container">
        <div class="row">

        </div>
        <div class="row mt-5">
            <div class="col-md-12 justify-content-right mb-3">
                <form id="frmSearch" action="{{route('user.fundrise.search',$scope ?? str_replace('user.fundrise.', '', request()->route()->getName()))}}" method="GET" class="form-inline float-sm-right">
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
                <div class="table-responsive--md  table-responsive">
                <table class="table table-bordered table--light">
                    <thead>
                    <tr>
                        <th scope="col">@lang('Campaign')</th>
                        <th scope="col">@lang('Goal')</th>
                        <th scope="col">@lang('Raised')</th>
                        <th scope="col">@lang('Withdrawn')</th>
                        {{--<th scope="col">@lang('Balance')</th>--}}
                        <th scope="col">@lang('Deadline')</th>
                        <th scope="col">@lang('Status')</th>
                        <th scope="col" style="width:150px">@lang('Action')</th>
                    </tr>
                    </thead>

                    <tbody>
                    @forelse ($campaign as $item)

                        <tr>
                            <td data-label="@lang('Campaign')">{{$item->short_title}}</td>
                            <td class="text-center" data-label="@lang('Goal')">{{$general->cur_sym}} {{getAmount($item->goal)}} </td>
                            <td class="text-center" data-label="@lang('Fund Raised')">{{$general->cur_sym}} {{getAmount($item->raised)}}</td>
                            <td class="text-center" data-label="@lang('Fund Withdrawn')">{{$general->cur_sym}} {{getAmount($item->withdrawn)}}</td>
                            {{--<td data-label="@lang('Available Balance')">{{$general->cur_sym}} {{getAmount($item->balance)}}</td>--}}
                            <td class="text-center" data-label="@lang('Deadline')">{{Carbon\Carbon::parse($item->deadline)->format("d M Y")}}</td>
                            <td class="text-center" data-label="@lang('Status')">
                                <p class="{{ $item->status_class }}">{{ $item->status_text }} @if($item->is_rejected)
                                        <button class="btn btn-info btn-rounded badge approveBtn" data-reject_reason="{{$item->reject_reason}}"><i class="fa fa-fw fa-info"></i></button>
                                    @endif</p>
                            </td>
                            <td data-label="@lang('Action')" class="text-center">
                                <div class="btn-group">
                                    <button class="btn btn-primary btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action</button>
                                    <div class="dropdown-menu" style="max-height: 200px; overflow-y: auto;">
                                        @if($item->complete_status==1)
                                            <a class="dropdown-item" href="{{route('user.withdraw.history',['campaign_id'=>$item->id])}}">
                                                <i class="fas fa-file-alt bg-primary text-white p-2 rounded"></i>
                                                Withdraw history
                                            </a>
                                            <a class="dropdown-item" href="{{route('user.withdraw.method',['campaign_id'=>$item->id])}}">
                                                <i class="fas fa-money-check-edit-alt bg-primary text-white p-2 rounded"></i>
                                                Withdraw
                                            </a>
                                        @endif

                                        @if($item->editable)
                                            <a class="dropdown-item" href="{{route('user.fundrise.edit',['slug'=>$item->slug,'id'=>$item->id])}}">
                                                <i class="fas fa-pen bg-primary text-white p-2 rounded"></i>
                                                Edit Request
                                            </a>
                                        @endif

                                        @if($item->deletable)
                                            <a class="dropdown-item" data-href="{{route('user.fundrise.delete',['slug'=>$item->slug,'id'=>$item->id])}}">
                                                <i class="fa fa-trash delete"></i>
                                                Request trash
                                            </a>
                                        @endif

                                        <a class="dropdown-item"
                                           href="{{route('user.campaign.view',['slug'=>$item->slug,'id'=>$item->id])}}">
                                            <i class="bg-success text-white p-2 rounded fa fa-eye"></i>
                                            View Campaign
                                        </a>

                                        @if($item->withdrawable)
                                            <a class="dropdown-item" href="{{route('user.donation.log',['log'=>$item->id])}}">
                                                <i class="fa fa-user bg-info text-white p-2 rounded"></i>
                                                Donors List
                                            </a>
                                        @endif

                                        @if($item->completable)
                                            <a class="dropdown-item complete" data-href="{{route('user.fundrise.makeComplete',['id'=>$item->id])}}">
                                                <i class="fas fa-check bg-warning text-white p-2 rounded"></i>
                                                Mark As Complete
                                            </a>
                                        @endif

                                        @if($item->pausable)
                                            @if($item->stop_status == 0)
                                                <a class="dropdown-item stopped" data-href="{{route('user.fundrise.stop',['id'=>$item->id])}}">
                                                    <i class="far fa-stop-circle bg-danger text-white p-2 rounded"></i>
                                                    Pause
                                                </a>
                                            @else
                                                <a class="dropdown-item stopped" data-href="{{route('user.fundrise.stop',['id'=>$item->id])}}">
                                                    <i class="fas fa-pause-circle bg-danger text-white p-2 rounded"></i>
                                                    @lang('Run')
                                                </a>
                                            @endif
                                        @endif

                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td data-label="@lang('No Requested Campaign')" colspan="100%">
                                <p class="text-center">
                                    <i class="fas fa-laugh"></i> @lang('No campaign found')
                                    <i class="fas fa-laugh"></i>
                                </p>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>

                </table>
            </div>
            </div>
        </div>
        <div class=" py-4">
            {{ $campaign->links($activeTemplate.'partials.paginate') }}
        </div>
    </div>


    <div class="modal fade" tabindex="-1" role="dialog" id="confirmModal">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Campaign Stop/Start')</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p class="text-center alarm text-danger"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">@lang('Close')</button>
                    <a type="button" class="btn btn-success text-white redirect">@lang('Save changes')</a>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" tabindex="-1" role="dialog" id="completeModal">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Campaign Complete')</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p class="text-danger text-center alarm"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">@lang('Close')</button>
                    <a type="button" class="btn btn-danger completeUrl">@lang('Mark As Complete')</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Reject Reason MODAL --}}
    <div id="detailModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Reject Reason')</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">

                    <div class="reject-reason"></div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">@lang('Close')</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')
    <style>
        .card {
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15)
        }

        .delete {
            padding: 7px 8px;
            background-color: #ea5455 !important;
            color: #ffffff;
            border-radius: 3px;
            font-size: 17px;
        }

        td .badge {
            color: #ffff !important;
        }

        .badge-danger {
            background: #ea5455;
            border-radius: 15px;
        }

        table tr td {
            white-space: nowrap;
        }

        .bg-table-custom {
            background: #16C26B;
            color: #ffffff;
            text-align: center;
        }

        /*i{
            color: #16C26B;
        }*/

        i.fa.fa-edit {
            padding: 7px 8px;
            background-color: #16C26B;
            color: #ffffff;
            border-radius: 3px;
            font-size: 17px;
        }


        .custom-font-success {
            color: #16C26B;
        }

        .custom-font-error {
            color: #E2B748;
        }

        .custom-font-reject {
            color: #FF031B;
        }

        .badge-primary {
            background: #16C26B;
            color: #ffffff;
            padding: 7px;
        }
    </style>
@endpush


@push('script')
    <script>
        'use strict';

        $(function () {
            $('.approveBtn').on('click', function() {
                var modal = $('#detailModal');
                var reject_reason = $(this).data('reject_reason');

                modal.find('.reject-reason').html(`<p> ${reject_reason} </p>`);
                modal.modal('show');
            });
            $('.stopped').on('click', function (e) {
                e.preventDefault();

                var url = $(this).data('href');

                var modal = $('#confirmModal');

                modal.find('.modal-body .alarm').text('Are you sure For this Action ?')
                modal.find('.redirect').attr('href', url);
                modal.modal('show');
            });


            $('.complete').on('click', function (e) {
                e.preventDefault();

                var url = $(this).data('href');

                var modal = $('#completeModal');

                modal.find('.modal-body .alarm').text('Are you sure For this Action. This Action Can not be Undo?');

                modal.find('.completeUrl').attr('href', url);
                modal.modal('show');
            });
        })
    </script>
@endpush
