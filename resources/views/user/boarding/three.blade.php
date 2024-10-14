@extends('frontend.layouts2.master')
@section('title') {{ $data['title'] ?? __('auth.sign_in') }} @endsection
@section('meta')
<meta property="og:title" content="Sign In | {{ $setting->site_name }}" />
<meta property="og:description" content="{{$setting->seo_meta_description}}" />
<meta property="og:image" content="{{ asset($setting->site_logo) }}" />
<meta name="description" content="{{$setting->seo_meta_description}}">
<meta name="keywords" content="{{$setting->seo_keywords}}">
@endsection
@push('style')
<style>
    .card_login_form {
        max-width: 28rem;
        margin: auto;
        border-radius: 12px;
        padding: 29px;
    }
    .card_login_form .header .title {
        color: #171923;
        font-size: 25px;
        font-weight: 800;
        font-family: 'Nunito Sans', sans-serif;
    }
    .step{
        width: 35px;
        height: 10px;
        margin: 0 3px;
        border-radius: 50px;
        background: #1818e64d;
        display: inline-flex;
    }
    .step.active{
        width: 110px;
        background: #28448e;
    }

</style>
@endpush

@section('content')
<div class="mb-5">
    <div class="container">
        <div class="step-div mt-5 d-flex justify-content-center">
            <div class="step">

            </div>
            <div class="step">

            </div>
            <div class="step">

            </div>
            <div class="step active">

            </div>
            <div class="step">

            </div>

        </div>

        <div class="card_login_form">
            <div class="header text-center mb-4">
                {{-- <div class="logo mb-4">
                    <img src="{{ asset($setting->site_logo) }}" alt="Hi Hello">
                </div> --}}
                <div class="mb-2 title">{{ __('main.share_with_a_card') }}</div>
                <div class="account">{{ __('main.hold_your_Wave_card_to_a_phone') }}</div>
            </div>
            <div class="mb-4">
                <div class="text-center mb-4">
                    <video autoplay loop playsinline width="100%" height="100%" muted>
                        <source src="{{ asset('assets/front/images/step_3.mp4') }}" type="video/mp4">
                    </video>
                </div>
                <div class="d-flex justify-content-between mt-5">
                    <a href="{{ route('user.onboarding.boarding2') }}" class="btn btn-outline-primary back-btn">
                        <i class="fa-solid fa-chevron-left"></i> {{ __('main.back') }}
                    </a>
                    {{-- <a href="{{route('user.onboarding.boarding2')}}" class=""><i class="fa-solid fa-chevron-left"></i>{{ __('main.back') }}</a> --}}
                    <a href="{{route('user.onboarding.boarding4')}}" class="btn continue-btn">{{ __('main.continue') }}</a>
                </div>
                {{-- <form action="" method="post">
                    @csrf

                </form> --}}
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
