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
                <div class="mb-4 title">Log in to your account</div>
                <div class="account">Don't have an account? <a href="{{ route('register') }}" class="text-primary">Sign up</a></div>
            </div>
            <div class="mb-4">
                <form action="#" method="post">
                    <div class="form-group mb-3">
                        <label for="email" class="form-label">Enter your email</label>
                        <input type="email" name="email" id="email" class="form-control" required>
                    </div>
                    <div class="">
                        <button type="submit" class="w-100 btn btn-primary">Submit</button>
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
            <div class="footer text-center mb-4">
                <p>Having trouble logging in?</p>
                <a href="#">Contact Us</a>
            </div>
            <div class="agree_terms text-center">
                <p class="m-0">By continuing, you acknowledge that you have read, understood, and agree to our terms
                    and conditions.</p>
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
