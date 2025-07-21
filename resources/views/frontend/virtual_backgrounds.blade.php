@extends('frontend.layouts2.master')

@section('title')
    {{ $title ?? 'Taponlink' }}
@endsection

@section('meta')
    <meta property="og:title" content="{{ $seo->title ?? $og_title }}" />
    <meta property="og:description" content="{{ $seo->description ?? $og_description }}" />
    <meta property="og:image" content="{{ asset($seo->image ?? $og_image) }}" />
    <meta name="description" content="{{$seo->meta_description ?? $og_description}}">
    <meta name="keywords" content="{{$seo->keywords ?? $meta_keywords}}">
@endsection

@push('style')
    <style>
        .create_btn{
            padding: 9px 22px;
        }
        .sales_btn{
            padding: 9px 40px;
            border: 1px solid #0d6efd;
            border-radius: 5px;
            font-size: 16px;
            color: #000;
        }
        .card-bg{
            background: #f8fafc;
        }

    </style>
@endpush
@php
    $lang = checkFrontLanguageSession() ?? geDefaultLanguage()->iso_code;
@endphp
@section('content')
    <!-- ======================= breadcrumb start  ============================ -->
@section('breadcrumb')
    <li class="breadcrumb-item">{{ __('main.virtual_backgrounds') }}</li>
@endsection
<!-- ======================= breadcrumb end  ============================ -->

<!-- ================================================ Virtual Backgrounds start  ============================================ -->
<div class="digital-card-table-content pt-5">
    <div class="">
        <div class="mt-5">
            <p class="above-title">MAKE EVERY MEETING COUNT</p>
            <h2 class="heading-92">{{__('main.virtual_backgrounds')}}</h2>

            <p class="subheading---esig pt-3">Transform your meeting backdrop into a polished, professional display for your contact information.</p>
            <div class="d-flex align-content-center justify-content-center ">
                <a href="" class="btn btn-primary mx-3 create_btn">{{__('main.create_a_background')}}</a>
                <a href="{{route('frontend.contact-sales')}}" class="sales_btn">{{__('main.contact_sales')}}</a>
            </div>
        </div>

        <div class="text-center pt-3">
            <img src="{{asset('assets/images/digital_business_cards_hero.webp')}}" class="img-fluid" alt="">
        </div>


        @if($partners && count($partners)>0)
        {{-- brand section --}}
        <div class="pt-5 pb-5">
            <div class="container">
                <div class="heading text-center pb-5">
                    <h3>{{__('main.our_partner')}}</h3>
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

        <div class="our_partner pt-8 pb-8">
            <div class="container">
                <div class="heading text-center">
                    <h3>Turn every virtual meeting into an opportunity</h3>
                    <p class="vbg_body-text">Showcase a polished display of your contact information for every Zoom, Microsoft Teams, or Google Meet call. HiHello transforms your business card into a professional custom virtual background to make an impression that lasts beyond each video call.</p>
                </div>
                <div class="row mt-5">
                    <div class="col-md-4">
                        <div class="card card-bg text-center border-0">
                            <h2 class="text-primary">1000+</h2>
                            <h4>Brands use Taponlink virtual backgrounds</h4>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card card-bg text-center border-0">
                            <h2 class="text-primary">25M+</h2>
                            <h4>meetings occured in the past year with Taponlink backgrounds</h4>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card card-bg text-center border-0">
                            <h2 class="text-primary">100%</h2>
                            <h4>of backgrounds promote a consistent brand experience</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="pt-8 pb-8">
            <div class="container">
                <div class="row d-flex justify-content-center">
                    <div class="col-xl-10">
                        <div class="row">
                            <div class="col-md-6 text-start">
                                <h2 class="fw-bold">
                                    Create a branded virtual background
                                </h2>
                                <p>
                                    Customize a virtual background that perfectly captures your branding with logos, company information, colors, and more.
                                </p>
                            </div>
                            <div class="col-md-6 text-center text-lg-start">
                                <img src="{{asset('assets/front/images/virtual_back1.webp')}}" class="img-fluid" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="our_partner pt-8 pb-8">
            <div class="container">
                <div class="row d-flex justify-content-center">
                    <div class="col-xl-10">
                        <div class="row align-items-center">
                            <div class="col-md-6 text-start">
                                <h2 class="fw-bold">
                                    Virtual backgrounds for the entire company
                                </h2>
                                <p>
                                    Guarantee brand consistency with corporate video backdrops designed to create a clean and professional branding opportunity in every meeting. Create virtual backgrounds with custom admin controls that scale across your entire organization.
                                </p>
                                <a href="{{route('frontend.pricing')}}" class="btn btn-primary create_btn">{{__('main.view_pricing')}}</a>
                            </div>
                            <div class="col-md-6 text-center text-lg-start">
                                <img src="{{asset('assets/front/images/virtual_back2.webp')}}" class="img-fluid" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="pt-8 pb-8">
            <div class="container">
                <div class="hero-header text-center mt-5 mb-5">
                    <h1 class="fs-3 fs-lg-2 fw-bold">{{__('main.get_in_touch_with_our_sales_team')}}</h1>
                    <div class="text-block-29">{{__('main.have_a_general_question_about_our_product_plans_or_something_else')}}</div>
                </div>
                <div class="row d-flex justify-content-center">
                    <div class="col-xl-8">
                        <form action="{{route('frontend.sales-contact')}}" method="post">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="firstName" class="form-label">{{__('main.first_name')}} <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="firstName" name="first_name"
                                        required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="lastName" class="form-label">{{__('main.last_name')}} <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="lastName" name="last_name" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">{{__('main.email')}} <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label">{{__('main.phone_number')}} <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="tel" class="form-control bg-transparent" id="phone"
                                            name="phone" required>
                                        <input type="hidden" id="country_code" name="country_code">
                                        <input type="hidden" id="country_name" name="country_name">
                                    </div>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label for="jobtitle" class="form-label">{{__('main.job_title')}} <span class="text-danger">*</span></label>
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
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label for="message" class="form-label">{{ __('main.message') }} <span
                                                class="text-danger">*</span></label>
                                        <textarea name="message" id="message" class="form-control"
                                            placeholder="{{ __('main.leave_message') }}" cols="30" rows="5">{{ old('message') }}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-12 d-flex justify-content-center">
                                    <button class="btn btn-primary" type="submit">{{__('main.schedule_a_demo')}}</button>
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
    </div>
</div>

<!--======================================= Virtual Backgrounds end =====================================-->
@endsection
@push('script')
<script>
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
