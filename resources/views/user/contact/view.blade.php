@extends('user.layouts.app')

@section('title')
    {{ $title ?? 'Taponlink' }}
@endsection
@section('contact', 'active')

@push('style')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/css/intlTelInput.css">

    <style>
        .iti.iti--allow-dropdown.iti--show-flags.iti--inline-dropdown {
            width: 100%;
        }

        .iti__search-input {
            padding: 5px;
            outline: none;
            box-shadow: none;
        }

        .initials-circle {
            width: 80px;
            height: 80px;
            background-color: #eff6ff;
            color: #2563eb;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 30px;
            border-radius: 50%;
            font-weight: bold;
            text-transform: uppercase;
            margin: auto;
        }

        .contact-name {
            font-weight: 800;
        }
        .icon {
            transition: transform 0.2s ease, fill 0.2s ease; /* Smooth transition */
        }

        .icon:hover {
            transform: scale(1.1); /* Slightly increase size */
        }
        .icon-container {
            display: inline-block; /* Make the container inline for proper alignment */
            border-radius: 50%; /* Make it rounded */
            padding: 4px; /* Add some padding for space around the icon */
            transition: background-color 0.2s ease; /* Smooth transition for background color */
        }

        .icon-container:hover {
            background-color: rgba(0, 123, 255, 0.1); /* Change background color on hover */
        }
        .back_btn{
            padding-right: 35px;
            padding-left: 35px;
        }

    </style>
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('main.contacts') }}</li>
@endsection
@php
    $firstName = $contact->first_name;
    $lastName = $contact->last_name;
    $initials = strtoupper(substr($firstName, 0, 1) . substr($lastName, 0, 1));
@endphp

