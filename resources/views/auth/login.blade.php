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
    <div class="login_page my-5">
        <div class="container">
            <div class="login_form">
                <div class="header text-center mb-4">
                    <div class="logo mb-4 d-none">
                        <img src="{{ asset($setting->site_logo) }}" class="img-fluid" alt="Taponlink" style="height: 80px;">
                    </div>
                    <div class="mb-2 title">{{ __('main.Log_in_to_your_account') }}</div>
                    <div class="account">{{ __('main.Dont_have_an_account?') }} <a href="{{ route('register') }}"
                            class="text-primary">{{ __('main.Sign_up') }}</a></div>
                </div>
                <div class="">
                    <form action="{{ route('login') }}" method="post">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="email" class="form-label">{{ __('main.Enter_your_email') }}</label>
                            <input type="email" name="email" id="email" class="form-control" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="password" class="form-label">{{ __('main.Password') }}</label>
                            <div class="input-group position-relative">
                                <input type="password" name="password" id="password-field" class="form-control rounded-end" required>
                                <button type="button" class="bg-white border-0 position-absolute input-group-text fa fa-fw fa-eye toggle-password" toggle="#password-field">
                                </button>
                            </div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="">
                                <div class="form-check">
                                    <input class="form-check-input shadow-none" type="checkbox" name="remember"
                                        value="1" id="remember">
                                    <label class="form-check-label" for="remember">
                                        {{ __('main.remember_me') }}
                                    </label>
                                </div>
                            </div>
                            <div class="">
                                <a href="{{ route('password.request') }}"
                                    class="text-primary forget_pass">{{ __('main.forgot_password') }}</a>
                            </div>
                        </div>
                        {{-- @if ($setting->google_recaptcha3 == '1')
                            <div class="mb-4">
                                <div class="g-recaptcha" data-sitekey="{{ $setting->recaptcha_site_key }}">
                                </div>
                                @if ($errors->has('g-recaptcha-response'))
                                    <span class="text-danger text-left">{{ $errors->first('g-recaptcha-response') }}</span>
                                @endif
                            </div>
                        @endif --}}
                        @if ($setting->google_recaptcha3 == '1')
                        <div>
                            <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response">
                        </div>
                        @endif
                        <div class="" id="loading_btn">
                            <button type="submit" class="w-100 btn btn-primary">{{ __('main.Submit') }}</button>
                        </div>
                    </form>
                </div>
                @if ($setting->login_with_google == '1' || $setting->login_with_facebook == '1')
                    <div class="divider mb-3 mt-3">
                        <hr aria-orientation="horizontal" class="chakra-divider">
                        <span>{{ __('main.or_continue_with') }}</span>
                        <hr aria-orientation="horizontal" class="chakra-divider">
                    </div>
                @endif
                <div class="social_login mb-4">
                    <div class="row g-2">
                        @if ($setting->login_with_google == 1)
                            <div class="col-12">
                                <div class="social_provider position-relative overflow-hidden">
                                    <div class="icon">
                                        <a href="{{ route('provider.login', 'google') }}" class="stretched-link">
                                            <img src="{{ asset('assets/front/images/icons/google.svg') }}" class="me-2"
                                                width="22" alt="Google">
                                            <span>{{ __('main.login_with_google') }}</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if ($setting->login_with_facebook == 1)
                            <div class="col-12">
                                <div class="social_provider position-relative overflow-hidden">
                                    <div class="icon">
                                        <a href="{{ route('provider.login', 'facebook') }}" class="stretched-link">
                                            <img src="{{ asset('assets/front/images/icons/facebook.svg') }}" width="22"
                                                alt="facebook">
                                            <span>{{ __('main.login_with_facebook') }}</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endif
                        {{-- <div class="col-3">
                        <div class="social_provider position-relative overflow-hidden">
                            <div class="icon">
                                <a href="{{ route('provider.login', 'facebook') }}" class="stretched-link">
                                    <img src="{{ asset('assets/front/images/icons/facebook.svg') }}" width="22" alt="facebook">
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="social_provider position-relative overflow-hidden">
                            <div class="icon">
                                <a href="{{ route('provider.login', 'apple') }}" class="stretched-link">
                                    <img src="{{ asset('assets/front/images/icons/apple.svg') }}" width="22" alt="apple">
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="social_provider position-relative overflow-hidden">
                            <div class="icon">
                                <a href="{{ route('provider.login', 'microsoft') }}" class="stretched-link">
                                    <img src="{{ asset('assets/front/images/icons/microsoft.svg') }}" width="22" alt="microsoft">
                                </a>
                            </div>
                        </div>
                    </div> --}}
                    </div>
                </div>
                <div class="footer text-center mb-4">
                    <p>{{ __('main.Having_trouble_logging_in?') }}</p>
                    <a href="{{ route('frontend.contact') }}">{{ __('main.contactus') }}</a>
                </div>
                <div class="agree_terms text-center">
                    <p class="m-0">
                        {{ __('main.By proceeding, you confirm that you have reviewed, comprehended, and accepted our terms and conditions.') }}
                    </p>
                </div>



            </div>
        </div>
    </div>

@endsection
@push('script')
    {{-- <script src="https://www.google.com/recaptcha/api.js" async defer></script> --}}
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
    @if ($setting->google_recaptcha3 == '1')
    <script src="https://www.google.com/recaptcha/api.js?render={{$setting->recaptcha_site_key}}"></script>
    <script>
        grecaptcha.ready(function() {
            console.log("reCAPTCHA is ready");
            grecaptcha.execute('{{$setting->recaptcha_site_key}}', { action: 'submit' }).then(function(token) {
                document.getElementById('g-recaptcha-response').value = token;
            }).catch(function(error) {
                console.error("reCAPTCHA execution error:", error);
            });
        });
    </script>
    @endif
@endpush
