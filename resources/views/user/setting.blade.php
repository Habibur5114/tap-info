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

        .file-icon p {
            font-size: 13px !important;
            line-height: 18px;
        }

        .password_card .input-group-text {
            width: 44px !important;
            border-radius: 0px 4px 4px 0px;
            background: transparent;
            border: 1px solid #EEE;
            border-left: 0;
        }

        .password_card .form-control {
            border-radius: 4px 0px 0px 4px !important;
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
                <div class="col-xl-3">
                    @include('user.setting_sidebar')
                </div>
                <div class="col-xl-9">
                    <div class="row">
                        <div class="col-xl-8">
                            <div class="card">
                                <div class="card-header">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div>
                                            <h4 class="card-title">{{ __('main.profile_update') }}</h4>
                                        </div>
                                        <div>
                                            <a href="{{ route('user.profile') }}" class="btn btn-light rounded-pill p-2"
                                                title="Profile">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-circle-user-round">
                                                    <path d="M18 20a6 6 0 0 0-12 0"></path>
                                                    <circle cx="12" cy="10" r="4"></circle>
                                                    <circle cx="12" cy="12" r="10"></circle>
                                                </svg>
                                            </a>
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
                                                value="+{{ $user->dial_code ?? '' }} {{ $user->phone ?? old('phone') }}"
                                                class="form-control" required>
                                            <input type="hidden" id="dial_code" name="dial_code">
                                            <input type="hidden" id="country_code" name="country_code">
                                        </div>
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
                                            <label for="" class="form-label">{{__('main.name')}} <span class="text-danger">*</span></label>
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
                                            <button type="submit" class="btn btn-primary border-1 px-4 py-2">
                                                {{ __('main.Submit') }}
                                            </button>
                                        </div>
                                        {{-- <button type="submit" class="btn btn-success">{{__('main.Submit')}}</button> --}}
                                    </form>
                                </div>
                            </div>
                            <div class="card password_card">
                                <div class="card-header">
                                    <h4 class="card-title">{{ __('main.change_password') }}</h4>
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('user.password.update') }}" method="post">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label">{{ __('main.new_password') }} <span
                                                            class="text-danger">*</span></label>
                                                    <div class="input-group input-group-flat">
                                                        <input type="password" name="newpassword" id="password-field"
                                                            value="" class="form-control border-right-0 " required>
                                                        <button type="button"
                                                            class="input-group-text input-group-text fa fa-fw toggle-password fa-eye-slash"
                                                            toggle="#password-field"></button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label">{{ __('main.confirm_password') }}
                                                        <span class="text-danger">*</span></label>
                                                    <div class="input-group input-group-flat">
                                                        <input type="password" name="confirm_password"
                                                            id="confirm_password" value=""
                                                            class="form-control border-right-0 " required>
                                                        <button type="button"
                                                            class="input-group-text input-group-text fa fa-fw toggle-password fa-eye-slash"
                                                            toggle="#confirm_password"></button>
                                                    </div>
                                                </div>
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
                                <div class="card-header">
                                    <h4 class="card-title">{{ __('main.connected_accounts') }}</h4> <br>
                                    <p class="text-muted m-0 text-sm">
                                        {{ __('main.connected_account_title') }}
                                    </p>
                                </div>
                                <div class="card-body">
                                    <div
                                        class="intergration_wrap border-bottom mb-4 border-light border-light-subtle mb-2 pb-2">
                                        <div class="d-sm-flex align-items-center justify-content-between pb-2">
                                            <div class="d-flex align-items-center mb-4 mb-sm-0">
                                                <div class="logo mr-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48"
                                                        width="35" height="35">
                                                        <path fill="#fbc02d"
                                                            d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12 s5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24s8.955,20,20,20 s20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z">
                                                        </path>
                                                        <path fill="#e53935"
                                                            d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039 l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z">
                                                        </path>
                                                        <path fill="#4caf50"
                                                            d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36 c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z">
                                                        </path>
                                                        <path fill="#1565c0"
                                                            d="M43.611,20.083L43.595,20L42,20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571 c0.001-0.001,0.002-0.001,0.003-0.002l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.35,43.611,20.083z">
                                                        </path>
                                                    </svg>
                                                </div>
                                                <div class="">
                                                    <h4>Google
                                                    </h4>
                                                    <p>Sync your contacts with your Google account</p>
                                                </div>
                                            </div>
                                            <div class="">
                                                <a href="#"
                                                    class="btn btn-light rounded-pill text-sm px-3">Connect</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div
                                        class="intergration_wrap border-bottom mb-4 border-light border-light-subtle mb-2 pb-2">
                                        <div class="d-sm-flex align-items-center justify-content-between pb-2">
                                            <div class="d-flex align-items-center mb-4 mb-sm-0">
                                                <div class="logo mr-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48"
                                                        width="35" height="35">
                                                        <path fill="#039be5"
                                                            d="M44,8.5v9.257c0,0.796-0.316,1.559-0.879,2.121L21.879,41.121C21.316,41.684,20.553,42,19.757,42 H10.5C9.119,42,8,40.881,8,39.5v-9.257c0-0.796,0.316-1.559,0.879-2.121L30.121,6.879C30.684,6.316,31.447,6,32.243,6H41.5 C42.881,6,44,7.119,44,8.5z">
                                                        </path>
                                                        <path fill="#1976d2"
                                                            d="M44,30.24v9.26c0,1.381-1.119,2.5-2.5,2.5h-9.26c-0.794,0-1.555-0.315-2.117-0.877L26,37v-8 c0-2.761,2.239-5,5-5h8l4.123,4.123C43.685,28.685,44,29.446,44,30.24z">
                                                        </path>
                                                        <path fill="#4dd0e1"
                                                            d="M8,17.76V8.5C8,7.119,9.119,6,10.5,6h9.26c0.794,0,1.555,0.315,2.117,0.877L26,11v8 c0,2.761-2.239,5-5,5h-8l-4.123-4.123C8.315,19.315,8,18.554,8,17.76z">
                                                        </path>
                                                        <path fill="#1976d2"
                                                            d="M22.319,34H5.681C4.753,34,4,33.247,4,32.319V15.681C4,14.753,4.753,14,5.681,14h16.638 C23.247,14,24,14.753,24,15.681v16.638C24,33.247,23.247,34,22.319,34z">
                                                        </path>
                                                        <path fill="#fff"
                                                            d="M17.276,20.625h-4.317v2.524H17v1.618h-4.041v2.622h4.547V29H11V19h6.276L17.276,20.625z">
                                                        </path>
                                                    </svg>
                                                </div>
                                                <div class="">
                                                    <h4>Exchange
                                                    </h4>
                                                    <p>Sync your contacts with your Exchange account</p>
                                                </div>
                                            </div>
                                            <div class="">
                                                <a href="#"
                                                    class="btn btn-light rounded-pill text-sm px-3">Connect</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div
                                        class="intergration_wrap border-bottom border-light border-light-subtle mb-2 pb-2">
                                        <div class="d-sm-flex align-items-center justify-content-between pb-2">
                                            <div class="d-flex align-items-center mb-4 mb-sm-0">
                                                <div class="logo mr-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35"
                                                        preserveAspectRatio="xMidYMid" viewBox="0 0 256 256"
                                                        id="zapier">
                                                        <path fill="#FF4A00"
                                                            d="M159.999 128.056a76.55 76.55 0 0 1-4.915 27.024 76.745 76.745 0 0 1-27.032 4.923h-.108c-9.508-.012-18.618-1.75-27.024-4.919A76.557 76.557 0 0 1 96 128.056v-.112a76.598 76.598 0 0 1 4.91-27.02A76.492 76.492 0 0 1 127.945 96h.108a76.475 76.475 0 0 1 27.032 4.923 76.51 76.51 0 0 1 4.915 27.02v.112zm94.223-21.389h-74.716l52.829-52.833a128.518 128.518 0 0 0-13.828-16.349v-.004a129 129 0 0 0-16.345-13.816l-52.833 52.833V1.782A128.606 128.606 0 0 0 128.064 0h-.132c-7.248.004-14.347.62-21.265 1.782v74.716L53.834 23.665A127.82 127.82 0 0 0 37.497 37.49l-.028.02A128.803 128.803 0 0 0 23.66 53.834l52.837 52.833H1.782S0 120.7 0 127.956v.088c0 7.256.615 14.367 1.782 21.289h74.716l-52.837 52.833a128.91 128.91 0 0 0 30.173 30.173l52.833-52.837v74.72a129.3 129.3 0 0 0 21.24 1.778h.181a129.15 129.15 0 0 0 21.24-1.778v-74.72l52.838 52.837a128.994 128.994 0 0 0 16.341-13.82l.012-.012a129.245 129.245 0 0 0 13.816-16.341l-52.837-52.833h74.724c1.163-6.91 1.77-14 1.778-21.24v-.186c-.008-7.24-.615-14.33-1.778-21.24z">
                                                        </path>
                                                    </svg>
                                                </div>
                                                <div class="">
                                                    <h4>Zapier
                                                    </h4>
                                                    <p>Sync your contacts with your Zapier account</p>
                                                </div>
                                            </div>
                                            <div class="">
                                                <a href="#"
                                                    class="btn btn-light rounded-pill text-sm px-3">Connect</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">
                                        {{ __('main.delete_account') }}
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted text-sm">
                                        {{ __('main.delete_note') }}
                                    </p>
                                    <form action="{{ route('user.destroy') }}" method="GET"
                                        onsubmit="return confirm('{{ __('main.confirm_delete_message') }}');">
                                        @csrf
                                        <button class="btn btn-danger delete_btn px-4">
                                            {{ __('main.delete') }}
                                        </button>
                                    </form>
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
        //     const iti = window.intlTelInput(input, {
        //         initialCountry: "us",
        //         separateDialCode: true,
        //         autoPlaceholder: false,
        //         geoIpLookup: function(callback) {
        //             fetch('https://ipinfo.io?token=004e35e9856277')
        //                 .then(response => response.json())
        //                 .then(data => {
        //                     console.log("IP Info Data:", data);
        //                     const countryCode = data && data.country ? data.country.toLowerCase() : 'us';
        //                     console.log("Country Code:", countryCode);
        //                     callback(countryCode);
        //                     iti.setCountry(countryCode);
        //                     updateDialCode();
        //                 })
        //                 .catch((error) => {
        //                     console.error("Error fetching IP info:", error);
        //                     callback('us');
        //                     iti.setCountry('us');
        //                     updateDialCode();
        //                 });
        //         },
        //         utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/utils.js",
        //     });

        //     function updateDialCode() {
        //         const countryData = iti.getSelectedCountryData();
        //         document.querySelector('input[name="dial_code"]').value = countryData.dialCode;
        //     }

        //     input.addEventListener('countrychange', function() {
        //         updateDialCode();
        //     });

        //     updateDialCode();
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
                            const countryCode = data && data.country ? data.country.toLowerCase() :
                                'us';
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
