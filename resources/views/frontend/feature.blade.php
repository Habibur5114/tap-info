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
    <style>

    </style>
@endpush

@section('content')
    <!-- ======================= breadcrumb start  ============================ -->
@section('breadcrumb')
    <li class="breadcrumb-item">{{ __('main.business_card_scanner') }}</li>
@endsection
<!-- ======================= breadcrumb end  ============================ -->

<!-- ======================= pricing start  ============================ -->
<div>
    {!! $feature->description !!}
</div>
{{-- <div class="sharing-card-content pt-3 pb-3">
    <div class="container">
        <div class="row d-flex justify-content-center">
            <div class="col-xl-8">
                <div class="row">
                    <div class="col-md-8 p-3">
                        <div class="mt-2">
                            <p class="above-title text-start">NEVER MISS AN OPPORTUNITY</p>
                            <h2 class="heading-92 text-start">{{__('main.business_card_scanner')}}</h2>
                            <p class="subheading---esig text-start">Instantly transcribe and sync paper business cards
                                to your CRM with an AI-powered business card scanner.</p>
                        </div>
                        <div class="pb-3">
                            <button class="btn btn-lg btn-primary px-5">
                                {{__('main.try_for_free')}}
                            </button>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center text-lg-start">
                            <img src="{{ asset('assets/front/images/card_scanner_banner.png') }}" class="img-fluid" alt=""
                                width="400">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="our_partner pt-3 pb-3 mt-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-8">
                <div class="row d-flex align-items-center">
                    <div class="col-md-7">
                        <img src="{{ asset('assets/front/images/website1.webp') }}" class="img-fluid" alt="" width="300">
                    </div>
                    <div class="col-md-5 text-center text-md-start">
                        <h1>Capture leads in seconds</h1>
                        <p class="heading-5-0">
                            You can text or email your digital business card from within the HiHello app. Either enter
                            in an
                            email or phone number—or choose someone from your phone’s address book—and send your digital
                            business card with a tap!
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="pt-3 pb-3 mt-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-8">
                <div class="row d-flex align-items-center">
                    <div class="col-md-5">
                        <h1>Powered by AI, verified by humans</h1>
                        <p class="heading-5-0">
                            Built on multiple AI models, HiHello’s business card scanner captures information in
                            seconds. If our AI is unable to provide an absolutely perfect transcription, then a
                            real-life human comes in and completes a final verification because there’s no room for
                            error when it comes to your contacts.
                        </p>
                    </div>
                    <div class="col-md-7 text-center">
                        <img src="{{ asset('assets/front/images/website2.webp') }}" class="img-fluid" alt="" width="400">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="our_partner pt-3 pb-3 mt-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-8">
                <div class="row d-flex align-items-center">
                    <div class="col-md-7 text-center text-md-start">
                        <img src="{{ asset('assets/front/images/website3.webp') }}" alt="" width="300">
                    </div>
                    <div class="col-md-5 text-start">
                        <h1>Powered by AI, verified by humans</h1>
                        <p class="heading-5-0">
                            Built on multiple AI models, HiHello’s business card scanner captures information in
                            seconds. If our AI is unable to provide an absolutely perfect transcription, then a
                            real-life human comes in and completes a final verification because there’s no room for
                            error when it comes to your contacts.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> --}}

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


<section class="mt-2 mb-5">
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
                    <div class="col-md-12 mb-5 d-flex justify-content-center">
                        <button class="btn btn-primary" type="submit">{{__('main.schedule_a_demo')}}</button>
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
