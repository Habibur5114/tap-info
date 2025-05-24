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
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<style>
    /* Place buttons below the slider */
    .swiper-nav-buttons {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-top: 20px;
    }

    /* Customize button appearance (optional) */
    .swiper-button-prev,
    .swiper-button-next {
        position: relative;
        /* Override Swiper's absolute positioning */
        top: auto;
        left: auto;
        right: auto;
        margin-top: 0;
        width: 40px;
        height: 40px;
        background: #8a2be2;
        color: white;
        border-radius: 50%;
    }

    .swiper-button-prev::after,
    .swiper-button-next::after {
        font-size: 16px;
        /* Adjust arrow size */
    }

    /* Ensure cards take equal height */
    .swiper-slide {
        height: auto;
    }

    /* Force 4 cards per slide on large screens */
    @media (min-width: 1200px) {
        .press-news-carousel .swiper-slide {
            width: calc(25% - 20px) !important;
            /* 4 cards with gap */
            margin-right: 20px;
        }
    }

    /* Responsive adjustments */
    .swiper {
        padding: 0 10px;
        /* Prevent card clipping */
    }

    /* Navigation buttons (centered below) */
    .swiper-nav-buttons {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-top: 30px;
    }

    .swiper-button-prev,
    .swiper-button-next {
        position: static;
        margin: 0;
    }
</style>
<!-- ======================= breadcrumb end  ============================ -->

<div class="about-section" style="background-image: url('{{ asset($row->meta_image) }}');height:100vh">
    <div class="container">
        <div class="row justify-content-md-start align-items-center">
            <div class="col-12 col-md-11 col-lg-9 col-xl-8 position-relative z-3">
                <h2 class="text-white text-start">{{ $row->title }}</h2>
                <p class="text-white text-start">
                    {{ $row->meta_title }}
                </p>
                <a href="{{ route('frontend.contact') }}" class="btn btn-primary">
                    {{ __('main.contact_our_press_team') }}
                </a>
            </div>
        </div>
    </div>
</div>

@if (@$press_news->count() > 0)
    <section class="py-5" style="background-color: #8a2be2;">
        <div class="container">
            <!-- Section Title -->
            <div class="row mb-4">
                <div class="col-12 text-center">
                    <h2 class="text-white">{{ __('main.in_the_news') }}</h2>
                </div>
            </div>


            <div class="swiper press-news-carousel">
                <div class="swiper-wrapper">
                    @foreach ($press_news as $item)
                        <div class="swiper-slide">
                            <div class="review_item card h-100 border-0 rounded-4">
                                <img src="{{ getBlogPhoto($item->image) }}" style="width: auto;max-height:120px"
                                    alt="Axios logo" class="img-fluid mb-1 m-0 p-0">
                                <h4 class=" my-0 py-0">{{ $item->title }}</h4>
                                <p class="post_desc my-0 py-0">{{ Str::limit($item->short_description, 80) }}</p>
                                <a href="{{ route('frontend.blogs.details', [$item->cat_slug, $item->slug]) }}"
                                    class="d-inline-flex align-items-center text-decoration-none my-0 py-0"
                                    style="color: #8a2be2;">
                                    <span class="me-2">{{ __('main.read_more') }}</span>
                                    <svg width="14" height="9" viewBox="0 0 14 9" fill="#8a2be2"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1 4.5H13M13 4.5L9.5 1M13 4.5L9.5 8" stroke="#8a2be2"
                                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
                <!-- Navigation buttons container -->
                <div class="swiper-nav-buttons">
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-button-next"></div>
                </div>
            </div>

        </div>
    </section>
