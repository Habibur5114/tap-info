@extends('admin.layouts.master')

@section('customer', 'active')
@section('title') {{ $data['title'] ?? '' }} @endsection

@push('style')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/css/intlTelInput.css">

    <style>
        .custom-img {
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 5px;
            width: 100px;
            height: 90px;
        }

        .iti.iti--allow-dropdown.iti--show-flags.iti--inline-dropdown {
            width: 100%;
        }

        .iti__search-input {
            padding: 5px;
            outline: none;
            box-shadow: none;
        }
    </style>
@endpush
@php
    $user = $data['user'];
    $role = $data['role'];
@endphp
@section('content')
    <div class="content-wrapper">
        <div class="content">
            <div class="container-fluid pt-3">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="row align-items-center">
                                    <div class="col-6">
                                        <h3 class="card-title">{{ $data['title'] ?? '' }} </h3>
                                    </div>
                                    <div class="col-6">
                                        <div class="float-right">
                                            @if (Auth::user()->can('admin.customer.index'))
                                                <a href="{{ route('admin.customer.index') }}"
                                                    class="btn btn-primary btn-sm">{{ __('main.back') }}</a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row d-flex justify-content-center">
                                <div class="col-xl-9">
                                    <div class="card-body table-responsive p-4">
                                        <form action="{{ route('admin.customer.update', $user->id) }}" method="post"
                                            enctype="multipart/form-data">
                                            @csrf
                                            <div class="row">
                                                <div class="col-lg-12 mb-3">
                                                    <div class="row">
                                                        <div class="small-12 medium-2 large-2 columns">
                                                            <div class="circle">
                                                                <img class="profile-pic"
                                                                    src="{{ getProfile($user->image) }}">

                                                            </div>
                                                            <div class="p-image">
                                                                <i class="fa fa-camera upload-button"></i>
                                                                <input class="file-upload" name="image" type="file"
                                                                    accept="image/*" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                {{-- <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label for="image" class="form-lable">{{__('main.image')}}</label>
                                                    <input type="file" name="image" id="image" class="form-control" >
                                                    <img src="{{getProfile($user->image)}}" alt="" width="100" height="100" class="mt-2">
                                                      {{-- <img class="custom-img mt-2" src="@if ($user->image)
                                                        {{ asset($user->image) }}
                                                        @else
                                                            {{ asset('assets/images/default-user.png') }}
                                                      @endif" alt="{{ $user->name }}" width="60" height="80">
                                                </div>
                                            </div> --}}
                                                <div class="col-md-6 col-xl-4">
                                                    <div class="form-group">
                                                        <label for="name"
                                                            class="form-lable">{{ __('main.first_name') }}<span
                                                                class="text-danger">*</span></label>
                                                        <input type="text" name="name" value="{{ $user->name }}"
                                                            id="name" placeholder="{{ __('main.first_name') }}"
                                                            class="form-control" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-xl-4">
                                                    <div class="form-group">
                                                        <label for="last_name"
                                                            class="form-lable">{{ __('main.last_name') }}<span
                                                                class="text-danger">*</span></label>
                                                        <input type="text" name="last_name"
                                                            value="{{ $user->last_name }}" id="last_name"
                                                            placeholder="{{ __('main.last_name') }}" class="form-control"
                                                            required>
                                                    </div>
                                                </div>

                                                <div class="col-md-6 col-xl-4">
                                                    <div class="form-group">
                                                        <label for="email"
                                                            class="form-lable">{{ __('main.email') }}<span
                                                                class="text-danger">*</span></label>
                                                        <input type="email" name="email" value="{{ $user->email }}"
                                                            id="email"
                                                            placeholder="{{ __('main.enter_email_address') }}"
                                                            class="form-control" required>
                                                    </div>
                                                </div>

                                                <div class="col-md-6 col-xl-4">
                                                    <div class="form-group">
                                                        <label for="phone"
                                                            class="form-lable">{{ __('main.phone') }}<span
                                                                class="text-danger">*</span></label>
                                                        <input type="tel"
                                                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
                                                            name="phone" id="phone"
                                                            value="+{{ $user->dial_code ?? '1' }}{{ $user->phone }}"
                                                            placeholder="{{ __('main.enter_phone_number') }}"
                                                            class="form-control" required>
                                                        <input type="hidden" id="dial_code" name="dial_code">
                                                        <input type="hidden" id="country_code" name="country_code">
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-xl-4">
                                                    <div class="form-group">
                                                        <label for="status"
                                                            class="form-lable">{{ __('main.published_status') }}<span
                                                                class="text-danger">*</span></label>
                                                        <select name="status" id="status" class="form-control" required>
                                                            <option value="1"
                                                                {{ $user->status == 1 ? 'selected' : '' }}>
                                                                {{ __('main.published') }}</option>
                                                            <option value="0"
                                                                {{ $user->status == 0 ? 'selected' : '' }}>
                                                                {{ __('main.unpublished') }}</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <label for="address"
                                                            class="form-lable">{{ __('main.user_address') }}</label>
                                                        <textarea name="address" value="" id="address" placeholder="{{ __('main.user_address') }}"
                                                            class="form-control">{{ $user->address }}</textarea>
                                                    </div>
                                                </div>

                                            </div>
                                            {{-- <hr>
                                        <div class="row">
                                            <div class="col-md-6 col-xl-4">
                                                <div class="form-group">
                                                    <label for="password" class="form-lable">User Password (If you want to change password)</label>
                                                    <input type="password" name="password"  id="password" class="form-control">
                                                </div>
                                            </div>
                                        </div> --}}
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <button type="submit"
                                                            class="btn btn-primary">{{ __('main.update') }}</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



@endsection

@push('script')
    {{-- <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/intlTelInput.min.js"></script> --}}
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/intlTelInput.min.js"></script>

    {{-- <script>
        const input = document.querySelector("#phone");
        const countryCodeInput = document.querySelector("#country_code");
        const countryNameInput = document.querySelector("#country_name");

        // Initialize intlTelInput
        const iti = window.intlTelInput(input, {
            initialCountry: countryCodeInput.value.replace('+', ''), // Remove '+' for the initial country code
            separateDialCode: true,
            autoPlaceholder: true,
            utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/utils.js",
        });

        // Update hidden inputs on country change
        input.addEventListener("countrychange", function() {
            const countryData = iti.getSelectedCountryData();
            countryCodeInput.value = countryData.dialCode; // Country code
            countryNameInput.value = countryData.iso2; // Country name
        });

        // Set initial values for hidden inputs based on the existing user's country data
        const initialCountryData = iti.getSelectedCountryData();
        countryCodeInput.value = initialCountryData.dialCode; // Country code on initialization
        countryNameInput.value = initialCountryData.iso2; // Country name on initialization

        // Set the phone number in the intlTelInput format (if needed)
        iti.setNumber("{{ $user->phone }}");


    </script> --}}
    <script>
        const input = document.querySelector("#phone");
        const iti = window.intlTelInput(input, {
            initialCountry: "us", // Canada as the initial country
            separateDialCode: true,
            autoPlaceholder: false,
            utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/utils.js",
        });

        // Function to get the dial code
        function getDialCode() {
            const countryData = iti.getSelectedCountryData();
            $('input[name="dial_code"]').val(countryData.dialCode);
            $('input[name="country_code"]').val(countryData.iso2);
        }
        getDialCode();

        // Example of using it when the input changes
        input.addEventListener('countrychange', function() {
            getDialCode();
        });
        $(document).ready(function() {
            var readURL = function(input) {
                if (input.files && input.files[0]) {
                    var reader = new FileReader();

                    reader.onload = function(e) {
                        $('.profile-pic').attr('src', e.target.result);
                    }

                    reader.readAsDataURL(input.files[0]);
                }
            }
            $(".file-upload").on('change', function() {
                readURL(this);
            });

            $(".upload-button").on('click', function() {
                $(".file-upload").click();
            });
        });
    </script>
@endpush
