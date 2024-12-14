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
            transition: transform 0.2s ease, fill 0.2s ease;
            /* Smooth transition */
        }

        .icon:hover {
            transform: scale(1.1);
            /* Slightly increase size */
        }

        .icon-container {
            display: inline-block;
            /* Make the container inline for proper alignment */
            border-radius: 50%;
            /* Make it rounded */
            padding: 4px;
            /* Add some padding for space around the icon */
            transition: background-color 0.2s ease;
            /* Smooth transition for background color */
        }

        .icon-container:hover {
            background-color: rgba(0, 123, 255, 0.1);
            /* Change background color on hover */
        }

        .back_btn {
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
                <div class="col-lg-4 col-xl-3">
                    <div class="card user_view_card py-3">
                        <div class="card-body p-0">
                            <div class="text-center">
                                <div class="initials-circle">
                                    {{ $initials }}
                                </div>
                                <div class="py-3">
                                    <h3 class="contact-name">{{ $contact->first_name }} {{ $contact->last_name }}</h3>
                                    @if ($contact->email)
                                        <p>
                                            <a class="text-primary" href="mailto:{{ $contact->email }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-mail">
                                                    <rect width="20" height="16" x="2" y="4" rx="2" />
                                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                                                </svg>
                                                <a class="text-primary"
                                                    href="mailto:{{ $contact->email }}">{{ $contact->email }}</a>
                                        </p>
                                    @endif
                                    @if ($contact->phone)
                                        <p>
                                            <a class="text-primary"
                                                href="tel:{{ '+' . $contact->dial_code . $contact->phone }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-phone-call">
                                                    <path
                                                        d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                                                    <path d="M14.05 2a9 9 0 0 1 8 7.94" />
                                                    <path d="M14.05 6A5 5 0 0 1 18 10" />
                                                </svg>
                                                {{ '+' . $contact->dial_code . $contact->phone }}</a>
                                        </p>
                                    @endif
                                </div>
                            </div>
                            <div class="user_contact_info">
                                @if ($contact->location)
                                    <p>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-pin">
                                            <path
                                                d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
                                            <circle cx="12" cy="10" r="3" />
                                        </svg>
                                        {{ $contact->location }}
                                    </p>
                                @endif
                                @if ($contact->job_title)
                                    <p>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-briefcase">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path
                                                d="M3 7m0 2a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v9a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2z" />
                                            <path d="M8 7v-2a2 2 0 0 1 2 -2h4a2 2 0 0 1 2 2v2" />
                                            <path d="M12 12l0 .01" />
                                            <path d="M3 13a20 20 0 0 0 18 0" />
                                        </svg>
                                        {{ $contact->job_title }}
                                    </p>
                                @endif
                                @if ($contact->company)
                                    <p>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-building">
                                            <rect width="16" height="20" x="4" y="2" rx="2" ry="2" />
                                            <path d="M9 22v-4h6v4" />
                                            <path d="M8 6h.01" />
                                            <path d="M16 6h.01" />
                                            <path d="M12 6h.01" />
                                            <path d="M12 10h.01" />
                                            <path d="M12 14h.01" />
                                            <path d="M16 10h.01" />
                                            <path d="M16 14h.01" />
                                            <path d="M8 10h.01" />
                                            <path d="M8 14h.01" />
                                        </svg>
                                        {{ $contact->company }}
                                    </p>
                                @endif
                                @if ($contact->note)
                                    <p>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="lucide lucide-notebook-pen">
                                            <path d="M13.4 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-7.4" />
                                            <path d="M2 6h4" />
                                            <path d="M2 10h4" />
                                            <path d="M2 14h4" />
                                            <path d="M2 18h4" />
                                            <path
                                                d="M21.378 5.626a1 1 0 1 0-3.004-3.004l-5.01 5.012a2 2 0 0 0-.506.854l-.837 2.87a.5.5 0 0 0 .62.62l2.87-.837a2 2 0 0 0 .854-.506z" />
                                        </svg>
                                        {!! nl2br($contact->note) !!}
                                    </p>
                                @endif
                                @if ($contact->created_at)
                                    <p>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="lucide lucide-calendar-days">
                                            <path d="M8 2v4" />
                                            <path d="M16 2v4" />
                                            <rect width="18" height="18" x="3" y="4" rx="2" />
                                            <path d="M3 10h18" />
                                            <path d="M8 14h.01" />
                                            <path d="M12 14h.01" />
                                            <path d="M16 14h.01" />
                                            <path d="M8 18h.01" />
                                            <path d="M12 18h.01" />
                                            <path d="M16 18h.01" />
                                        </svg>
                                        {{ date('M d, Y', strtotime($contact->created_at)) }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8 col-xl-9">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h4 class="card-title">{{ __('main.view_contact') }}</h4>
                                </div>
                                <div class="row">
                                    <a href="{{ route('user.contact.index') }}"
                                        class="btn btn-light d-flex align-items-center mx-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="lucide lucide-chevron-left">
                                            <path d="m15 18-6-6 6-6" />
                                        </svg>
                                        <span>{{ __('main.back') }}</span>
                                    </a>
                                    <a href="{{ route('user.contact.downloadVcf', $contact->id) }}"
                                        class="btn btn-light p-1 px-2 mx-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="lucide lucide-download">
                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                            <polyline points="7 10 12 15 17 10" />
                                            <line x1="12" x2="12" y1="15" y2="3" />
                                        </svg>
                                    </a>
                                    <button class="btn btn-light p-1 px-2 delete-btn text-danger"
                                        data-id="{{ $contact->id }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trash-2">
                                            <path d="M3 6h18" />
                                            <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                            <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                            <line x1="10" x2="10" y1="11" y2="17" />
                                            <line x1="14" x2="14" y1="11" y2="17" />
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
                                            <div class="form-group col-md-6 col-xl-4">
                                                <label for="firstName">{{ __('main.first_name') }} <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="firstName"
                                                    name="first_name" placeholder="Enter first name"
                                                    value="{{ $contact->first_name }}" required>
                                            </div>
                                            <div class="form-group col-md-6 col-xl-4">
                                                <label for="lastName">{{ __('main.last_name') }} <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="lastName"
                                                    name="last_name" placeholder="Enter last name"
                                                    value="{{ $contact->last_name }}" required>
                                            </div>
                                            <div class="form-group col-md-6 col-xl-4">
                                                <label for="email">{{ __('main.email') }}</label>
                                                <input type="email" class="form-control" id="email" name="email"
                                                    placeholder="Enter email" value="{{ $contact->email ?? '' }}">
                                            </div>
                                            <div class="form-group col-md-6 col-xl-4">
                                                <label for="phone">{{ __('main.phone') }}</label>
                                                <input type="tel" class="form-control" id="phone" name="phone"
                                                    placeholder="Enter phone number" value="{{ $contact->phone ?? '' }}">
                                                <input type="hidden" name="country_code"
                                                    value="{{ $contact->country_code ?? '' }}" id="country_code">
                                                <input type="hidden" name="dial_code"
                                                    value="{{ $contact->dial_code ?? '' }}" id="dial_code">
                                            </div>
                                            <div class="form-group col-md-6 col-xl-4">
                                                <label for="location">{{ __('main.Location') }}</label>
                                                <input type="text" class="form-control" id="location"
                                                    name="location" placeholder="Enter location"
                                                    value="{{ $contact->location ?? '' }}">
                                            </div>
                                            <div class="form-group col-md-6 col-xl-4">
                                                <label for="company">{{ __('main.Company') }}</label>
                                                <input type="text" class="form-control" id="company" name="company"
                                                    placeholder="Enter company name"
                                                    value="{{ $contact->company ?? '' }}">
                                            </div>
                                            <div class="form-group col-md-6 col-xl-4">
                                                <label for="jobTitle">{{ __('main.Job Title') }}</label>
                                                <input type="text" class="form-control" id="jobTitle"
                                                    name="job_title" placeholder="Enter job title"
                                                    value="{{ $contact->job_title ?? '' }}">
                                            </div>
                                            <div class="form-group col-12">
                                                <label for="note">{{ __('main.note') }}</label>
                                                <textarea class="form-control" id="note" name="note" rows="4" placeholder="Enter any notes">{{ $contact->note ?? '' }}
                                                </textarea>
                                            </div>
                                        </div>
                                        <div class="mt-2">
                                            {{-- <a href="{{ route('user.contact.index') }}" type="button"
                                                class="btn btn-secondary back_btn">{{ __('main.back') }}</a> --}}
                                            <button type="submit" class="btn btn-primary px-4 py-2">
                                                {{ __('main.save_change') }}
                                            </button>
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
            <div class="modal-content overflow-hidden">
                <div class="modal-body py-4">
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
                <div class="modal-footer">
                    <button type="button" class="btn btn-white mr-3 px-4" data-dismiss="modal">Cancel</button>
                    <a id="confirmDelete" href="#" class="btn btn-danger px-4">Delete</a>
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
                var deleteUrl = '/user/contact/' + contactId + '/delete';
                $('#confirmDelete').attr('href', deleteUrl);
                $('#deleteModal').modal('show');
            });
        });
    </script>
@endpush
