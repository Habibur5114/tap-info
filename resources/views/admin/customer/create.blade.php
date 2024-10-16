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
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">{{ $data['title'] ?? '' }}</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">{{ $data['title'] ?? '' }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row align-items-center">
                                <div class="col-6">
                                    <h3 class="card-title">{{__('main.user_information')}}</h3>
                                </div>
                                <div class="col-6">
                                    <div class="float-right">
                                        @if (Auth::user()->can('admin.customer.index'))
                                        <a href="{{ route('admin.customer.index') }}"  class="btn btn-primary btn-sm">{{__('main.back')}}</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-body table-responsive p-4">
                            <form action="{{ route('admin.customer.store') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label for="image" class="form-lable">{{__('main.user_image')}}</label>
                                            <input type="file" name="image" id="image" class="form-control" >
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="name" class="form-lable">{{__('main.first_name')}}<span class="text-danger">*</span></label>
                                            <input type="text" name="name" id="name" placeholder="{{__('main.user_name')}}" class="form-control"
                                                required value="{{ old('name') }}">
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="last_name" class="form-lable">{{__('main.last_name')}}<span class="text-danger">*</span></label>
                                            <input type="text" name="last_name" id="last_name" placeholder="{{__('main.last_name')}}" class="form-control"
                                                required value="{{ old('last_name') }}">
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="email" class="form-lable">{{__('main.user_email')}}<span class="text-danger">*</span></label>
                                            <input type="email" name="email" id="email" placeholder="{{__('main.enter_email_address')}}" class="form-control"
                                                required value="{{ old('email') }}">
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="password" class="form-lable">{{__('main.user_password')}}<span class="text-danger">*</span></label>
                                            <div class="input-group input-group-flat">
                                                <input type="password" name="password" id="password" placeholder="{{__('main.enter_password')}}" class="form-control" required>
                                                <span class="input-group-text">
                                                    <a href="javascript:void(0)"
                                                        class="link-secondary fa fa-fw fa-eye field-icon toggle-password"
                                                        toggle="#password">
                                                    </a>
                                                </span>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="phone" class="form-lable">{{__('main.user_phone')}}<span class="text-danger">*</span></label>
                                            <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" class="form-control" required
                                                oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
                                                placeholder="{{__('main.enter_phone_number')}}">
                                                <input type="hidden" id="country_code" name="country_code">
                                                <input type="hidden" id="country_name" name="country_name">
                                        </div>
                                    </div>
                                     <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="status" class="form-lable">{{__('main.published_status')}}<span class="text-danger">*</span></label>
                                            <select name="status" id="status" class="form-control">
                                                <option value="1" {{ old('status') == "1" ? 'selected' : '' }}>{{__('main.published')}}</option>
                                                <option value="0" {{ old('address') == "0" ? 'selected' : '' }}>{{__('main.unpublished')}}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label for="address" class="form-lable">{{__('main.user_address')}}</label>
                                            <textarea name="address" id="address" class="form-control" placeholder="{{__('main.user_address')}}"
                                                 cols="30" rows="10"> {{ old('address') }} </textarea>
                                        </div>
                                    </div>

                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-success">{{__('main.add_user')}}</button>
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
@endsection
@push('script')
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/intlTelInput.min.js"></script>
<script>
    const input = document.querySelector("#phone");
    const countryCodeInput = document.querySelector("#country_code");
    const countryNameInput = document.querySelector("#country_name");

    // Initialize intlTelInput
    const iti = window.intlTelInput(input, {
        initialCountry: "us", // Set your default country
        separateDialCode: true,
        autoPlaceholder: true,
        utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/utils.js",
    });

    // Update hidden inputs on change
    input.addEventListener("countrychange", function() {
        const countryData = iti.getSelectedCountryData();
        countryCodeInput.value = countryData.dialCode; // Country code
        countryNameInput.value = countryData.iso2; // Country name
    });

    // Set initial values for hidden inputs
    const initialCountryData = iti.getSelectedCountryData();
    countryCodeInput.value = initialCountryData.dialCode;
    countryNameInput.value = initialCountryData.iso2;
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
    </script>
@endpush



