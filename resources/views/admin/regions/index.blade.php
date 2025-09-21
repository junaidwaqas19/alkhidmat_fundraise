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

                          <th scope="col">@lang('Region Name')</th>
                          <th scope="col">@lang('Phone')</th>
                          <th scope="col">@lang('Address')</th>
                          <th scope="col">@lang('Image')</th>
                          <th scope="col">@lang('Status')</th>
                          <th scope="col">@lang('Action')</th>
                      </tr>
                      </thead>
                      <tbody class="list">
                      @forelse($regions as $key => $region)
                          <tr class="filt">

                              <td data-label="@lang('Name')">{{$region->name}}</td>
                              <td data-label="@lang('Phone')">{{$region->phone}}</td>
                              <td data-label="@lang('Address')">{{$region->address}}</td>
                              <td data-label="@lang('Image')">
                                <div class="user justify-content-center">
                                    <div class="thumb"><img src="{{ asset(imagePath()['region']['path']).'/'.$region->icon}}" alt="image"></div>

                                </div>
                            </td>
                              <td data-label="@lang('Status')"><span class="text--small badge font-weight-normal {{$region->mode ? 'badge--success':'badge--danger'}}">{{$region->mode ? 'Active':'Inactive'}}</span></td>
                              <td data-label="@lang('Action')">
                              <a href="javascript:void(0)" class="icon-btn editmodal" data-toggle="tooltip" title="Edit" data-original-title="Edit" data-id = "{{$region->id}}" data-name = "{{$region->name}}" data-address = "{{$region->address}}" data-phone = "{{$region->phone}}" data-mode = "{{$region->mode}}" data-slug = "{{$region->slug}}" data-action = "{{route('admin.region.update',$region->slug)}}" data-style = "{{ asset(imagePath()['region']['path']).'/'.$region->icon}}">
                                  <i class="las la-edit text--shadow"></i>
                              </a>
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

        @if($regions->hasPages())
          <div class="card-footer my-4 p-0 bg-white border-top-0">
            {{ $regions->links('admin.partials.paginate') }}
        </div>
        @endif
      </div><!-- card end -->
  </div>
  </div>




  <!-- Modal -->
  <div class="modal fade" id="modelId" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">@lang('Add Region')</h5>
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
                            <input type="file" class="profilePicUpload" id="profilePicUpload" accept=".png, .jpg, .jpeg" name="icon" required>
                            <label for="profilePicUpload" class="bg-primary">@lang('Upload Region Image') </label>
                            <small class="text-danger">@lang('Image will resized') {{$size}} @lang('px')</small>
                        </div>
                    </div>
                </div>

              </div>
            </div>
            <div class="col-md-7">
                <div class="form-group">
                  <label for="">@lang('Name:')</label>
                  <input type="text" name="name" class="form-control" placeholder="Region Name" required>
                </div>
                <div class="form-group">
                    <label for="">@lang('Phone:')</label>
                    <input type="text" name="phone" class="form-control" placeholder="Phone" required>
                </div>
                <div class="form-group">
                    <label for="">@lang('Address:')</label>
                    <input type="text" name="address" class="form-control" placeholder="Address" required>
                </div>


                <div class="form-group">
                  <label for="">@lang('Status:')</label>
                  <select name="mode"  required class="form-control">
                    <option value="">@lang('Select Status')</option>
                    <option value="0">@lang('Inactive')</option>
                    <option value="1">@lang('Active')</option>

                  </select>
                </div>
            </div>
          </div>

          <div class="form-group">
            <input type="submit" class="form-control btn btn--primary" value="Add Region">
          </div>

         </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">@lang('Close')</button>
        </div>
      </div>
    </div>
  </div>


  {{-- editRegion Modal --}}




  <!-- Modal -->
  <div class="modal fade" id="editRegion" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
          <div class="modal-header">
              <h5 class="modal-title">@lang('Update Region')</h5>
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
                              <input type="file" class="profilePicUpload" id="profilePicUpload1" accept=".png, .jpg, .jpeg" name="icon">
                              <label for="profilePicUpload1" class="bg-primary">@lang('Upload Region Image') </label>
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
                      <label for="">@lang('Phone'):</label>
                      <input type="text" name="phone"  class="form-control"  aria-describedby="helpId">
                  </div>
                  <div class="form-group">
                      <label for="">@lang('Address'):</label>
                      <input type="text" name="address"  class="form-control"  aria-describedby="helpId">
                  </div>


                <div class="form-group">
                  <label for="">@lang('Change Status'):</label>
                  <select name="mode"  class="form-control">
                    <option value="1">@lang('Active')</option>
                    <option value="0">@lang('Inactive')</option>

                  </select>
                </div>

              </div>

          </div>
              <div class="form-group">
                <input type="submit" class="form-control btn btn--primary" value="Update">
              </div>

            </form>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">@lang('Close')</button>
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

  <div class="d-flex flex-row-reverse">
    <div class="ml-5 mt-1">
      <a href="javascript:void(0)" class="btn btn-sm btn--primary box--shadow1 text--small" id="addRegion"><i
        class="fa fa-fw fa-plus" ></i> @lang('Add Region') </a>
    </div>

    <div>
      <div class="input-group has_append">
        <input type="text" name="search" class="form-control" placeholder="@lang('Search Region')" value="" id="myInput">
        <div class="input-group-append" >
            <span class="bg--primary px-3"><i class="fa fa-search mt-2"></i></span>
        </div>
    </div>

    </div>




  </div>
@endpush



@push('script')

    <script>
      'use strict';

      $('#addRegion').on('click',function(){

        $('#modelId').modal('show');
      })


      $('.editmodal').on('click',function(){
        var modal = $('#editRegion');

        modal.find("input[name=slug]").val($(this).data('slug'));

        modal.find("input[name=name]").val($(this).data('name'));
        modal.find("input[name=phone]").val($(this).data('phone'));
        modal.find("input[name=address]").val($(this).data('address'));
        modal.find("select").val($(this).data('mode'));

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
