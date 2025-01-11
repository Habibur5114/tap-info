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
                            <div class="subscription_card card">
                                <div class="card-header">
                                    <h5 class="card-title">{{ __('main.subscription') }}</h5>
                                </div>
                                <div class="card-body">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center">
                                            <div class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                                                    class="icon icon-tabler icons-tabler-outline icon-tabler-credit-card">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path
                                                        d="M3 5m0 3a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v8a3 3 0 0 1 -3 3h-12a3 3 0 0 1 -3 -3z" />
                                                    <path d="M3 10l18 0" />
                                                    <path d="M7 15l.01 0" />
                                                    <path d="M11 15l2 0" />
                                                </svg>
                                            </div>
                                            <div class="ml-3">
                                                <?php
                                                $expireDate = new DateTime($user->current_pan_valid_date);
                                                $now = new DateTime();
                                                $remmening = $expireDate->diff($now)->days;
                                                ?>
                                                @if ($user->current_pan_id)
                                                    <h5 class="">{{ $user->userPlan->name }}</h5>
                                                    <p class="text-muted m-0 text-sm">{{ $remmening }}
                                                        {{ __('main.days_remaining') }}</p>
                                                @endif
                                                {{-- <h5 class="card-title">Taponlink Free</h5>
                                                <p class="text-muted m-0 text-sm">No Billing.</p> --}}
                                            </div>
                                        </div>
                                        <div>
                                            <div>
                                                <a href="{{ route('user.allPlan') }}"
                                                    class="btn btn-light rounded-pill px-4 border-1 text-dark">
                                                    {{ __('main.upgrade') }}
                                                </a>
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
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ======================= Setting end  ============================ -->
@endsection

@push('script')
@endpush
