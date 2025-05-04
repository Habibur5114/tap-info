@extends('frontend.layouts2.master')

@section('title')
    {{ $title ?? 'Taponlink' }}
@endsection

@section('meta')
    <meta property="og:title" content="{{ $row->meta_title ?? $og_title }}" />
    <meta property="og:description" content="{{ $row->meta_description ?? $og_description }}" />
    <meta property="og:image" content="{{ asset($og_image) }}" />
    <meta name="description" content="{{ $row->meta_description ?? $og_description }}">
    <meta name="keywords" content="{{ $row->meta_keywords ?? $meta_keywords }}">
@endsection

@push('style')
    <style>
        .section-custom {
            min-height: 400px;
        }
    </style>
@endpush

@section('content')
    <!-- ======================= breadcrumb start  ============================ -->
@section('breadcrumb')
    <li class="breadcrumb-item">{{ $row->title }}</li>
@endsection
<!-- ======================= breadcrumb end  ============================ -->

<div class="about-section" style="background-image: url('{{ asset($row->meta_image) }}');height:100vh">
    <div class="container">
        <div class="row justify-content-md-start align-items-center">
            <div class="col-12 col-md-11 col-lg-9 col-xl-8 position-relative z-3">
                <h2 class="text-white text-start">{{ __('main.our_mission') }}</h2>
                <p class="text-white text-start">
                    {{ $row->meta_title }}
                </p>
                <a href="#" class="btn btn-primary">
                    Contact our press team
                </a>
            </div>
        </div>
    </div>
</div>

