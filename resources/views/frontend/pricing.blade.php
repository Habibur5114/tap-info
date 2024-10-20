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
    <li class="breadcrumb-item">{{ __('messages.common.pricing') }}</li>
@endsection
<!-- ======================= breadcrumb end  ============================ -->

<!-- ======================= pricing start  ============================ -->
{{-- <div class="pricing-section pt-5 pb-5">
        <div class="container">
            <div class="section-header text-center pb-5">
                <h3 class="title mb-4">{{ __('messages.common.pricing') }}</h3>
                <h4 class="subheading">Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptatum, commodi
                    fugiat sed amet saepe officiis. Ratione excepturi eius perspiciatis corrupti.</h4>
            </div>
            <div class="row gy-4 gy-lg-0 d-flex justify-content-center">
                @foreach ($plans as $row)
                    <div class="col-lg-4 mb-3">
                        <div class="card pricing border-0 rounded shadow-sm h-100">
                            <div class="card-body p-5">
                                <div class="text-center">
                                    <h4 class="mb-4">
                                        @if ($lang == 'en')
                                            {{$row->name}}
                                        @elseif($lang == 'de')
                                            {{$row->name_de}}
                                        @endif
                                    </h4>
                                    <div class="pricing-price">
                                        <sup>{{$row->currency}}</sup>
                                        {{$row->price}}
                                        <span class="pricing-price-period">/ {{$row->frequency == '1' ? __('messages.plan.monthly') : __('messages.plan.yearly') }}</span>
                                    </div>
                                </div>
                                <ul class="fa-ul pricing-list mt-4">
                                    @foreach ($row->features as $feature)
                                        @if ($lang == 'en')
                                            <li>{{$feature->feature_name}}</li>
                                        @elseif($lang == 'de')
                                            <li>{{$feature->feature_name_de}}</li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                            <div class="card-footer d-flex justify-content-center">
                                <a href="#" class="btn btn-primary mb-3">{{ __('messages.plan.choose_plan') }}</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div> --}}


