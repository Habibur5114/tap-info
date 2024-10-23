@extends('user.layouts.app')

@section('title')
    {{ $data['title'] ?? 'Taponlink' }}
@endsection
@section('setting', 'active')
@section('settings', 'active')

@push('style')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/css/intlTelInput.css">
    <link rel="stylesheet" href="{{ asset('assets/css/dropify.min.css') }}">

    <style>
        .iti.iti--allow-dropdown.iti--show-flags.iti--inline-dropdown {
            width: 100%;
        }

        .iti__search-input {
            padding: 5px;
            outline: none;
            box-shadow: none;
        }

        span.input-group-text {
            border-top-left-radius: 0px !important;
            border-bottom-left-radius: 0px !important;
        }

        .profile-user-img {
            height: 100px;
            object-fit: cover;
        }

        .delete_title {
            font-size: 25px;
            font-weight: 900;
        }

        .delete_note {
            font-size: 14px;
        }

        .delete_btn {
            padding: 2px 12px;
            border-radius: 8px;
        }

        .account_title {
            font-size: 23px;
        }

        .connect_btn {
            color: #676b75;
            padding: 4px 12px;
            border-radius: 10px;
        }

        .rounded_3 {
            border-radius: 5px;
        }

        .dropify-wrapper {
            width: 150px;
            height: 150px;
            border-radius: 50%;

        }

        .dropify-wrapper .dropify-message span.file-icon {
            font-size: 16px;
        }

        .dropify-wrapper .dropify-clear {
            top: 108px;
            right: 40px;
        }
    </style>
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('main.settings') }}</li>
@endsection

