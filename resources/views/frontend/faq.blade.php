@extends('frontend.layouts2.master')
@section('title')
    {{ $title ?? 'Venmeo.de' }}
@endsection

@section('meta')
    <meta property="og:title" content="{{ $seo->title ?? $og_title }}" />
    <meta property="og:description" content="{{ $seo->description ?? $og_description }}" />
    <meta property="og:image" content="{{ asset($seo->image ?? $og_image) }}" />
    <meta name="description" content="{{$seo->meta_description ?? $og_description}}">
    <meta name="keywords" content="{{$seo->keywords ?? $meta_keywords}}">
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
    <li class="breadcrumb-item">Faq</li>
@endsection
<!-- ======================= breadcrumb end  ============================ -->
<!-- ======================= faq start  ============================ -->
<div class="faq_section faq_design pt-5 pb-5">
    <div class="container">
        <div class="section-header">
            <h3 class="fw-bolder">
                General Questions
            </h3>
            <p>
                Answers to your most frequently asked questions about Wave.
            </p>
        </div>
        <div class="accordion accordion-flush" id="accordionFlushExample">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#flush-collapseOne_1" aria-expanded="false" aria-controls="flush-collapseOne_1">
                        Who is Hihello?
                    </button>
                </h2>
                <div id="flush-collapseOne_1" class="accordion-collapse collapse"
                    data-bs-parent="#accordionFlushExample">
                    <div class="accordion-body">
                        We're your partner for digital business cards, ensuring an unforgettable first impression. Our
                        goal is to transform paper business cards into exceptional digital identities.
                        Read more about Hihello.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#flush-collapseOne_2" aria-expanded="false" aria-controls="flush-collapseOne_2">
                        What services does Hihello provide?
                    </button>
                </h2>
                <div id="flush-collapseOne_2" class="accordion-collapse collapse"
                    data-bs-parent="#accordionFlushExample">
                    <div class="accordion-body">
                        Hihello is a company that provides digital business cards and NFC business cards to easily share
                        professional information with anyone, anytime. They service individuals, businesses, and
                        enterprise clients around the world.
                        Learn more about Hihello digital business card.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#flush-collapseOne_3" aria-expanded="false" aria-controls="flush-collapseOne_3">
                        Does the receiver need a digital business card to view my contact info?
                    </button>
                </h2>
                <div id="flush-collapseOne_3" class="accordion-collapse collapse"
                    data-bs-parent="#accordionFlushExample">
                    <div class="accordion-body">
                        Your new contact does not need a digital business card profile to receive your information. When
                        they tap your NFC card or scan the QR code your profile will appear on their device via a web
                        browser. No app is needed.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#flush-collapseOne_4" aria-expanded="false" aria-controls="flush-collapseOne_4">
                        Do I need a subscription to use a Wave digital business card?
                    </button>
                </h2>
                <div id="flush-collapseOne_4" class="accordion-collapse collapse"
                    data-bs-parent="#accordionFlushExample">
                    <div class="accordion-body">
                        Wave digital business cards are free to use! You can however purchase a NFC business card or
                        upgrade your account to a PRO or TEAMS subscription for added features.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#flush-collapseOne_5" aria-expanded="false" aria-controls="flush-collapseOne_5">
                        How do I connect my Wave NFC smart card?
                    </button>
                </h2>
                <div id="flush-collapseOne_5" class="accordion-collapse collapse"
                    data-bs-parent="#accordionFlushExample">
                    <div class="accordion-body">
                        Simply hold your Wave NFC smart card to your phone (enable NFC on your phone) or scan the QR
                        code on the back of the card to sign up or log in to your Wave profile. Once you do so your
                        profile will automatically link to that card.
                    </div>
                </div>
            </div>
        </div>

        <div class="section-header mt-5">
            <h3 class="fw-bolder">
                About Digital Business Cards
            </h3>
            <p>
                Learn more about the future of networking with digital business cards. Connect seamlessly, share your
                contact information instantly, and make a lasting impression in today’s digital age.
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
                    <div class="accordion-body">
                        A digital business card is an online version of a traditional business card. You can share your
                        contact details, social media profiles, and more with a simple tap or scan, making networking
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
                    <div class="accordion-body">
                        Digital business cards allow you to share your information instantly via NFC technology, QR
                        codes, or a simple link. Recipients don’t need an app to view your profile, making it accessible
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
                    <div class="accordion-body">
                        Digital business cards are eco-friendly, always up-to-date, and can store more information than
                        traditional cards. They also enable quick and easy sharing, allowing you to leave a lasting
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
                    <div class="accordion-body">
                        Yes, you can fully customize your digital business card with your preferred colors, logo, and
                        contact information. It can be updated in real-time without needing to reprint or distribute new
                        cards.
                    </div>
                </div>
            </div>
        </div>

    </div>
    {{-- <div class="container">
            <div class="section-header text-center pb-5">
                <h3 class="title mb-4">{{ __('messages.faq.faq') }}</h3>
                <h4 class="subheading">
                    {{ __('messages.faq.send_us_mail') }}
                </h4>
            </div>
            <div class="row align-items-center d-flex">
                <div class="col-lg-7 order-lg-2">
                    <div class="faq-list">
                        <div class="accordion accordion-flush" id="accordionFlushExample">
                            @foreach ($faqs as $key => $row)
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="heading_{{ $key }}">
                                    <button class="accordion-button {{ $key != 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#flush-collapse_{{ $key }}" aria-expanded="true"
                                        aria-controls="collapse_{{ $key }}">
                                        {{ $localLanguage == 'de' ? (!empty($row->title_de) ? $row->title_de : $row->title) :
                                        (!empty($row->title) ? $row->title : $row->title_de) }}
                                    </button>
                                </h2>
                                <div id="flush-collapse_{{ $key }}" class="accordion-collapse collapse {{ $key == 0 ? 'show' : '' }}"
                                    aria-labelledby="heading_{{ $key }}" data-bs-parent="#accordionFlushExample">
                                    <div class="accordion-body">
                                        <p>{{ $localLanguage == 'de' ? (!empty($row->body_de) ? $row->body_de : $row->body) :
                                         (!empty($row->body) ? $row->body : $row->body_de) }}</p>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 order-lg-1">
                    <div class="faq-img text-center text-lg-start">
                        <img src="{{ asset('assets/images/faq2.png')}}" class="img-fluid" alt="">
                    </div>
                </div>
            </div>
        </div> --}}
</div>
<!-- ======================= faq end  ============================ -->
@endsection

@push('script')
@endpush
