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
            font-size: 0px;
        }

        .dropify-wrapper .dropify-preview .dropify-render img {
            max-width: 100% !important;
            max-height: 100% !important;
            width: 150px !important;
            height: 150px !important;
            border-radius: 50% !important;
        }

        .dropify-wrapper .dropify-clear {
                font-size: 10px;
                border: 1px solid #fff;
                padding: 0px 9px;
                border-radius: 29px;
                margin-top: 5px;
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
                                            {{-- <a href="{{ route('user.profile') }}" class="btn btn-light rounded-pill p-2"
                                                title="Profile"> --}}
                                            <a href="" class="btn btn-light rounded-pill p-2"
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
                                            <textarea name="address" class="form-control" required>{!! $user->address ?? old('address') !!}</textarea>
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
                                    <h5 class="card-title">
                                        {{ __('main.delete_account') }}
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted text-sm">
                                        {{ __('main.delete_note') }}
                                    </p>

                                    <button class="btn btn-danger delete_btn px-4" data-toggle="modal"
                                        data-target="#deleteModal">
                                        {{ __('main.delete') }}
                                    </button>

                                    <!-- Modal -->
                                    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog"
                                        aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLongTitle">
                                                        {{ __('main.delete_account') }}
                                                    </h5>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <form action="{{ route('user.destroy') }}" method="GET">
                                                    @csrf
                                                    <div class="modal-body">
                                                        <div class="card bg-light">
                                                            <p class="p-4"> <i class="fa-solid fa-circle-info"></i>
                                                                {{ __('main.confirm_delete_message') }}</p>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="submit"
                                                            class="btn btn-primary">{{ __('main.proceed') }}
                                                            <button type="button" class="btn btn-secondary"
                                                                data-dismiss="modal">{{ __('main.close') }}</button>

                                                    </div>
                                                </form>

                                            </div>
                                        </div>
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
        document.addEventListener("DOMContentLoaded", function() {
            const input = document.querySelector("#phone");
            const countryCodeInput = document.querySelector("#country_code");
            const dialCodeInput = document.querySelector("#dial_code");

            // Initialize intlTelInput
            const iti = window.intlTelInput(input, {
                initialCountry: "auto",
                separateDialCode: true,
                autoPlaceholder: "aggressive",
                nationalMode: true,
                geoIpLookup: function(callback) {
                    fetch('https://ipinfo.io?token=004e35e9856277') // Replace with your IPInfo token
                        .then(response => response.json())
                        .then(data => callback(data?.country?.toLowerCase() || 'us'))
                        .catch(() => callback('us'));
                },
                utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/utils.js",
            });

            // Pre-fill dial and country codes if available
            window.addEventListener("load", function() {
                const initialCountryData = iti.getSelectedCountryData();
                countryCodeInput.value = initialCountryData.iso2 || '';
                dialCodeInput.value = initialCountryData.dialCode || '';
            });

            // Update hidden fields on number change
            input.addEventListener("countrychange", function() {
                const countryData = iti.getSelectedCountryData();
                countryCodeInput.value = countryData.iso2;
                dialCodeInput.value = countryData.dialCode;
            });

            // Validate and update on form submission
            document.querySelector("form").addEventListener("submit", function(e) {
                if (!iti.isValidNumber()) {
                    e.preventDefault();
                    alert("Please enter a valid phone number.");
                    return;
                }

                const countryData = iti.getSelectedCountryData();
                countryCodeInput.value = countryData.iso2;
                dialCodeInput.value = countryData.dialCode;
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
