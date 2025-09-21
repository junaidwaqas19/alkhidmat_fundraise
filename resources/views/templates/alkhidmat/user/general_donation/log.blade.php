@extends($activeTemplate.'layouts.frontend')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center my-5">
        <form name="donationLogs" method="get" action="{{ route('user.general_donation.logs') }}">
        <!--<table class="table table-bordered table--light" width="100%">-->
            <table class="table table-striped" width="100%">
            <thead>
            <tr>
                <th>Filter</th>
                <th>
                    <select name="status" onchange="this.form.submit()">
                        <option value="-1" @if($status === -1) selected @endif>All</option>
                        {{-- <!--<option value="{{  \App\GeneralDonationTransaction::$PENDING }}" @if($status == \App\GeneralDonationTransaction::$PENDING) selected @endif>Pending</option>--> --}}
                        <option value="{{ \App\Models\GeneralDonationTransaction::$SUCCESS }}" @if($status == \App\Models\GeneralDonationTransaction::$SUCCESS) selected @endif>Successful</option>
                        {{-- <!--<option value="{{ \App\GeneralDonationTransaction::$CANCELLED }}" @if($status == \App\GeneralDonationTransaction::$CANCELLED) selected @endif>Cancelled</option>--> --}}
                        <option value="{{ \App\Models\GeneralDonationTransaction::$INCOMPLETE }}" @if($status == \App\Models\GeneralDonationTransaction::$INCOMPLETE) selected @endif>Incomplete</option>
                    </select>
                </th>
                <th colspan="12"></th>
            </tr>
            <tr class="text-center bg-primary text-white">
                <th scope="col">@lang('Sr#')</th>
                <th scope="col">@lang('Transaction ID')</th>
                <th scope="col">@lang('Name')</th>
                <th scope="col">@lang('Email')</th>
                <th scope="col">@lang('Phone')</th>
                <th scope="col">@lang('Address')</th>
                <th scope="col">@lang('City')</th>
                <th scope="col">@lang('Country')</th>
                <th scope="col">@lang('Amount')</th>
                <th scope="col">@lang('Date')</th>
                <th scope="col">@lang('Status')</th>
                <th scope="col">@lang('Action')</th>
            </tr>
            </thead>


            <tbody>
            @forelse ($generalDonationTransactions as $key => $generalDonationTransaction)
                <tr class="text-center">
                    <td data-label="@lang('Serial')"><b>{{++$key}}</b></td>
                    <td data-label="@lang('trx')">{{$generalDonationTransaction->order_id}}</td>
                    <td data-label="@lang('Name')">{{$generalDonationTransaction->fullname}}</td>
                    <td data-label="@lang('Email')">{{$generalDonationTransaction->email}}</td>
                    <td data-label="@lang('Phone')">{{$generalDonationTransaction->phone}}</td>
                    <td data-label="@lang('Address')">{{$generalDonationTransaction->address}}</td>
                    <td data-label="@lang('City')">{{$generalDonationTransaction->city}}</td>
                    <td data-label="@lang('Country')">{{$generalDonationTransaction->country}}</td>
                    <td data-label="@lang('Amount')">{{$general->cur_sym}} {{ getAmount($generalDonationTransaction->total) }} </td>
                    <td data-label="@lang('Date')">{{$generalDonationTransaction->created_at}}</td>
                    <td data-label="@lang('Status')">{{$generalDonationTransaction->status_text}}</td>

                    <td data-label="@lang('Action')" class="d-flex -justify-content-between">
                        <a class="btn btn-primary text-white" href="{{route('user.general_donation.log.details',$generalDonationTransaction->id)}}"><i class="fa fa-eye donation-view text-white" title="Show Info"></i> View</a>
                    </td>


                </tr>
            @empty
                <tr>
                    <td data-label="@lang('No Donation')"  colspan="12">
                        <p class="text-center"><i class="fas fa-laugh"></i> @lang('No Donation Found') <i class="fas fa-laugh"></i></p>
                    </td>
                </tr>
            @endforelse
            </tbody>

        </table>
        <div class="d-flex justify-content-around">
            {!! $generalDonationTransactions->links()   !!}
        </div>

        </form>
    </div>
</div>
@endsection

@push('style')
    <style>
        .bg-table-custom{
            background: #16C26B;
            color:#ffffff;
            text-align: center;
        }
        .donation-view{
            color: #16C26B;
        }

        i.fa.fa-edit{
            font-size:25px;
            font-weight: bolder
        }

        .custom-font-success{
            color: #16C26B;
        }

        .custom-font-error{
            color: #E2B748;
        }

        .custom-font-reject{
            color: #FF031B;
        }
    </style>
@endpush
