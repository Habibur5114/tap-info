@extends('user.layouts.app')

@section('title')
    {{ $title ?? 'Taponlink' }}
@endsection
@section('orders', 'active')

@push('style')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/css/intlTelInput.css">
    <link rel="stylesheet" href="{{ asset('assets/css/dropify.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>


    <style>
        .initials-circle {
            width: 35px;
            /* Size of the circle */
            height: 35px;
            background-color: #eff6ff;
            /* Background color */
            color: #2563eb;
            /* Text color */
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 15px;
            /* Font size for initials */
            border-radius: 50%;
            /* Makes the shape circular */
            font-weight: 500;
            text-transform: uppercase;
        }

        .dropdown_link {
            z-index: 1;
        }

        .button-link {
            z-index: 200;
        }

        .iti.iti--allow-dropdown.iti--show-flags.iti--inline-dropdown {
            width: 100%;
        }

        .iti__search-input {
            padding: 5px;
            outline: none;
            box-shadow: none;
        }

        .dropify-wrapper {
            background: #fff;
            border: 1px dashed #ddd;
            border-radius: 10px;
        }
    </style>
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('Store') }}</li>
@endsection

@section('content')
    {{-- @dd($orders); --}}
    <div class="content">
        <div class="container-fluid pt-3">
            <div class="row">

                <div class="col-12">

                    <div class="card">

                        <div class="m-4" style="display: flex; justify-content: flex-end; align-items: center;">
                            <h6 style="margin-right: auto;">Store</h6>
                            <button  class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">Add New</button>
                        </div>

                        <div class="card-body p-0 table-responsive">

                         
                            <table id="dataTables" class="table table-bordered border-0">

                                
                                <thead>
                                    <tr>
                                        
                                        <th style="width:5%;">{{ __('main.sl') }}</th>
                                        <th style="width:25%;">{{ __('Name') }}</th>     
                                        <th style="width:25%;">{{ __('Image') }}</th>
                                        <th style="width:15%;">{{ __('Price') }}</th>
                                        <th style="width:15%;">{{ __('Cards') }}</th>         
                                        <th style="width:15%;">{{ __('Status') }}</th>         
                                         <th style="width:15%">{{ __('main.action') }}</th>
                                       
                                        
                                    </tr>
                                    <thead>
                                        <tbody>


                                     <tr>
                                        <th>1</th>
                                        <th>Habibur Rahman</th>
                                        <th> <img src="{{ asset('assets/images/about.jpg') }}" alt="" style="width:50px; height:50px;" class="rounded"></th>
                                        <th>123</th>
                                        <th>sojib</th>
                                        <th>Active</th>
                                        <th>
                                            <div class="dropdown">
                                                <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                  Actions
                                                </button>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                               
                                                  <a href="#"  class=" dropdown-item" data-toggle="modal" data-target="#exampleModalLong">View</a>
                                                  <a class="dropdown-item" href="#"  data-toggle="modal" data-target="#exampleModall">Edit</a>
                                                  <a href="#"  id="deleteData" class="dropdown-item">Delete</a>
                                                </div>
                                              </div>
                                         </th>      
                                      </tr>


                                    <tbody>
                                </thead>
                                <tbody>
                                    
                                </tbody>
                            </table>


                   


 

                          <!-- Modal store  -->
 
                          <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg" role="document">
                              <div class="modal-content ">
                                <div class="modal-header">
                                  <h5 class="modal-title" id="exampleModalLabel">Add New Product</h5>
                                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                  </button>
                                </div>
                          
                                <div style="height: 1px; border: none; margin: 1rem 0; margin-top:-30px">
                                  <hr>
                                </div>
                               
                                <div class="modal-body">
                          
                                  <form action= {{ route('user.mystore.store') }} method="POST" enctype="multipart/form-data">
                                      @csrf
                                  <div class="row">
                                      <div class="col-lg-6">
                                          <div class="form-group">
                                              <label>Name:<span style="color: red">*</span></label>
                                          <input type="text" class="form-control" name="name" placeholder="Enter Name">
                                          </div>
                                      </div>
                          
                                      <div class="col-lg-6">
                                          <div class="form-group">
                                              <label>Currency:</label>
                                              <select class="form-select form-control" name="currency" id="currency" aria-label="Default select example">
                                                  <option selected>Select Currency</option>
                                                  @foreach ($rows as $row)
                                                      <option value="{{ $row->id }}">{{ $row->name }}</option> 
                                                  @endforeach
                                              </select>
                                          </div>
                                      </div>
                                      
                                      <div class="col-lg-6">
                                          <div class="form-group">
                                              <label>Price:</label>
                                          <input type="number" class="form-control" name="price" placeholder="Enter Price">
                                          </div>
                                      </div>
                          
                                      <div class="col-lg-6">
                                          <div class="form-group">
                                              <label>Image:</label>
                                          <input type="file" class="form-control" name="image">
                                          </div>
                                      </div>
                          
                          
                                      <div class="col-lg-12">
                                          <div class="form-group  "> 
                                              <div class="position-relative">
                                                <label>Cards:</label>
                                               <i class="fa-solid fa-chevron-down" style="    position: absolute;right: 15px;top: 50px; z-index: 99;font-size: 12px;"></i>
                                              </div>
                                              <select class="form-select form-select-sm tech-stack" name="tech_stack[]" id="cards" multiple>
                                                
                                              @foreach ($card as $row)
                                                  <option value="{{$row->id}}">{{ $row->last_name }}</option>
                                               @endforeach
                                              </select> 
                                                
                                          </div>
                                      </div>
                          
                                      
                          
                          
                                      <div class="col-lg-12">
                                          <div class="form-group">
                                              <label>Description:</label>
                                          <textarea name="" id="" cols="5" rows="5" class="form-control"></textarea>
                                          </div>
                                      </div>
                          
                          
                          
                                  </div>
                                </div>
                          
                                
                                <div class="modal-footer">
                                  <button type="button" class="btn btn-secondary " data-dismiss="modal">Close</button>
                                  <button type="submit" class="btn btn-primary m-2">Save</button>
                              </div>
                          
                            </form>
                          
                                
                              </div>
                            </div>
                          </div>


                     <!-- Modal view  -->
                   
                     <div class="modal fade" id="exampleModalLong" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
                       <div class="modal-dialog" role="document">
                         <div class="modal-content">
                           <div class="modal-header">
                             <p class="modal-title" id="exampleModalLongTitle">Product</p>
                            
                             <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                               <span aria-hidden="true">&times;</span>
                             </button>
                           </div>
                           <div style="height: 1px; border: none; margin: 1rem 0; margin-top:-30px">
                            <hr>
                          </div>
                           <div class="modal-body">
                            <div style="text-align: center;">
                                <img src="{{ asset('assets/images/about.jpg') }}" alt="" style="width:150px; height:100px;" class="rounded">
                            </div>
                           <div class="form-group mt-5">
                             <label for="">Name : Md Habibur Rahman</label>
                             <label for=""></label>
                           </div>
                           <div class="form-group">
                             <label for="">Price : 258</label>
                             <label for=""></label>
                           </div>
                           <div class="form-group">
                             <label for="">Currency : usa</label>
                             <label for=""></label>
                           </div>
                           <div class="form-group">
                             <label for="">Status : Active</label>
                             <label for=""></label>
                           </div>

                           </div>
                         
                         </div>
                       </div>
                     </div>

                     <!-- Modal Edit  -->


                     <div class="modal fade" id="exampleModall" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg" role="document">
                          <div class="modal-content ">
                            <div class="modal-header">
                              <h5 class="modal-title" id="exampleModalLabel">Edit Product</h5>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>
                      
                            <div style="height: 1px; border: none; margin: 1rem 0; margin-top:-30px">
                              <hr>
                            </div>
                           
                            <div class="modal-body">
                      
                              <form action= {{ route('user.mystore.store') }} method="POST" enctype="multipart/form-data">
                                  @csrf
                              <div class="row">
                                  <div class="col-lg-6">
                                      <div class="form-group">
                                          <label>Name:<span style="color: red">*</span></label>
                                      <input type="text" class="form-control" name="name" placeholder="Enter Name">
                                      </div>
                                  </div>
                      
                                  <div class="col-lg-6">
                                      <div class="form-group">
                                          <label>Currency:</label>
                                          <select class="form-select form-control" name="currency" id="currency" aria-label="Default select example">
                                              <option selected>Select Currency</option>
                                              @foreach ($rows as $row)
                                                  <option value="{{ $row->id }}">{{ $row->name }}</option> 
                                              @endforeach
                                          </select>
                                      </div>
                                  </div>
                                  
                                  <div class="col-lg-6">
                                      <div class="form-group">
                                          <label>Price:</label>
                                      <input type="number" class="form-control" name="price" placeholder="Enter Price">
                                      </div>
                                  </div>
                      
                                  <div class="col-lg-6">
                                      <div class="form-group">
                                          <label>Image:</label>
                                      <input type="file" class="form-control" name="image">
                                      </div>
                                  </div>
                      
                      
                                  
                                  <div class="col-lg-12">
                                    <div class="form-group  "> 
                                        <div class="position-relative">
                                          <label>Cards:</label>
                                         <i class="fa-solid fa-chevron-down" style="    position: absolute;right: 15px;top: 50px; z-index: 99;font-size: 12px;"></i>
                                        </div>
                                        <select class="form-select form-select-sm tech-stackk" name="tech_stackk[]" id="cards" multiple>
                                          
                                        @foreach ($card as $row)
                                            <option value="{{$row->id}}">{{ $row->last_name }}</option>
                                         @endforeach
                                        </select> 
                                          
                                    </div>
                                </div>
                      
                                  
                      
                      
                                  <div class="col-lg-12">
                                      <div class="form-group">
                                          <label>Description:</label>
                                      <textarea name="" id="" cols="5" rows="5" class="form-control"></textarea>
                                      </div>
                                  </div>
                      
                      
                      
                              </div>
                            </div>
                      
                            
                            <div class="modal-footer">
                              <button type="button" class="btn btn-secondary " data-dismiss="modal">Close</button>
                              <button type="submit" class="btn btn-primary m-2">Update</button>
                          </div>
                      
                        </form>
                      
                            
                          </div>
                        </div>
                      </div>

                      </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

