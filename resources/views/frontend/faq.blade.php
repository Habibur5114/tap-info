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
    $localLanguage = Session::get('languageName');
@endphp
@section('content')
    <!-- ======================= breadcrumb start  ============================ -->
@section('breadcrumb')
    <li class="breadcrumb-item">{{ __('main.faq') }}</li>
@endsection
<!-- ======================= breadcrumb end  ============================ -->
<!-- ======================= faq start  ============================ -->
<div class="faq_section faq_design pt-5 pb-5">
    <div class="container">
        <div class="row d-flex justify-content-center">
            <div class="col-xl-9">
                <div class="section-header mb-4">
                    <h3 class="fw-bolder fs-5">
                        {{ __('main.general_questions') }}
                    </h3>
                    <p class="fs-6">
                        {{ __('main.answers_to_your_most_frequently_asked_questions_about_wave') }}
                    </p>
                </div>
                <div class="accordion accordion-flush mb-5" id="accordionFlushExample">
                    @foreach ($faqs as $key => $row)
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading_{{ $key }}">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#flush-collapse_{{ $key }}" aria-expanded="false"
                                    aria-controls="flush-collapse_{{ $key }}">
                                    {{ $row->title }}
                                </button>
                            </h2>
                            <div id="flush-collapse_{{ $key }}" class="accordion-collapse collapse"
                                data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body pt-0 ps-0 pe-0">
                                    {{ $row->body }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="section-header mb-4">
                    <h3 class="fw-bolder fs-5">
                        {{ __('main.about_digital_business_cards') }}
                    </h3>
                    <p class="fs-6">
                        {{ __('main.about_faq_section') }}
                    </p>
                </div>
                <div class="accordion accordion-flush" id="accordionFlushExampleAbout">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#flush-collapseAboutOne" aria-expanded="false"
                                aria-controls="flush-collapseAboutOne">
                                What is a Digital Business Card?
                            </button>
                        </h2>
                        <div id="flush-collapseAboutOne" class="accordion-collapse collapse"
                            data-bs-parent="#accordionFlushExampleAbout">
                            <div class="accordion-body pt-0 ps-0 pe-0">
                                A digital business card is an online version of a traditional business card. You can
                                share your
                                contact details, social media profiles, and more with a simple tap or scan, making
                                networking
                                easier and more sustainable.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#flush-collapseAboutTwo" aria-expanded="false"
                                aria-controls="flush-collapseAboutTwo">
                                How Does a Digital Business Card Work?
                            </button>
                        </h2>
                        <div id="flush-collapseAboutTwo" class="accordion-collapse collapse"
                            data-bs-parent="#accordionFlushExampleAbout">
                            <div class="accordion-body pt-0 ps-0 pe-0">
                                Digital business cards allow you to share your information instantly via NFC technology,
                                QR
                                codes, or a simple link. Recipients don’t need an app to view your profile, making it
                                accessible
                                to anyone with a smartphone.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#flush-collapseAboutThree" aria-expanded="false"
                                aria-controls="flush-collapseAboutThree">
                                Why Should I Use a Digital Business Card?
                            </button>
                        </h2>
                        <div id="flush-collapseAboutThree" class="accordion-collapse collapse"
                            data-bs-parent="#accordionFlushExampleAbout">
                            <div class="accordion-body pt-0 ps-0 pe-0">
                                Digital business cards are eco-friendly, always up-to-date, and can store more
                                information than
                                traditional cards. They also enable quick and easy sharing, allowing you to leave a
                                lasting
                                digital impression.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#flush-collapseAboutFour" aria-expanded="false"
                                aria-controls="flush-collapseAboutFour">
                                Can I Customize My Digital Business Card?
                            </button>
                        </h2>
                        <div id="flush-collapseAboutFour" class="accordion-collapse collapse"
                            data-bs-parent="#accordionFlushExampleAbout">
                            <div class="accordion-body pt-0 ps-0 pe-0">
                                Yes, you can fully customize your digital business card with your preferred colors,
                                logo, and
                                contact information. It can be updated in real-time without needing to reprint or
                                distribute new
                                cards.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>




    </div>
</div>
<!-- ======================= faq end  ============================ -->
@endsection

@push('script')
@endpush
