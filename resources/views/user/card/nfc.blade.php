@extends('user.layouts.app')

@section('title')
    {{ $data['title'] ?? 'Taponlink' }}
@endsection
@section('card', 'active')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <div id="nfc-info" class="row pt-4 ">
                <div class="col-md-6 col-lg-12 col-xl-12">
                    <div class="analytics_card border card p-4 shadow-sm border-light rounded bg-white p-5">
                        {{-- Header Section --}}
                        <div class="mb-4">
                            <h3 class="mb-2 text-primary d-flex align-items-center fw-bold">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="#5f1e9c" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide mr-2">
                                    <rect width="7" height="12" x="2" y="6" rx="1" />
                                    <path d="M13 8.32a7.43 7.43 0 0 1 0 7.36" />
                                    <path d="M16.46 6.21a11.76 11.76 0 0 1 0 11.58" />
                                    <path d="M19.91 4.1a15.91 15.91 0 0 1 .01 15.8" />
                                </svg>
                                {{ __('main.nfc') }} – {{ __('main.nfc_title') }}
                            </h3>
                            <p class="text-muted">{{ __('main.nfc_tagline') }}</p>
                        </div>

                        {{-- What is NFC --}}
                        <div class="mb-4">
                            <h5 class="text-dark fw-semibold"><i class="fas fa-info-circle me-1 text-primary"></i>
                                {{ __('main.what_is_nfc_title') }}</h5>
                            <p>{{ __('main.what_is_nfc_description') }}</p>
                            <ul class="ps-3">
                                @foreach (__('main.what_is_nfc_points') as $point)
                                    <li>{{ $point }}</li>
                                @endforeach
                            </ul>
                        </div>

                        {{-- How NFC Works --}}
                        <div class="mb-4 bg-light p-3 rounded">
                            <h5 class="text-dark fw-semibold"><i class="fas fa-cogs me-1 text-secondary"></i>
                                {{ __('main.how_nfc_works_title') }}</h5>
                            <p class="mb-0">{{ __('main.how_nfc_works_description') }}</p>
                        </div>

                        {{-- How to Use NFC --}}
                        <div class="mb-4">
                            <h5 class="text-dark fw-semibold"><i class="fas fa-mobile-alt me-1 text-info"></i>
                                {{ __('main.how_to_use_nfc_title') }}</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <h6 class="text-success fw-bold">{{ __('main.read_nfc_title') }}:</h6>
                                    <ul class="ps-3">
                                        @foreach (__('main.read_nfc_points') as $point)
                                            <li>{{ $point }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <h6 class="text-info fw-bold">{{ __('main.write_nfc_title') }}:</h6>
                                    <ul class="ps-3">
                                        @foreach (__('main.write_nfc_points') as $point)
                                            <li>{{ $point }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>

                        {{-- Recommended Apps --}}
                        <div class="mb-4">
                            <h5 class="text-dark fw-semibold"><i class="fas fa-thumbs-up me-1 text-warning"></i>
                                {{ __('main.recommended_apps_title') }}</h5>
                            <p class="text-muted small mt-1">
                                <i class="fas fa-search me-1"></i>{{ __('main.recommended_apps_note') }}
                            </p>
                            <div class="row">
                                <div class="col-md-4 mb-2">
                                    <a href="https://play.google.com/store/apps/details?id=com.wakdev.wdnfc" target="_blank"
                                        class="btn btn-outline-success btn-sm w-100 d-flex align-items-center justify-content-center">
                                        <i class="fab fa-android me-2"></i> {{ __('main.app_android_nfc_tools') }}
                                    </a>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <a href="https://apps.apple.com/us/app/nfc-tools/id1252962749" target="_blank"
                                        class="btn btn-outline-primary btn-sm w-100 d-flex align-items-center justify-content-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            viewBox="0 0 24 24" fill="currentColor" class="me-2">
                                            <path
                                                d="M16.365 1.43c.053.64-.215 1.256-.6 1.743-.386.484-1.02.864-1.66.827-.07-.625.206-1.27.6-1.746.4-.48 1.08-.844 1.66-.824zM20.7 16.163c-.42.962-.925 1.91-1.622 2.754-.81.97-1.974 2.14-3.4 2.125-1.32-.013-1.737-.857-3.247-.85-1.508.006-1.977.847-3.296.835-1.426-.015-2.52-1.27-3.33-2.235C4.33 17.07 3.05 13.37 4.84 10.45c.924-1.51 2.57-2.47 4.347-2.495 1.36-.022 2.646.91 3.247.91.6 0 2.16-1.125 3.64-.96.62.026 2.36.25 3.48 1.88-3.02 1.585-2.52 5.765.147 6.38z" />
                                        </svg>
                                        {{ __('main.app_ios_nfc_tools') }}
                                    </a>
                                </div>
                            </div>
                        </div>

                        {{-- Creative Uses --}}
                        <div class="mb-2">
                            <h5 class="text-dark fw-semibold"><i class="fas fa-lightbulb me-1 text-primary"></i>
                                {{ __('main.creative_uses_title') }}</h5>
                            <ul class="ps-3">
                                @foreach (__('main.creative_uses_points') as $point)
                                    <li>{{ $point }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>




@endsection

@push('script')
@endpush
