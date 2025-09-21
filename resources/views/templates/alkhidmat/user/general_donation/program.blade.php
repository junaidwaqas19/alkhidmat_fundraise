@extends($activeTemplate.'layouts.frontend')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-body p-0">

                    <div class="table-responsive--md table-responsive">
                        <table class="table table-striped" id="myTable">
                            <thead>
                            <tr>

                                <th scope="col">@lang('Name')</th>
                                <th scope="col">@lang('Image')</th>
                                <th scope="col">@lang('Price')</th>
                                <th scope="col">@lang('Unit')</th>
                                <th scope="col">@lang('Title')</th>
                                <th scope="col">@lang('Placeholder')</th>
                                <th scope="col">@lang('Month Placeholder')</th>
                                <th scope="col">@lang('Enable Monthly')</th>
                                <th scope="col">@lang('Status')</th>
                                <th scope="col">@lang('Action')</th>
                            </tr>
                            </thead>
                            <tbody class="list">
                            @forelse($generalDonationPrograms as $key => $generalDonationProgram)
                                <tr class="filt">

                                    <td class="align-middle" data-label="@lang('Name')"><p class="h5">{{$generalDonationProgram->name}}</p></td>
                                    <td data-label="@lang('Image')">
                                        <div class="user justify-content-center">
                                            <div class="thumb"><img src="{{ asset(imagePath()['generalDonationProgram']['path']).'/'.$generalDonationProgram->icon}}" alt="image"></div>
                                        </div>
                                    </td>
                                    <td class="align-middle" data-label="@lang('Price')"><p class="h5">{{$generalDonationProgram->price}}</p></td>
                                    <td class="align-middle" data-label="@lang('Unit')"><p class="h5">{{$generalDonationProgram->unit}}</p></td>
                                    <td class="align-middle" data-label="@lang('Title')"><p class="h5">{{$generalDonationProgram->title}}</p></td>
                                    <td class="align-middle" data-label="@lang('Placeholder')"><p class="h5">{{$generalDonationProgram->placeholder}}</p></td>
                                    <td class="align-middle" data-label="@lang('Month Placeholder')"><p class="h5">{{$generalDonationProgram->month_placeholder}}</p></td>
                                    <td class="align-middle" data-label="@lang('Enable Monthly')"><span class="text-white p-2 h6 {{$generalDonationProgram->enable_monthly ? 'bg-success':'bg-danger'}}">{{$generalDonationProgram->enable_monthly ? 'Enabled':'Disabled'}}</span></td>
                                    <td class="align-middle" data-label="@lang('Status')"><span class="text-white p-2 h6 {{$generalDonationProgram->status ? 'bg-success':'bg-danger'}}">{{$generalDonationProgram->status ? 'Active':'Inactive'}}</span></td>
                                    <td class="align-middle d-flex justify-content-around pt-4" data-label="@lang('Action')">
                                        <a href="javascript:void(0)" class="btn btn-primary btn-sm mr-1 float-left icon-btn editmodal"
                                           data-toggle="tooltip"
                                           title="Edit"
                                           data-original-title="Edit"
                                           data-id="{{$generalDonationProgram->id}}"
                                           data-name="{{$generalDonationProgram->name}}"
                                           data-status="{{$generalDonationProgram->status}}"
                                           data-price="{{$generalDonationProgram->price}}"
                                           data-unit="{{$generalDonationProgram->unit}}"
                                           data-title="{{$generalDonationProgram->title}}"
                                           data-placeholder="{{$generalDonationProgram->placeholder}}"
                                           data-month_placeholder="{{$generalDonationProgram->month_placeholder}}"
                                           data-enable_monthly="{{$generalDonationProgram->enable_monthly}}"
                                           data-action = "{{route('user.general_donation.program.update',$generalDonationProgram->id)}}"
                                           data-style= "{{ asset(imagePath()['generalDonationProgram']['path']).'/'.$generalDonationProgram->icon}}">
                                            <i class="fa fa-edit text--shadow"></i>
                                        </a>
                                        <form action="{{route('user.general_donation.program.destroy',$generalDonationProgram->id)}}" method="post">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" href="{{route('user.general_donation.program.destroy',$generalDonationProgram->id)}}" class="btn btn-danger btn-sm icon-btn" data-toggle="tooltip" title="Delete" data-original-title="Delete">

                                                <i class="fa fa-trash text--shadow"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="100%" class="text-muted text-center">@lang($empty_mesasage)</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>


                    </div>
                </div>

                @if($generalDonationPrograms->hasPages())
                    <div class="card-footer my-4 p-0 bg-white border-top-0">
                        {{ $generalDonationPrograms->links($activeTemplate . 'partials.paginate') }}
                    </div>
                @endif
            </div><!-- card end -->
        </div>
    </div>
