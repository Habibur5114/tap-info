@extends('user.layouts.app')

@section('title')
    {{ $title ?? 'Taponlink' }}
@endsection
@section('order', 'active')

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
    <style>
        /* Table custom styling */
        table {
            width: 100%;
            margin-bottom: 20px;
        }

        td {
            vertical-align: middle;
        }

        th {
            text-align: left;
            font-weight: bold;
        }

        /* Button & Dropdown styling */
        .btn-group button {
            border-radius: 50px;
            padding: 8px 12px;
        }

        .dropdown-menu {
            min-width: 150px;
        }

        .dropdown-item {
            font-size: 14px;
            padding: 8px 15px;
        }

        /* Product list styling */
        ul {
            padding-left: 0;
            margin-bottom: 0;
        }

        ul li {
            display: flex;
            justify-content: space-between;
            padding: 8px;
            border-bottom: 1px solid #f0f0f0;
        }

        ul li span {
            font-size: 14px;
        }
    </style>
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('main.orders') }}</li>
@endsection

@section('content')
    <div class="content">
        <div class="container-fluid pt-3">
            <div class="row">
                <div class="col-12 mb-3">
                    <h4 class="card-title">{{ __('main.orders') }}</h4>
                </div>
                <div class="col-12">

                    <div class="card">
                        <div class="card-body p-0 table-responsive">

                            <table id="dataTables" class="table table-striped table-bordered">
                                <thead class="thead-dark">
                                    <tr>
                                        <th style="width:15%;">{{ __('main.order_number') }}</th>
                                        <th style="width:30%;">{{ __('main.product_details') }}</th>
                                        <th style="width:8%;">{{ __('main.qty') }}</th>
                                        <th style="width:10%;">{{ __('main.total_price') }}</th>
                                        <th style="width:10%;">{{ __('main.status') }}</th>
                                        <th style="width:20%;">{{ __('main.order_time') }}</th>
                                        <th style="width:8%;">{{ __('main.action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($orders as $key => $row)
                                        <tr>
                                            <td>{{ $row->order_number ?? null }}</td>
                                            <td>
                                                <ul style="list-style-type: none; padding: 0; margin: 0;">
                                                    @foreach ($row->orderDetails as $color)
                                                        <li
                                                            style="padding: 5px 0; font-size: 14px; display: flex; justify-content: space-between; border-bottom: 1px solid #f0f0f0;">
                                                            <span><strong>{{ $color->product_name ?? 'N/A' }}</strong></span>
                                                            <span style="color: #555; font-style: italic;">Color:
                                                                {{ $color->product_color_name ?? 'N/A' }}</span>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </td>
                                            <td>{{ $row->quantity ?? null }}</td>
                                            <td>{{ number_format($row->grand_total, 2) ?? 'N/A' }}</td>
                                            <td>
                                                {!! $row->payment_status == 1
                                                    ? '<span class="text-success font-weight-bold">Paid</span>'
                                                    : '<span class="text-danger font-weight-bold">Due</span>' !!}
                                            </td>
                                            <td><span>{{ date('M d, Y', strtotime($row->created_at)) }}</span></td>
                                            <td>
                                                <div class="btn-group">
                                                    <button type="button"
                                                        class="btn btn-sm btn-outline-secondary dropdown-toggle"
                                                        data-toggle="dropdown" aria-expanded="false">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round" class="lucide lucide-ellipsis">
                                                            <circle cx="12" cy="12" r="1"></circle>
                                                            <circle cx="19" cy="12" r="1"></circle>
                                                            <circle cx="5" cy="12" r="1"></circle>
                                                        </svg>
                                                    </button>
                                                    <div class="dropdown-menu dropdown-menu-right">
                                                        <a href="{{ route('user.contact.view', $row->id) }}"
                                                            class="dropdown-item">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="18"
                                                                height="18" viewBox="0 0 24 24" fill="none"
                                                                stroke="currentColor" stroke-width="2"
                                                                stroke-linecap="round" stroke-linejoin="round"
                                                                class="lucide lucide-eye">
                                                                <path
                                                                    d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                                                <circle cx="12" cy="12" r="3" />
                                                            </svg>
                                                            {{ __('main.view_contact') }}
                                                        </a>
                                                        <button class="dropdown-item btn btn-danger delete-btn text-danger"
                                                            data-id="{{ $row->id }}">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="18"
                                                                height="18" viewBox="0 0 24 24" fill="none"
                                                                stroke="currentColor" stroke-width="2"
                                                                stroke-linecap="round" stroke-linejoin="round"
                                                                class="lucide lucide-trash-2">
                                                                <path d="M3 6h18" />
                                                                <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                                                <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                                                <line x1="10" x2="10" y1="11"
                                                                    y2="17" />
                                                                <line x1="14" x2="14" y1="11"
                                                                    y2="17" />
                                                            </svg>
                                                            Delete
                                                        </button>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content  overflow-hidden">
                <div class="modal-body py-4">
                    <div class="d-flex align-items-center">
                        <div class="mr-4">
                            <div class="danger_icon rounded-pill">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-triangle-alert">
                                    <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3" />
                                    <path d="M12 9v4" />
                                    <path d="M12 17h.01" />
                                </svg>
                            </div>
                        </div>
                        <div class="">
                            <h4>Deleting Contact</h4>
                            <p class="m-0">Are you sure you want to delete this contact?</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-white mr-3 px-4" data-dismiss="modal">Cancel</button>
                    <a id="confirmDelete" href="#" class="btn btn-danger px-4">Delete</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact View -->
    <div class="modal fade" id="viewContactModal" tabindex="-1" aria-labelledby="viewContactModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content shadow-sm">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewContactModalLabel">{{ __('main.contact_view') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-x">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </button>
                </div>
                <div class="modal-body" id="modal_body">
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
    <script type="text/javascript">
        $(document).on('click', '.view', function() {
            let id = $(this).data('id');
            $.get('contact/' + id + '/view', function(data) {
                console.log(data);
                $('#viewContactModal').modal('show');
                $('#modal_body').html(data);
            });
        });
    </script>
@endpush