@section('content')
    <!-- ======================= Setting start  ============================ -->
    <div class="content">
        <div class="container-fluid pt-3">
            <div class="row">
                <div class="col-lg-3">
                    @include('user.setting_sidebar')
                </div>
                <div class="col-lg-9">
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="card">
                                <div class="card-header">
                                    <div class="d-flex aling-item-center justify-content-between">
                                        <div>
                                            <h4 class="card-title">{{ __('main.profile_update') }}</h4>
                                        </div>
                                        <div>
                                            <a href="{{ route('user.profile') }}"
                                                class="btn btn-primary text-right">{{ __('main.profile') }}</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('user.profile.update') }}" method="post"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="mb-3">
                                            <input type="file" class="dropify" name="image"
                                                data-default-file="{{ getProfile($user->image) }}" accept="image/*" />
                                        </div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-group">
                                                    <label for="" class="form-label">{{ __('main.first_name') }}
                                                        <span class="text-danger">*</span></label>
                                                    <input type="text" name="name"
                                                        value="{{ $user->name ?? old('name') }}" class="form-control"
                                                        required>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-group">
                                                    <label for="" class="form-label">{{ __('main.last_name') }}
                                                        <span class="text-danger">*</span></label>
                                                    <input type="text" name="last_name"
                                                        value="{{ $user->last_name ?? old('last_name') }}"
                                                        class="form-control" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="" class="form-label">{{ __('main.email') }} <span
                                                    class="text-danger">*</span></label>
                                            <input type="email" name="email" value="{{ $user->email ?? old('email') }}"
                                                class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="" class="form-label">{{ __('main.phone') }} <span
                                                    class="text-danger">*</span></label>
                                            <input type="tel" id="phone" name="phone"
                                                oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
                                                value="{{ $user->phone ?? old('phone') }}" class="form-control" required>
                                            <input type="hidden" name="country_code" id="country_code"
                                                value="{{ $user ? $user->country_code : '' }}">
                                            <input type="hidden" name="dial_code" id="dial_code" value="">
                                        </div>

                                        {{-- <div class="form-group">
                                            <label for="" class="form-label">{{ __('main.language') }} <span
                                                    class="text-danger">*</span></label>
                                            <select class="custom-select">
                                                <option selected disabled>Select a language</option>
                                                <option value="en">English</option>
                                                <option value="es">Spanish</option>
                                                <option value="fr">French</option>
                                                <option value="de">German</option>
                                                <option value="zh">Chinese</option>
                                                <option value="ja">Japanese</option>
                                                <option value="hi">Hindi</option>
                                                <option value="ar">Arabic</option>
                                                <option value="pt">Portuguese</option>
                                                <option value="ru">Russian</option>
                                                <option value="it">Italian</option>
                                                <option value="ko">Korean</option>
                                                <option value="nl">Dutch</option>
                                                <option value="sv">Swedish</option>
                                                <option value="tr">Turkish</option>
                                                <option value="he">Hebrew</option>
                                                <option value="th">Thai</option>
                                                <option value="vi">Vietnamese</option>
                                            </select>
                                        </div> --}}
                                        <div class="form-group">
                                            <label for="" class="form-label">{{ __('main.address') }} <span
                                                    class="text-danger">*</span></label>
                                            <textarea name="address" class="form-control" required>{{ $user->address ?? old('address') }}</textarea>
                                        </div>
                                        {{-- <img class="profile-user-img img-fluid img-circle"
                                        src="{{getProfile($user->image)}}" alt="{{$user->name}}">
                                        <div class="form-group">
                                            <label for="" class="form-label">{{__('messages.user_profile.profile_image')}} <span class="text-info">( {{__('messages.user_profile.prefer_image')}} 120x120 )</span></label>
                                            <input type="file" name="image" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label for="" class="form-label">{{__('messages.common.name')}} <span class="text-danger">*</span></label>
                                            <input type="text" name="name" value="{{$user->name ?? old('name')}}" class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="" class="form-label">{{__('main.email')}} <span class="text-danger">*</span></label>
                                            <input type="email" name="email" value="{{$user->email ?? old('email')}}" class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="" class="form-label">{{__('main.phone')}} <span class="text-danger">*</span></label>
                                            <input type="tel" name="phone" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
                                                value="{{$user->phone ?? old('phone')}}" class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="" class="form-label">{{__('main.user_address')}} <span class="text-danger">*</span></label>
                                            <textarea name="address" class="form-control" required>{{$user->address ?? old('address')}}</textarea>
                                        </div> --}}
                                        <div class="text-right">
                                            <button type="submit" class="btn btn-primary border-1">
                                                {{ __('main.Submit') }}
                                            </button>
                                        </div>
                                        {{-- <button type="submit" class="btn btn-success">{{__('main.Submit')}}</button> --}}
                                    </form>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">{{ __('main.change_password') }}</h4>
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('user.password.update') }}" method="post">
                                        @csrf
                                        <div class="form-group">
                                            <label for="" class="form-label">{{ __('main.new_password') }} <span
                                                    class="text-danger">*</span></label>
                                            <div class="input-group input-group-flat">
                                                <input type="password" name="newpassword" id="password-field" value=""
                                                    class="form-control" required>
                                                <span class="input-group-text px-3">
                                                    <a href="javascript:void(0)"
                                                        class="link-secondary fa fa-fw fa-eye field-icon toggle-password"
                                                        toggle="#password-field">
                                                    </a>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="" class="form-label">{{ __('main.confirm_password') }}
                                                <span class="text-danger">*</span></label>
                                            <div class="input-group input-group-flat">
                                                <input type="password" name="confirm_password" id="confirm_password"
                                                    value="" class="form-control" required>
                                                <span class="input-group-text px-3">
                                                    <a href="javascript:void(0)"
                                                        class="link-secondary fa fa-fw fa-eye field-icon confirm-toggle-password"
                                                        toggle="#confirm_password">
                                                    </a>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <button type="submit" class="btn btn-primary border-1">
                                                {{ __('main.change_password') }}
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="delete_title">{{ __('main.connected_accounts') }}</h4>
                                    <p class="text-muted">
                                        {{ __('main.connected_account_title') }}
                                    </p>
                                    <div class=" p-2">
                                        <div
                                            class="d-flex align-items-center justify-content-between p-3 border rounded_3">
                                            <div class="d-flex align-items-center">
                                                <div>
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48"
                                                        width="35px" height="35px">
                                                        <path fill="#fbc02d"
                                                            d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12 s5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24s8.955,20,20,20 s20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z" />
                                                        <path fill="#e53935"
                                                            d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039 l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z" />
                                                        <path fill="#4caf50"
                                                            d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36 c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z" />
                                                        <path fill="#1565c0"
                                                            d="M43.611,20.083L43.595,20L42,20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571 c0.001-0.001,0.002-0.001,0.003-0.002l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.35,43.611,20.083z" />
                                                    </svg>

                                                </div>
                                                <div class="account_title ml-2">Google</div>
                                            </div>
                                            <div>
                                                <button class="btn btn-outline-light connect_btn">
                                                    {{ __('main.connect') }}
                                                </button>
                                            </div>
                                        </div>
                                        <div
                                            class="d-flex align-items-center justify-content-between p-3 border rounded_3">
                                            <div class="d-flex align-items-center">
                                                <div>
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="currentColor"
                                                        class="icon icon-tabler icons-tabler-filled icon-tabler-brand-apple">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <path
                                                            d="M15.079 5.999l.239 .012c1.43 .097 3.434 1.013 4.508 2.586a1 1 0 0 1 -.344 1.44c-.05 .028 -.372 .158 -.497 .217a4.15 4.15 0 0 0 -.722 .431c-.614 .461 -.948 1.009 -.942 1.694c.01 .885 .339 1.454 .907 1.846c.208 .143 .436 .253 .666 .33c.126 .043 .426 .116 .444 .122a1 1 0 0 1 .662 .942c0 2.621 -3.04 6.381 -5.286 6.381c-.79 0 -1.272 -.091 -1.983 -.315l-.098 -.031c-.463 -.146 -.702 -.192 -1.133 -.192c-.52 0 -.863 .06 -1.518 .237l-.197 .053c-.575 .153 -.964 .226 -1.5 .248c-2.749 0 -5.285 -5.093 -5.285 -9.072c0 -3.87 1.786 -6.92 5.286 -6.92c.297 0 .598 .045 .909 .128c.403 .107 .774 .26 1.296 .508c.787 .374 .948 .44 1.009 .44h.016c.03 -.003 .128 -.047 1.056 -.457c1.061 -.467 1.864 -.685 2.746 -.616l-.24 -.012z" />
                                                        <path
                                                            d="M14 1a1 1 0 0 1 1 1a3 3 0 0 1 -3 3a1 1 0 0 1 -1 -1a3 3 0 0 1 3 -3z" />
                                                    </svg>

                                                </div>
                                                <div class="account_title ml-2">Apple</div>
                                            </div>
                                            <div>
                                                <button class="btn btn-outline-light connect_btn">
                                                    {{ __('main.connect') }}
                                                </button>
                                            </div>
                                        </div>
                                        <div
                                            class="d-flex align-items-center justify-content-between p-3 border rounded_3">
                                            <div class="d-flex align-items-center">
                                                <div>
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                        class="icon icon-tabler icons-tabler-outline icon-tabler-lock">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <path
                                                            d="M5 13a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2v-6z" />
                                                        <path d="M11 16a1 1 0 1 0 2 0a1 1 0 0 0 -2 0" />
                                                        <path d="M8 11v-4a4 4 0 1 1 8 0v4" />
                                                    </svg>

                                                </div>
                                                <div class="account_title ml-2">SSO</div>
                                            </div>
                                            <div>
                                                <button class="btn btn-outline-light connect_btn">
                                                    {{ __('main.connect') }}
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card border border-danger">
                                <div class="card-body">
                                    <h5 class="delete_title">
                                        {{ __('main.delete_account') }}
                                    </h5>
                                    <p class="delete_note text-muted">
                                        {{ __('main.delete_note') }}
                                    </p>
                                </div>
                                <div class="card-footer">
                                    <div class="text-right">
                                        <button class="btn btn-danger delete_btn">
                                            {{ __('main.delete') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- <div class="col-lg-4">
                            <div class="card border border-danger">
                                <div class="card-body">
                                    <h5 class="delete_title">
                                        {{ __('main.delete_account') }}
                                    </h5>
                                    <p class="delete_note text-muted">
                                        {{ __('main.delete_note') }}
                                    </p>
                                </div>
                                <div class="card-footer">
                                    <div class="text-right">
                                        <button class="btn btn-danger delete_btn">
                                            {{ __('main.delete') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ======================= Setting end  ============================ -->
@endsection

@push('script')
    <script src="{{ asset('assets/js/dropify.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/intlTelInput.min.js"></script>

    <script>
        // document.addEventListener("DOMContentLoaded", function() {
        //     const input = document.querySelector("#phone");
        //     const countryCodeInput = document.querySelector("#country_code");
        //     const dialCodeInput = document.querySelector("#dial_code");

        //     // Set initial country based on the user's stored country code, default to 'us' if not present
        //     const initialCountry = countryCodeInput.value ? countryCodeInput.value : 'us';

        //     if (input) {
        //         // Initialize intlTelInput with the country code from the user data
        //         const iti = window.intlTelInput(input, {
        //             initialCountry: initialCountry,
        //             separateDialCode: false, // Set to true to show the dial code separately
        //             autoPlaceholder: false,
        //             utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/utils.js",
        //         });

        //         // Set the dial code if the user has a stored value
        //         if (dialCodeInput.value) {
        //             iti.setNumber("+" + dialCodeInput.value + input.value);
        //         }

        //         $('form').on('submit', function(e) {
        //             const countryData = iti.getSelectedCountryData();
        //             countryCodeInput.value = countryData.iso2;
        //             dialCodeInput.value = countryData.dialCode;
        //         });

        //         window.addEventListener("load", function() {
        //             const initialCountryData = iti.getSelectedCountryData();
        //             countryCodeInput.value = initialCountryData.iso2;
        //             dialCodeInput.value = initialCountryData.dialCode;
        //         });
        //     }
        // });


        document.addEventListener("DOMContentLoaded", function() {
        const input = document.querySelector("#phone");
        const countryCodeInput = document.querySelector("#country_code");
        const dialCodeInput = document.querySelector("#dial_code");

        // Initialize intlTelInput with geoIpLookup
        const iti = window.intlTelInput(input, {
            initialCountry: "auto",
            separateDialCode: false, // Set to true if you want to show dial code separately
            autoPlaceholder: false,
            geoIpLookup: function(callback) {
                fetch('https://ipinfo.io?token=004e35e9856277') // Replace with your IPInfo token
                    .then(response => response.json())
                    .then(data => {
                        const countryCode = data && data.country ? data.country.toLowerCase() : 'us';
                        callback(countryCode);
                    })
                    .catch(() => {
                        callback('us'); // Fallback to 'us' if there's an error
                    });
            },
            utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/utils.js",
        });

        // Set the dial code if the user has a stored value
        if (dialCodeInput.value) {
            iti.setNumber("+" + dialCodeInput.value + input.value);
        }

        // On form submit
        $('form').on('submit', function(e) {
            const countryData = iti.getSelectedCountryData();
            countryCodeInput.value = countryData.iso2;
            dialCodeInput.value = countryData.dialCode;
        });

        // Update hidden inputs on page load
        window.addEventListener("load", function() {
            const initialCountryData = iti.getSelectedCountryData();
            countryCodeInput.value = initialCountryData.iso2;
            dialCodeInput.value = initialCountryData.dialCode;
        });
    });

        // const phoneInput = document.querySelector("#phone");
        // const iti = window.intlTelInput(phoneInput, {
        //     initialCountry: "us", // Set the default country
        //     separateDialCode: false, // Enable separate dial code
        //     utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/utils.js"
        // });

        // // Listen to the country change event to capture the country code and dial code
        // phoneInput.addEventListener("countrychange", function() {
        //     const countryData = iti.getSelectedCountryData();

        //     // Set the country code and dial code values
        //     document.getElementById('country_code').value = countryData.iso2; // Country Code (e.g., "us")
        //     document.getElementById('dial_code').value = countryData.dialCode; // Dial Code (e.g., "+1")
        // });

        // // Optionally, capture the data initially as well when the page loads
        // window.addEventListener("load", function() {
        //     const initialCountryData = iti.getSelectedCountryData();
        //     document.getElementById('country_code').value = initialCountryData.iso2;
        //     document.getElementById('dial_code').value = initialCountryData.dialCode;
        // });

        $('.dropify').dropify({
            messages: {
                'default': 'Drag and drop a file here or click',
                'replace': 'Upload profile Image',
                'remove': 'Remove',
                'error': 'Ooops, something wrong happended.'
            }
        });
    </script>
    <script>
        $(document).ready(function() {

            // password show hide
            $(".toggle-password").click(function() {
                $(this).toggleClass("fa-eye fa-eye-slash");
                var input = $($(this).attr("toggle"));
                if (input.attr("type") == "password") {
                    input.attr("type", "text");
                } else {
                    input.attr("type", "password");
                }
            });

            $(".confirm-toggle-password").click(function() {
                $(this).toggleClass("fa-eye fa-eye-slash");
                var input = $($(this).attr("toggle"));
                if (input.attr("type") == "password") {
                    input.attr("type", "text");
                } else {
                    input.attr("type", "password");
                }
            });

        })
    </script>
@endpush
