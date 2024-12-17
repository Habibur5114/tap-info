@extends('user.layouts.app')

@section('title')
    {{ $title ?? 'Taponlink' }}
@endsection
@section('setting', 'active')
@section('brand', 'active')

@push('style')
    <style>
        span.input-group-text {
            border-top-left-radius: 0px !important;
            border-bottom-left-radius: 0px !important;
        }

        .profile-user-img {
            height: 100px;
            object-fit: cover;
        }

        .card_title {
            font-size: 30px;
            font-weight: 600;
        }

        .card_integration {
            font-size: 25px;
            font-weight: 600;
        }

        .icon_title {
            font-size: 16px;
            font-weight: 700;
        }

        .icon_subtitle {
            font-size: 13px;
        }

        .sub_title {
            font-size: 14px;

        }

        .input-group.custome_color {
            max-width: 141px;
        }

        .colour_btn {
            width: 35px !important;
            height: 35px !important;
        }

        input[type="color" i] {
            background: transparent;
            border: none;
            padding: 0;
        }

        .preview-svg {
            background: #f0f0f0;

        }

        .add_btn {
            background: #f0f0f0;
            border: none;
            box-shadow: rgba(0, 0, 0, 0.16) 0px 1px 4px;
        }
    </style>
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('main.brand') }}</li>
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
                        <div class="col-xl-7">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">{{ __('main.brand') }}</h5>
                                </div>
                                <div class="card-body">
                                    <div
                                        class="d-flex pb-3 mb-3 border-bottom border-light border-light-subtle align-items-center justify-content-between">
                                        <div class="d-flex align-items-center">
                                            <div class="">
                                                <h5 class="icon_title">Your Color</h5>
                                                <p class="icon_subtitle text-muted m-0">Choose your brand color. This only
                                                    affects your web app theme.</p>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="input-group custome_color">
                                                <label class="input-group-text p-0 border-0 border-right-0"
                                                    for="icon_border_color">
                                                    <input class="colour_btn" id="icon_border_color"
                                                        name="icon_border_color" type="color"
                                                        value="{{ old('icon_border_color') ?? ' #ffffff' }}" tabindex=""
                                                        placeholder="card color" required>
                                                </label>
                                                <input class="form-control border-left-0" id="icon_border_color_code"
                                                    type="text" value="#ffffff" disabled>
                                            </div>
                                        </div>
                                    </div>
                                    <div
                                        class="d-flex pb-3 mb-3 border-bottom border-light border-light-subtle align-items-center justify-content-between">
                                        <div class="d-flex align-items-center">
                                            <div class="">
                                                <h5 class="icon_title">QR Code Logo</h5>
                                                <p class="icon_subtitle text-muted m-0">Change the logo inside the QR code
                                                    of your cards.</p>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-center">
                                            <div
                                                class="preview-svg d-flex align-content-center justify-content-center mx-5">
                                                <svg viewBox="0 0 12 12" focusable="true" class="chakra-icon css-djnp6g"
                                                    height="50" width="50">
                                                    <path
                                                        d="M9.5 3V9H5.5V10H9.5C10.0515 10 10.5 9.5515 10.5 9V3C10.5 2.4485 10.0515 2 9.5 2L3 2C2.4485 2 2 2.4485 2 3V6.5H3L3 3L9.5 3Z"
                                                        fill="currentColor"></path>
                                                    <path
                                                        d="M5.22727 5.83333L4 7.5H8.5L6.86364 5L5.63636 6.66667L5.22727 5.83333Z"
                                                        fill="currentColor"></path>
                                                    <path
                                                        d="M3.375 7.5H2.625V8.625H1.5V9.375H2.625V10.5H3.375V9.375H4.5V8.625H3.375V7.5Z"
                                                        fill="currentColor"></path>
                                                </svg>
                                            </div>
                                            <div>
                                                <button class="btn btn-light " type="button">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                        class="icon icon-tabler icons-tabler-outline icon-tabler-plus">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <path d="M12 5l0 14" />
                                                        <path d="M5 12l14 0" />
                                                    </svg>
                                                    {{ __('main.add') }}
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">{{ __('main.unlock_your_personal_branding') }}</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <img src="{{ asset('assets/images/subscription.png') }}" class="w-100"
                                                alt="">
                                        </div>
                                        <p class="text-sm text-muted">Elevate Your Networking: Personalize, Brand, and
                                            Connect with <a href="{{ route('home') }}">{{ $setting->site_name }}</a> –
                                            Custom QR Codes, NFC Integration, and More! </p>
                                        <a href="{{ route('frontend.about') }}"
                                            class="btn btn-outline-light border-1 px-4 py-2 text-dark m-1 mr-sm-3">
                                            {{ __('main.learn_more') }}
                                        </a>
                                        <a href="{{ route('user.allPlan') }}" class="btn btn-primary px-4 py-2 m-1">
                                            {{ __('main.upgrade_to_professional') }}
                                        </a>
                                    </div>
                                </div>
                            </div>

                        </div>
                        {{--
                        <div class="col-lg-5">
                            <div class="pt-5">
                                <img src="{{ asset('assets/images/subscription.png') }}" class="w-100" alt="">
                            </div>
                            <div class="mt-4">
                                <h3 class="card_integration">{{ __('main.unlock_your_personal_branding') }}</h3>
                                <p class="sub_title">With Taponlink Professional, you can personalize your experience and
                                    strengthen your
                                    branding with web app customization, custom QR Code logos, and much more!</p>
                                <button class="btn btn-outline-light border-1 text-dark">
                                    {{ __('main.learn_more') }} <i class="fa-solid fa-chevron-right"></i>
                                </button>
                            </div>
                            <div class="pt-4">
                                <button class="btn btn-primary">
                                    {{ __('main.upgrade_to_professional') }}
                                </button>
                            </div>
                        </div>
                        --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ======================= Setting end  ============================ -->
@endsection
@push('script')
    <script>
        $(document).ready(function() {
            $('#icon_border_color').on('input', function() {
                var selectedColor = $(this).val();
                $('#icon_border_color_code').val(selectedColor);
            });
            var initialColor = $('#icon_border_color').val();
            $('#icon_border_color_code').val(initialColor);
        });
    </script>
@endpush
