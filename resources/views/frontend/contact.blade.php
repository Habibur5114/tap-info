@extends('frontend.layouts2.master')
@section('title')
    {{ $title ?? 'Taponlink' }}
@endsection

@section('meta')
    <meta property="og:title" content="{{ $seo->title ?? $og_title }}" />
    <meta property="og:description" content="{{ $seo->description ?? $og_description }}" />
    <meta property="og:image" content="{{ asset($seo->image ?? $og_image) }}" />
    <meta name="description" content="{{ $seo->meta_description ?? $og_description }}">
    <meta name="keywords" content="{{ $seo->keywords ?? $meta_keywords }}">
@endsection

@push('style')
    <style>
        iframe {
            width: 100% !important;
            height: 350px !important;
        }
    </style>
@endpush

@section('content')
    <!-- ======================= breadcrumb start  ============================ -->
@section('breadcrumb')
    <li class="breadcrumb-item">{{ __('main.contact') }}</li>
@endsection
<!-- ======================= breadcrumb end  ============================ -->

<!-- ======================= contact start  ============================ -->
<div class="contact-section pt-5 pb-5">
    <div class="container">
        <div class="row mb-5 gy-5 gy-lg-0">
            <div class="col-lg-5">
                <div class="contact-info p-sm-0 p-md-3 p-lg-3 px-lg-5">
                    <div class="row">
                        @if ($setting->address)
                            <div class="col-12">
                                <div class="d-flex flex-row mb-3">
                                    <div>
                                        <div class="icon pe-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="icon icon-tabler icons-tabler-outline icon-tabler-map-pin">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M9 11a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" />
                                                <path
                                                    d="M17.657 16.657l-4.243 4.243a2 2 0 0 1 -2.827 0l-4.244 -4.243a8 8 0 1 1 11.314 0z" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="align-self-start justify-content-start">
                                        <h5 class="mb-1">{{ __('main.address') }}</h5>
                                        <address>{!! nl2br(e($setting->address ?? '')) !!}</address>
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if ($setting->phone_no)
                            <div class="col-md-6 col-lg-12">
                                <div class="d-flex flex-row mb-3">
                                    <div>
                                        <div class="icon pe-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="icon icon-tabler icons-tabler-outline icon-tabler-phone-call">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path
                                                    d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2" />
                                                <path d="M15 7a2 2 0 0 1 2 2" />
                                                <path d="M15 3a6 6 0 0 1 6 6" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div>
                                        <h5 class="mb-1">{{ __('main.phone') }}</h5>
                                        <p class="mb-0">
                                            <a href="tel:{{ $setting->phone_no ?? '' }}" class="link-body">{{ $setting->phone_no ?? '' }}</a>
                                        </p>
                                        <p class="mb-0">
                                            <a href="tel:{{ $setting->phone_no2 ?? '' }}" class="link-body">{{ $setting->phone_no2 ?? '' }}</a>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if ($setting->email)
                            <div class="col-md-6 col-lg-12">
                                <div class="d-flex flex-row">
                                    <div>
                                        <div class="icon pe-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="icon icon-tabler icons-tabler-outline icon-tabler-mail-opened">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M3 9l9 6l9 -6l-9 -6l-9 6" />
                                                <path d="M21 9v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10" />
                                                <path d="M3 19l6 -6" />
                                                <path d="M15 13l6 6" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div>
                                        <h5 class="mb-1">{{ __('main.email') }}</h5>
                                        <p class="mb-0">
                                            <a href="mailto:{{ $setting->email ?? '' }}"
                                                class="link-body">{{ $setting->email ?? '' }}</a>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>




                </div>
            </div>
            <div class="col-lg-7">
                <div class="contact-form ">
                    <div class="mb-5">
                        <h1>{{ __('main.leave_message') }}</h1>
                        <h5>{{ __('main.reach_out_us') }}</h5>
                    </div>
                    <form action="{{ route('frontend.contact-form.submit') }}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="first_name" class="form-label">{{ __('main.first_name') }} <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="first_name" autofocus id="first_name"
                                        value="{{ old('first_name') }}" class="form-control" required
                                        placeholder="{{ __('main.first_name') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="last_name" class="form-label">{{ __('main.last_name') }} <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="last_name" id="last_name" class="form-control" required
                                        placeholder="{{ __('main.last_name') }}" value="{{ old('last_name') }}">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="email" class="form-label">{{ __('main.email') }} <span
                                            class="text-danger">*</span></label>
                                    <input type="email" name="email" id="email" class="form-control"
                                        required placeholder="{{ __('main.email') }}" value="{{ old('email') }}">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="message" class="form-label">{{ __('main.message') }} <span
                                            class="text-danger">*</span></label>
                                    <textarea name="message" id="message" class="form-control"
                                        placeholder="{{ __('messages.placeholder.your_message') }}" cols="30" rows="5">{{ old('message') }}</textarea>
                                </div>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary px-4">
                                    {{ __('main.submit') }}
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="icon icon-tabler icons-tabler-outline icon-tabler-send">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M10 14l11 -11" />
                                        <path
                                            d="M21 3l-6.5 18a.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a.55 .55 0 0 1 0 -1l18 -6.5" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Hidden reCAPTCHA Field -->
                        @if ($setting->google_recaptcha3 == '1')
                        <div>
                            <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response">
                        </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>

        <div class="map">
            @if (!empty($setting->map_link))
                {!! $setting->map_link !!}
            @else
            @endif
        </div>
    </div>
</div>
<!-- ======================= contact end  ============================ -->
@endsection
@push('script')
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
