@extends('user.layouts.app')

@section('title')
    {{ $title ?? 'Taponlink' }}
@endsection
@section('contact', 'active')

@push('style')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/css/intlTelInput.css">
    <link rel="stylesheet" href="{{asset('assets/css/dropify.min.css')}}">
    <style>
        .dropdown-btn {
            background: #2563eb !important;
            border-radius: 10px !important;
            color: #fff !important;
            padding: 8px 15px;
        }

        .dropdown-light {
            background: #fff !important;
            border: 1px solid #e5e5e5 !important;
            border-radius: 9px !important;
            padding: 8px 11px;
            align-items: center;
        }

        .dropdown-item {
            font-size: 15px !important;
            padding: 11px 15px !important;
        }

        .initials-circle {
            width: 60px;
            /* Size of the circle */
            height: 60px;
            background-color: #eff6ff;
            /* Background color */
            color: #2563eb;
            /* Text color */
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 24px;
            /* Font size for initials */
            border-radius: 50%;
            /* Makes the shape circular */
            font-weight: bold;
            text-transform: uppercase;
        }

        .dropdown_link {
            z-index: 300;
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

        .modal-content {
            border-radius: 16px;
        }
    </style>
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('main.contacts') }}</li>
@endsection

@section('content')
    <div class="content">
        <div class="container-fluid pt-3">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h3>{{ __('main.contacts') }}</h3>
                                </div>
                                <div class="d-flex">
                                    <div class="dropdown">
                                        <button class="btn btn-md dropdown-btn dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false">
                                            {{ __('main.create') }}
                                        </button>
                                        {{-- <button class="btn btn-md dropdown-btn dropdown-toggle" type="button"
                                            data-toggle="dropdown" aria-expanded="false">
                                            {{ __('main.create') }}
                                        </button> --}}
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <a href="{{ route('user.contact.create') }}" id="createCardLink"
                                                class="dropdown-item" data-toggle="modal" data-target="#createContactModal">
                                                <i class="fa-solid fa-plus fa-lg"></i>
                                                {{ __('main.create_card') }}
                                            </a>
                                            <a href="" class="dropdown-item" data-toggle="modal" data-target="#scanBusinessCardModal">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="icon icon-tabler icons-tabler-outline icon-tabler-scan">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M4 7v-1a2 2 0 0 1 2 -2h2" />
                                                    <path d="M4 17v1a2 2 0 0 0 2 2h2" />
                                                    <path d="M16 4h2a2 2 0 0 1 2 2v1" />
                                                    <path d="M16 20h2a2 2 0 0 0 2 -2v-1" />
                                                    <path d="M5 12l14 0" />
                                                </svg>
                                                {{ __('main.scan_business_card') }}
                                            </a>
                                        </div>
                                    </div>
                                    <div class="dropdown mx-2">
                                        <button class="btn btn-md dropdown-light" type="button" data-toggle="dropdown"
                                            aria-expanded="false">
                                            <i class="fa-solid fa-ellipsis fa-lg"></i>
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <a href="{{ route('user.contact.export') }}"
                                                class="dropdown-item btn btn-success">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="icon icon-tabler icons-tabler-outline icon-tabler-database-export">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path
                                                        d="M4 6c0 1.657 3.582 3 8 3s8 -1.343 8 -3s-3.582 -3 -8 -3s-8 1.343 -8 3" />
                                                    <path d="M4 6v6c0 1.657 3.582 3 8 3c1.118 0 2.183 -.086 3.15 -.241" />
                                                    <path d="M20 12v-6" />
                                                    <path d="M4 12v6c0 1.657 3.582 3 8 3c.157 0 .312 -.002 .466 -.005" />
                                                    <path d="M16 19h6" />
                                                    <path d="M19 16l3 3l-3 3" />
                                                </svg>
                                                {{ __('Export CSV') }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">{{ __('main.contacts') }}</h4>
                        </div>
                        <div class="card-body table-responsive">
                            <table id="dataTables" class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>SN</th>
                                        <th>{{ __('main.name') }}</th>
                                        <th>{{ __('main.email') }}</th>
                                        <th>{{ __('main.phone') }}</th>
                                        <th>{{ __('main.job_title') }}</th>
                                        <th>{{ __('main.company_name') }}</th>
                                        <th>{{ __('main.message') }}</th>
                                        <th>{{ __('main.actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($contacts as $key => $row)
                                        @php
                                            $firstName = $row->first_name;
                                            $lastName = $row->last_name;
                                            $initials = strtoupper(substr($firstName, 0, 1) . substr($lastName, 0, 1));
                                        @endphp
                                        <tr class="position-relative overflow-hidden">

                                            <td>{{ $key + 1 }}</td>
                                            <td>
                                                {{-- <div class="initials-circle">
                                                        {{ $initials }}
                                                    </div> --}}
                                                <a href="{{ route('user.contact.view', $row->id) }}"
                                                    class="stretched-link">
                                                    {{ $row->first_name }} {{ $row->last_name }}
                                                </a>
                                            </td>
                                            <td>{{ $row->email }}</td>
                                            <td>{{ $row->phone ? '+' . $row->dial_code . $row->phone : '' }}</td>
                                            <td>{{ $row->job_title ? $row->job_title : '' }}</td>
                                            <td>{{ $row->company ? $row->company : '' }}</td>
                                            <td>{{ \Illuminate\Support\Str::limit($row->note, 35) }}</td>
                                            <td class="">
                                                <div class="dropdown mx-2 position-relative dropdown_link">
                                                    <button class="btn btn-md dropdown-light" type="button"
                                                        data-toggle="dropdown" aria-expanded="false">
                                                        <i class="fa-solid fa-ellipsis fa-lg"></i>
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        <a href="{{ route('user.contact.view', $row->id) }}"
                                                            class="dropdown-item view button-link position-relative"
                                                            data-id="{{ $row->id }}"><i class="fa-solid fa-eye"></i>
                                                            {{ __('main.view_contact') }}</a>
                                                        <button class="dropdown-item btn btn-danger delete-btn text-danger"
                                                            data-id="{{ $row->id }}">
                                                            <i class="fa-solid fa-trash-can"></i> Delete
                                                        </button>
                                                        {{-- <a href="javascript:void(0)"
                                                            class="dropdown-item button-link position-relative text-danger"
                                                            data-id="{{ $row->id }}">
                                                            <i class="fa-solid fa-trash-can"></i>
                                                            {{ __('main.delete') }}
                                                        </a> --}}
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
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this contact?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <!-- Single delete button in the modal that will be updated dynamically -->
                    <a id="confirmDelete" href="#" class="btn btn-danger">Delete</a>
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
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="modal_body">
                </div>
            </div>
        </div>
    </div>


    <!-- Modal -->
    <div class="modal fade" id="createContactModal" tabindex="-1" role="dialog"
        aria-labelledby="createContactModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createContactModalLabel">{{ __('main.create_contact') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('user.contact.store') }}" method="POST">
                    <div class="modal-body">
                        @csrf
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="firstName">{{ __('main.first_name') }} <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="firstName" name="first_name"
                                        placeholder="Enter first name" required>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="lastName">{{ __('main.last_name') }} <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="lastName" name="last_name"
                                        placeholder="Enter last name" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="email">{{ __('main.email') }}</label>
                            <input type="email" class="form-control" id="email" name="email"
                                placeholder="Enter email">
                        </div>
                        <div class="form-group">
                            <label for="phone">{{ __('main.phone') }}</label>
                            <input type="tel" class="form-control" id="phone" name="phone"
                                placeholder="Enter phone number">
                            <input type="hidden" name="country_code" id="country_code">
                            <input type="hidden" name="dial_code" id="dial_code">
                        </div>
                        <div class="form-group">
                            <label for="location">{{ __('main.Location') }}</label>
                            <input type="text" class="form-control" id="location" name="location"
                                placeholder="Enter location">
                        </div>
                        <div class="form-group">
                            <label for="company">{{ __('main.Company') }}</label>
                            <input type="text" class="form-control" id="company" name="company"
                                placeholder="Enter company name">
                        </div>
                        <div class="form-group">
                            <label for="jobTitle">{{ __('main.Job Title') }}</label>
                            <input type="text" class="form-control" id="jobTitle" name="job_title"
                                placeholder="Enter job title">
                        </div>
                        <div class="form-group">
                            <label for="note">{{ __('main.note') }}</label>
                            <textarea class="form-control" id="note" name="note" rows="4" placeholder="Enter any notes"></textarea>
                        </div>
                        <!-- Buttons moved to the modal footer -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary"
                            data-dismiss="modal">{{ __('main.cancel') }}</button>
                        <button type="submit" class="btn btn-primary" id="saveContact">{{ __('main.save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Scan Business Card Modal -->
    <div class="modal fade" id="scanBusinessCardModal" tabindex="-1" aria-labelledby="scanBusinessCardLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="scanBusinessCardLabel">{{__('main.scan_business_card')}}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="scanBusinessCardForm" action="{{route('user.contact.business-card.scan')}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="businessCardImage">{{__('upload_business_card')}}</label>
                            <input type="file" class="form-control dropify" name="business_card" id="businessCardImage" required>

                        </div>
                        <button type="submit" class="btn btn-primary">{{__('main.continue')}}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>



@endsection

@push('script')
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/intlTelInput.min.js"></script>
    <script src="{{asset('assets/js/dropify.min.js')}}"></script>

    <script>
        const phoneInput = document.querySelector("#phone");
        const iti = window.intlTelInput(phoneInput, {
            initialCountry: "us", // Set the default country
            separateDialCode: true, // Enable separate dial code
            utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/utils.js"
        });

        // Listen to the country change event to capture the country code and dial code
        phoneInput.addEventListener("countrychange", function() {
            const countryData = iti.getSelectedCountryData();

            // Set the country code and dial code values
            document.getElementById('country_code').value = countryData.iso2; // Country Code (e.g., "us")
            document.getElementById('dial_code').value = countryData.dialCode; // Dial Code (e.g., "+1")
        });

        // Optionally, capture the data initially as well when the page loads
        window.addEventListener("load", function() {
            const initialCountryData = iti.getSelectedCountryData();
            document.getElementById('country_code').value = initialCountryData.iso2;
            document.getElementById('dial_code').value = initialCountryData.dialCode;
        });
        $("form").on("submit", function(e) {
            const dialCode = iti.getSelectedCountryData().dialCode;
            let phoneValue = $("#phone").val();

            // Remove the "+" if it exists, to ensure consistent comparison
            phoneValue = phoneValue.startsWith("+") ? phoneValue.substring(1) : phoneValue;

            // Remove the dial code if present at the start of the input
            if (phoneValue.startsWith(dialCode)) {
                phoneValue = phoneValue.substring(dialCode.length);
            }

            // Remove any leading zeroes after the dial code is stripped
            phoneValue = phoneValue.replace(/^0+/, '');

            // Update the phone input value with the local part only
            $("#phone").val(phoneValue);
        });



        $('.dropify').dropify({

        });
    </script>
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
