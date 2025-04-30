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
    iframe {
        width: 100% !important;
        height: 350px !important;
    }
</style>
@endpush

@section('content')
    <!-- ======================= breadcrumb start  ============================ -->
    @section('breadcrumb')
        <li class="breadcrumb-item">{{ __('main.contact_sales') }}</li>
    @endsection
    <!-- ======================= breadcrumb end  ============================ -->

    <!-- ======================= contact start  ============================ -->
    <div class="contact_sec pt-8 pb-8">
        <div class="container">
            <div class="row gy-4 gy-xl-0 d-flex justify-content-center">
                <div class="col-xl-9 position-relative">
                    <div class="heading_sec pb-5 text-center">
                        <h3>{{__('main.Get in touch with our sales team')}}</h3>
                        <p> {{__('main.Have a general question about our product, plans, or something else')}} </p>
                        <span>{{__('main.‍contact_support')}}</span>
                    </div>
                    <div class="contact_form">
                        <form action="{{route('frontend.sales-contact')}}" method="post">
                            @csrf
                            <div class="row gx-xl-5">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="first_name" class="form-label">{{__('main.first_name')}} <span class="text-danger">*</span></label>
                                        <input type="text" name="first_name" id="first_name" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="last_name" class="form-label">{{__('main.last_name')}}</label>
                                        <input type="text" name="last_name" id="last_name" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="email" class="form-label">{{__('main.work_email')}}
                                            <span class="text-danger">*</span> <br>
                                            <small>{{__('main.please_provide_your_company_email_address')}}</small>
                                        </label>
                                        <input type="email" name="email" id="email" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="country_name" class="form-label">{{__('main.phone_number')}}
                                            <span class="text-danger">*</span><br>
                                            <small>{{__('main.please_include_your_country_code')}}</small>
                                        </label>
                                        <div class="input-group">
                                            <input type="tel" class="form-control bg-transparent" id="phone"
                                                name="phone" required>
                                            <input type="hidden" id="country_code" name="country_code">
                                            <input type="hidden" id="country_name" name="country_name">
                                        </div>
                                        {{-- <div class="row g-1">
                                            <div class="col-4">
                                                <select id="country_name" name="country_name" class="form-select form-control me-2" required>
                                                    <option value="BN" data-code="+880" selected>Bangladesh</option>
                                                    <option value="AF" data-code="+93">Afghanistan</option>
                                                    <option value="AL" data-code="+355">Albania</option>
                                                    <option value="DZ" data-code="+213">Algeria</option>
                                                    <option value="AS" data-code="+1684">American Samoa</option>
                                                    <option value="AD" data-code="+376">Andorra</option>
                                                    <option value="AO" data-code="+244">Angola</option>
                                                    <option value="AI" data-code="+1264">Anguilla</option>
                                                    <option value="AG" data-code="+1268">Antigua and Barbuda
                                                    </option>
                                                    <option value="AR" data-code="+54">Argentina</option>
                                                    <option value="AM" data-code="+374">Armenia</option>
                                                    <option value="AW" data-code="+297">Aruba</option>
                                                    <option value="AU" data-code="+61">Australia</option>
                                                    <option value="AT" data-code="+43">Austria</option>
                                                    <option value="AZ" data-code="+994">Azerbaijan</option>
                                                    <option value="BS" data-code="+1242">Bahamas</option>
                                                    <option value="BH" data-code="+973">Bahrain</option>
                                                    <option value="BD" data-code="+880">Bangladesh</option>
                                                    <option value="BB" data-code="+1246">Barbados</option>
                                                    <option value="BY" data-code="+375">Belarus</option>
                                                    <option value="BE" data-code="+32">Belgium</option>
                                                    <option value="BZ" data-code="+501">Belize</option>
                                                    <option value="BJ" data-code="+229">Benin</option>
                                                    <option value="BM" data-code="+1441">Bermuda</option>
                                                    <option value="BT" data-code="+975">Bhutan</option>
                                                    <option value="BO" data-code="+591">Bolivia</option>
                                                    <option value="BA" data-code="+387">Bosnia and Herzegovina
                                                    </option>
                                                    <option value="BW" data-code="+267">Botswana</option>
                                                    <option value="BR" data-code="+55">Brazil</option>
                                                    <option value="IO" data-code="+246">British Indian Ocean
                                                        Territory
                                                    </option>
                                                    <option value="VG" data-code="+1284">British Virgin Islands
                                                    </option>
                                                    <option value="BN" data-code="+673">Brunei</option>
                                                    <option value="BG" data-code="+359">Bulgaria</option>
                                                    <option value="BF" data-code="+226">Burkina Faso</option>
                                                    <option value="BI" data-code="+257">Burundi</option>
                                                </select>
                                            </div>
                                            <div class="col-8">
                                                <div class="input-group">
                                                    <input id="country_code" name="country_code" class="form-control rounded-end-0 input-group-text text-start border-end-0" value="+880" readonly>
                                                    <input type="text" name="phone" id="phone_number" class="form-control border-start-0 ps-1" required>
                                                </div>
                                            </div>
                                        </div> --}}
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label for="jobtitle" class="form-label">{{__('main.job_title')}} <span class="text-danger">*</span></label>
                                        <input type="text" name="jobtitle" id="jobtitle" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label for="website_url" class="form-label">{{__('main.website_url')}} <span class="text-danger">*</span></label>
                                        <input type="text" name="website_url" id="website_url" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label for="employee_number" class="form-label">{{__('main.number_of_employees_at_company')}} <span class="text-danger">*</span></label>
                                    <select name="employee_number" id="" class="form-select form-control">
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
                                <div class="col-12 pt-3 text-center">
                                    <button type="submit" class="btn btn-primary">{{__('main.schedule_a_demo')}}</button>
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
    <!-- ======================= contact end  ============================ -->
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