@endsection

@push('script')
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/intlTelInput.min.js"></script>
    <script src="{{ asset('assets/js/dropify.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('.delete-btn').on('click', function() {
                var contactId = $(this).data('id');
                var deleteUrl = '/user/contact/' + contactId + '/delete';
                $('#confirmDelete').attr('href', deleteUrl);
                $('#deleteModal').modal('show');
            });
        });
    </script>
    {{--  <script>
        window.onload = function() {
            // Check if the "Review" button exists for any order with status '20'
            @foreach ($orders as $row)
                @if ($row->status == '20')
                    // Trigger the button click automatically if the status is '20'
                    $('#reviewBtn-{{ $row->id }}').click();
                @endif
            @endforeach
        }
    </script>  --}}

    


      <script>
        document.addEventListener("DOMContentLoaded", function () {
          const elements = document.getElementsByClassName('tech-stack');
          if (elements.length > 0) {
            new Choices(elements[0], {
              removeItemButton: true,
              searchEnabled: true,
              shouldSort: false
            });
          }
        });
      </script>

      <script>
        document.addEventListener("DOMContentLoaded", function () {
          const elements = document.getElementsByClassName('tech-stackk');
          if (elements.length > 0) {
            new Choices(elements[0], {
              removeItemButton: true,
              searchEnabled: true,
              shouldSort: false
            });
          }
        });
      </script>

@endpush

