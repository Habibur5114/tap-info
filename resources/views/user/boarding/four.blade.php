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
                <div class="step"></div>
                <div class="step"></div>
                <div class="step"></div>
                <div class="step active"></div>
            </div>
            <div class="card_form">
                <div class="header text-center mb-4 pt-4">
                    {{-- <div class="logo mb-4">
                    <img src="{{ asset($setting->site_logo) }}" alt="Hi Hello">
                </div> --}}
                    <div class="title">{{ __('main.share_with_a_card') }}</div>
                    <div class="account">{{ __('main.your_profile_has_a_qr') }}</div>
                </div>
                <div class="mb-4">
                    <form action="{{ route('user.onboarding.boarding.storeAll') }}" method="post">
                        @csrf
                        <div class="text-center mb-4">
                            <video autoplay loop playsinline width="100%" height="100%" muted>
                                <source src="{{ asset('assets/front/images/step_4.mp4') }}?v=1" type="video/mp4">
                            </video>
                        </div>
                        <div class="d-flex justify-content-between mt-5">
                            <a href="{{ route('user.onboarding.boarding3') }}"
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
        // password show hide
        $(".toggle-password").click(function() {
            $(this).toggleClass("fa-eye fa-eye-slash");
            var input = $($(this).attr("toggle"));
            if (input.attr("type") === "password") {
                input.attr("type", "text");
            } else {
                input.attr("type", "password");
            }
        });
    </script>
    <script>
        $(document).ready(function() {
            const $continueButton = $("#continueButton");

            $continueButton.on("click", function() {
                // Update the button content with a spinner
                $continueButton.html(`
                <span aria-live="polite">
                    <span class="spinner-border spinner-border-sm text-white" role="status" aria-hidden="true"></span>
                    Loading...
                </span>
            `);
            });
        });
    </script>
@endpush