<section class="py-5" style="background-color: #8a2be2;">
    <div class="container">
        <!-- Section Title -->
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h2 class="text-white">In the News</h2>
            </div>
        </div>

        <!-- News Cards Slider -->
        <div class="row">
            <div class="col-12">
                <div id="newsSlider" class="carousel slide">
                    <div class="carousel-inner">
                        <!-- Slide 1 (Active) - Contains 4 cards for desktop -->
                        <div class="carousel-item active">
                            <div class="row g-4 justify-content-center">
                                <!-- News Card 1 -->
                                <div class="col-10 col-lg-3 d-none d-lg-block">
                                    <div class="card bg-white rounded-3 shadow-sm" style="aspect-ratio: 1/1;">
                                        <div class="card-body text-center p-4 d-flex flex-column">
                                            <img src="{{asset('assets/sponsor.svg')}}" width="100px" alt="Axios logo" class="img-fluid mb-3">
                                            <h4 class="mb-3 flex-grow-1">CardMunch founder gives business card scanning another go</h4>
                                            <a href="#" class="d-inline-flex align-items-center text-decoration-none" style="color: #8a2be2;">
                                                <span class="me-2">Read more</span>
                                                <svg width="14" height="9" viewBox="0 0 14 9" fill="#8a2be2" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M1 4.5H13M13 4.5L9.5 1M13 4.5L9.5 8" stroke="#8a2be2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- News Card 2 -->
                                <div class="col-10 col-lg-3 d-none d-lg-block">
                                    <div class="card bg-white rounded-3 shadow-sm" style="aspect-ratio: 1/1;">
                                        <div class="card-body text-center p-4 d-flex flex-column">
                                            <img src="{{asset('assets/sponsor.svg')}}" width="100px" alt="WSJ logo" class="img-fluid mb-3">
                                            <h4 class="mb-3 flex-grow-1">The Slow Death of the Traditional Business Card</h4>
                                            <a href="#" class="d-inline-flex align-items-center text-decoration-none" style="color: #8a2be2;">
                                                <span class="me-2">Read more</span>
                                                <svg width="14" height="9" viewBox="0 0 14 9" fill="#8a2be2" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M1 4.5H13M13 4.5L9.5 1M13 4.5L9.5 8" stroke="#8a2be2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- News Card 3 -->
                                <div class="col-10 col-lg-3 d-none d-lg-block">
                                    <div class="card bg-white rounded-3 shadow-sm" style="aspect-ratio: 1/1;">
                                        <div class="card-body text-center p-4 d-flex flex-column">
                                            <img src="{{asset('assets/sponsor.svg')}}" width="100px" alt="TechCrunch logo" class="img-fluid mb-3">
                                            <h4 class="mb-3 flex-grow-1">CardMunch founder returns with Taponlink</h4>
                                            <a href="#" class="d-inline-flex align-items-center text-decoration-none" style="color: #8a2be2;">
                                                <span class="me-2">Read more</span>
                                                <svg width="14" height="9" viewBox="0 0 14 9" fill="#8a2be2" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M1 4.5H13M13 4.5L9.5 1M13 4.5L9.5 8" stroke="#8a2be2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- News Card 4 -->
                                <div class="col-10 col-lg-3 d-none d-lg-block">
                                    <div class="card bg-white rounded-3 shadow-sm" style="aspect-ratio: 1/1;">
                                        <div class="card-body text-center p-4 d-flex flex-column">
                                            <img src="{{asset('assets/sponsor.svg')}}" width="100px" alt="TechCrunch logo" class="img-fluid mb-3">
                                            <h4 class="mb-3 flex-grow-1">CardMunch founder returns with Taponlink</h4>
                                            <a href="#" class="d-inline-flex align-items-center text-decoration-none" style="color: #8a2be2;">
                                                <span class="me-2">Read more</span>
                                                <svg width="14" height="9" viewBox="0 0 14 9" fill="#8a2be2" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M1 4.5H13M13 4.5L9.5 1M13 4.5L9.5 8" stroke="#8a2be2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Mobile Version (Single Card) -->
                                <div class="col-10 d-lg-none">
                                    <div class="card bg-white rounded-3 shadow-sm" style="aspect-ratio: 1/1;">
                                        <div class="card-body text-center p-4 d-flex flex-column">
                                            <img src="{{asset('assets/sponsor.svg')}}" width="100px" alt="Axios logo" class="img-fluid mb-3">
                                            <h4 class="mb-3 flex-grow-1">CardMunch founder gives business card scanning another go</h4>
                                            <a href="#" class="d-inline-flex align-items-center text-decoration-none" style="color: #8a2be2;">
                                                <span class="me-2">Read more</span>
                                                <svg width="14" height="9" viewBox="0 0 14 9" fill="#8a2be2" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M1 4.5H13M13 4.5L9.5 1M13 4.5L9.5 8" stroke="#8a2be2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Slide 2 - Contains 4 cards for desktop -->
                        <div class="carousel-item">
                            <div class="row g-4 justify-content-center">
                                <!-- News Card 5 -->
                                <div class="col-10 col-lg-3 d-none d-lg-block">
                                    <div class="card bg-white rounded-3 shadow-sm" style="aspect-ratio: 1/1;">
                                        <div class="card-body text-center p-4 d-flex flex-column">
                                            <img src="{{asset('assets/sponsor.svg')}}" width="100px" alt="Forbes logo" class="img-fluid mb-3">
                                            <h4 class="mb-3 flex-grow-1">Digital Business Cards Are Changing Networking</h4>
                                            <a href="#" class="d-inline-flex align-items-center text-decoration-none" style="color: #8a2be2;">
                                                <span class="me-2">Read more</span>
                                                <svg width="14" height="9" viewBox="0 0 14 9" fill="#8a2be2" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M1 4.5H13M13 4.5L9.5 1M13 4.5L9.5 8" stroke="#8a2be2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- News Card 6 -->
                                <div class="col-10 col-lg-3 d-none d-lg-block">
                                    <div class="card bg-white rounded-3 shadow-sm" style="aspect-ratio: 1/1;">
                                        <div class="card-body text-center p-4 d-flex flex-column">
                                            <img src="{{asset('assets/sponsor.svg')}}" width="100px" alt="Bloomberg logo" class="img-fluid mb-3">
                                            <h4 class="mb-3 flex-grow-1">The Future of Professional Networking</h4>
                                            <a href="#" class="d-inline-flex align-items-center text-decoration-none" style="color: #8a2be2;">
                                                <span class="me-2">Read more</span>
                                                <svg width="14" height="9" viewBox="0 0 14 9" fill="#8a2be2" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M1 4.5H13M13 4.5L9.5 1M13 4.5L9.5 8" stroke="#8a2be2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- News Card 7 -->
                                <div class="col-10 col-lg-3 d-none d-lg-block">
                                    <div class="card bg-white rounded-3 shadow-sm" style="aspect-ratio: 1/1;">
                                        <div class="card-body text-center p-4 d-flex flex-column">
                                            <img src="{{asset('assets/sponsor.svg')}}" width="100px" alt="Inc logo" class="img-fluid mb-3">
                                            <h4 class="mb-3 flex-grow-1">Why Paper Business Cards Are Becoming Obsolete</h4>
                                            <a href="#" class="d-inline-flex align-items-center text-decoration-none" style="color: #8a2be2;">
                                                <span class="me-2">Read more</span>
                                                <svg width="14" height="9" viewBox="0 0 14 9" fill="#8a2be2" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M1 4.5H13M13 4.5L9.5 1M13 4.5L9.5 8" stroke="#8a2be2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- News Card 8 -->
                                <div class="col-10 col-lg-3 d-none d-lg-block">
                                    <div class="card bg-white rounded-3 shadow-sm" style="aspect-ratio: 1/1;">
                                        <div class="card-body text-center p-4 d-flex flex-column">
                                            <img src="{{asset('assets/sponsor.svg')}}" width="100px" alt="Inc logo" class="img-fluid mb-3">
                                            <h4 class="mb-3 flex-grow-1">Why Paper Business Cards Are Becoming Obsolete</h4>
                                            <a href="#" class="d-inline-flex align-items-center text-decoration-none" style="color: #8a2be2;">
                                                <span class="me-2">Read more</span>
                                                <svg width="14" height="9" viewBox="0 0 14 9" fill="#8a2be2" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M1 4.5H13M13 4.5L9.5 1M13 4.5L9.5 8" stroke="#8a2be2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Mobile Version (Single Card) -->
                                <div class="col-10 d-lg-none">
                                    <div class="card bg-white rounded-3 shadow-sm" style="aspect-ratio: 1/1;">
                                        <div class="card-body text-center p-4 d-flex flex-column">
                                            <img src="{{asset('assets/sponsor.svg')}}" width="100px" alt="Forbes logo" class="img-fluid mb-3">
                                            <h4 class="mb-3 flex-grow-1">Digital Business Cards Are Changing Networking</h4>
                                            <a href="#" class="d-inline-flex align-items-center text-decoration-none" style="color: #8a2be2;">
                                                <span class="me-2">Read more</span>
                                                <svg width="14" height="9" viewBox="0 0 14 9" fill="#8a2be2" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M1 4.5H13M13 4.5L9.5 1M13 4.5L9.5 8" stroke="#8a2be2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Carousel Controls -->
                    <button class="carousel-control-prev" type="button" data-bs-target="#newsSlider" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#newsSlider" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>

                    <!-- Carousel Indicators -->
                    <div class="carousel-indicators position-static mt-4">
                        <button type="button" data-bs-target="#newsSlider" data-bs-slide-to="0" class="active bg-white" aria-current="true"></button>
                        <button type="button" data-bs-target="#newsSlider" data-bs-slide-to="1" class="bg-white"></button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
