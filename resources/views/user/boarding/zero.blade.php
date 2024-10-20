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
        .card_login_form {
            max-width: 28rem;
            margin: auto;
            border-radius: 12px;
            padding: 29px;
        }

        .card_login_form .header .title {
            color: #171923;
            font-size: 25px;
            font-weight: 800;
            font-family: 'Nunito Sans', sans-serif;
        }

        .step {
            width: 35px;
            height: 10px;
            margin: 0 3px;
            border-radius: 50px;
            background: #1818e64d;
            display: inline-flex;
        }

        .step.active {
            width: 110px;
            background: #28448e;
        }
    </style>
@endpush

@section('content')
    <div class="mb-5">
        <div class="container">
            <div class="step-div mt-5 d-flex justify-content-center">
                <div class="step active">

                </div>
                <div class="step">

                </div>
                <div class="step">

                </div>
                <div class="step">

                </div>
                <div class="step">

                </div>
            </div>
            <div class="card_login_form">
                <div class="header text-center mb-4">
                    {{-- <div class="logo mb-4">
                    <img src="{{ asset($setting->site_logo) }}" alt="Hi Hello">
                </div> --}}
                    <div class="mb-2 title">{{ __('main.cerate_your_account') }}</div>
                    <div class="account">{{ __('main.tell_us_more_about_you') }}</div>
                </div>
                <div class="mb-4">
                    <form action="{{ route('user.onboarding.boarding.store-0') }}" method="post">
                        @csrf
                        <div class="form-group mb-4">
                            <label for="first_name" class="form-label">{{ __('main.first_name') }}</label>
                            <input type="text" name="first_name" id="first_name"
                                value="{{ $card ? $card['first_name'] : '' }}" class="form-control" required>
                        </div>

                        <div class="form-group mb-4">
                            <label for="last_name" class="form-label">{{ __('main.last_name') }}</label>
                            <input type="text" name="last_name" id="last_name" class="form-control"
                                value="{{ $card ? $card['last_name'] : '' }}" required>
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
                        <div class="mt-5">
                            <button type="submit" class="btn continue-btn">{{ __('main.continue') }}</button>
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
                separateDialCode: false,
                autoPlaceholder: false,
                geoIpLookup: function(callback) {
                    fetch('https://ipinfo.io?token=004e35e9856277') // Replace with your IPInfo token
                        .then(response => response.json())
                        .then(data => {
                            const countryCode = data && data.country ? data.country.toLowerCase() : initialCountry;
                            callback(countryCode);
                        })
                        .catch(() => {
                            callback(initialCountry); // Fallback to the initial country if there's an error
                        });
                },
                utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/utils.js",
            });

            // On form submit
            $('form').on('submit', function(e) {
                // Get the selected country data
                const countryData = iti.getSelectedCountryData();
                // Store the selected country code (ISO code) and dial code
                countryCodeInput.value = countryData.iso2;
                dialCodeInput.value = countryData.dialCode;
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

    {{-- <script>
        // password show hide
        $(".toggle-password").click(function() {
            $(this).toggleClass("fa-eye fa-eye-slash");
            var input = $($(this).attr("toggle"));
            if (input.attr("type") === "password") {
                input.attr("type", "text");
            } else {
                input.attr("type", "password");
            }
        });
    </script> --}}
@endpush
