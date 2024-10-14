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
            <div class="step active">

            </div>
            <div class="step">

            </div>
            <div class="step">

            </div>
            <div class="step">

            </div>

        </div>
        <div class="card_login_form">
            <div class="header text-center mb-4">
                {{-- <div class="logo mb-4">
                    <img src="{{ asset($setting->site_logo) }}" alt="Hi Hello">
                </div> --}}
                <div class="mb-2 title">{{ __('main.create_your_profile') }}</div>
                <div class="account">{{ __('main.Enter_the_information_you_be_sharing_with_others') }}</div>
            </div>
            <div class="mb-4">
                <form action="{{route('user.onboarding.boarding.store-1')}}" method="post">
                    @csrf
                    <div class="form-group mb-4">
                        <label for="job_title" class="form-label">{{ __('main.job_title') }}</label>
                        <input type="text" name="job_title" id="job_title" value="{{ $card ? $card['job_title'] : '' }}" class="form-control">
                    </div>

                    <div class="form-group mb-4">
                        <label for="company" class="form-label">{{ __('main.company') }}</label>
                        <input type="text" name="company" id="company" value="{{ $card ? $card['company'] : '' }}" class="form-control">
                    </div>

                    <div class="form-group mb-4">
                        <label for="location" class="form-label">{{ __('main.location') }}</label>
                        <input type="text" name="location" id="location" value="{{ $card ? $card['location'] : '' }}" class="form-control">
                    </div>


                    <div class="d-flex justify-content-between mt-5">
                        <a href="{{route('user.onboarding.boarding')}}" class="btn btn-outline-primary back-btn">{{ __('main.back') }}</a>
                        <button type="submit" class="btn continue-btn">{{ __('main.continue') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
@push('script')
<script>
</script>
@endpush
