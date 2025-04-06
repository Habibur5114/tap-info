@extends('frontend.layouts2.master')
@section('title')
{{ $title ?? 'hihello' }}
@endsection

@section('meta')
<meta property="og:title" content="{{$row->meta_title ?? $og_title}}" />
<meta property="og:description" content="{{$row->meta_description ?? $og_description}}" />
<meta property="og:image" content="{{asset($og_image)}}" />
<meta name="description" content="{{$row->meta_description ?? $og_description}}">
<meta name="keywords" content="{{$row->meta_keywords ?? $meta_keywords}}">
@endsection

@section('content')
<div class="login_page">
    <div class="container">
        <div class="login_form">
            <div class="header text-center mb-4">
                <div class="logo mb-4">
                    <img src="{{ asset('assets/front/images/logo2.png') }}" alt="Hi Hello">
                </div>
                <div class="mb-4 title">Create an account to get started!</div>
                <div class="account">Already have an account?<a href="{{ route('login') }}" class="text-primary"> Log in</a>
                </div>
            </div>
            <div class="mb-4">
                @csrf
                <form action="#" method="post">
                    <div class="form-group mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group position-relative">
                            <input type="password" name="password" id="password-field" class="form-control" required>
                            <button type="button" class="bg-white border-0 position-absolute input-group-text fa fa-fw fa-eye toggle-password" toggle="#password-field"></button>
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label for="verify_password" class="form-label">Verify password</label>
                        <div class="input-group position-relative">
                            <input type="password" name="verify_password" id="verify_password-field" class="form-control" required>
                            <button type="button" class="bg-white border-0 position-absolute input-group-text fa fa-fw fa-eye toggle-password" toggle="#verify_password-field"></button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input shadow-none" type="checkbox" value="" id="agree">
                            <label class="form-check-label" for="agree">
                                I agree to the <a href="#" class="text-primary">Terms of Service</a> and <a href="#" class="text-primary">Acceptable Use Policy.</a>
                            </label>
                        </div>
                    </div>
                    <div class="">
                        <button type="submit" class="w-100 btn btn-primary">Create Account</button>
                    </div>
                </form>
            </div>
            <div class="divider mb-3">
                <hr aria-orientation="horizontal" class="chakra-divider">
                <span>or continue with</span>
                <hr aria-orientation="horizontal" class="chakra-divider">
            </div>
            <div class="social_login mb-4">
                <div class="row g-2">
                    <div class="col-sm-6">
                        <div class="social_provider d-flex align-items-center position-relative overflow-hidden">
                            <div class="icon me-2">
                                <a href="#" class="stretched-link">
                                    <img src="{{ asset('assets/front/images/icons/google.svg') }}" width="20" alt="Google">
                                </a>
                            </div>
                            <div class="social_name">Sign in with Google</div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="social_provider d-flex align-items-center position-relative overflow-hidden">
                            <div class="icon me-2">
                                <a href="#" class="stretched-link">
                                    <img src="{{ asset('assets/front/images/icons/facebook.svg') }}" width="20" alt="facebook">
                                </a>
                            </div>
                            <div class="social_name">Sign in with Facebook</div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="social_provider d-flex align-items-center position-relative overflow-hidden">
                            <div class="icon me-2">
                                <a href="#" class="stretched-link">
                                    <img src="{{ asset('assets/front/images/icons/apple.svg') }}" width="20" alt="apple">
                                </a>
                            </div>
                            <div class="social_name">Sign in with Apple</div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="social_provider d-flex align-items-center position-relative overflow-hidden">
                            <div class="icon me-2">
                                <a href="#" class="stretched-link">
                                    <img src="{{ asset('assets/front/images/icons/microsoft.svg') }}" width="20" alt="microsoft">
                                </a>
                            </div>
                            <div class="social_name">Sign in with Microsoft</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center mt-3">
                <a href="{{ route('home') }}" class="d-flex align-items-center justify-content-center" style="color:#7239d6;">
                    <svg  xmlns="http://www.w3.org/2000/svg"  width="22"  height="22"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="1.5"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-arrow-narrow-left"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l14 0" /><path d="M5 12l4 4" /><path d="M5 12l4 -4" /></svg>
                    <span>Back Home</span>
                </a>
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
@endpush
