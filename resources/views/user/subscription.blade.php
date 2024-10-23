@extends('user.layouts.app')

@section('title')
    {{ $data['title'] ?? 'Taponlink' }}
@endsection
@section('setting', 'active')
@section('subscription', 'active')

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
        .sub_title{
            font-size: 14px;

        }
    </style>
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('main.subscription') }}</li>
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
                                            <p class="card_title">{{ __('main.subscription') }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="card p-3">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center">
                                            <div class="icon-container">
                                                <i class="fa-solid fa-credit-card fa-xl"></i>
                                            </div>

                                            <div class="ml-3">
                                                <h5 class="icon_title">Taponlink Free</h5>
                                                <p class="text-muted m-0">No Billing.</p>
                                            </div>
                                        </div>
                                        <div>
                                            <div>
                                                <button class="btn btn-outline-light border-1 text-dark">
                                                    {{ __('main.upgrade') }} <i
                                                        class="fa-solid fa-chevron-right"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="pt-5">
                                    <img src="{{ asset('assets/images/subscription.png') }}" class="w-100" alt="">
                                </div>
                                <div class="mt-4">
                                    <h3 class="card_integration">{{ __('main.unlock_your_personal_branding') }}</h3>
                                    <p class="sub_title">With HiHello Professional, you can personalize your experience and strengthen your
                                        branding with web app customization, custom QR Code logos, and much more!</p>
                                    <button class="btn btn-outline-light border-1 text-dark">
                                        {{__('main.learn_more')}} <i class="fa-solid fa-chevron-right"></i>
                                    </button>
                                </div>
                                <div class="pt-4">
                                    <button class="btn btn-primary">
                                        {{__('main.upgrade_to_professional')}}
                                    </button>
                                </div>
                            </div>
                        </div>
                        {{-- <div class="col-lg-5">
                            <div class="pt-5">
                                <img src="{{ asset('assets/images/subscription.png') }}" class="w-100" alt="">
                            </div>
                            <div class="mt-4">
                                <h3 class="card_integration">{{ __('main.unlock_your_personal_branding') }}</h3>
                                <p class="sub_title">With HiHello Professional, you can personalize your experience and strengthen your
                                    branding with web app customization, custom QR Code logos, and much more!</p>
                                <button class="btn btn-outline-light border-1 text-dark">
                                    {{__('main.learn_more')}} <i class="fa-solid fa-chevron-right"></i>
                                </button>
                            </div>
                            <div class="pt-4">
                                <button class="btn btn-primary">
                                    {{__('main.upgrade_to_professional')}}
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
    <script></script>
@endpush
