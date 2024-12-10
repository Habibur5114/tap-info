@extends('admin.layouts.master')

@section('customer', 'active')
@section('title') {{ $data['title'] ?? '' }} @endsection

@push('style')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/css/intlTelInput.css">
    <style>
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
                                        <h3 class="card-title">{{ $data['title'] ?? '' }}</h3>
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
                                        <form action="{{ route('admin.customer.store') }}" method="post"
                                            enctype="multipart/form-data">
                                            @csrf
                                            <div class="row">
                                                <div class="col-md-12 mb-3">
                                                    <div class="row">
                                                        <div class="small-12 medium-2 large-2 columns">
                                                            <div class="circle">
                                                                <img class="profile-pic"
                                                                    src="https://t3.ftcdn.net/jpg/03/46/83/96/360_F_346839683_6nAPzbhpSkIpb8pmAwufkC7c5eD7wYws.jpg">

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
                                            <label for="image" class="form-lable">{{__('main.user_image')}}</label>
                                            <input type="file" name="image" id="image" class="form-control" >
                                        </div>
                                    </div> --}}
                                                <div class="col-md-6 col-xl-4">
                                                    <div class="form-group">
                                                        <label for="name"
                                                            class="form-lable">{{ __('main.first_name') }}<span
                                                                class="text-danger">*</span></label>
                                                        <input type="text" name="name" id="name"
                                                            placeholder="{{ __('main.user_name') }}" class="form-control"
                                                            required value="{{ old('name') }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-xl-4">
                                                    <div class="form-group">
                                                        <label for="last_name"
                                                            class="form-lable">{{ __('main.last_name') }}<span
                                                                class="text-danger">*</span></label>
                                                        <input type="text" name="last_name" id="last_name"
                                                            placeholder="{{ __('main.last_name') }}" class="form-control"
                                                            required value="{{ old('last_name') }}">
                                                    </div>
                                                </div>

                                                <div class="col-md-6 col-xl-4">
                                                    <div class="form-group">
                                                        <label for="email"
                                                            class="form-lable">{{ __('main.user_email') }}<span
                                                                class="text-danger">*</span></label>
                                                        <input type="email" name="email" id="email"
                                                            placeholder="{{ __('main.enter_email_address') }}"
                                                            class="form-control" required value="{{ old('email') }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-xl-4">
                                                    <div class="form-group">
                                                        <label for="password"
                                                            class="form-lable">{{ __('main.user_password') }}<span
                                                                class="text-danger">*</span></label>
                                                        <div class="input-group input-group-flat">
                                                            <input type="password" name="password" id="password"
                                                                placeholder="{{ __('main.enter_password') }}"
                                                                class="form-control" required>
                                                            <span class="input-group-text">
                                                                <a href="javascript:void(0)"
                                                                    class="link-secondary fa fa-fw fa-eye field-icon toggle-password"
                                                                    toggle="#password">
                                                                </a>
                                                            </span>
                                                        </div>

                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-xl-4">
                                                    <div class="form-group">
                                                        <label for="phone"
                                                            class="form-lable">{{ __('main.user_phone') }}<span
                                                                class="text-danger">*</span></label>
                                                        <input type="tel" name="phone" id="phone"
                                                            value="{{ old('phone') }}" class="form-control" required
                                                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
                                                            placeholder="{{ __('main.enter_phone_number') }}">
                                                        <input type="hidden" id="dial_code" name="dial_code">
                                                        <input type="hidden" id="country_code" name="country_code">
                                                        {{-- <input type="hidden" id="country_name" name="country_name"> --}}
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-xl-4">
                                                    <div class="form-group">
                                                        <label for="status"
                                                            class="form-lable">{{ __('main.published_status') }}<span
                                                                class="text-danger">*</span></label>
                                                        <select name="status" id="status" class="form-control">
                                                            <option value="1"
                                                                {{ old('status') == '1' ? 'selected' : '' }}>
                                                                {{ __('main.published') }}</option>
                                                            <option value="0"
                                                                {{ old('address') == '0' ? 'selected' : '' }}>
                                                                {{ __('main.unpublished') }}</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <label for="address"
                                                            class="form-lable">{{ __('main.user_address') }}</label>
                                                        <textarea name="address" id="address" class="form-control" placeholder="{{ __('main.user_address') }}">{{ old('address') }}</textarea>
                                                    </div>
                                                </div>

                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <button type="submit"
                                                            class="btn btn-primary">{{ __('main.save') }}</button>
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
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/intlTelInput.min.js"></script>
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
    </script>
    <script type="text/javascript">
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