<div class="pricing-table-content">
    <div class="container">
        <div class="hero-header text-center mt-5 mb-5">
            <h1 class="heading-53">{{__('main.pricing')}} <span class="text-span-31">{{__('main.plans_for_everyone')}}</span></h1>
            <div class="text-block-29">Choose the plan that is right for you or your organization. All
                prices are in U.S. Dollars (USD).</div>
        </div>

        <section class="pricing-hero mb-5">
            <div class="row justify-content-center">
                <!-- Plan 1 -->
                @foreach ($plans as $item)
                    <div class="col-lg-3 col-md-6">
                        <div class="card h-100 pricing-header-wrapper">
                            <div class="pricing-header">
                                <div class="pricing-name">{{ $item->name }}</div>
                                <div class="pricing-users">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-id-card">
                                        <path d="M16 10h2" />
                                        <path d="M16 14h2" />
                                        <path d="M6.17 15a3 3 0 0 1 5.66 0" />
                                        <circle cx="9" cy="11" r="2" />
                                        <rect x="2" y="5" width="20" height="14" rx="2" />
                                    </svg>
                                    {{-- <img src="https://cdn.prod.website-files.com/5e26302469ca1d0fbae4a601/6488af4213619caf769b5e47_Single-user_drk-gray-icon.svg"
                                        alt="User Icon"> --}}
                                    <div class="plan-user-count ms-3"> {{$item->no_of_vcards}} Card</div>
                                </div>
                            </div>
                            <div class="pricing-description my-3">Get started with digital business cards</div>
                            <div class="pricing-price-wrapper">
                                <div class="pricing-plan-price">${{$item->price}}</div>
                                <div class="pricing-price-monthly">/
                                    @if ($item->frequency == '2')
                                        Yearly
                                    @else
                                    Monthly
                                    @endif
                                </div>
                            </div>
                            <div class="pricing-list-wrapper mt-4">
                                <div class="pricing-feature-heading mb-3">
                                    <div class="pricing-list-header">Includes:</div>
                                </div>
                                <div class="pricing-feature">
                                    <div class="checkmark-wrapper">
                                        <img src="https://cdn.prod.website-files.com/5e26302469ca1d0fbae4a601/647e97abd4101672380d5c61_pricing-list-checkmark.svg"
                                            alt="Checkmark">
                                    </div>
                                    <div class="pricing-listed-feature">Create unique digital business cards</div>
                                </div>
                                <div class="pricing-feature">
                                    <div class="checkmark-wrapper">
                                        <img src="https://cdn.prod.website-files.com/5e26302469ca1d0fbae4a601/647e97abd4101672380d5c61_pricing-list-checkmark.svg"
                                            alt="Checkmark">
                                    </div>
                                    <div class="pricing-listed-feature">Add your photo, contact details, logo, and links
                                    </div>
                                </div>
                                <div class="pricing-feature">
                                    <div class="checkmark-wrapper">
                                        <img src="https://cdn.prod.website-files.com/5e26302469ca1d0fbae4a601/647e97abd4101672380d5c61_pricing-list-checkmark.svg"
                                            alt="Checkmark">
                                    </div>
                                    <div class="pricing-listed-feature">Unlimited card sharing</div>
                                </div>
                            </div>
                            <div class="pricing-footer">
                                <a href="#" class="pricing-table-button mt-auto">Create a free card</a>
                            </div>
                        </div>
                    </div>
                @endforeach

                <!-- Plan 2 -->
                {{-- <div class="col-lg-3 col-md-6">
                    <div class="card h-100 pricing-header-wrapper">
                        <div class="pricing-header">
                            <div class="pricing-name">Basic</div>
                            <div class="pricing-users">
                                <img src="https://cdn.prod.website-files.com/5e26302469ca1d0fbae4a601/6488af4213619caf769b5e47_Single-user_drk-gray-icon.svg"
                                     alt="User Icon">
                                <div class="plan-user-count">3 users</div>
                            </div>
                        </div>
                        <div class="pricing-description my-3">Basic features for small teams</div>
                        <div class="pricing-price-wrapper">
                            <div class="pricing-plan-price">$9.99</div>
                            <div class="pricing-price-monthly">/ mo</div>
                        </div>
                        <div class="pricing-list-wrapper mt-4">
                            <div class="pricing-feature-heading mb-3">
                                <div class="pricing-list-header">Includes:</div>
                            </div>
                            <div class="pricing-feature">
                                <div class="checkmark-wrapper">
                                    <img src="https://cdn.prod.website-files.com/5e26302469ca1d0fbae4a601/647e97abd4101672380d5c61_pricing-list-checkmark.svg" alt="Checkmark">
                                </div>
                                <div class="pricing-listed-feature">Create unique digital business cards</div>
                            </div>
                            <div class="pricing-feature">
                                <div class="checkmark-wrapper">
                                    <img src="https://cdn.prod.website-files.com/5e26302469ca1d0fbae4a601/647e97abd4101672380d5c61_pricing-list-checkmark.svg" alt="Checkmark">
                                </div>
                                <div class="pricing-listed-feature">Custom branding and design</div>
                            </div>
                            <div class="pricing-feature">
                                <div class="checkmark-wrapper">
                                    <img src="https://cdn.prod.website-files.com/5e26302469ca1d0fbae4a601/647e97abd4101672380d5c61_pricing-list-checkmark.svg" alt="Checkmark">
                                </div>
                                <div class="pricing-listed-feature">Manage and organize contacts</div>
                            </div>
                        </div>
                        <div class="pricing-footer">
                            <a href="#" class="pricing-table-button">Choose Basic</a>
                        </div>
                    </div>
                </div>

                <!-- Plan 3 -->
                <div class="col-lg-3 col-md-6">
                    <div class="card h-100 pricing-header-wrapper">
                        <div class="pricing-header">
                            <div class="pricing-name">Pro</div>
                            <div class="pricing-users">
                                <img src="https://cdn.prod.website-files.com/5e26302469ca1d0fbae4a601/6488af4213619caf769b5e47_Single-user_drk-gray-icon.svg"
                                     alt="User Icon">
                                <div class="plan-user-count">10 users</div>
                            </div>
                        </div>
                        <div class="pricing-description my-3">Advanced features for professionals</div>
                        <div class="pricing-price-wrapper">
                            <div class="pricing-plan-price">$29.99</div>
                            <div class="pricing-price-monthly">/ mo</div>
                        </div>
                        <div class="pricing-list-wrapper mt-4">
                            <div class="pricing-feature-heading mb-3">
                                <div class="pricing-list-header">Includes:</div>
                            </div>
                            <div class="pricing-feature">
                                <div class="checkmark-wrapper">
                                    <img src="https://cdn.prod.website-files.com/5e26302469ca1d0fbae4a601/647e97abd4101672380d5c61_pricing-list-checkmark.svg" alt="Checkmark">
                                </div>
                                <div class="pricing-listed-feature">Create unique digital business cards</div>
                            </div>
                            <div class="pricing-feature">
                                <div class="checkmark-wrapper">
                                    <img src="https://cdn.prod.website-files.com/5e26302469ca1d0fbae4a601/647e97abd4101672380d5c61_pricing-list-checkmark.svg" alt="Checkmark">
                                </div>
                                <div class="pricing-listed-feature">Integration with CRM tools</div>
                            </div>
                            <div class="pricing-feature">
                                <div class="checkmark-wrapper">
                                    <img src="https://cdn.prod.website-files.com/5e26302469ca1d0fbae4a601/647e97abd4101672380d5c61_pricing-list-checkmark.svg" alt="Checkmark">
                                </div>
                                <div class="pricing-listed-feature">Track card usage analytics</div>
                            </div>
                        </div>
                        <div class="pricing-footer">
                            <a href="#" class="pricing-table-button">Go Pro</a>
                        </div>
                    </div>
                </div>

                <!-- Plan 4 -->
                <div class="col-lg-3 col-md-6">
                    <div class="card h-100 pricing-header-wrapper">
                        <div class="pricing-header">
                            <div class="pricing-name">Enterprise</div>
                            <div class="pricing-users">
                                <img src="https://cdn.prod.website-files.com/5e26302469ca1d0fbae4a601/6488af4213619caf769b5e47_Single-user_drk-gray-icon.svg"
                                     alt="User Icon">
                                <div class="plan-user-count">50+ users</div>
                            </div>
                        </div>
                        <div class="pricing-description my-3">Complete solution for large teams</div>
                        <div class="pricing-price-wrapper">
                            <div class="pricing-plan-price">$99.99</div>
                            <div class="pricing-price-monthly">/ mo</div>
                        </div>
                        <div class="pricing-list-wrapper mt-4">
                            <div class="pricing-feature-heading mb-3">
                                <div class="pricing-list-header">Includes:</div>
                            </div>
                            <div class="pricing-feature">
                                <div class="checkmark-wrapper">
                                    <img src="https://cdn.prod.website-files.com/5e26302469ca1d0fbae4a601/647e97abd4101672380d5c61_pricing-list-checkmark.svg" alt="Checkmark">
                                </div>
                                <div class="pricing-listed-feature">All Pro features</div>
                            </div>
                            <div class="pricing-feature">
                                <div class="checkmark-wrapper">
                                    <img src="https://cdn.prod.website-files.com/5e26302469ca1d0fbae4a601/647e97abd4101672380d5c61_pricing-list-checkmark.svg" alt="Checkmark">
                                </div>
                                <div class="pricing-listed-feature">Dedicated support and onboarding</div>
                            </div>
                            <div class="pricing-feature">
                                <div class="checkmark-wrapper">
                                    <img src="https://cdn.prod.website-files.com/5e26302469ca1d0fbae4a601/647e97abd4101672380d5c61_pricing-list-checkmark.svg" alt="Checkmark">
                                </div>
                                <div class="pricing-listed-feature">Custom integration and API access</div>
                            </div>
                        </div>
                        <div class="pricing-footer">
                            <a href="#" class="pricing-table-button">Contact Sales</a>
                        </div>
                    </div>
                </div> --}}
            </div>
        </section>
        <section class="mt-2 mb-5">
            <div class="hero-header text-center mt-5 mb-5">
                <h1 class="heading-53">{{__('main.get_in_touch_with_our_sales_team')}}</h1>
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
                            <div class="col-md-12 mb-5 d-flex justify-content-center">
                                <button class="btn btn-primary" type="submit">{{__('main.schedule_a_demo')}}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
</div>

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
