@extends('user.layouts.app')
@section('title')
    {{ $data['title'] ?? 'Taponlink' }}
@endsection
@section('setting', 'active')
@section('subscription', 'active')
@push('style')
@endpush
@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('main.subscription') }}</li>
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
                                    <h5 class="card-title">{{ __('main.subscription') }}</h5>
                                </div>
                                <div class="card-body">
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
                                                <button class="btn btn-light rounded-pill px-4 border-1 text-dark">
                                                    {{ __('main.upgrade') }}
                                                    <i class="fa-solid fa-chevron-right"></i>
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
                                        <p class="text-sm text-muted">
                                            With HiHello Professional, you can personalize your experience
                                            and strengthen your branding with web app customization, custom QR Code logos, and much more!
                                        </p>
                                        <button class="btn btn-outline-light border-1 text-dark">
                                            {{ __('main.learn_more') }}
                                            <i class="fa-solid fa-chevron-right"></i>
                                        </button>
                                        <button class="btn btn-primary">
                                            {{ __('main.upgrade_to_professional') }}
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
