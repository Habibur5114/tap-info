@extends('user.layouts.app')

@section('title')
    {{ $title ?? 'Digital Card Builder' }}
@endsection
@section('whatsappstore', 'active')

@push('style')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/css/intlTelInput.css">
    <link rel="stylesheet" href="{{ asset('assets/css/dropify.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />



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



        .choices__list--multiple .choices__item[data-deletable] {
            padding-right: 5px;
            margin-top: 7px;
        }

        .select2-container--bootstrap-5.select2-container--focus .select2-selection,
        .select2-container--bootstrap-5.select2-container--open .select2-selection {
            border-color: none;
            box-shadow: none;

        }

        .select2-container--bootstrap-5 .select2-search {
            width: 100%;
            margin-bottom: 18px;
        }
    </style>
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('Store') }}</li>
@endsection

@section('content')

    <div class="content">
        <div class="container-fluid pt-3">
            <div class="row">

                <div class="col-12">

                    <div class="card">

                        <div class="m-4" style="display: flex; justify-content: flex-end; align-items: center;">
                            <h6 style="margin-right: auto;">{{ $title ?? 'Digital Card Builder' }}</h6>
                            <a href="{{ route('user.whatsappstore.settings') }}?part=Basic" class="btn btn-primary" >{{ __('main.add_new') }}</a>
                        </div>

                        <div class="card-body p-0 table-responsive">


                            <table id="dataTables" class="table table-bordered border-0">


                                <thead>
                                    <tr>

                                        <th style="width:5%;">{{ __('main.sl') }}</th>
                                        <th style="width:30%;">{{ __('main.name') }}</th>
                                        <th style="width:15%;">{{ __('main.whatsapp_no') }}</th>
                                        <th style="width:10%;">{{ __('main.state') }}</th>
                                        <th style="width:10%;">{{ __('main.subscribers') }}</th>
                                        <th style="width:10%;">{{ __('main.status') }}</th>
                                        <th style="width:10%;">{{ __('main.created_at') }}</th>
                                        <th style="width:10%;">{{ __('main.action') }}</th>


                                    </tr>
                                    <thead>
                                    <tbody class="mt-5">

                                        @foreach ($rows as $key => $row)
                                            <tr>
                                                <th>{{ ++$key }}</th>
                                                <th>{{ $row->name }}</th>
                                                <th> <img src="{{ asset($row->image) }}" alt=""
                                                        style="width:50px; " class="rounded"></th>
                                                <th>{{ $row->currency?->symbol }} {{ $row->price }}</th>



                                                <th>


                                                    <div class="d-flex flex-wrap">
                                                        @foreach ($row->cards as $usercard)
                                                            <span style="font-size: 14px; margin-right:8px">
                                                                {{ $usercard->ucard->card_name }}


                                                            </span>
                                                        @endforeach
                                                    </div>
                                                </th>

                                               
                                                    <th>
                                                         @if ($row->status == 1)
                                                            {{ __('main.active') }}
                                                        @else
                                                        <span style="color:red">{{ __('main.deactive') }}</span>
                                                        @endif
                                                    </th>

                                                 <th>
                                                         @if ($row->status == 1)
                                                            {{ __('main.active') }}
                                                        @else
                                                        <span style="color:red">{{ __('main.deactive') }}</span>
                                                        @endif
                                                    </th>
                                                
                                                <th>
                                                    <div class="dropdown">
                                                        <label class="" id="dropdownMenuButton" data-toggle="dropdown"
                                                            aria-haspopup="true" aria-expanded="false">
                                                            <h2> ...</h2>
                                                        </label>
                                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">

                                                            <button class="dropdown-item show_user_product"
                                                                data-toggle="modal"
                                                                data-target="#view{{ $row->id }}exampleModalLong">
                                                                <i class="fa-regular fa-eye m-2"></i>{{ __('main.view') }}
                                                            </button>

                                                            <button class="dropdown-item" href="#" data-toggle="modal"
                                                                data-target="#edit{{ $row->id }}exampleModall"><i
                                                                    class="fa-solid fa-pen-to-square m-2"></i>{{ __('main.edit') }}</button>
                                                            @if ($row->status == 1)
                                                                <a class="dropdown-item"
                                                                    href="{{ route('user.userproduct.status', $row->id) }}">
                                                                    <i class="fa-solid fa-chart-line m-2"></i><span
                                                                        style="color:red">{{ __('main.deactive') }}</span></a>
                                                            @else
                                                                <a class="dropdown-item"
                                                                    href="{{ route('user.userproduct.status', $row->id) }}">
                                                                    <i
                                                                        class="fa-solid fa-chart-line m-2"></i>{{ __('main.active') }}</a>
                                                            @endif
                                                            <a href="{{ route('user.userproduct.delete', $row->id) }}"
                                                                id="deleteData" class="dropdown-item"><i
                                                                    class="fa-solid fa-trash m-2"></i>{{ __('main.delete') }}</a>
                                                        </div>
                                                    </div>
                                                </th>
                                            </tr>

                                            <!-- Modal view  -->
                                            <div class="modal fade" id="view{{ $row->id }}exampleModalLong"
                                                data-backdrop="static" data-keyboard="false"
                                                aria-labelledby="staticBackdropLabel" tabindex="-1" role="dialog"
                                                aria-labelledby="exampleModalLongTitle" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <p class="modal-title" id="exampleModalLongTitle">
                                                                {{ __('main.product') }}</p>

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
                                                                <img src="{{ asset($row->image) }}" alt=""
                                                                    style="width:150px; " class="rounded">
                                                            </div>
                                                            <div class="form-group mt-5 d-flex">
                                                                <h6 for="">{{ __('main.name') }} : </h6>
                                                                <label style="margin-left: 160px"
                                                                    for="">{{ $row->name }}</label>
                                                            </div>
                                                            <div class="form-group d-flex">
                                                                <h6 for="">{{ __('main.price') }} : </h6>
                                                                <label for="" style="margin-left: 167px">
                                                                    {{ $row->currency?->symbol }}
                                                                    {{ $row->price }}</label>
                                                            </div>


                                                            <div class="form-group d-flex">
                                                                <h6 for="">{{ __('main.status') }} : </h6>
                                                                @if ($row->status == 1)
                                                                    <label for="" style="margin-left: 162px"
                                                                        class="btn btn-success rounded">{{ __('main.active') }}</label>
                                                                @else
                                                                    <label for="" style="margin-left: 162px"
                                                                        class="btn btn-danger rounded">{{ __('main.deactive') }}</label>
                                                                @endif
                                                            </div>

                                                            <div class="form-group d-flex">
                                                                <h6 for="">{{ __('main.cards') }} : </h6>
                                                                <label for=""
                                                                    style="margin-left: 167px; margin-right:8px">



                                                                    <div class="d-flex flex-wrap">
                                                                        @foreach ($row->cards as $usercard)
                                                                            <span
                                                                                style="font-size: 14px; margin-right:8px">
                                                                                {{ $usercard->ucard->card_name }},

                                                                            </span>
                                                                        @endforeach
                                                                    </div>


                                                            </div>

                                                            <div class="form-group">
                                                                <h6 for="">{{ __('main.description') }}:</labe>
                                                                    <br>
                                                                    <label for=""
                                                                        class="mt-2">{!! nl2br(e($row->description)) !!}</label>
                                                            </div>

                                                        </div>

                                                    </div>
                                                </div>
                                            </div>



                                            <!-- Modal Edit  -->


                                            <div class="modal fade" id="edit{{ $row->id }}exampleModall"
                                                data-backdrop="static" data-keyboard="false"
                                                aria-labelledby="staticBackdropLabel" tabindex="-1" role="dialog"
                                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-lg" role="document">
                                                    <div class="modal-content ">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="exampleModalLabel">
                                                                {{ __('main.edit_product') }}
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

                                                        <div class="modal-body">

                                                            <form action=" {{ route('user.userproduct.update') }}"
                                                                method="POST" enctype="multipart/form-data">
                                                                @csrf

                                                                <div class="row">
                                                                    <div class="col-lg-6">
                                                                        <div class="form-group">
                                                                            <label>{{ __('main.name') }}:<span
                                                                                    style="color: red">*</span></label>
                                                                            <input type="text" class="form-control"
                                                                                name="name" placeholder="Enter Name"
                                                                                value="{{ $row->name }}"
                                                                                required>

                                                                            <input type="hidden" class="form-control"
                                                                                name="id"
                                                                                value="{{ $row->id }}">

                                                                        </div>
                                                                    </div>

                                                                    <div class="col-lg-6">
                                                                        <div class="form-group">
                                                                            <label>{{ __('main.currency') }}:<span
                                                                                    style="color: red">*</span></label>
                                                                            <select class="form-select form-control"
                                                                                name="currency_id" id="currency_id"
                                                                                aria-label="Default select example">
                                                                                <option
                                                                                    value="{{ $row->currency_id }}">
                                                                                    {{ $row->currency->name }}
                                                                                </option>
                                                                                @foreach ($rows as $row)
                                                                                    <option value="{{ $row->id }}">

                                                                                        {{ $row->name }}
                                                                                    </option>
                                                                                @endforeach
                                                                            </select>
                                                                        </div>
                                                                    </div>


                                                                    <div class="col-lg-6">
                                                                        <div class="form-group">
                                                                            <label>{{ __('main.price') }}:<span
                                                                                    style="color: red">*</span></label>
                                                                            <input type="number" class="form-control"
                                                                                name="price" placeholder="Enter Price"
                                                                                value="{{ $row->price }}"
                                                                                required>
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-lg-6">
                                                                        <div class="form-group">
                                                                            <label>{{ __('main.image') }}:<span
                                                                                    style="color: red">*</span> <a
                                                                                    href="{{ asset($row->image) }}"
                                                                                    target="_blank">({{ __('main.old_image') }})</a></label>
                                                                            <input type="file" class="form-control"
                                                                                name="image">
                                                                        </div>
                                                                    </div>




                                                                    <div class="col-lg-12">
                                                                        <div class="form-group">
                                                                            <label>{{ __('main.cards') }}:<span
                                                                                    style="color: red">*</span></label>
                                                                            <div class="position-relative mt-2">
                                                                                <select class="form-select  select2"
                                                                                    name="user_card_id[]" multiple>
                                                                                    @foreach ($row->cards as $usercard)
                                                                                        <option
                                                                                            value="{{ $usercard->ucard->id }}"
                                                                                            selected>
                                                                                            {{ $usercard->ucard->card_name }}
                                                                                        </option>
                                                                                    @endforeach

                                                                                
                                                                                </select>


                                                                                <i class="fa-solid fa-chevron-down"
                                                                                    style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); pointer-events: none; font-size: 12px; z-index: 1;"></i>
                                                                            </div>
                                                                        </div>
                                                                    </div>




                                                                    <div class="col-lg-12">
                                                                        <div class="form-group">
                                                                            <label>{{ __('main.description') }}:</label>
                                                                            <textarea name="description" id="" cols="5" rows="5" class="form-control">{{ $row->description }}</textarea>
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-lg-12">
                                                                        <span style="color: #6a04c9"><strong>Note:</strong>
                                                                            Please ensure that the WhatsApp number
                                                                            +{{ auth()->user()->dial_code }}
                                                                            {{ auth()->user()->phone }} (from your
                                                                            profile) is a whatsapp account for customer
                                                                            inquiries. Product-related
                                                                            queries from your store should direct customers
                                                                            to this WhatsApp
                                                                            number for support.</span>
                                                                    </div>
                                                                </div>
                                                        </div>


                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary "
                                                                data-dismiss="modal">Close</button>
                                                            <button type="submit"
                                                                class="btn btn-primary m-2">Update</button>
                                                        </div>

                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach

                                <tbody>
                                    </thead>
                                <tbody>

                                </tbody>
                            </table>


                        

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>




@endsection

@push('script')



@endpush
