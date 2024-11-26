@extends('frontend.layouts2.master')

@section('title')
    {{ $title ?? '' }}
@endsection

@section('meta')
    <meta property="og:title" content="{{ $seo->title ?? $og_title }}">
    <meta property="og:description" content="{{ $seo->description ?? $og_description }}">
    <meta property="og:image" content="{{ asset($seo->image ?? $og_image) }}">
    <meta name="description" content="{{ $seo->meta_description ?? $og_description }}">
    <meta name="keywords" content="{{ $seo->keywords ?? $meta_keywords }}">
@endsection
@push('style')
    <style>


    </style>
@endpush

<!-- ======================= breadcrumb start  ============================ -->
@section('content')
@section('breadcrumb')
    <li class="breadcrumb-item">{{ __('main.pricing') }}</li>
@endsection
<!-- ======================= breadcrumb end  ============================ -->

<!-- ======================= pricing start  ============================ -->
<div class="pricing-table-content py-5">
    <div class="container">
        <div class="section_heading text-center mb-5">
            <h1 class="title"><span class="text-span-31">{{ __('main.plans_for_everyone') }}</span></h1>
            <div class="subtitle">
                <p>
                    {{ __('main.plans_subtitle') }}
                    <a href="{{ route('frontend.about') }}">{{ $setting->site_name }}</a>
                </p>
            </div>
        </div>
        <div class="pricing-hero">
            <div class="row gy-3 g-sm-2 justify-content-center">

                <div class="pricing_toggle d-flex align-items-center justify-content-center mb-4">
                    <span class="me-3">Annually</span>
                    <div class="form-check p-0 m-0">
                        <input class="form-check-input" type="checkbox" value="" id="pricing_toggle">
                        <label class="form-check-label" for="pricing_toggle"></label>
                    </div>
                    <span class="ms-3">Monthly</span>
                </div>

                @foreach ($plans as $item)
                    <div class="col-xl-3 col-lg-4 col-sm-6 {{ $item->frequency == '2' ? 'yearlyPkg' : 'monthlyPkg' }}">
                        <div
                            class="card h-100 pricing-header-wrapper p-4 ">
                            <div class="pricing-header d-flex align-items-center justify-content-between mb-4">
                                <div class="pricing-name mb-1">{{ $item->name }}</div>
                                <div class="pricing-users">
                                    <div class="plan-user-count"> {{ $item->no_of_vcards }} Card</div>
                                </div>
                            </div>
                            {{-- <div class="pricing-description mb-2">Get started with digital business cards</div> --}}
                            <div class="pricing-price-wrapper pb-2">
                                <div class="pricing-plan-price text-center">
                                    ${{ $item->price }}
                                    <sub>
                                        /
                                        @if ($item->frequency == '2')
                                            Yearly
                                        @else
                                            Monthly
                                        @endif
                                    </sub>
                                </div>
                            </div>
                            <hr>
                            <div class="pricing-list-wrapper py-4">
                                <div class="pricing-feature mb-2 d-flex align-items-center">
                                    <div class="checkmark-wrapper me-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check">
                                            <path d="M20 6 9 17l-5-5" />
                                        </svg>
                                    </div>
                                    <div class="pricing-listed-feature">Create unique digital business cards</div>
                                </div>
                                <div class="pricing-feature mb-2 d-flex align-items-center">
                                    <div class="checkmark-wrapper me-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check">
                                            <path d="M20 6 9 17l-5-5" />
                                        </svg>
                                    </div>
                                    <div class="pricing-listed-feature">Add your photo, contact details, logo, and links
                                    </div>
                                </div>
                                <div class="pricing-feature mb-2 d-flex align-items-center">
                                    <div class="checkmark-wrapper me-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check">
                                            <path d="M20 6 9 17l-5-5" />
                                        </svg>
                                    </div>
                                    <div class="pricing-listed-feature">Unlimited card sharing</div>
                                </div>
                                <div class="pricing-feature mb-2 d-flex align-items-center">
                                    <div class="checkmark-wrapper me-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check">
                                            <path d="M20 6 9 17l-5-5" />
                                        </svg>
                                    </div>
                                    <div class="pricing-listed-feature">Add your photo, contact details, logo, and links
                                    </div>
                                </div>
                                <div class="pricing-feature mb-2 d-flex align-items-center">
                                    <div class="checkmark-wrapper me-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="lucide lucide-check">
                                            <path d="M20 6 9 17l-5-5" />
                                        </svg>
                                    </div>
                                    <div class="pricing-listed-feature">Unlimited card sharing</div>
                                </div>
                            </div>
                            <div class="pricing-footer mt-auto text-center">
                                @if ($item->price == 0)
                                    <a href="#" class="bt btn-primary w-100 d-block">
                                        Create a free card
                                    </a>
                                @else
                                    <a href="#" class="bt btn-primary w-100 d-block">Signup</a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