<!-- ======================= content start  ============================ -->
<div class="section-custom">
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 section_heading text-center">
                <h2 class="display-4 title font-weight-bold">{{ $row->title }}</h2>
                <p class="lead subtitle">{{ __('main.custom_page_subtitle') }}</p>
            </div>
        </div>
        <div class="row justify-content-center mt-5">
            <div class="col-lg-10">
                <div class="card border-0 p-4 mb-3 rounded">
                    {!! $row->body !!}
                </div>
            </div>
        </div>
    </div>

    <section class="py-5">
        <div class="container">
            <div class="row mb-4">
                <div class="col-12">
                    <h2 class="text-center">Brand Resources</h2>
                </div>
            </div>

            <div class="row g-4 justify-content-center">
                <!-- Logo Card -->
                <div class="col-md-3 col-sm-6">
                    <div class="text-center p-3">
                        <img src="{{ asset($setting->site_logo) }}" style="height:150px" class="img-fluid mb-3"
                            alt="Taponlink logo">
                        <h3 class="h4 mb-3">Taponlink Logo</h3>
                        <a href="{{ asset($setting->site_logo) }}" target="_blank" class="btn btn-primary">
                            Download
                        </a>
                    </div>
                </div>

                <!-- Icon Card -->
                <div class="col-md-3 col-sm-6">
                    <div class="text-center p-3">
                        <img src="{{ asset($setting->favicon) }}" style="height:150px" class="img-fluid mb-3"
                            alt="Taponlink icon">
                        <h3 class="h4 mb-3">Taponlink Icon</h3>
                        <a href="{{ asset($setting->favicon) }}" target="_blank" class="btn btn-primary">
                            Download
                        </a>
                    </div>
                </div>

                <!-- Branding Guidelines Card -->
                <div class="col-md-3 col-sm-6">
                    <div class="text-center p-3">
                        <img src="{{ asset($setting->favicon) }}" style="height:150px" class="img-fluid mb-3"
                            alt="Branding Guidelines">
                        <h3 class="h4 mb-3">Branding Guidelines</h3>
                        <a href="{{ asset($setting->favicon) }}" target="_blank" class="btn btn-primary">
                            Download
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <!-- Section Title -->
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2>Featured on the <span class="text-primary">Taponlink Blog</span></h2>
                </div>
            </div>

            <div class="row justify-content-center g-4">
                <!-- Main Featured Blog (Left Column) -->
                <div class="col-lg-5">
                    <div class="h-100">
                        <a href="https://www.hihello.com/blog/feature-launch-new-edit-experience"
                            class="text-decoration-none">
                            <img src="https://cdn.prod.website-files.com/5e26302469ca1d0fbae4a601/64ad7e02de1b22ab99f1c1c8_Edit_UI_Graphic_Header_V1_Resized.webp"
                                class="img-fluid rounded mb-3 w-100"
                                alt="Feature Launch: A New Way to Edit Your Taponlink Cards">
                            <h3 class="h4 mb-2">Feature Launch: A New Way to Edit Your Taponlink Cards</h3>
                            <p class="mb-2">Customizing your digital business card is easier with the new edit
                                experience. See the new way to edit and design your digital business card.</p>
                            <div class="mb-3 text-muted">BY LILY ZAY</div>
                            <div class="d-flex align-items-center text-primary">
                                <span class="me-2">Read more</span>
                                <svg width="14" height="9" viewBox="0 0 14 9" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 4.5H13M13 4.5L9.5 1M13 4.5L9.5 8" stroke="currentColor"
                                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Secondary Blogs Grid (Right Column) -->
                <div class="col-lg-5">
                    <div class="row g-4">
                        <!-- Blog 1 -->
                        <div class="col-md-6">
                            <a href="https://www.hihello.com/blog/maximize-digital-business-card-roi"
                                class="text-decoration-none">
                                <img src="https://cdn.prod.website-files.com/5e26302469ca1d0fbae4a601/67c07f2d5d66c02483d09599_Hero%20_%20ROI%20Deep%20Dive_%20How%20Going%20Digital%20Can%20Maximize%20Business%20Card%20Return%20on%20Investment.avif"
                                    class="img-fluid rounded mb-3 w-100" alt="Digital Business Card ROI">
                                <h4 class="h5">ROI Deep Dive: How Going Digital Can Maximize Business Card Return
                                    on
                                    Investment</h4>
                            </a>
                        </div>

                        <!-- Blog 2 -->
                        <div class="col-md-6">
                            <a href="https://www.hihello.com/blog/why-digital-business-cards-are-better-for-the-environment"
                                class="text-decoration-none">
                                <img src="https://cdn.prod.website-files.com/5e26302469ca1d0fbae4a601/64ade85d196ad1bc035553f2_The%20Environmental%20Impact%20of%20Business%20Cards.webp"
                                    class="img-fluid rounded mb-3 w-100" alt="Sustainability Report">
                                <h4 class="h5">Sustainability Report: Why Digital Business Cards are Better for the
                                    Environment</h4>
                            </a>
                        </div>

                        <!-- Blog 3 -->
                        <div class="col-md-6">
                            <a href="https://www.hihello.com/blog/business-card-cost-analysis"
                                class="text-decoration-none">
                                <img src="https://cdn.prod.website-files.com/5e26302469ca1d0fbae4a601/64adea02db7c4c226cdeaf7d_Business%20Card%20Cost%20Analysis.webp"
                                    class="img-fluid rounded mb-3 w-100" alt="Cost Analysis">
                                <h4 class="h5">Cost Analysis: Paper vs. Digital (Business Card Price Comparison)
                                </h4>
                            </a>
                        </div>

                        <!-- Blog 4 -->
                        <div class="col-md-6">
                            <a href="https://www.hihello.com/blog/battle-of-the-business-cards-paper-vs-digital-vs-nfc"
                                class="text-decoration-none">
                                <img src="https://cdn.prod.website-files.com/5e26302469ca1d0fbae4a601/64adea6c97a995ffe9e5afb2_Paper-Digital-NFC-Blog-Header_V1_05-01-23.webp"
                                    class="img-fluid rounded mb-3 w-100" alt="Battle of Business Cards">
                                <h4 class="h5">Battle of the Business Cards: Paper vs. Digital vs. NFC</h4>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mobile Carousel (hidden on larger screens) -->
            <div class="row d-lg-none mt-4">
                <div class="col-12">
                    <div id="blogCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <!-- Slide 1 -->
                            <div class="carousel-item active">
                                <a href="https://www.hihello.com/blog/maximize-digital-business-card-roi"
                                    class="text-decoration-none">
                                    <img src="https://cdn.prod.website-files.com/5e26302469ca1d0fbae4a601/67c07f2d5d66c02483d09599_Hero%20_%20ROI%20Deep%20Dive_%20How%20Going%20Digital%20Can%20Maximize%20Business%20Card%20Return%20on%20Investment.avif"
                                        class="d-block w-100 rounded mb-3" alt="Digital Business Card ROI">
                                    <h4 class="h5">ROI Deep Dive: How Going Digital Can Maximize Business Card
                                        Return on Investment</h4>
                                </a>
                            </div>

                            <!-- Slide 2 -->
                            <div class="carousel-item">
                                <a href="https://www.hihello.com/blog/why-digital-business-cards-are-better-for-the-environment"
                                    class="text-decoration-none">
                                    <img src="https://cdn.prod.website-files.com/5e26302469ca1d0fbae4a601/64ade85d196ad1bc035553f2_The%20Environmental%20Impact%20of%20Business%20Cards.webp"
                                        class="d-block w-100 rounded mb-3" alt="Sustainability Report">
                                    <h4 class="h5">Sustainability Report: Why Digital Business Cards are Better for
                                        the Environment</h4>
                                </a>
                            </div>

                            <!-- Slide 3 -->
                            <div class="carousel-item">
                                <a href="https://www.hihello.com/blog/business-card-cost-analysis"
                                    class="text-decoration-none">
                                    <img src="https://cdn.prod.website-files.com/5e26302469ca1d0fbae4a601/64adea02db7c4c226cdeaf7d_Business%20Card%20Cost%20Analysis.webp"
                                        class="d-block w-100 rounded mb-3" alt="Cost Analysis">
                                    <h4 class="h5">Cost Analysis: Paper vs. Digital (Business Card Price
                                        Comparison)</h4>
                                </a>
                            </div>

                            <!-- Slide 4 -->
                            <div class="carousel-item">
                                <a href="https://www.hihello.com/blog/battle-of-the-business-cards-paper-vs-digital-vs-nfc"
                                    class="text-decoration-none">
                                    <img src="https://cdn.prod.website-files.com/5e26302469ca1d0fbae4a601/64adea6c97a995ffe9e5afb2_Paper-Digital-NFC-Blog-Header_V1_05-01-23.webp"
                                        class="d-block w-100 rounded mb-3" alt="Battle of Business Cards">
                                    <h4 class="h5">Battle of the Business Cards: Paper vs. Digital vs. NFC</h4>
                                </a>
                            </div>
                        </div>

                        <!-- Carousel Indicators -->
                        <div class="carousel-indicators position-static mt-3">
                            <button type="button" data-bs-target="#blogCarousel" data-bs-slide-to="0"
                                class="active bg-secondary" aria-current="true"></button>
                            <button type="button" data-bs-target="#blogCarousel" data-bs-slide-to="1"
                                class="bg-secondary"></button>
                            <button type="button" data-bs-target="#blogCarousel" data-bs-slide-to="2"
                                class="bg-secondary"></button>
                            <button type="button" data-bs-target="#blogCarousel" data-bs-slide-to="3"
                                class="bg-secondary"></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-dark text-white"> <!-- Dark background section -->
        <div class="container">
            <div class="row align-items-center"> <!-- Align items vertically center -->
                <!-- Text Content Column -->
                <div class="col-lg-6 mb-4 mb-lg-0 pe-lg-5"> <!-- Added right padding on large screens -->
                    <h2 class="mb-4">Want to Connect?</h2> <!-- Title with bottom margin -->
                    <p class="lead mb-0"> <!-- Lead paragraph with larger text -->
                        Working on a story or have a media inquiry? Reach out at
                        <a href="mailto:press@hihello.com" class="text-white">press@hihello.com</a>,
                        and we'll get back to you soon.
                    </p>
                </div>

                <!-- Image Column -->
                <div class="col-lg-6">
                    <img src="https://cdn.prod.website-files.com/5e26302469ca1d0fbae4a601/67cb07824c1f280f547f5f3e_get-in-touch-with-us.avif"
                        alt="A man on his cell phone smiling." class="img-fluid rounded-3 shadow" loading="lazy"
                        srcset="https://cdn.prod.website-files.com/5e26302469ca1d0fbae4a601/67cb07824c1f280f547f5f3e_get-in-touch-with-us-p-500.avif 500w, 
                           https://cdn.prod.website-files.com/5e26302469ca1d0fbae4a601/67cb07824c1f280f547f5f3e_get-in-touch-with-us.avif 916w"
                        sizes="(max-width: 767px) 100vw, (max-width: 991px) 728px, 916px">
                </div>
            </div>
        </div>
    </section>
    <!-- ======================= content end  ============================ -->
@endsection

@push('script')
@endpush