</div>





    <!-- Modal -->
    <div class="modal fade" id="modelId" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Add Program')</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-5">
                                <div class="form-group ">
                                    <div class="image-upload">
                                        <div class="thumb">
                                            <div class="avatar-preview">
                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        <div class="profilePicPreview logoPicPrev" style="background-size: 100%;background-image: url({{ getImage('image') }})">
                                                            <button type="button" class="remove-image"><i class="fa fa-times"></i></button>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="avatar-edit">
                                                <input type="file" class="profilePicUpload" id="profilePicUpload" accept=".png, .jpg, .jpeg" name="icon" required><br>
{{--                                                <label for="profilePicUpload" class="bg-primary">@lang('Upload Image') </label>--}}
                                                <small class="text-danger">@lang('Image will resized') {{$size}} @lang('px')</small>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="form-group">
                                    <label for="">@lang('Name:')</label>
                                    <input type="text" name="name" class="form-control" placeholder="Name" required>
                                </div>
                                <div class="form-group">
                                    <label for="">@lang('Price:')</label>
                                    <input type="text" name="price" class="form-control" placeholder="Price" required>
                                </div>
                                <div class="form-group">
                                    <label for="">@lang('Unit:')</label>
                                    <input type="text" name="unit" class="form-control" placeholder="Unit" >
                                </div>
                                <div class="form-group">
                                    <label for="">@lang('Title:')</label>
                                    <input type="text" name="title" class="form-control" placeholder="Title" >
                                </div>
                                <div class="form-group">
                                    <label for="">@lang('Placeholder:')</label>
                                    <input type="text" name="placeholder" class="form-control" placeholder="Placeholder" >
                                </div>
                                <div class="form-group">
                                    <label for="">@lang('Month Placeholder:')</label>
                                    <input type="text" name="month_placeholder" class="form-control" placeholder="Month Placeholder" >
                                </div>
                                <div class="form-group">
                                    <label for="">@lang('Enable Monthly:')</label>
                                    <select name="enable_monthly" required  class="form-control">
                                        <option value="1">@lang('Enabled')</option>
                                        <option value="0">@lang('Disabled')</option>

                                    </select>
                                </div>
                                <div class="form-group pb-2">
                                    <label for="">@lang('Status:')</label>
                                    <select name="status"  required class="form-control">
                                        <option value="0">@lang('Inactive')</option>
                                        <option value="1">@lang('Active')</option>

                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-2">
                            <input type="submit" class="form-control btn btn-primary" value="Add Program">
                        </div>

                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">@lang('Close')</button>
                </div>
            </div>
        </div>
    </div>


    {{-- editProgram Modal --}}




    <!-- Modal -->
    <div class="modal fade" id="editProgram" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Update Program')</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="container-fluid">
                        <form  method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <input name="slug" class="btn btn-primary" type="hidden">
                            <div class="row">
                                <div class="col-md-5">
                                    <div class="form-group ">
                                        <div class="image-upload">
                                            <div class="thumb">
                                                <div class="avatar-preview">
                                                    <div class="row">
                                                        <div class="col-sm-12">
                                                            <div class="profilePicPreview logoPicPrev" style="background-size: 100%">

                                                                <button type="button" class="remove-image"><i class="fa fa-times"></i></button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="avatar-edit">
                                                    <input type="file" class="profilePicUpload" id="profilePicUpload1" accept=".png, .jpg, .jpeg" name="icon"><br>
{{--                                                    <label for="profilePicUpload1" class="bg-primary">@lang('Upload Image') </label>--}}
                                                    <small class="text-danger">@lang('Image will resized') {{$size}} @lang('px')</small>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="col-md-7">

                                    <div class="form-group">
                                        <label for="">@lang('Name'):</label>
                                        <input type="text" name="name"  class="form-control"  aria-describedby="helpId">
                                    </div>
                                    <div class="form-group">
                                        <label for="">@lang('Price:')</label>
                                        <input type="text" name="price" class="form-control" placeholder="Price" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="">@lang('Unit:')</label>
                                        <input type="text" name="unit" class="form-control" placeholder="Unit" >
                                    </div>
                                    <div class="form-group">
                                        <label for="">@lang('Title:')</label>
                                        <input type="text" name="title" class="form-control" placeholder="Title" >
                                    </div>
                                    <div class="form-group">
                                        <label for="">@lang('Placeholder:')</label>
                                        <input type="text" name="placeholder" class="form-control" placeholder="Placeholder" >
                                    </div>
                                    <div class="form-group">
                                        <label for="">@lang('Month Placeholder:')</label>
                                        <input type="text" name="month_placeholder" class="form-control" placeholder="Month Placeholder" >
                                    </div>
                                    <div class="form-group">
                                        <label for="">@lang('Enable Monthly:')</label>
                                        <select name="enable_monthly" required  class="form-control">
                                            <option value="1">@lang('Enabled')</option>
                                            <option value="0">@lang('Disabled')</option>

                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="status">@lang('Change Status'):</label>
                                        <select name="status" required  class="form-control">
                                            <option value="1">@lang('Active')</option>
                                            <option value="0">@lang('Inactive')</option>

                                        </select>
                                    </div>

                                </div>

                            </div>
                            <div class="form-group mt-2">
                                <input type="submit" class="form-control btn btn-primary" value="Update">
                            </div>

                        </form>
                    </div>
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

        .image-upload .thumb .profilePicPreview {
            width: 100%;
            height: 192px;
            display: block;
            border: 3px solid #f1f1f1;
            box-shadow: 0 0 5px 0 rgba(0, 0, 0, 0.25);
            border-radius: 10px;
            background-size: cover!important;
            background-position: top;
            background-repeat: no-repeat;
            position: relative;
            overflow: hidden;
        }
    </style>
