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

    </style>
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('messages.common.contacts') }}</li>
@endsection

@section('content')
    <div class="content">
        <div class="container-fluid pt-3">
            <div class="row">
            </div>
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{ __('messages.common.create_contact') }}</h4>
                    </div>
                    <div class="card-body table-responsive">
                        <div class="row d-flex justify-content-center">
                            <div class="col-12">
                                <form action="{{route('user.contact.store')}}" method="POST">
                                    @csrf
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label for="firstName">{{ __('main.first_name') }} <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="firstName" name="first_name"
                                                placeholder="Enter first name" required>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="lastName">{{ __('main.last_name') }} <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="lastName" name="last_name"
                                                placeholder="Enter last name" required>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="email">{{ __('main.email') }}</label>
                                            <input type="email" class="form-control" id="email" name="email"
                                                placeholder="Enter email">
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for="phone">{{ __('main.phone') }}</label>
                                            <input type="tel" class="form-control" id="phone" name="phone"
                                                placeholder="Enter phone number">
                                            <input type="hidden" name="country_code" id="country_code">
                                            <input type="hidden" name="dial_code" id="dial_code">
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for="location">{{ __('main.Location')}}</label>
                                            <input type="text" class="form-control" id="location" name="location"
                                                placeholder="Enter location">
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for="company">{{ __('main.Company') }}</label>
                                            <input type="text" class="form-control" id="company" name="company"
                                                placeholder="Enter company name">
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for="jobTitle">{{ __('main.Job Title') }}</label>
                                            <input type="text" class="form-control" id="jobTitle" name="job_title"
                                                placeholder="Enter job title">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="note">{{ __('messages.common.note') }}</label>
                                            <textarea class="form-control" id="note" name="note" rows="4" placeholder="Enter any notes"></textarea>
                                        </div>
                                    </div>
                                    <div class="">
                                        <button type="button" class="btn btn-secondary"
                                            data-dismiss="modal">{{ __('main.back') }}</button>
                                        <button type="submit" class="btn btn-primary">{{ __('main.save') }}</button>
                                    </div>
                                </form>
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

<script>
    const phoneInput = document.querySelector("#phone");
    const iti = window.intlTelInput(phoneInput, {
        initialCountry: "us",  // Set the default country
        separateDialCode: false,  // Enable separate dial code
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

</script>
@endpush
