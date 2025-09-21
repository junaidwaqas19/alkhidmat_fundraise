@extends($activeTemplate.'layouts.frontend')

@section('content')
    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="table-responsive--md  table-responsive">
                <table class="table table-bordered table--light">
                    <thead>
                    <tr>
                        <th scope="col">@lang('Serial')</th>
                        <th scope="col">@lang('Campaign')</th>
                        <th scope="col">@lang('Goal')</th>
                        <th scope="col">@lang('Fund Raised')</th>
                        <th scope="col">@lang('Deadline')</th>
                        <th scope="col">@lang('Status')</th>
                        <th scope="col">@lang('Action')</th>
                    </tr>
                    </thead>

                    <tbody>
                    @forelse ($campaign as $key => $item)
                        <tr>
                            <td class="text-center" data-label="@lang('Serial')">{{++$key}}</td>
                            <td data-label="@lang('Campaign')">{{shortDescription($item->title,20)}}</td>
                            <td class="text-center" data-label="@lang('Goal')">{{$general->cur_sym}} {{getAmount($item->goal)}} </td>
                            <td class="text-center" data-label="@lang('Fund Raised')">{{$general->cur_sym}} {{getAmount($item->donation->sum('donation'))}}</td>
                            <td class="text-center" data-label="@lang('Deadline')">{{$item->deadline}}</td>
                            <td class="text-center" data-label="@lang('Status')">
                                @if($item->approval == 1)
                                    <i class="fa fa-check"></i> @lang('Approved')
                                @endif
                            </td>
                            <td data-label="@lang('Action')" class="text-center">

                            <div class="btn-group">
                                <button class="btn btn-primary btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action</button>
                                <div class="dropdown-menu">
                                @if($item->deadline > Carbon\Carbon::now())
                                    <a class="dropdown-item" data-toggle="tooltip" data-placement="bottom" title="@lang('Edit Request')" href="{{route('user.fundrise.edit',['slug'=>$item->slug,'id'=>$item->id])}}">
                                        <i class="fas fa-pen bg-primary text-white p-2 rounded"></i> Edit Request
                                    </a>
                                    <a  class="dropdown-item" data-toggle="tooltip" data-placement="bottom" title="@lang('Delete Request')" data-href="{{route('user.fundrise.delete',['slug'=>$item->slug,'id'=>$item->id])}}">
                                        <i class="text-danger p-2 rounded fa fa-trash"></i> Delete Request
                                    </a>
                                @endif
                                <a  class="dropdown-item" data-toggle="tooltip" data-placement="bottom" title="@lang('View Campaign')" href="{{route('user.campaign.view',['slug'=>$item->slug,'id'=>$item->id])}}" class="">
                                    <i class="bg-success text-white p-2 rounded fa fa-eye"></i> View Campaign
                                </a>

                                <a  class="dropdown-item" data-toggle="tooltip" data-placement="bottom" title="@lang('Donors List')" href="{{route('user.donation.log',['log'=>$item->id])}}">
                                    <i class="fa fa-user bg-info text-white p-2 rounded"></i> Donors List
                                </a>
                                @if($item->complete_status == 0)
                                    <a  class="dropdown-item" data-toggle="tooltip" data-placement="bottom" title="@lang('Mark as Complete')" data-href="{{route('user.fundrise.makeComplete',['id'=>$item->id])}}" class="complete">
                                        <i class="fas fa-check bg-warning text-white p-2 rounded"></i> Mark as Complete
                                    </a>
                                @endif
                                @if($item->stop_status == 0)
                                    <a  class="dropdown-item" data-toggle="tooltip" data-placement="bottom" title="@lang('Pause')" data-href="{{route('user.fundrise.stop',['id'=>$item->id])}}" class="stopped">
                                        <i class="far fa-stop-circle bg-danger text-white p-2 rounded"></i> Pause Campaign
                                    </a>
                                @else
                                    <a  class="dropdown-item" data-toggle="tooltip" data-placement="bottom" title="@lang('Run')" data-href="{{route('user.fundrise.stop',['id'=>$item->id])}}" class="stopped">
                                        <i class="fas fa-pause-circle bg-danger text-white p-2 rounded"></i> Run Campaign
                                    </a>
                                @endif
                                </div>
                            </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="100%">
                                <p class="text-center font--size">
                                    <i class="fas fa-laugh"></i> @lang('No approved Campaign')
                                    <i class="fas fa-laugh"></i>
                                </p>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="py-4">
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
@endsection

@push('style')
    <style>
        .font--size {
            font-size: 25px;
        }

        table tr td {
            white-space: nowrap;
        }

        .bg-table-custom {
            background: #16C26B;
            color: #ffffff;
            text-align: center;
        }

        i {
            color: #16C26B;
        }

        i.fa.fa-edit {
            font-size: 25px;
            font-weight: bolder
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

                modal.find('.modal-body .alarm').text('Are you sure For this Action. This Action Can not be backed?');

                modal.find('.completeUrl').attr('href', url);
                modal.modal('show');
            });
        })
    </script>
@endpush