<!-- ======================= pricing end  ============================ -->

<!-- ======================= contact form start  ============================ -->
<div class="sales_team_form mb-5">
    <div class="container">
        <div class="">
            <div class="section_heading text-center mb-5">
                <h1 class="title">{{ __('main.get_in_touch_with_our_sales_team') }}</h1>
                <div class="subtitle">
                    {{ __('main.have_a_general_question_about_our_product_plans_or_something_else') }}</div>
            </div>
            <div class="row d-flex justify-content-center">
                <div class="col-xl-8">
                    <form action="{{ route('frontend.sales-contact') }}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="firstName" class="form-label">{{ __('main.first_name') }} <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="firstName" name="first_name"
                                    required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="lastName" class="form-label">{{ __('main.last_name') }} <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="lastName" name="last_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">{{ __('main.email') }} <span
                                        class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">{{ __('main.phone_number') }} <span
                                        class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="tel" class="form-control bg-transparent" id="phone"
                                        name="phone" required>
                                    <input type="hidden" id="country_code" name="country_code">
                                    <input type="hidden" id="country_name" name="country_name">
                                </div>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label for="jobtitle" class="form-label">{{ __('main.job_title') }} <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="jobtitle" name="jobtitle" required>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label for="website_url" class="form-label">{{ __('main.website_url') }}</label>
                                <input type="text" class="form-control" id="website_url" name="website_url">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label for="message" class="form-label">{{ __('main.message') }}</label>
                                <input type="text" class="form-control" id="message" name="message" required>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label for="employee_number"
                                    class="form-label">{{ __('main.number_of_employees_at_company') }} <span
                                        class="text-danger">*</span></label>
                                <select name="employee_number" id="employee_number" class="form-select form-control">
                                    <option disabled="" value="">
                                        {{ __('main.what_is_the_total_number_of_employees_at_your_company') }}</option>
                                    <option value="5-100">5-100</option>
                                    <option value="101-1000">101-1000</option>
                                    <option value="1001-5000">1001-5000</option>
                                    <option value="5001+">5001+</option>
                                </select>
                            </div>
                            <div class="col-md-12 mt-4 d-flex justify-content-center">
                                <button class="btn btn-primary" type="submit">
                                    {{ __('main.schedule_a_demo') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- ======================= contact form end  ============================ -->

@endsection
@push('script')
<script>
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

    document.getElementById('pricing_toggle').addEventListener('change', function() {
        const isChecked = this.checked;
        const yearlyPackages = document.querySelectorAll('.yearlyPkg');
        const monthlyPackages = document.querySelectorAll('.monthlyPkg');

        yearlyPackages.forEach(pkg => pkg.style.display = isChecked ? 'none' : 'block');
        monthlyPackages.forEach(pkg => pkg.style.display = isChecked ? 'block' : 'none');
    });
</script>

<script>
    const toggle = document.getElementById('toggle');
    const flexy = document.getElementById('flexy')

    toggle.addEventListener('change', e => {
        flexy.classList.toggle('show-monthly');
    });
</script>




{{-- <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/intlTelInput.min.js"></script>

<script>
    const input = document.querySelector("#phone");
    window.intlTelInput(input, {
        initialCountry: "us",
        separateDialCode: true,
        autoPlaceholder: false,
        utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/utils.js",
    });
</script> --}}
@endpush