@endif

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
                    <h2 class="text-center">{{ __('main.brand_resources') }}</h2>
                </div>
            </div>

            <div class="row g-4 justify-content-center">
                <!-- Logo Card -->
                <div class="col-md-3 col-sm-6">
                    <div class="text-center p-3">
                        <img src="{{ asset($setting->site_logo) }}" style="height:150px" class="img-fluid mb-3"
                            alt="Taponlink logo">
                        <h3 class="h4 mb-3">{{ __('main.taponlink_logo') }}</h3>
                        <a href="{{ asset($setting->site_logo) }}" target="_blank" class="btn btn-primary">
                            {{ __('main.download') }}
                        </a>
                    </div>
                </div>

                <!-- Icon Card -->
                <div class="col-md-3 col-sm-6">
                    <div class="text-center p-3">
                        <img src="{{ asset($setting->favicon) }}" style="height:150px" class="img-fluid mb-3"
                            alt="Taponlink icon">
                        <h3 class="h4 mb-3">{{ __('main.taponlink_icon') }}</h3>
                        <a href="{{ asset($setting->favicon) }}" target="_blank" class="btn btn-primary">
                            {{ __('main.download') }}
                        </a>
                    </div>
                </div>

                <!-- Branding Guidelines Card -->
                <div class="col-md-3 col-sm-6">
                    <div class="text-center p-3">
                        <img src="{{ asset($setting->favicon) }}" style="height:150px" class="img-fluid mb-3"
                            alt="Branding Guidelines">
                        <h3 class="h4 mb-3">{{ __('main.branding_guidelines') }}</h3>
                        <a href="{{ asset($setting->favicon) }}" target="_blank" class="btn btn-primary">
                            {{ __('main.download') }}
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
                    <h2>Featured on the <a href="{{ route('frontend.blogs') }}"><span class="text-primary">Taponlink
                                Blog</span></a></h2>
                </div>
            </div>

            <div class="row justify-content-center g-4">
                <!-- Main Featured Blog (Left Column) -->
                <div class="col-lg-5">
                    @foreach ($topBlogs->take(1) as $topBlog)
                        <div class="h-100">
                            <a href="{{ route('frontend.blogs.details', [$topBlog->cat_slug, $topBlog->slug]) }}"
                                class="text-decoration-none">
                                <img src="{{ getBlogPhoto($topBlog->image) }}" class="img-fluid rounded mb-3 w-100">
                                <h3 class="h4 mb-2"> {{ $topBlog->title }}</h3>
                                <p class="mb-2">{{ Str::limit($topBlog->short_description, 150) }}</p>
                                {{-- <div class="mb-3 text-muted">BY LILY ZAY</div> --}}
                                <div class="d-flex align-items-center text-primary">
                                    <span class="me-2">{{ __('main.read_more') }}</span>
                                    <svg width="14" height="9" viewBox="0 0 14 9" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1 4.5H13M13 4.5L9.5 1M13 4.5L9.5 8" stroke="currentColor"
                                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>

                <!-- Secondary Blogs Grid (Right Column) -->
                <div class="col-lg-5">
                    <div class="row g-4">
                        @foreach ($topBlogs->skip(1)->take(4) as $topBlog)
                            <!-- Blog 1 -->
                            <div class="col-md-6">
                                <a href="{{ route('frontend.blogs.details', [$topBlog->cat_slug, $topBlog->slug]) }}"
                                    class="text-decoration-none">
                                    <img src="{{ getBlogPhoto($topBlog->image) }}"
                                        class="img-fluid rounded mb-3 w-100">
                                    <h4 class="h5"> {{ Str::limit($topBlog->title, 40) }}</h4>
                                </a>
                            </div>
                        @endforeach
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
                    <h2 class="mb-4">{{ __('main.want_to_connect') }}?</h2> <!-- Title with bottom margin -->
                    <p class="lead mb-0"> <!-- Lead paragraph with larger text -->
                        Working on a story or have a media inquiry? Reach out at
                        <a href="mailto:{{ $adminEmail ?? null }}" class="text-white">{{ $adminEmail ?? null }}</a>,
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
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        const swiper = new Swiper('.press-news-carousel', {
            loop: true,
            slidesPerView: 1, // Mobile: 1 card
            spaceBetween: 20,
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            breakpoints: {
                576: {
                    slidesPerView: 2
                }, // Tablets: 2 cards
                768: {
                    slidesPerView: 3
                }, // Small desktops: 3 cards
                1200: {
                    slidesPerView: 4, // Large screens: 4 cards
                    slidesPerGroup: 4 // Slide 4 at a time
                }
            }
        });
    </script>
@endsection
