@extends('user.layouts.app')

@section('title')
    {{ $title ?? 'Taponlink' }}
@endsection
@section('orders', 'active')

@push('style')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/css/intlTelInput.css">
    <link rel="stylesheet" href="{{ asset('assets/css/dropify.min.css') }}">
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
    <li class="breadcrumb-item active">{{ __('main.orders') }}</li>
@endsection

@section('content')
    {{-- @dd($orders); --}}
    <div class="content">
        <div class="container-fluid pt-3">
            <div class="row">
                <div class="col-12 mb-3">
                    <h4 class="card-title">{{ __('main.orders') }}</h4>
                </div>
                <div class="col-12">

                    <div class="card">
                        <div class="card-body p-0 table-responsive">

                            <table id="dataTables" class="table table-bordered border-0">
                                <thead>
                                    <tr>
                                        <th
                                            style="width:5%;">{{ __('main.sl') }}</th>
                                        <th style="width:10%;">
                                            {{ __('main.order_no') }}</th>
                                        <th style="width:5%;">{{ __('main.qty') }}</th>
                                        {{-- <th style="width:10%;">{{ __('main.discount') }}</th> --}}
                                        <th style="width:10%;">{{ __('main.total_price') }}</th>
                                        <th style="width:15%;">{{ __('main.payment_method') }}</th>
                                        <th style="width:10%;">{{ __('main.status') }}</th>
                                        <th style="width:10%;">{{ __('main.payment_status') }}</th>
                                        <th style="width:20%;">{{ __('main.order_date') }}</th>
                                        <th style="width:8%;">{{ __('main.action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($orders as $key => $row)
                                        <tr class="position-relative overflow-hidden">
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $row->order_number ?? null }}</td>
                                            <td>{{ $row->quantity ?? null }}</td>
                                            {{-- <td>{{ getCurrencySymbol() }}
                                                {{ number_format($row->discount ?? null, 2) }}</td> --}}
                                            <td>{{ getCurrencySymbol() }}
                                                {{ number_format($row->grand_total ?? null, 2) }}</td>
                                            <td>{{ $row->payment_method == 'cod' ? 'Cash on Delivery' : ucfirst($row->payment_method) }}
                                            </td>
                                            <td>
                                                @if ($row->status == '0')
                                                    <span class="text-danger">{{ __('main.pending') }}</span>
                                                @elseif ($row->status == '5')
                                                    <span class="text-warning">{{ __('main.confirmed') }}</span>
                                                @elseif ($row->status == '10')
                                                    <span class="text-info">{{ __('main.shipped') }}</span>
                                                @elseif ($row->status == '20')
                                                    <span class="text-purple">{{ __('main.delivered') }}</span>
                                                @elseif ($row->status == '30')
                                                    <span class="text-success">{{ __('main.completed') }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                {!! $row->payment_status == '1'
                                                    ? '<span class="text-success">' . __('main.paid') . '</span>'
                                                    : '<span class="text-danger">' . __('main.due') . '</span>' !!}
                                            </td>

                                            <td><span>{{ date('M d, Y', strtotime($row->order_date)) }}</span></td>

                                            <td class="">
                                                <div class="dropdown">
                                                    <button class="border-0 bg-white rounded-pill p-1 btn-sm" type="button"
                                                        data-toggle="dropdown" aria-expanded="false">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" viewBox="0 0 24 24" fill="none" stroke="black"
                                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                            class="lucide lucide-ellipsis">
                                                            <circle cx="12" cy="12" r="1" />
                                                            <circle cx="19" cy="12" r="1" />
                                                            <circle cx="5" cy="12" r="1" />
                                                        </svg>
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        <a href="{{ route('user.order.view', $row->id) }}"
                                                            class="dropdown-item">
                                                            <img src="{{ asset('assets/images/icons/eye.svg') }}"
                                                                alt="preview">
                                                            {{ __('main.view_details') }}
                                                        </a>
                                                        <a href="{{ route('user.order.invoice', $row->id) }}"
                                                            class="dropdown-item">
                                                            <i class="fa-regular fa-file-lines p-1"></i>
                                                            {{ __('main.invoice') }}
                                                        </a>
                                                        {{-- @if ($row->status == '20')
                                                            <button id="reviewBtn-{{ $row->id }}" data-toggle="modal"
                                                                data-target="#reviewModal-{{ $row->id }}"
                                                                class="dropdown-item edit" data-id="{{ $row->id }}">
                                                                <i class="fa-regular fa-pen-to-square"></i> Review
                                                            </button>
                                                        @endif --}}


                                                    </div>
                                                </div>
                                            </td>
                                        </tr>

                                        <!--Review Modal -->
                                        {{-- <div class="modal fade" id="reviewModal-{{ $row->id }}" tabindex="-1"
                                            role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="exampleModalLabel">Update Order
                                                            Status</h5>
                                                        <button type="button" class="close" data-dismiss="modal"
                                                            aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="container my-5">
                                                        <h2 class="text-center">Customer Review Form</h2>
                                                        <form>
                                                            <!-- Personal Details -->
                                                            <div class="mb-3">
                                                                <label for="name" class="form-label">Name</label>
                                                                <input type="text" class="form-control" id="name"
                                                                    required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="email" class="form-label">Email
                                                                    (Optional)
                                                                </label>
                                                                <input type="email" class="form-control" id="email">
                                                            </div>

                                                            <!-- Review Details -->
                                                            <div class="mb-3">
                                                                <label for="rating" class="form-label">Rating</label>
                                                                <div class="rating">
                                                                    <input type="radio" name="rating"
                                                                        id="star5"><label for="star5">★</label>
                                                                    <input type="radio" name="rating"
                                                                        id="star4"><label for="star4">★</label>
                                                                    <input type="radio" name="rating"
                                                                        id="star3"><label for="star3">★</label>
                                                                    <input type="radio" name="rating"
                                                                        id="star2"><label for="star2">★</label>
                                                                    <input type="radio" name="rating"
                                                                        id="star1"><label for="star1">★</label>
                                                                </div>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="feedback" class="form-label">Your
                                                                    Feedback</label>
                                                                <textarea class="form-control" id="feedback" rows="4" required></textarea>
                                                            </div>




                                                            <div class="text-center">
                                                                <button type="submit" class="btn btn-primary">Submit
                                                                    Review</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div> --}}
                                    @endforeach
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
    <script>
        window.onload = function() {
            // Check if the "Review" button exists for any order with status '20'
            @foreach ($orders as $row)
                @if ($row->status == '20')
                    // Trigger the button click automatically if the status is '20'
                    $('#reviewBtn-{{ $row->id }}').click();
                @endif
            @endforeach
        }
    </script>
@endpush
