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

<!-- ======================= pricing start  ============================ -->
<div class="sharing-card-content pt-2">
    <div class="container">
        <div class="row d-flex justify-content-center">
            <div class="col-xl-8">
                <div class="row">
                    <div class="col-md-8 p-3">
                        <div class="mt-2">
                            <p class="above-title text-start">NOT YOUR AVERAGE ADDRESS BOOK</p>
                            <h2 class="heading-92 text-start">Business Contact Manager</h2>
                            <p class="subheading---esig text-start">Treat your business contacts like business contacts
                                with a contact manager made for professionals.</p>
                        </div>
                        <div class="pb-3">
                            <button class="btn btn-lg btn-primary px-5">
                                {{__('main.create_card')}}
                            </button>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center text-md-start">
                            <img src="{{ asset('assets/front/images/sharing-banner.png') }}" class="img-fluid" alt=""
                                width="300">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="pt-5 pb-8 mt-5">
    <div class="container">
        <div class="heading text-center mb-5">
            <h3>{{__('main.our_nfc_card_range')}}</h3>
        </div>
        <div class="row">
            <!-- NFC Card 1 -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 border-0">
                    <img src="{{asset('assets/front/images/card1.png')}}" class="card-img-top" alt="NFC Card 1">
                    <div class="card-body text-center">
                        <h5 class="card-title">Premium NFC Card</h5>
                        <p class="card-text">High-quality material with customizable design.</p>
                        <div class="card-price mb-2">
                            <strong>$49.99</strong> <!-- Adjust the price as needed -->
                        </div>
                        <a href="#" class="btn btn-primary">Learn More</a>
                    </div>
                </div>
            </div>

            <!-- NFC Card 2 -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 border-0">
                    <img src="{{asset('assets/front/images/card2.png')}}" class="card-img-top" alt="NFC Card 2">
                    <div class="card-body text-center">
                        <h5 class="card-title">Standard NFC Card</h5>
                        <p class="card-text">Cost-effective option with essential NFC features.</p>
                        <div class="card-price mb-2">
                            <strong>$29.99</strong> <!-- Adjust the price as needed -->
                        </div>
                        <a href="#" class="btn btn-primary">Learn More</a>
                    </div>
                </div>
            </div>

            <!-- NFC Card 3 -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 border-0">
                    <img src="{{asset('assets/front/images/card3.png')}}" class="card-img-top" alt="NFC Card 3">
                    <div class="card-body text-center">
                        <h5 class="card-title">Custom NFC Card</h5>
                        <p class="card-text">Personalize your card with unique designs and features.</p>
                        <div class="card-price mb-2">
                            <strong>$39.99</strong> <!-- Adjust the price as needed -->
                        </div>
                        <a href="#" class="btn btn-primary">Learn More</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<div class="our_partner pt-5 pb-8 mt-5">
    <div class="container">
        <div class="row d-flex justify-content-center">
            <div class="col-xl-8">
                <div class="row">
                    <div class="col-md-6 text-center">
                        <h2 class="fw-bold">
                            Track and nurture your professional relationships with a smart address book
                        </h2>
                    </div>
                    <div class="col-md-6 text-center text-md-start">
                        <p class="fs-6">
                            HiHello’s smart address book is your free professional customer relationship management
                            tool. Effortlessly manage business contacts with custom organization tools, seamless contact
                            syncing, built-in notes, and more. All while keeping your personal contacts personal.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="pt-5 pb-8 mt-5">
    <div class="container">
        <div class="heading text-center">
            <h3>Keep your contacts evergreen</h3>
        </div>
        <div class="row d-flex justify-content-center">
            <div class="col-xl-6">
                <div class="row">
                    <div class="col-12 text-start">
                        <p class="heading-5-0">
                            When you exchange digital business cards with another HiHello user, you become Live
                            Contacts. This
                            mean’s you’ll always have each other’s latest information in your contact list, so you can
                            be sure
                            you’re reaching out to the right phone number or email.
                        </p>
                    </div>
                    <div class="col-12 text-center">
                        <img src="{{ asset('assets/front/images/sharing_work_card_iphone-p-500.webp') }}" alt=""
                           class="img-fluid" width="300">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class=" pt-5 pb-8 mt-5">
    <div class="container">
        <div class="row d-flex justify-content-center">
            <div class="col-xl-8">
                <div class="row">
                    <div class="col-md-6 text-center">
                        <h2 class="fw-bold">
                            Contact management software for teams
                        </h2>
                    </div>
                    <div class="col-md-6 text-center text-md-start">
                        <p class="fs-6">
                            Capture the most important data for your company—leads. Turn each interaction into a
                            powerful lead-generation opportunity that integrates directly with your CRM. From Salesforce
                            to HubSpot, HiHello integrates with thousands of tools.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if ($partners && count($partners) > 0)
