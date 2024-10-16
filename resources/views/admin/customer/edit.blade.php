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
                                    <h3 class="card-title">{{__('main.manage')}} {{ $data['title'] ?? '' }} </h3>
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
                            <form action="{{ route('admin.customer.update',$user->id) }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label for="image" class="form-lable">{{__('main.image')}}</label>
                                            <input type="file" name="image" id="image" class="form-control" >
                                            <img src="{{getProfile($user->image)}}" alt="" width="100" height="100" class="mt-2">
                                              {{-- <img class="custom-img mt-2" src="@if($user->image)
                                                {{ asset($user->image) }}
                                                @else
                                                    {{ asset('assets/images/default-user.png') }}
                                              @endif" alt="{{ $user->name }}" width="60" height="80"> --}}
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="name" class="form-lable">{{__('main.first_name')}}<span class="text-danger">*</span></label>
                                            <input type="text" name="name" value="{{ $user->name }}" id="name" placeholder="{{__('main.first_name')}}"
                                            class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="last_name" class="form-lable">{{__('main.last_name')}}<span class="text-danger">*</span></label>
                                            <input type="text" name="last_name" value="{{ $user->last_name }}" id="last_name" placeholder="{{__('main.last_name')}}"
                                            class="form-control" required>
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="email" class="form-lable">{{__('main.email')}}<span class="text-danger">*</span></label>
                                            <input type="email" name="email" value="{{ $user->email }}"  id="email" placeholder="{{__('main.enter_email_address')}}"
                                            class="form-control" required>
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="phone" class="form-lable">{{__('main.phone')}}<span class="text-danger">*</span></label>
                                            <input type="tel" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
                                                name="phone" id="phone" value="{{ $user->phone }}"  placeholder="{{__('main.enter_phone_number')}}"
                                                class="form-control" required>
                                                <input type="hidden" id="country_code" name="country_code" value="{{ $user->country_code }}">
                                                <input type="hidden" id="country_name" name="country_name" value="{{ $user->country_name }}">
                                        </div>
                                    </div>
                                     <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="status" class="form-lable">{{__('main.published_status')}}<span class="text-danger">*</span></label>
                                            <select name="status" id="status" class="form-control" required>
                                                <option value="1" {{ $user->status == 1? "selected" : "" }}>{{__('main.published')}}</option>
                                                <option value="0" {{ $user->status == 0? "selected" : "" }}>{{__('main.unpublished')}}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label for="address" class="form-lable">{{__('main.user_address')}}</label>
                                            <textarea name="address" value="" id="address" placeholder="{{__('main.user_address')}}"
                                            class="form-control"> {{ $user->address }}</textarea>
                                        </div>
                                    </div>

                                </div>
                                {{-- <hr>
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="password" class="form-lable">User Password (If you want to change password)</label>
                                            <input type="password" name="password"  id="password" class="form-control">
                                        </div>
                                    </div>
                                </div> --}}
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-success">{{__('main.update_user')}}</button>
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
{{-- <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/intlTelInput.min.js"></script> --}}
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/intlTelInput.min.js"></script>

<script>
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
</script>
@endpush