@section('content')
    <div class="content">
        <div class="container-fluid pt-3">
            <div class="row">
                <div class="col-12">
                    <div class="">
                        <div class=" mb-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h3>{{ __('main.edit_contact') }}</h3>
                                </div>
                                <div>
                                    <a href="{{ route('user.contact.index') }}" class="btn btn-primary"><i
                                            class="fa-solid fa-arrow-left"></i> {{ __('main.back') }}</a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="text-center">
                                <div class="initials-circle">
                                    {{ $initials }}
                                </div>
                                <div>
                                    <h3 class="contact-name">{{ $contact->first_name }} {{ $contact->last_name }}</h3>
                                    @if ($contact->email)
                                        <p>
                                            <i class="fa-regular fa-envelope"></i> <a
                                                href="mailto:{{ $contact->email }}">{{ $contact->email }}</a>
                                        </p>
                                    @endif
                                    @if ($contact->phone)
                                        <p>
                                            <i class="fa-solid fa-phone"></i> <a
                                                href="tel:{{ '+' . $contact->dial_code . $contact->phone }}">{{ '+' . $contact->dial_code . $contact->phone }}</a>
                                        </p>
                                    @endif
                                </div>
                            </div>
                            <div class="">
                                @if ($contact->location)
                                    <p>
                                        <i class="fa-solid fa-location-dot"></i> {{ $contact->location }}
                                    </p>
                                @endif
                                @if ($contact->job_title)
                                    <p>
                                        <i class="fa-solid fa-briefcase"></i> {{ $contact->job_title }}
                                    </p>
                                @endif
                                @if ($contact->company)
                                    <p>
                                        <i class="fa-solid fa-building"></i> {{ $contact->company }}
                                    </p>
                                @endif
                                @if ($contact->note)
                                    <div class="d-flex align-items-baseline">
                                        <i class="fa-solid fa-clipboard mr-1"></i> {!! nl2br($contact->note) !!}
                                    </div>
                                @endif
                                @if ($contact->created_at)
                                    <p>
                                        <i class="fa-regular fa-calendar-plus"></i>
                                        {{ date('M d, Y', strtotime($contact->created_at)) }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-content-center justify-content-between">
                                <div>
                                    <h4 class="card-title">{{ __('main.edit_contact') }}</h4>
                                </div>
                                <div>
                                    <a href="{{ route('user.contact.downloadVcf', $contact->id) }}" class="mx-2 icon-container">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-download">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                                            <path d="M7 11l5 5l5 -5" />
                                            <path d="M12 4l0 12" />
                                        </svg>
                                    </a>
                                    <button class="border-0 bg-transparent delete-btn text-danger icon-container" data-id="{{ $contact->id }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-trash">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M4 7l16 0" />
                                            <path d="M10 11l0 6" />
                                            <path d="M14 11l0 6" />
                                            <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                            <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body table-responsive">
                            <div class="row d-flex justify-content-center">
                                <div class="col-12">
                                    <form action="{{ route('user.contact.update', $contact->id) }}" method="POST">
                                        @csrf
                                        <div class="row">
                                            <div class="form-group col-md-4">
                                                <label for="firstName">{{ __('main.first_name') }} <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="firstName" name="first_name"
                                                    placeholder="Enter first name" value="{{ $contact->first_name }}"
                                                    required>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="lastName">{{ __('main.last_name') }} <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="lastName" name="last_name"
                                                    placeholder="Enter last name" value="{{ $contact->last_name }}"
                                                    required>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="email">{{ __('main.email') }}</label>
                                                <input type="email" class="form-control" id="email" name="email"
                                                    placeholder="Enter email" value="{{ $contact->email ?? '' }}">
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="phone">{{ __('main.phone') }}</label>
                                                <input type="tel" class="form-control" id="phone" name="phone"
                                                    placeholder="Enter phone number" value="{{ $contact->phone ?? '' }}">
                                                <input type="hidden" name="country_code"
                                                    value="{{ $contact->country_code ?? '' }}" id="country_code">
                                                <input type="hidden" name="dial_code"
                                                    value="{{ $contact->dial_code ?? '' }}" id="dial_code">
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="location">{{ __('main.Location') }}</label>
                                                <input type="text" class="form-control" id="location"
                                                    name="location" placeholder="Enter location"
                                                    value="{{ $contact->location ?? '' }}">
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="company">{{ __('main.Company') }}</label>
                                                <input type="text" class="form-control" id="company" name="company"
                                                    placeholder="Enter company name"
                                                    value="{{ $contact->company ?? '' }}">
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="jobTitle">{{ __('main.Job Title') }}</label>
                                                <input type="text" class="form-control" id="jobTitle"
                                                    name="job_title" placeholder="Enter job title"
                                                    value="{{ $contact->job_title ?? '' }}">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="note">{{ __('main.note') }}</label>
                                                <textarea class="form-control" id="note" name="note" rows="4" placeholder="Enter any notes">{{ $contact->note ?? '' }}</textarea>
                                            </div>
                                        </div>
                                        <div class="mt-3">
                                            <a href="{{ route('user.contact.index') }}" type="button" class="btn btn-secondary back_btn">{{ __('main.back') }}</a>
                                            <button type="submit"
                                                class="btn btn-primary mx-3">{{ __('main.save_change') }}</button>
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
@endsection

@push('script')
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/intlTelInput.min.js"></script>

    <script>
        const phoneInput = document.querySelector("#phone");
        const initialCountryCode = "{{ $contact->country_code ?? 'us' }}";
        const initialPhoneNumber = "{{ $contact->phone ?? '' }}";

        const iti = window.intlTelInput(phoneInput, {
            initialCountry: initialCountryCode,
            separateDialCode: true,
            utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/utils.js"
        });

        // Set the phone input value for edit
        phoneInput.value = initialPhoneNumber;

        // Pre-fill the hidden inputs for country_code and dial_code
        const initialCountryData = iti.getSelectedCountryData();
        document.getElementById('country_code').value = initialCountryData.iso2;
        document.getElementById('dial_code').value = initialCountryData.dialCode;

        // Update hidden inputs when the country changes
        phoneInput.addEventListener("countrychange", function() {
            const countryData = iti.getSelectedCountryData();
            document.getElementById('country_code').value = countryData.iso2;
            document.getElementById('dial_code').value = countryData.dialCode;
        });

        // Optionally: Handle setting the dial code and phone number correctly if needed
        window.addEventListener("load", function() {
            const countryData = iti.getSelectedCountryData();
            document.getElementById('country_code').value = countryData.iso2;
            document.getElementById('dial_code').value = countryData.dialCode;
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
    </script>
     <script>
        $(document).ready(function() {
            $('.delete-btn').on('click', function() {
                var contactId = $(this).data('id');
                var deleteUrl = '/user/contact/' + contactId + '/delete' ;
                $('#confirmDelete').attr('href', deleteUrl);
                $('#deleteModal').modal('show');
            });
        });
    </script>
@endpush
