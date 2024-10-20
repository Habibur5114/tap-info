@extends('frontend.layouts2.master')

@section('title')
    {{ $title ?? 'Taponlink' }}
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
    $lang = checkFrontLanguageSession() ?? geDefaultLanguage()->iso_code;
@endphp
@section('content')
    <!-- ======================= breadcrumb start  ============================ -->
@section('breadcrumb')
    <li class="breadcrumb-item">{{ __('main.sharing_business_card') }}</li>
@endsection
<!-- ======================= breadcrumb end  ============================ -->

<!-- ======================= pricing start  ============================ -->
<div class="sharing-card-content pt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="mt-2">
                    <p class="above-title text-start">Connect with your customerS, anytime, anywhere</p>
                    <h2 class="heading-92 text-start">The Digital Business Card</h2>
                    <p class="sub-heading text-start">platform that helps you
                        stand out. <br> look good.
                    </p>
                    <p class="subheading---esig text-start">Create, customize, and share digital business cards with HiHello, the
                        most trusted digital branding platform.</p>
                </div>
                <div class=" pb-3">
                    <button class="btn btn-lg btn-primary px-5">
                        {{__('main.create_card')}}
                    </button>
                </div>
            </div>
            <div class="col-md-6">
                <div class="text-center">
                    <img src="{{ asset('assets/front/images/sharing-banner.png') }}" class="img-fluid" alt="" width="300">
                </div>
            </div>
        </div>
    </div>
</div>
<div class="our_partner pt-5 pb-8 bg-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-7 text-center">
                <img src="{{ asset('assets/front/images/share-sec1.jpg') }}" class="img-fluid" alt="">
            </div>
            <div class="col-md-5 text-start">
                <h1>Share your card with anyone.</h1>
                <p class="heading-5-0">
                    You can share your digital business card with anyone, even if they don’t have the app. We’ll even
                    send you a reminder for you to follow up, so you’ll never let a new connection slip away.
                    There are several ways to share your HiHello card, including a QR code, email, text, WhatsApp,
                    social media, copy link, NFC tag, Apple Watch app, iMessage app, and AirDrop.
                    You can also share your digital business card using HiHello’s customizable virtual backgrounds and
                    professional email signatures.
                </p>
            </div>
        </div>
    </div>
</div>

<div class="pt-5 pb-8 mt-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-5 text-start">
                <h1>Share your card with anyone.</h1>
                <p class="heading-5-0">
                    Easily share your digital business card with anyone with your unique HiHello QR code. You can even
                    print your code on flyers, newsletters, or a billboard; when scanned, it will always link to your
                    digital business card.
                </p>
            </div>
            <div class="col-md-7 text-center">
                <img src="{{ asset('assets/front/images/sharing-Digital-Business-Card_QR-Code-p-500.webp') }}"
                    alt="" class="img-fluid">
            </div>
        </div>
    </div>
</div>

<div class="our_partner pt-5 pb-8 mt-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-7 text-center">
                <img src="{{ asset('assets/front/images/sharing-Digital-Business-Card_email-text.webp') }}"
                    alt="" class="img-fluid">
            </div>
            <div class="col-md-5 text-start">
                <h1>Text or email your digital business card.</h1>
                <p class="heading-5-0">
                    You can text or email your digital business card from within the HiHello app. Either enter in an
                    email or phone number—or choose someone from your phone’s address book—and send your digital
                    business card with a tap!
                </p>
            </div>
        </div>
    </div>
</div>
<div class="pt-5 pb-8 mt-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-5 text-start">
                <h1>Send your card's link.</h1>
                <p class="heading-5-0">
                    Want to share your card with someone, but they’re not around to scan your HiHello code? Easily send
                    the link to your card via email, SMS, Slack, and more.
                </p>
            </div>
            <div class="col-md-7 text-center">
                <img src="{{ asset('assets/front/images/sharing_work_card_iphone-p-500.webp') }}" alt=""
                    width="300" class="img-fluid">
            </div>
        </div>
    </div>
</div>
<div class="our_partner pt-5 pb-8 mt-5">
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
                <h3>{{__('main.how_to_share_your_digital_business_card')}}</h3>
            </div>
           <div class="row d-flex justify-content-center gy-3">
                <div class="col-4">
                    <div class="card border-0 bg-transparent">
                        <div class="text-center mb-2">
                            <img src="{{asset('assets/front/images/icons/1.svg')}}" alt="" width="50" class="img-fluid">
                        </div>
                        <div class="fs-5 text-center">
                            <p>Swipe up on the card you want to share</p>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="card border-0 bg-transparent">
                        <div class="text-center mb-2">
                            <img src="{{asset('assets/front/images/icons/2.svg')}}" alt="" width="50" class="img-fluid">
                        </div>
                        <div class="fs-5 text-center">
                            <p>Ask your new contact to aim their camera at your Taponlink code</p>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="card border-0 bg-transparent">
                        <div class="text-center mb-2">
                            <img src="{{asset('assets/front/images/icons/3.svg')}}" alt="" width="50" class="img-fluid">
                        </div>
                        <div class="fs-5 text-center">
                            <p>OR send them the link to your card</p>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="card border-0 bg-transparent">
                        <div class="text-center mb-2">
                            <img src="{{asset('assets/front/images/icons/4.svg')}}" alt="" width="50" class="img-fluid">
                        </div>
                        <div class="fs-5 text-center">
                            <p>It’s as easy as that—your card has been shared!</p>
                        </div>
                    </div>
                </div>
           </div>
        </div>
    </div>
</div>
<div>
    <div class="our_partner pt-5 pb-8 bg-primary">
        <div class="container">
            <div class="heading text-center pb-5">
                <h3 class="text-white">{{__('main.see_what_it_like_to_receive_a_taponlink_card')}}</h3>
            </div>
            <div class="text-center">
                <img src="{{asset('assets/front/images/qr_code.webp')}}" class="img-fluid" alt="" style="max-width: 150px">
            </div>
        </div>
    </div>
</div>
@if($faqs  && count($faqs)>0)
<div class="faq_section pt-8 pb-5">
    <div class="container">
        <div class="row gy-4 gy-xl-0 d-flex justify-content-center">
            <div class="col-xl-9 position-relative">
                <div class="heading_sec mb-5 text-center">
                    <h3>{{__('main.frequently_asked_questions')}}</h3>
                </div>
                <div class="accordion accordion-flush" id="accordionFlushExample">
                    @foreach ($faqs as $key => $faq )

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne{{ $key }}" aria-expanded="false" aria-controls="flush-collapseOne{{ $key }}">
                                {{ $faq->title }}
                            </button>
                        </h2>
                        <div id="flush-collapseOne{{ $key }}" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                            <div class="accordion-body">{{ $faq->body }}</div>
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