<div class="reviews-section pt-5 pb-5 position-relative overflow-hidden">
    <div class="reviews_wrapper">
        <h4 class="text-center">{{__('main.our_partner_comments')}}</h4>
        <div id="carouselTicker-destructor-example" class="carouselTicker">
            <ul class="carouselTicker__list">
                @foreach ($partners as $key => $partner)
                <li class="carouselTicker__item">
                    <div class="review_item card h-100 border-0 rounded-4">
                        <p>{{ $partner->comment }}</p>
                        <a href="#">
                            <img src="{{ asset($partner->logo)}}" class="img-fluid" alt="{{ $partner->title }}">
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
    <div class="hero-header text-center mt-5 mb-5">
        <h1 class="heading-53">{{__('main.get_in_touch_with_our_sales_team')}}</h1>
        <div class="text-block-29">{{__('main.have_a_general_question_about_our_product_plans_or_something_else')}}</div>
    </div>
    <div class="row d-flex justify-content-center">
        <div class="col-xl-6">
            <form action="{{route('frontend.sales-contact')}}" method="post">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="firstName" class="form-label">{{__('main.first_name')}} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="firstName" name="first_name"
                            required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="lastName" class="form-label">{{__('main.last_name')}}<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="lastName" name="last_name" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">{{__('main.email')}}<span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="phone" class="form-label">{{__('main.phone_number')}}<span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="tel" class="form-control bg-transparent" id="phone"
                                name="phone" required>
                            <input type="hidden" id="country_code" name="country_code">
                            <input type="hidden" id="country_name" name="country_name">
                        </div>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="jobtitle" class="form-label">{{__('main.job_title')}}<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="jobtitle" name="jobtitle" required>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="website_url" class="form-label">{{__('main.website_url')}}</label>
                        <input type="text" class="form-control" id="website_url" name="website_url">
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="employee_number" class="form-label">{{__('main.number_of_employees_at_company')}} <span class="text-danger">*</span></label>
                        <select name="employee_number" id="employee_number" class="form-select form-control">
                            <option disabled="" value="">{{__('main.what_is_the_total_number_of_employees_at_your_company')}}</option>
                            <option value="5-100">5-100</option>
                            <option value="101-1000">101-1000</option>
                            <option value="1001-5000">1001-5000</option>
                            <option value="5001+">5001+</option>
                        </select>
                    </div>
                    <div class="col-md-12 mb-5 d-flex justify-content-center">
                        <button class="btn btn-primary" type="submit">{{__('main.schedule_a_demo')}}</button>
                    </div>
                </div>
            </form>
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
document.addEventListener("DOMContentLoaded", function () {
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
                        const countryCode = data && data.country ? data.country.toLowerCase() : 'us';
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
        input.addEventListener("countrychange", function () {
            const selectedCountryData = iti.getSelectedCountryData();
            countryCodeInput.value = selectedCountryData.dialCode;
            countryNameInput.value = selectedCountryData.iso2;
        });
    });

</script>
@endpush
