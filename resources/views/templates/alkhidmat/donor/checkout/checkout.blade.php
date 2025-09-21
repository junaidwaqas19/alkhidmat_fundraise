@extends($activeTemplate.'layouts.frontend')
@php $total = 0 @endphp
@section('content')

<main>
    <!--Campaigns start-->
    <section class="project-01-area pt-125 pb-100">
        <div class="container">

            <div class="row">
                <div class="col-sm-12">
                    <table class="table table-striped w-100">
                        <thead>
                        <tr>
                            <th>@lang('Campaign Title')</th>
                            <th class="text-center" style="width: 160px">@lang('Donation (PKR)')</th>
                            <th class="text-right" style="width: 118px" colspan="2">@lang('Action')</th>
                        </tr>
                        </thead>
                        <tbody>
                        @if(session('cart'))

                            @foreach(session('cart') as $id => $cartItem)
                                <?php $total += $cartItem['amount'] ?>
                                <tr>
                                    <td class="align-middle" >{{ $cartItem['name'] }}</td>
                                    <td class="text-center align-middle">
                                        <input class="form-control text-center pr-0 amount" name="amount" type="number" value="{{ $cartItem['amount'] }}">
                                    </td>
                                    <td class="text-right align-middle" colspan="2">
                                        <button data-id="{{ $id }}" class="btn btn-outline-success updateCart" data-toggle="tooltip" data-placement="top" title="Update Amount"><i class="far fa-upload"></i></button>
                                        <button data-id="{{ $id }}" class="btn btn-outline-danger removeCart" data-toggle="tooltip" data-placement="top" title="Delete"><i class="far fa-trash"></i></button>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                        </tbody>
                        <tfoot>
                        <tr>
                            <th> Make anonymous payment</th>
                            <th><input {{ session('anonymous') == 1 ? 'checked' : '' }} class="form-control text-center pr-0 checkbox" id="chkAnonymous" type="checkbox" value="1" name="anonymous"></th>
                            <th class="text-right">@lang('Subtotal')</th>
                            <th>@lang('PKR '){{ $total }}</th>
                        </tr>
                        </tfoot>
                    </table>
                </div>
                <div class="col-sm-12 text-right">
                    <a class="theme_btn theme_btn_bg" id="btnDonate" href="javascript:void(0);" data-animation="fadeInLeft" data-delay=".5s">Proceed To Checkout <i class="far fa-arrow-right"></i></a>
                </div>
            </div>

        </div>
    </section>
    <!--Campaigns end-->
</main>
@endsection

@push('script')
    <script type="text/javascript">
        $(".updateCart").click(function (e) {
            e.preventDefault();
            var ele = $(this);
            $.ajax({
                url: '{{ route('cart.update') }}',
                method: "patch",
                data: {_token: '{{ csrf_token() }}', id: ele.attr("data-id"), amount: ele.parents("tr").find(".amount").val()},
                success: function (response) {
                    window.location.reload();
                }
            });
        });
        $(".removeCart").click(function (e) {
            e.preventDefault();
            var ele = $(this);
            if(confirm("Are you sure")) {
                $.ajax({
                    url: '{{ route('cart.delete') }}',
                    method: "DELETE",
                    data: {_token: '{{ csrf_token() }}', id: ele.attr("data-id")},
                    success: function (response) {
                        window.location.reload();
                    }
                });
            }
        });
        $("#btnDonate").click(function (e){
            e.preventDefault();
            window.location.href = '{{ route('donor.donate') }}' + '?anonymous=' + ($('#chkAnonymous').is(':checked') ? '1' : '0');
        });
    </script>
@endpush
