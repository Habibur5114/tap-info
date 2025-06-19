@extends('frontend.layouts2.master')
@section('title')
    {{ $data['title'] ?? __('auth.sign_in') }}
@endsection
@section('meta')
    <meta property="og:title" content="Sign In | {{ $setting->site_name }}" />
    <meta property="og:description" content="{{ $setting->seo_meta_description }}" />
    <meta property="og:image" content="{{ asset($setting->site_logo) }}" />
    <meta name="description" content="{{ $setting->seo_meta_description }}">
    <meta name="keywords" content="{{ $setting->seo_keywords }}">
@endsection
@push('style')
    <style>

    </style>
@endpush

@section('content')
    <div class="container">
        <div class="card_steps mt-5 mb-5">
            <div class="step-div pt-0 pt-sm-5 d-flex justify-content-center">
                <div class="step active"></div>
                <div class="step"></div>
                <div class="step"></div>
                <div class="step"></div>
                <div class="step"></div>
            </div>
            <div class="card_form">
                <div class="header text-center mb-5 pt-5">
                    <div class="title">{{ __('main.cerate_your_account') }}</div>
                    <div class="account">{{ __('main.tell_us_more_about_you') }}</div>
                </div>
                <div class="mb-4">
                    <form action="{{ route('user.onboarding.boarding.store-0') }}" id="onboarding" method="post">
                        @csrf
                        <div class="form-group mb-4">
                            <label for="first_name" class="form-label">{{ __('main.first_name') }}</label>
                            <input type="text" name="first_name" id="first_name"
                                value="{{ $card ? $card['first_name'] : (Auth::check() && Auth::user()->name ? Auth::user()->name : '') }}"
                                class="form-control" required>
                        </div>

                        <div class="form-group mb-4">
                            <label for="last_name" class="form-label">{{ __('main.last_name') }}</label>
                            <input type="text" name="last_name" id="last_name" class="form-control"
                                value="{{ $card ? $card['last_name'] : (Auth::check() && Auth::user()->last_name ? Auth::user()->last_name : '') }}"
                                required>
                        </div>

                        <div class="form-group mb-4">
                            <label for="phone_number" class="form-label">{{ __('main.phone_number') }}</label>
                            <input type="text" name="phone_number" id="phone_number"
                                value="{{ $card ? $card['phone_number'] : '' }}" class="form-control" required>
                            <input type="hidden" name="country_code" id="country_code"
                                value="{{ $card ? $card['country_code'] : '' }}">
                            <input type="hidden" name="dial_code" id="dial_code"
                                value="{{ $card ? $card['dial_code'] : '' }}">
                        </div>
                        {{-- <div class="form-group mb-4">
                            <label for="last_name" class="form-label">{{ __('main.address') }}</label>
                            <textarea name="address" rows="2" class="form-control" required>{{ old('address') ?? ($card['address'] ?? (Auth::check() ? Auth::user()->address : '')) }}</textarea>

                        </div> --}}
                        
                        <div class="mt-5">
                            <button type="submit"
                                class="btn continue-btn d-flex align-items-center justify-content-center w-100">
                                <span id="continueButton">{{ __('main.continue') }}</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-chevron-right">
                                    <path d="m9 18 6-6-6-6" />
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const input = document.querySelector("#phone_number");
            const countryCodeInput = document.querySelector("#country_code");
            const dialCodeInput = document.querySelector("#dial_code");
            const initialCountry = "{{ $card ? $card['country_code'] : 'us' }}";

            if (input) {
                // Initialize intlTelInput with geoIpLookup
                const iti = window.intlTelInput(input, {
                    initialCountry: "auto",
                    separateDialCode: true,
                    autoPlaceholder: false,
                    geoIpLookup: function(callback) {
                        fetch(
                                'https://ipinfo.io?token=004e35e9856277'
                            ) // Replace with your IPInfo token
                            .then(response => response.json())
                            .then(data => {
                                const countryCode = data && data.country ? data.country
                                    .toLowerCase() : initialCountry;
                                callback(countryCode);
                            })
                            .catch(() => {
                                callback(
                                    initialCountry
                                ); // Fallback to the initial country if there's an error
                            });
                    },
                    utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/utils.js",
                });

                $('form').on('submit', function(e) {
                    // Get the selected country data
                    const countryData = iti.getSelectedCountryData();
                    // Store the selected country code (ISO code) and dial code
                    countryCodeInput.value = countryData.iso2;
                    dialCodeInput.value = countryData.dialCode;

                    // Remove dial code from the phone number before submitting
                    const fullPhoneNumber = input.value;
                    const dialCode = countryData.dialCode;
                    const nationalNumber = fullPhoneNumber.replace(dialCode, "").replace(/^0/,
                        ""); // Remove leading zero if present
                    input.value = nationalNumber; // Update the input value to only the national number

                    // Continue to submit the form
                    this.submit();
                });
            }
        });
        
        // document.addEventListener("DOMContentLoaded", function() {
        //     const input = document.querySelector("#phone_number");
        //     const countryCodeInput = document.querySelector("#country_code");
        //     const dialCodeInput = document.querySelector("#dial_code");
        //     const initialCountry = "{{ $card ? $card['country_code'] : 'us' }}";

        //     if (input) {
        //         // Initialize intlTelInput with the country code from the card data
        //         const iti = window.intlTelInput(input, {
        //             initialCountry: initialCountry,
        //             separateDialCode: false,
        //             autoPlaceholder: false,
        //             utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/utils.js",
        //         });
        //         // On form submit
        //         $('form').on('submit', function(e) {
        //             // Get the selected country data
        //             const countryData = iti.getSelectedCountryData();
        //             // Store the selected country code (ISO code) and dial code
        //             countryCodeInput.value = countryData.iso2;
        //             dialCodeInput.value = countryData.dialCode;
        //             // Continue to submit the form
        //             this.submit();
        //         });
        //     }
        // });
    </script>
    <script>
        $(document).ready(function() {
            const $form = $("#onboarding"); // Replace with your form's ID
            const $submitButton = $("#continueButton");

            $form.on("submit", function() {
                $submitButton.html(`
                <span aria-live="polite">
                    <span class="spinner-border spinner-border-sm text-white" role="status" aria-hidden="false"></span>
                    Loading...
                </span>
            `);
                $submitButton.prop("disabled", true);
            });
        });
    </script>
@endpush
