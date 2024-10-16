@extends('frontend.layouts2.master')

@section('title')
    {{ $title ?? 'Venmeo.de' }}
@endsection

@section('meta')
    <meta property="og:title" content="{{ $seo->title ?? $og_title }}" />
    <meta property="og:description" content="{{ $seo->description ?? $og_description }}" />
    <meta property="og:image" content="{{ asset($seo->image ?? $og_image) }}" />
    <meta name="description" content="{{ $seo->meta_description ?? $og_description }}">
    <meta name="keywords" content="{{ $seo->keywords ?? $meta_keywords }}">
@endsection

@push('style')

    <style>

    </style>
@endpush
@php
    $lang = checkFrontLanguageSession() ?? geDefaultLanguage()->iso_code;
@endphp
@section('content')
    <!-- ======================= breadcrumb start  ============================ -->
@section('breadcrumb')
    <li class="breadcrumb-item">{{ __('messages.common.pricing') }}</li>
@endsection
<!-- ======================= breadcrumb end  ============================ -->

<!-- ======================= pricing start  ============================ -->
<div class="sharing-card-content pt-3">
    <div class="container">
        <div class="row">
            <div class="col-12 p-3 text-center">
                <div class="mt-2">
                    <p class="above-title mt-5">MAKE AN IMPRESSION WITH EVERY EMAIL</p>
                    <h2 class="heading-92 mt-5">Email Signatures</h2>
                    <p class="subheading---esig mt-5">Transform each email into a polished, professional display of your contact information.</p>
                </div>
                <div class="pt-3 pb-3 text-center">
                    <button class="btn btn-lg btn-primary px-5">
                        Create Card
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@if($partners && count($partners)>0)
{{-- brand section --}}
<div class="our_partner pt-5 pb-8">
    <div class="container">
        <div class="heading text-center pb-5">
            <h3>{{ $setting->site_name }} {{ __('main.is loved by individuals at brands like') }}</h3>
        </div>
        <div class="row d-flex justify-content-center">
            <div class="col-xl-10">
                <div class="gy-2 gx-2 row row-cols-2 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-6 d-flex align-items-center text-center">
                    @foreach ($partners as $key => $partner)
                    <div class="col">
                        <div class="brand_logo">
                            <img src="{{ asset($partner->logo)}}" class="img-fluid" width="100" alt="{{ $partner->title }}">
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<div class="pt-5 pb-8">
    <div class="container">
        <div class="row d-flex justify-content-center">
            <div class="col-10">
                <div class="heading text-center">
                    <h3>Turn every email into a branding opportunity</h3>
                    <p class="vbg_body-text">Build trust and recognition across every email you send with a professional signature. With HiHello, you can transform your business card into an engaging and interactive email signature that helps strengthen your brand and converts recipients into customers.</p>
                </div>
                <div class="row mt-5">
                    <div class="col-md-4">
                        <div class="card text-center border-0">
                            <h2 class="text-primary">1000+</h2>
                            <h4>brands entrust HiHello business cards</h4>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-center border-0">
                            <h2 class="text-primary">15M+</h2>
                            <h4>HiHello cards were received in the past year</h4>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-center border-0">
                            <h2 class="text-primary">7x</h2>
                            <h4>How many more times likely new connections are to follow up</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="mt-2 mb-5">
    <div class="hero-header text-center mt-5 mb-5">
        <h1 class="heading-53">Get in touch with our sales team</h1>
        <div class="text-block-29">Have a general question about our product, plans, or something else?</div>
    </div>
    <div class="row d-flex justify-content-center">
        <div class="col-xl-6">
            <form action="{{route('frontend.sales-contact')}}" method="post">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="firstName" class="form-label">First Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="firstName" name="first_name"
                            required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="lastName" class="form-label">Last Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="lastName" name="last_name" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="phone" class="form-label">Phone number <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="tel" class="form-control bg-transparent" id="phone"
                                name="phone" required>
                            <input type="hidden" id="country_code" name="country_code">
                            <input type="hidden" id="country_name" name="country_name">
                        </div>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="jobtitle" class="form-label">Job title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="jobtitle" name="jobtitle" required>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="website_url" class="form-label">Website URL</label>
                        <input type="text" class="form-control" id="website_url" name="website_url">
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="employee_number" class="form-label">Number of employees at company <span class="text-danger">*</span></label>
                        <select name="employee_number" id="employee_number" class="form-select form-control">
                            <option disabled="" value="">What is the total number of employees at
                                your company?</option>
                            <option value="5-100">5-100</option>
                            <option value="101-1000">101-1000</option>
                            <option value="1001-5000">1001-5000</option>
                            <option value="5001+">5001+</option>
                        </select>
                    </div>
                    <div class="col-md-12 mb-5 d-flex justify-content-center">
                        <button class="btn btn-primary" type="submit">Schedule a Demo</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- ======================= pricing end  ============================ -->
@endsection

@push('script')
<script>
    document.addEventListener("DOMContentLoaded", function () {
    const input = document.querySelector("#phone");
    const countryCodeInput = document.querySelector("#country_code");
    const countryNameInput = document.querySelector("#country_name");

    // Initialize intl-tel-input
    const iti = window.intlTelInput(input, {
        initialCountry: "us",
        separateDialCode: true,
        autoPlaceholder: false,
        utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/utils.js",
    });

    // Populate hidden inputs on load if a country is selected
    if (iti.getSelectedCountryData()) {
        const selectedCountryData = iti.getSelectedCountryData();
        console.log(selectedCountryData);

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
