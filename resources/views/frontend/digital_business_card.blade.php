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
    <li class="breadcrumb-item">{{ __('main.digital_business_cards') }}</li>
@endsection
<!-- ======================= breadcrumb end  ============================ -->

<!-- ======================= pricing start  ============================ -->
<div class="digital-card-table-content pt-5">
    <div class="">
        <div class="mt-5">
            <p class="above-title">Connect with your customerS, anytime, anywhere</p>
            <h2 class="heading-92">The Digital Business Card</h2>
            <p class="sub-heading">platform that helps you
                stand out. <br> look good.
            </p>
            <p class="subheading---esig">Create, customize, and share digital business cards with HiHello, the most trusted digital branding platform.</p>
        </div>

        <div class="text-center pt-3">
            <img src="{{asset('assets/images/digital_business_cards_hero.webp')}}" class="img-fluid" alt="">
        </div>
        <div class="text-center pb-3">
            <button class="btn btn-lg btn-primary px-5">
                {{__('main.create_card')}}
            </button>
        </div>

        <div class="pt-5 pb-8 mt-3">
            <div class="container">
                <div class="heading text-center">
                    <h3>What is a digital business card?</h3>
                    <p class="vbg_body-text">A digital business card app is the modern way to exchange contact information. Also known as virtual and electronic business cards, digital business cards are highly customizable, interactive, simple to share, and cost-effective alternatives to physical cards.</p>
                </div>
                <div class="row mt-5">
                    <div class="col-md-4">
                        <div class="card text-center border-0">
                            <h2 class="text-primary">1000+</h2>
                            <h4>brands entrust HiHello business cards</h4>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-center border-0">
                            <h2 class="text-primary">15M+</h2>
                            <h4>HiHello cards were received in the past year</h4>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-center border-0">
                            <h2 class="text-primary">7x</h2>
                            <h4>How many more times likely new connections are to follow up</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        @if($partners && count($partners)>0)
        {{-- brand section --}}
        <div class="our_partner pt-5 pb-8 mt-3">
            <div class="container">
                <div class="heading text-center pb-5">
                    <h3>{{__('main.our_partner')}}</h3>
                </div>
                <div class="row d-flex justify-content-center">
                    <div class="col-xl-10">
                        <div class="gy-2 gx-2 row row-cols-2 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-6 d-flex align-items-center text-center">
                            @foreach ($partners as $key => $partner)
                            <div class="col">
                                <div class="brand_logo">
                                    <img src="{{ asset($partner->logo)}}" class="img-fluid" width="100" alt="{{ $partner->title }}">
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif






        {{-- <section class="mt-2 mb-5">
            <div class="hero-header text-center mt-5 mb-5">
                <h1 class="heading-53">Get in touch with our sales team</h1>
                <div class="text-block-29">Have a general question about our product, plans, or something else?</div>
            </div>
            <div class="row d-flex justify-content-center">
                <div class="col-xl-8">
                    <form action="#" method="post">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="firstName" class="form-label">First Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="firstName" name="first_name"
                                    required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="lastName" class="form-label">Last Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="lastName" name="last_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Phone number <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" class="form-control border-start-0" id="phone"
                                        name="phone" required>
                                </div>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label for="address" class="form-label">Job title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="address" name="address" required>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label for="panCard" class="form-label">Website URL</label>
                                <input type="text" class="form-control" id="panCard" name="pan_card">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label for="panCard" class="form-label">Number of employees at company <span class="text-danger">*</span></label>
                                <select name="" id="" class="form-select form-control">
                                    <option disabled="" value="">What is the total number of employees at
                                        your company?</option>
                                    <option value="5-100">5-100</option>
                                    <option value="101-1000">101-1000</option>
                                    <option value="1001-5000">1001-5000</option>
                                    <option value="5001+">5001+</option>
                                </select>
                            </div>
                            <div class="col-md-12 mb-5 d-flex justify-content-center">
                                <button class="btn btn-primary" type="submit">Schedule a Demo</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </section> --}}
    </div>
</div>

<!-- ======================= pricing end  ============================ -->
@endsection

@push('script')

@endpush
