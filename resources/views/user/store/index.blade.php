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

        .choices__inner {
            display: inline-block;
            vertical-align: top;
            width: 100%;
            background-color: transparent;
            /* Set background to transparent */
            /* padding: 7.5px 7.5px 3.75px; */
            border: 1px solid #ddd;
            border-radius: 2.5px;
            font-size: 14px;
            min-height: 44px;
            overflow: hidden;
            padding: 0px;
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
                            <h6 style="margin-right: auto;">My Store</h6>
                            <button class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">Add New
                                Product</button>
                        </div>

                        <div class="card-body p-0 table-responsive">


                            <table id="dataTables" class="table table-bordered border-0">


                                <thead>
                                    <tr>

                                        <th style="width:5%;">{{ __('main.sl') }}</th>
                                        <th style="width:25%;">{{ __('Name') }}</th>
                                        <th style="width:15%;">{{ __('Image') }}</th>
                                        <th style="width:15%;">{{ __('Price') }}</th>
                                        <th style="width:15%;">{{ __('Cards') }}</th>
                                        <th style="width:15%;">{{ __('Status') }}</th>
                                        <th style="width:25%;">{{ __('main.action') }}</th>


                                    </tr>
                                </thead>
                                <tbody>




                                    @foreach ($userproducts as $key => $userproduct)
                                        <tr>
                                            <th>{{ ++$key }}</th>
                                            <th>{{ $userproduct->name }}</th>

                                            <th><img src="{{ asset($userproduct->image) }}" alt=""
                                                    style="width:50px;" class="rounded"></th>

                                            <th>{{ $userproduct->currency->symbol ?? '$' }} {{ $userproduct->price }}
                                            </th>
                                            <th>
                                                @foreach ($userproduct->userProductCards as $item)
                                                    <a href="{{ route('user.card.cardSettings', $item->vcard->url_alias) }}"
                                                        class="badge badge-sm p-1 bg-purple text-decoration-none">
                                                        {{ $item->vcard->card_name }}
                                                    </a>
                                                @endforeach
                                            </th>

                                            <th><span
                                                    class="text-{{ $userproduct->status == 1 ? 'success' : 'danger' }}">{{ $userproduct->status == 1 ? 'Active' : 'Inactive' }}</span>
                                            </th>
                                            <th>
                                                <div class="dropdown">
                                                    <label class="" id="dropdownMenuButton" data-toggle="dropdown"
                                                        aria-haspopup="true" aria-expanded="false">
                                                        <h2> ...</h2>
                                                    </label>
                                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">

                                                        <a href="" class=" dropdown-item" data-toggle="modal"
                                                            data-target="#viewModalLong-{{ $userproduct->id }}"><i
                                                                class="fa-regular fa-eye m-2"></i>View</a>

                                                        <a href="" class="dropdown-item" data-toggle="modal"
                                                            data-target="#editModal-{{ $userproduct->id }}"><i
                                                                class="fa-solid fa-pen-to-square m-2"></i>Edit</a>



                                                        {{-- <a class="dropdown-item" href="#"> <i
                                                                class="fa-solid fa-chart-line m-2"></i>Active</a> --}}
                                                        <a href="{{route('userproduct.delete', $userproduct->id )}}" id="deleteData" class="dropdown-item"><i
                                                                class="fa-solid fa-trash m-2"></i>Delete</a>
                                                    </div>
                                                </div>
                                            </th>
                                        </tr>
                                        <!-- Modal view  -->
                                        <div class="modal fade" id="viewModalLong-{{ $userproduct->id }}"
                                            data-backdrop="static" data-keyboard="false"
                                            aria-labelledby="staticBackdropLabel" tabindex="-1" role="dialog"
                                            aria-labelledby="viewModalLongTitle" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <p class="modal-title" id="viewModalLongTitle">Product Details
                                                        </p>

                                                        <button type="button" class="close" data-dismiss="modal"
                                                            aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div
                                                        style="height: 1px; border: none; margin: 1rem 0; margin-top:-30px">
                                                        <hr>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div>
                                                            @if (isset($userproduct->image))
                                                                <img src="{{ asset($userproduct->image) }}" alt=""
                                                                    style="width:150px; " class="rounded">
                                                            @else
                                                                <img src="{{ asset('assets/images/about.jpg') }}"
                                                                    alt="" style="width:150px; " class="rounded">
                                                            @endif
                                                        </div>
                                                        <div class="form-group mt-5 d-flex">
                                                            <h6 for="">Name : </h6>
                                                            <label style="margin-left: 160px"
                                                                for="">{{ $userproduct->name }}</label>
                                                        </div>
                                                        <div class="form-group d-flex">
                                                            <h6 for="">Price : </h6>
                                                            <label for="" style="margin-left: 167px">
                                                                {{ $userproduct->currency->symbol ?? '$' }}
                                                                {{ $userproduct->price }}</label>
                                                        </div>

                                                        <div class="form-group d-flex">
                                                            <h6 for="">Status : </h6>
                                                            <label for="" style="margin-left: 162px"><span
                                                                    class="text-{{ $userproduct->status == 1 ? 'success' : 'danger' }}">{{ $userproduct->status == 1 ? 'Active' : 'Inactive' }}</span></label>
                                                        </div>

                                                        @if (isset($userproduct->description))
                                                            <div class="form-group">
                                                                <h6 for="">Description:</labe>
                                                                    <label for=""
                                                                        class="mt-2">{{ $userproduct->description }}</label>
                                                            </div>
                                                        @endif


                                                    </div>

                                                </div>
                                            </div>
                                        </div>


                                        <!-- Modal Edit  -->
                                        <div class="modal fade" id="editModal-{{ $userproduct->id }}" tabindex="-1"
                                            data-backdrop="static" data-keyboard="false"
                                            aria-labelledby="staticBackdropLabel" role="dialog"
                                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog modal-lg" role="document">
                                                <div class="modal-content ">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="exampleModalLabel">Edit Product
                                                        </h5>
                                                        <button type="button" class="close" data-dismiss="modal"
                                                            aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>

                                                    <div
                                                        style="height: 1px; border: none; margin: 1rem 0; margin-top:-30px">
                                                        <hr>
                                                    </div>
                                                    <form action= "{{ route('userproduct.update', $userproduct->id) }}"
                                                        method="POST" enctype="multipart/form-data">
                                                        @csrf
                                                        <div class="modal-body">


                                                            <div class="row">
                                                                <div class="col-lg-6">
                                                                    <div class="form-group">
                                                                        <label>Name:<span
                                                                                style="color: red">*</span></label>
                                                                        <input type="text" class="form-control"
                                                                            value="{{ $userproduct->name }}"
                                                                            name="name" placeholder="Enter Name"
                                                                            required>


                                                                    </div>
                                                                </div>

                                                                <div class="col-lg-6">
                                                                    <div class="form-group">
                                                                        <label>Currency:<span
                                                                                style="color: red">*</span></label>

                                                                        <select class="form-select form-control"
                                                                            name="currency_id" id="currency_id"
                                                                            aria-label="Default select example" required>
                                                                            <option selected>Select Currency</option>

                                                                            @foreach ($rows as $row)
                                                                                <option value="{{ $row->id }}"
                                                                                    {{ @$userproduct->currency->id == $row->id ? 'selected' : '' }}>
                                                                                    {{ $row->name }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <div class="form-group">
                                                                        <label for="status">Status</label>
                                                                        <select class="form-control" name="status"
                                                                            id="status">
                                                                            <option value="1"
                                                                                {{ $userproduct->status == 1 ? 'selected' : '' }}>
                                                                                Active</option>
                                                                            <option value="0"
                                                                                {{ $userproduct->status == 0 ? 'selected' : '' }}>
                                                                                Inactive</option>
                                                                        </select>
                                                                    </div>

                                                                </div>

                                                                <div class="col-lg-6">
                                                                    <div class="form-group">
                                                                        <label>Price:<span
                                                                                style="color: red">*</span></label>
                                                                        <input type="number" class="form-control"
                                                                            name="price"
                                                                            value="{{ $userproduct->price }}"
                                                                            placeholder="Enter Price" required>
                                                                    </div>
                                                                </div>

                                                                <div class="col-lg-6">
                                                                    <img src="{{ asset($userproduct->image) }}"
                                                                        alt="" style="width:150px; "
                                                                        class="rounded">
                                                                    <div class="form-group">
                                                                        <label>Image:<span
                                                                                style="color: red">*</span></label>
                                                                        <input type="file" class="form-control"
                                                                            name="image">
                                                                    </div>
                                                                </div>


                                                                <div class="col-lg-12">
                                                                    <div class="form-group  ">
                                                                        <div class="position-relative">
                                                                            <label>Cards:<span
                                                                                    style="color: red">*</span></label>
                                                                            <i class="fa-solid fa-chevron-down"
                                                                                style="    position: absolute;right: 15px;top: 50px; z-index: 99;font-size: 12px;"></i>
                                                                        </div>
                                                                        <select
                                                                            class="form-select form-select-sm tech-stack-{{ $userproduct->id }}"
                                                                            name="user_card_id[]"
                                                                            id="user_card_id_{{ $userproduct->id }}"
                                                                            multiple
                                                                            data-selected-cards="{{ json_encode($userproduct->userProductCards->pluck('user_card_id')->toArray()) }}">
                                                                            @foreach ($card as $row)
                                                                                <option value="{{ $row->id }}"
                                                                                    @if ($userproduct->userProductCards->contains('user_card_id', $row->id)) selected @endif>
                                                                                    {{ $row->card_name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </select>
                                                                        {{-- <select
                                                                            class="form-select form-select-sm tech-stack-{{ $userproduct->id }}"
                                                                            name="user_card_id[]"
                                                                            id="user_card_id_{{ $userproduct->id }}" 
                                                                            multiple>
                                                                            @foreach ($card as $row)
                                                                                <option value="{{ $row->id }}">
                                                                                    {{ $row->card_name }}</option>
                                                                            @endforeach
                                                                        </select> --}}

                                                                    </div>
                                                                </div>



                                                                <div class="col-lg-12">
                                                                    <div class="form-group">
                                                                        <label>Description:</label>
                                                                        <textarea name="description" id="" cols="5" rows="5" class="form-control">{!! $userproduct->description !!}</textarea>
                                                                    </div>
                                                                </div>



                                                            </div>
                                                        </div>


                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary "
                                                                data-dismiss="modal">Close</button>
                                                            <button type="submit"
                                                                class="btn btn-primary m-2">Save</button>
                                                        </div>

                                                    </form>


                                                </div>
                                            </div>
                                        </div>
                                    @endforeach

                                <tbody>

                            </table>

                            <!-- Modal store  -->
                            <div class="modal fade" id="exampleModal" tabindex="-1" data-backdrop="static"
                                data-keyboard="false" aria-labelledby="staticBackdropLabel" role="dialog"
                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg" role="document">
                                    <div class="modal-content ">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">Add New Product</h5>
                                            <button type="button" class="close" data-dismiss="modal"
                                                aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>

                                        <div style="height: 1px; border: none; margin: 1rem 0; margin-top:-30px">
                                            <hr>
                                        </div>

                                        <div class="modal-body">

                                            <form action= "{{ route('userproduct.store') }}" method="POST"
                                                enctype="multipart/form-data">
                                                @csrf
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label>Name:<span style="color: red">*</span></label>
                                                            <input type="text" class="form-control" name="name"
                                                                placeholder="Enter Name" required>
                                                            <input type="hidden" name="status" value="1">


                                                        </div>
                                                    </div>

                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label>Currency:<span style="color: red">*</span></label>

                                                            <select class="form-select form-control" name="currency_id"
                                                                id="currency_id" aria-label="Default select example"
                                                                required>
                                                                <option selected>Select Currency</option>

                                                                @foreach ($rows as $row)
                                                                    <option value="{{ $row->id }}">
                                                                        {{ $row->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label>Price:<span style="color: red">*</span></label>
                                                            <input type="number" class="form-control" name="price"
                                                                placeholder="Enter Price" required>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label>Image:<span style="color: red">*</span></label>
                                                            <input type="file" class="form-control" name="image"
                                                                required>
                                                        </div>
                                                    </div>


                                                    <div class="col-lg-12">
                                                        <div class="form-group  ">
                                                            <div class="position-relative">
                                                                <label>Cards:<span style="color: red">*</span></label>
                                                                <i class="fa-solid fa-chevron-down"
                                                                    style="    position: absolute;right: 15px;top: 50px; z-index: 99;font-size: 12px;"></i>
                                                            </div>
                                                            <select class="form-select form-select-sm tech-stack"
                                                                name="user_card_id[]" id="user_card_id" multiple>
                                                                @foreach ($card as $row)
                                                                    <option value="{{ $row->id }}">
                                                                        {{ $row->card_name }}</option>
                                                                @endforeach
                                                            </select>

                                                        </div>
                                                    </div>



                                                    <div class="col-lg-12">
                                                        <div class="form-group">
                                                            <label>Description:</label>
                                                            <textarea name="description" id="" cols="5" rows="5" class="form-control"></textarea>
                                                        </div>
                                                    </div>



                                                </div>
                                        </div>


                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary "
                                                data-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary m-2">Save</button>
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
            document.addEventListener("DOMContentLoaded", function() {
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
            document.addEventListener("DOMContentLoaded", function() {
                initializeTechStackChoices();

                // Reinitialize when modals are shown
                $(document).on('shown.bs.modal', function() {
                console.log('ggg');
                    initializeTechStackChoices();
                });
            });

            function initializeTechStackChoices() {
                document.querySelectorAll('[class*="tech-stack-"]').forEach(select => {
                    // Skip if already initialized
                    if (select._choices) return;

                    // Get selected cards from data attribute
                    const selectedCards = JSON.parse(select.getAttribute('data-selected-cards') || '[]');

                    // Initialize Choices
                    const choices = new Choices(select, {
                        removeItemButton: true,
                        searchEnabled: true,
                        shouldSort: false,
                        duplicateItemsAllowed: false,
                        callbackOnInit: function() {
                            // This ensures values are set AFTER initialization
                            if (selectedCards.length > 0) {
                                this.setValue(selectedCards);
                            }
                        }
                    });

                    // Store reference to avoid reinitialization
                    select._choices = choices;

                    // Debugging
                    console.log(`Initialized select for product ${select.className.match(/tech-stack-(\d+)/)[1]}`);
                    console.log('Selected cards:', selectedCards);
                });
            }
        </script>
    @endpush