@endpush

@push('breadcrumb-plugins')
<div class="container-fluid pt-2 pb-2">
    <div class="d-flex flex-row-reverse">
        <div class="ml-5 mt-1">
            <a href="javascript:void(0)" class="btn btn-sm btn-primary box--shadow1 text--small" id="addProgram">
                <i class="fa fa-fw fa-plus" ></i> @lang('Add Program') </a>
        </div>
    </div>
</div>

@endpush



@push('script')

    <script>
        'use strict';

        $('#addProgram').on('click',function(){

            $('#modelId').modal('show');
        })

        $('.btnDelete').on('click',function(){

        });


        $('.editmodal').on('click',function(){
            var modal = $('#editProgram');

            modal.find("input[name=slug]").val($(this).data('slug'));

            modal.find("input[name=name]").val($(this).data('name'));
            modal.find("input[name=price]").val($(this).data('price'));
            modal.find("input[name=unit]").val($(this).data('unit'));
            modal.find("input[name=title]").val($(this).data('title'));
            modal.find("input[name=placeholder]").val($(this).data('placeholder'));
            modal.find("input[name=month_placeholder]").val($(this).data('month_placeholder'));

            modal.find("select[name=enable_monthly]").val($(this).data('enable_monthly')).niceSelect('update');
            modal.find("select[name=status]").val($(this).data('status')).niceSelect('update');
            console.log($(this).data('status'))
            modal.find("form").attr('action',$(this).data('action'));
            var img = $(this).data('style');
            modal.find(".profilePicPreview").attr('style',"background-image:url("+ img +")");
            modal.modal('show');

        })


        $(".custom-file-input").on("change", function() {
            var fileName = $(this).val().split("\\").pop();
            $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
        });


        $("#myInput").on("keyup", function() {

            var value = $(this).val().toLowerCase();

            $("#myTable .filt").filter(function() {
                if($(this).text().toLowerCase().indexOf(value) <= -1){
                    console.log ($(this));
                };
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });


        });




        // Image Preview
        function showImagePreview(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function (e) {
                    $(".profilePicPreview").attr('style',"background-image:url("+ e.target.result +")")

                }

                reader.readAsDataURL(input.files[0]);
            }
        }

        $(".profilePicUpload").change(function(){
            showImagePreview(this);
        });
    </script>

@endpush
