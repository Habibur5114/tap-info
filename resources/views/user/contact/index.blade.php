@extends('user.layouts.app')

@section('title')
    {{ $title ?? 'Taponlink' }}
@endsection
@section('contact', 'active')

@push('style')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/css/intlTelInput.css">
    <link rel="stylesheet" href="{{ asset('assets/css/dropify.min.css') }}">
    <style>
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
    <li class="breadcrumb-item active">{{ __('main.contacts') }}</li>
@endsection

@section('content')
    <div class="content">
        <div class="container-fluid pt-3">
            <div class="row">
                <div class="col-12 mb-3">
                    <h4 class="card-title">{{ __('main.contacts') }}</h4>
                </div>
                <div class="col-12">
                    <div class="row mb-4">
                        <div class="col-sm-4">
                            <div class="contact_card position-relative overflow-hidden" data-toggle="modal"
                                data-target="#createContactModal">
                                <div class="d-flex align-items-center">
                                    <div class="mr-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" style="color: var(--bg-primary);background: #8a2be214;"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="lucide lucide-plus">
                                            <path d="M5 12h14" />
                                            <path d="M12 5v14" />
                                        </svg>
                                    </div>
                                    <div class="">
                                        <a href="javascript:void(0)">
                                            {{ __('main.create_card') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="contact_card" data-toggle="modal" data-target="#scanBusinessCardModal">
                                <div class="d-flex align-items-center">
                                    <div class="mr-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" style="color: #10b981; background: rgb(16 185 129 / 10%);"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="lucide lucide-scan-text">
                                            <path d="M3 7V5a2 2 0 0 1 2-2h2" />
                                            <path d="M17 3h2a2 2 0 0 1 2 2v2" />
                                            <path d="M21 17v2a2 2 0 0 1-2 2h-2" />
                                            <path d="M7 21H5a2 2 0 0 1-2-2v-2" />
                                            <path d="M7 8h8" />
                                            <path d="M7 12h10" />
                                            <path d="M7 16h6" />
                                        </svg>
                                    </div>
                                    <div class="">
                                        <a href="javascript:void(0)">
                                            {{ __('main.scan_business_card') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="contact_card">
                                <div class="d-flex align-items-center">
                                    <div class="mr-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"  style="    color: #03A9F4;background: #03a9f41f;"stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide  lucide-file-down"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M12 18v-6"/><path d="m9 15 3 3 3-3"/></svg>
                                    </div>
                                    <div class="">
                                        <a href="{{ route('user.contact.export') }}" class="stretched-link">
                                            {{ __('Export CSV') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        {{-- <div class="">
                            <div class="d-flex align-items-center  justify-content-between">
                                <div class="">
                                    <div class="d-flex">
                                        <div class="dropdown">
                                            <button class="btn btn-primary rounded-2" type="button" data-toggle="dropdown"
                                                aria-expanded="false">
                                                {{ __('main.create') }}
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-chevron-down">
                                                    <path d="m6 9 6 6 6-6" />
                                                </svg>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a href="{{ route('user.contact.create') }}" id="createCardLink"
                                                    class="dropdown-item" data-toggle="modal"
                                                    data-target="#createContactModal">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                        class="lucide lucide-plus">
                                                        <path d="M5 12h14" />
                                                        <path d="M12 5v14" />
                                                    </svg>
                                                    {{ __('main.create_card') }}
                                                </a>
                                                <a href="" class="dropdown-item" data-toggle="modal"
                                                    data-target="#scanBusinessCardModal">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                        class="lucide lucide-scan-text">
                                                        <path d="M3 7V5a2 2 0 0 1 2-2h2" />
                                                        <path d="M17 3h2a2 2 0 0 1 2 2v2" />
                                                        <path d="M21 17v2a2 2 0 0 1-2 2h-2" />
                                                        <path d="M7 21H5a2 2 0 0 1-2-2v-2" />
                                                        <path d="M7 8h8" />
                                                        <path d="M7 12h10" />
                                                        <path d="M7 16h6" />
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
                                                    {{ __('Export CSV') }}
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> --}}
                        <div class="card-body p-0 table-responsive">
                            <table id="dataTables" class="table table-bordered border-0 text-center">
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
                                            <td><a class="text-dark"
                                                    href="{{ route('user.contact.view', $row->id) }}">{{ $key + 1 }}</a>
                                            </td>
                                            <td><a class="text-dark"
                                                    href="{{ route('user.contact.view', $row->id) }}">{{ $row->first_name }}
                                                    {{ $row->last_name }}</a></td>
                                            <td><a class="text-dark"
                                                    href="{{ route('user.contact.view', $row->id) }}">{{ $row->email }}</a>
                                            </td>
                                            <td><a class="text-dark"
                                                    href="{{ route('user.contact.view', $row->id) }}">{{ $row->phone ? '+' . $row->dial_code . $row->phone : '' }}</a>
                                            </td>
                                            <td><a class="text-dark"
                                                    href="{{ route('user.contact.view', $row->id) }}">{{ $row->job_title ? $row->job_title : '' }}</a>
                                            </td>
                                            <td><a class="text-dark"
                                                    href="{{ route('user.contact.view', $row->id) }}">{{ $row->company ? $row->company : '' }}</a>
                                            </td>
                                            <td><a class="text-dark"
                                                    href="{{ route('user.contact.view', $row->id) }}">{{ \Illuminate\Support\Str::limit($row->note, 35) }}</a>
                                            </td>
                                            <td class="">
                                                <div class="btn-group text-left">
                                                    <button type="button" class="border-0 bg-white rounded-pill p-1 btn-sm"
                                                        data-toggle="dropdown" aria-expanded="false">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" viewBox="0 0 24 24" fill="none" stroke="black"
                                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                            class="lucide lucide-ellipsis">
                                                            <circle cx="12" cy="12" r="1"></circle>
                                                            <circle cx="19" cy="12" r="1"></circle>
                                                            <circle cx="5" cy="12" r="1"></circle>
                                                        </svg>
                                                    </button>
                                                    <div class="dropdown-menu dropdown-menu-right">
                                                        <a href="{{ route('user.contact.view', $row->id) }}"
                                                            class="dropdown-item button-link position-relative">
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
                <div class="modal-body py-xl-5">
                    <div class="d-flex align-items-center">
                        <div class="mr-4">
                            <div class="danger_icon rounded-pill">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-triangle-alert">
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
                <div class="card-footer d-block text-right">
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

    <!-- Modal -->
    <div class="modal fade" id="createContactModal" tabindex="-1" role="dialog"
        aria-labelledby="createContactModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createContactModalLabel">{{ __('main.create_contact') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-x">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </button>
                </div>
                <form action="{{ route('user.contact.store') }}" method="POST">
                    <div class="modal-body py-lg-4 px-lg-4">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="firstName">{{ __('main.first_name') }} <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="firstName" name="first_name"
                                        placeholder="Enter first name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="lastName">{{ __('main.last_name') }} <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="lastName" name="last_name"
                                        placeholder="Enter last name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">{{ __('main.email') }}</label>
                                    <input type="email" class="form-control" id="email" name="email"
                                        placeholder="Enter email">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone">{{ __('main.phone') }}</label>
                                    <input type="tel" class="form-control" id="phone" name="phone"
                                        placeholder="Enter phone number">
                                    <input type="hidden" name="country_code" id="country_code">
                                    <input type="hidden" name="dial_code" id="dial_code">
                                </div>
                            </div>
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
                        <button type="button" class="btn btn-white px-4 py-2"
                            data-dismiss="modal">{{ __('main.cancel') }}</button>
                        <button type="submit" class="btn btn-primary px-4 py-2"
                            id="saveContact">{{ __('main.save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Scan Business Card Modal -->
    <div class="modal" id="scanBusinessCardModal" tabindex="-1" aria-labelledby="scanBusinessCardLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header justify-content-end pb-0">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-x">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </button>
                </div>
                <div class="modal-body pb-4">
                    <div class=" text-center">
                        <div class="mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="65" height="65" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-scan-qr-code"><path d="M17 12v4a1 1 0 0 1-1 1h-4"/><path d="M17 3h2a2 2 0 0 1 2 2v2"/><path d="M17 8V7"/><path d="M21 17v2a2 2 0 0 1-2 2h-2"/><path d="M3 7V5a2 2 0 0 1 2-2h2"/><path d="M7 17h.01"/><path d="M7 21H5a2 2 0 0 1-2-2v-2"/><rect x="7" y="7" width="5" height="5" rx="1"/></svg>
                        </div>
                        <h3 class="text-lg fw-bold">{{ __('main.scan_business_card') }}</h3>
                        <p class="text-muted text-sm">Create a contact from a business card image.</p>
                    </div>
                    <form class="px-4" id="scanBusinessCardForm" action="{{ route('user.contact.business-card.scan') }}"
                        method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            {{-- <label for="businessCardImage">{{ __('upload_business_card') }}</label> --}}
                            <input type="file" class="form-control dropify" name="business_card"
                                id="businessCardImage" required>
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary w-100 py-2 text-lg">{{ __('main.continue') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('script')
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/intlTelInput.min.js"></script>
    <script src="{{ asset('assets/js/dropify.min.js') }}"></script>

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

        $('.dropify').dropify();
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
