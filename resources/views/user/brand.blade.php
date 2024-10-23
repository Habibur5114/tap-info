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
        .preview-svg{
            background: #f0f0f0;

        }
        .add_btn{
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
                <div class="col-lg-3">
                    @include('user.setting_sidebar')
                </div>
                <div class="col-lg-9">
                    <div class="row">
                        <div class="col-lg-7">
                            <div class="p-3 bg-transparent">
                                <div class="card-header border-0 pb-0">
                                    <div class="d-flex aling-item-center justify-content-between">
                                        <div>
                                            <p class="card_title">{{ __('main.brand') }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-3">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3 w-75">
                                                <h5 class="icon_title">Your Color</h5>
                                                <p class="icon_subtitle text-muted m-0">Choose your brand color. This only
                                                    affects your web app theme.</p>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="input-group custome_color">
                                                <label class="input-group-text p-0" for="icon_border_color">
                                                    <input class="colour_btn" id="icon_border_color"
                                                        name="icon_border_color" type="color"
                                                        value="{{ old('icon_border_color') ?? ' #ffffff' }}" tabindex=""
                                                        placeholder="card color" required>
                                                </label>
                                                <input class="form-control" id="icon_border_color_code" type="text"
                                                    value="#ffffff" disabled>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3 w-75">
                                                <h5 class="icon_title">QR Code Logo</h5>
                                                <p class="icon_subtitle text-muted m-0">Change the logo inside the QR code
                                                    of your cards.</p>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-center">
                                            <div class="preview-svg d-flex align-content-center justify-content-center mx-5">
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
                                                <button class="add_btn">
                                                    <i class="fa-solid fa-plus"></i> {{__('messages.common.add')}}
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                </div>
                                <div>
                                    <div class="pt-5">
                                        <img src="{{ asset('assets/images/subscription.png') }}" class="w-100" alt="">
                                    </div>
                                    <div class="mt-4">
                                        <h3 class="card_integration">{{ __('messages.common.unlock_your_personal_branding') }}</h3>
                                        <p class="sub_title">With Taponlink Professional, you can personalize your experience and
                                            strengthen your
                                            branding with web app customization, custom QR Code logos, and much more!</p>
                                        <button class="btn btn-outline-light border-1 text-dark">
                                            {{ __('messages.common.learn_more') }} <i class="fa-solid fa-chevron-right"></i>
                                        </button>
                                    </div>
                                    <div class="pt-4">
                                        <button class="btn btn-primary">
                                            {{ __('messages.common.upgrade_to_professional') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- <div class="col-lg-5">
                            <div class="pt-5">
                                <img src="{{ asset('assets/images/subscription.png') }}" class="w-100" alt="">
                            </div>
                            <div class="mt-4">
                                <h3 class="card_integration">{{ __('messages.common.unlock_your_personal_branding') }}</h3>
                                <p class="sub_title">With Taponlink Professional, you can personalize your experience and
                                    strengthen your
                                    branding with web app customization, custom QR Code logos, and much more!</p>
                                <button class="btn btn-outline-light border-1 text-dark">
                                    {{ __('messages.common.learn_more') }} <i class="fa-solid fa-chevron-right"></i>
                                </button>
                            </div>
                            <div class="pt-4">
                                <button class="btn btn-primary">
                                    {{ __('messages.common.upgrade_to_professional') }}
                                </button>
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
