@extends('frontend.layouts2.master')
@section('title')
    {{ $data['title'] ?? __('auth.sign_in') }}
@endsection
@section('meta')
    <meta property="og:title" content="Sign In | {{ $setting->site_name }}" />
    <meta property="og:description" content="{{ $setting->seo_meta_description }}" />
    <meta property="og:image" content="{{ asset($setting->site_logo) }}" />
    <meta name="description" content="{{ $setting->seo_meta_description }}">
    <meta name="keywords" content="{{ $setting->seo_keywords }}">
@endsection
@push('style')
@endpush

@section('content')
    <div class="container">
        <div class="card_steps mt-5 mb-5">
            <div class="step-div pt-0 pt-sm-5 d-flex justify-content-center">
                <div class="step"></div>
                <div class="step active"></div>
                <div class="step"></div>
                <div class="step"></div>
                <div class="step"></div>
            </div>
            <div class="card_form">
                <div class="header text-center mb-4 pt-4">
                    {{-- <div class="logo mb-4">
                    <img src="{{ asset($setting->site_logo) }}" alt="Hi Hello">
                </div> --}}
                    <div class="title">{{ __('main.create_your_profile') }}</div>
                    <div class="account">{{ __('main.Enter_the_information_you_be_sharing_with_others') }}</div>
                </div>
                <div class="mb-4">
                    <form action="{{ route('user.onboarding.boarding.store-1') }}" id="onboarding" method="post">
                        @csrf
                        <div class="form-group mb-4">
                            <label for="job_title" class="form-label">{{ __('main.job_title') }}</label>
                            <input type="text" name="job_title" id="job_title"
                                value="{{ $card ? $card['job_title'] : '' }}" class="form-control">
                        </div>

                        <div class="form-group mb-4">
                            <label for="company" class="form-label">{{ __('main.company') }}</label>
                            <input type="text" name="company" id="company" value="{{ $card ? $card['company'] : '' }}"
                                class="form-control">
                        </div>

                        <div class="form-group mb-4">
                            <label for="location" class="form-label">{{ __('main.location') }}</label>
                            <input type="text" name="location" id="location"
                                value="{{ $card ? $card['location'] : '' }}" class="form-control">
                        </div>


                        <div class="d-flex justify-content-between mt-5">
                            <a href="{{ route('user.onboarding.boarding') }}"
                                class="btn btn-light d-flex align-items-center justify-content-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-chevron-left">
                                    <path d="m15 18-6-6 6-6" />
                                </svg>
                                <span>{{ __('main.back') }}</span>
                            </a>
                            <button type="submit"
                                class="btn continue-btn d-flex align-items-center justify-content-center">
                                <span id="continueButton">{{ __('main.continue') }}</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-chevron-right">
                                    <path d="m9 18 6-6-6-6" />
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('script')
    <script>
        $(document).ready(function() {
            const $form = $("#onboarding"); // Replace with your form's ID
            const $submitButton = $("#continueButton");

            $form.on("submit", function() {
                $submitButton.html(`
        <span aria-live="polite">
            <span class="spinner-border spinner-border-sm text-white" role="status" aria-hidden="false"></span>
            Loading...
        </span>
    `);
                $submitButton.prop("disabled", true);
            });
        });
    </script>
@endpush
