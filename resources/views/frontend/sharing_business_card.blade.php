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

    </style>
@endpush
@php
    $lang = checkFrontLanguageSession() ?? geDefaultLanguage()->iso_code;
@endphp
@section('content')
    <!-- ======================= breadcrumb start  ============================ -->
@section('breadcrumb')
    <li class="breadcrumb-item">{{ __('main.sharing_business_card') }}</li>
@endsection
<!-- ======================= breadcrumb end  ============================ -->

<!-- ======================= pricing start  ============================ -->
<div class="sharing-card-content">
    <div class="container">
        <div class="py-5 text-center">
            <h1 class="fs-6 fw-semibold mb-3 text-uppercase text-primary lh-sm">{{ $row->meta_title }}</h1>
            <h2 class="fs-3 fs-lg-1 mb-3  fw-bold lh-sm">{{ $row->title }}</h2>
            <p class="fs-6 text-muted">{{ $row->meta_description }}</p>
        </div>

        @if (!empty($row->body))
            <div>
                {!! nl2br($row->body) !!}
            </div>
        @endif
    </div>
</div>


<div class="our_partner pt-5 pb-5">
    <div class="container">
        <div class="row">
            <div class="heading text-center pb-5">
                <svg xmlns="http://www.w3.org/2000/svg" width="70" height="70" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"
                    class="icon icon-tabler icons-tabler-outline icon-tabler-share">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M6 12m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />
                    <path d="M18 6m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />
                    <path d="M18 18m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />
                    <path d="M8.7 10.7l6.6 -3.4" />
                    <path d="M8.7 13.3l6.6 3.4" />
                </svg>
                <h3 class="fs-3 fs-lg-2 fw-bold">{{ __('main.how_to_share_your_digital_business_card') }}</h3>
            </div>
            <div class="row d-flex justify-content-center gy-4">
                <div class="col-md-6 col-xl-4">
                    <div class="card border-0 bg-transparent">
                        <div class="text-center mb-2">
                            <img src="{{ asset('assets/front/images/icons/1.svg') }}" alt="" width="50"
                                class="img-fluid">
                        </div>
                        <div class="fs-6 fs-lg-5 text-center">
                            <p>Swipe up on the card you want to share</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4">
                    <div class="card border-0 bg-transparent">
                        <div class="text-center mb-2">
                            <img src="{{ asset('assets/front/images/icons/2.svg') }}" alt="" width="50"
                                class="img-fluid">
                        </div>
                        <div class="fs-6 fs-lg-5 text-center">
                            <p>Ask your new contact to aim their camera at your Taponlink code</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4">
                    <div class="card border-0 bg-transparent">
                        <div class="text-center mb-2">
                            <img src="{{ asset('assets/front/images/icons/3.svg') }}" alt="" width="50"
                                class="img-fluid">
                        </div>
                        <div class="fs-6 fs-lg-5 text-center">
                            <p>OR send them the link to your card</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4">
                    <div class="card border-0 bg-transparent">
                        <div class="text-center mb-2">
                            <img src="{{ asset('assets/front/images/icons/4.svg') }}" alt="" width="50"
                                class="img-fluid">
                        </div>
                        <div class="fs-6 fs-lg-5 text-center">
                            <p>It’s as easy as that—your card has been shared!</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



@if ($faqs && count($faqs) > 0)
    <div class="faq_section pt-5 pb-5">
        <div class="container">
            <div class="row gy-4 gy-xl-0 d-flex justify-content-center">
                <div class="col-xl-9 position-relative">
                    <div class="heading_sec mb-5 text-center">
                        <h3 class="m-0">{{ __('main.frequently_asked_questions') }}</h3>
                    </div>
                    <div class="accordion accordion-flush" id="accordionFlushExample">
                        @foreach ($faqs as $key => $faq)
                            <div class="accordion-item">
                                <h2 class="accordion-header ">
                                    <button style="padding:20px 10px;" class="accordion-button collapsed" type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#flush-collapseOne{{ $key }}" aria-expanded="false"
                                        aria-controls="flush-collapseOne{{ $key }}">
                                        {{ $faq->title }}
                                    </button>
                                </h2>
                                <div id="flush-collapseOne{{ $key }}" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionFlushExample">
                                    <div class="accordion-body">{!! nl2br($faq->body) !!}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif


<!-- ======================= pricing end  ============================ -->
@endsection

@push('script')
<script></script>
@endpush
