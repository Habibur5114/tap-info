@extends('frontend.layouts2.master')

@section('title')
    {{ $title ?? 'Taponlink' }}
@endsection

@section('meta')
    <meta property="og:title" content="{{ $seo->title ?? $og_title }}" />
    <meta property="og:description" content="{{ $seo->description ?? $og_description }}" />
    <meta property="og:image" content="{{ asset($seo->image ?? $og_image) }}" />
    <meta name="description" content="{{ $seo->meta_description ?? $og_description }}">
    <meta name="keywords" content="{{ $seo->keywords ?? $meta_keywords }}">
@endsection

@push('style')
    {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/css/intlTelInput.css"> --}}

    <style>

    </style>
@endpush
@php
    $lang = checkFrontLanguageSession() ?? geDefaultLanguage()->iso_code;
@endphp
@section('content')
    <!-- ======================= breadcrumb start  ============================ -->
@section('breadcrumb')
    <li class="breadcrumb-item">{{ __('main.nFC_business_cards') }}</li>
@endsection
<!-- ======================= breadcrumb end  ============================ -->

<div class="sharing-card-content">
    <div class="container">
        <div class="py-5 text-center">
            <h1 class="fs-6 fw-semibold mb-3 text-uppercase text-primary lh-sm">{{ $row->meta_title }}</h1>
            <h2 class="fs-3 fs-lg-1 mb-3  fw-bold lh-sm">{{ $row->title }}</h2>
            <p class="fs-6 text-muted">{{ $row->meta_description }}</p>
        </div>

        @if (!empty($row->body))
            <div>
                {!! nl2br($row->body) !!}
            </div>
        @endif
    </div>
</div>


@if ($partners && count($partners) > 0)
    <div class="reviews-section pt-5 pb-5 position-relative overflow-hidden">
        <div class="reviews_wrapper">
            <h4 class="text-center">{{ __('main.our_partner_comments') }}</h4>
            <div id="carouselTicker-destructor-example" class="carouselTicker">
                <ul class="carouselTicker__list">
                    @foreach ($partners as $key => $partner)
                        <li class="carouselTicker__item">
                            <div class="review_item card h-100 border-0 rounded-4">
                                <p>{{ $partner->comment }}</p>
                                <a href="#">
                                    <img src="{{ asset($partner->logo) }}" class="img-fluid"
                                        alt="{{ $partner->title }}">
                                </a>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endif

<div class="mt-2 mb-5">
    <div class="container">
        <div class="hero-header text-center mt-5 mb-5">
            <h1 class="fs-3 fs-lg-2 fw-bold">{{ __('main.get_in_touch_with_our_sales_team') }}</h1>
            <div class="text-block-29">
                {{ __('main.have_a_general_question_about_our_product_plans_or_something_else') }}
            </div>
        </div>
        <div class="row d-flex justify-content-center">
            <div class="col-xl-8">
                <form action="{{ route('frontend.sales-contact') }}" method="post">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="firstName" class="form-label">{{ __('main.first_name') }} <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="firstName" name="first_name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="lastName" class="form-label">{{ __('main.last_name') }}<span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="lastName" name="last_name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">{{ __('main.email') }}<span
                                    class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">{{ __('main.phone_number') }}<span
                                    class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="tel" class="form-control bg-transparent" id="phone" name="phone"
                                    required>
                                <input type="hidden" id="country_code" name="country_code">
                                <input type="hidden" id="country_name" name="country_name">
                            </div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="jobtitle" class="form-label">{{ __('main.job_title') }}<span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="jobtitle" name="jobtitle" required>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="website_url" class="form-label">{{ __('main.website_url') }}</label>
                            <input type="text" class="form-control" id="website_url" name="website_url">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="employee_number"
                                class="form-label">{{ __('main.number_of_employees_at_company') }}
                                <span class="text-danger">*</span></label>
                            <select name="employee_number" id="employee_number" class="form-select form-control">
                                <option disabled="" value="">
                                    {{ __('main.what_is_the_total_number_of_employees_at_your_company') }}</option>
                                <option value="5-100">5-100</option>
                                <option value="101-1000">101-1000</option>
                                <option value="1001-5000">1001-5000</option>
                                <option value="5001+">5001+</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="message" class="form-label">{{ __('main.message') }} <span
                                        class="text-danger">*</span></label>
                                <textarea name="message" id="message" class="form-control"
                                    placeholder="{{ __('main.leave_message') }}" cols="30" rows="5">{{ old('message') }}</textarea>
                            </div>
                        </div>
                        <div class="col-md-12 d-flex justify-content-center">
                            <button class="btn btn-primary" type="submit">{{ __('main.schedule_a_demo') }}</button>
                        </div>
                    </div>
                    @if ($setting->google_recaptcha3 == '1')
                    <div>
                        <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response">
                    </div>
                    @endif
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ======================= pricing end  ============================ -->
@endsection

@push('script')
{{-- <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/intlTelInput.min.js"></script> --}}
<script>
    //     document.addEventListener("DOMContentLoaded", function () {
    //     const input = document.querySelector("#phone");
    //     const countryCodeInput = document.querySelector("#country_code");
    //     const countryNameInput = document.querySelector("#country_name");

    //     // Initialize intl-tel-input
    //     const iti = window.intlTelInput(input, {
    //         initialCountry: "us",
    //         separateDialCode: true,
    //         autoPlaceholder: false,
    //         utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/utils.js",
    //     });

    //     // Populate hidden inputs on load if a country is selected
    //     if (iti.getSelectedCountryData()) {
    //         const selectedCountryData = iti.getSelectedCountryData();
    //         console.log(selectedCountryData);

    //         countryCodeInput.value = selectedCountryData.dialCode;
    //         countryNameInput.value = selectedCountryData.iso2;
    //     }

    //     // Update hidden inputs whenever the country changes
    //     input.addEventListener("countrychange", function () {
    //         const selectedCountryData = iti.getSelectedCountryData();
    //         countryCodeInput.value = selectedCountryData.dialCode;
    //         countryNameInput.value = selectedCountryData.iso2;
    //     });
    // });
    document.addEventListener("DOMContentLoaded", function() {
        const input = document.querySelector("#phone");
        const countryCodeInput = document.querySelector("#country_code");
        const countryNameInput = document.querySelector("#country_name");

        // Initialize intl-tel-input with user's location-based initial country
        const iti = window.intlTelInput(input, {
            initialCountry: "auto",
            separateDialCode: true,
            autoPlaceholder: false,
            geoIpLookup: function(callback) {
                fetch('https://ipinfo.io?token=004e35e9856277') // Replace with your IPInfo token
                    .then(response => response.json())
                    .then(data => {
                        const countryCode = data && data.country ? data.country.toLowerCase() :
                            'us';
                        callback(countryCode);
                    })
                    .catch(() => {
                        callback('us'); // Default to 'us' if there's an error
                    });
            },
            utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/utils.js",
        });

        // Populate hidden inputs on load if a country is selected
        if (iti.getSelectedCountryData()) {
            const selectedCountryData = iti.getSelectedCountryData();
            countryCodeInput.value = selectedCountryData.dialCode;
            countryNameInput.value = selectedCountryData.iso2;
        }

        // Update hidden inputs whenever the country changes
        input.addEventListener("countrychange", function() {
            const selectedCountryData = iti.getSelectedCountryData();
            countryCodeInput.value = selectedCountryData.dialCode;
            countryNameInput.value = selectedCountryData.iso2;
        });
    });
</script>
@if ($setting->google_recaptcha3 == '1')
<script src="https://www.google.com/recaptcha/api.js?render={{$setting->recaptcha_site_key}}"></script>
<script>
    grecaptcha.ready(function() {
        console.log("reCAPTCHA is ready");
        grecaptcha.execute('{{$setting->recaptcha_site_key}}', { action: 'submit' }).then(function(token) {
            document.getElementById('g-recaptcha-response').value = token;
        }).catch(function(error) {
            console.error("reCAPTCHA execution error:", error);
        });
    });
</script>
@endif
@endpush
