@extends('frontend.layouts2.master')

@section('title')
    {{ $title ?? 'Venmeo.de' }}
@endsection

@section('meta')
    <meta property="og:title" content="{{ $seo->title ?? $og_title }}" />
    <meta property="og:description" content="{{ $seo->description ?? $og_description }}" />
    <meta property="og:image" content="{{ asset($seo->image ?? $og_image) }}" />
    <meta name="description" content="{{ $seo->meta_description ?? $og_description }}">
    <meta name="keywords" content="{{ $seo->keywords ?? $meta_keywords }}">
@endsection

@push('style')
    {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/css/intlTelInput.css"> --}}
    <style>
        .blog_section {
            padding: 60px;
        }

        .blog-card img {
            height: 250px;
            object-fit: cover;
        }

        .blog-card {
            transition: transform 0.3s ease;
        }

        .blog-card:hover {
            transform: translateY(-10px);
        }

        .custom-input {
            width: 450px;
            height: 50px;
            /* Adjust height */
        }

        .custom-btn {
            height: 45px;
            /* Match the button's height with input */
        }

        @media (max-width: 768px) {

            .custom-input,
            .custom-btn {
                width: 100%;
                height: 40px;
                /* Slightly smaller height on mobile */
            }
        }

        .custom_search_btn {
            background: #8f60de;
            padding: 12px 35px;
            border: none;
            border-radius: 8px;
            color: #fff;
            font-size: 17px;
        }
    </style>
@endpush
@php
    $lang = checkFrontLanguageSession() ?? geDefaultLanguage()->iso_code;
@endphp
@section('content')
    <!-- ======================= breadcrumb start  ============================ -->
@section('breadcrumb')
    <li class="breadcrumb-item">{{ __('messages.common.pricing') }}</li>
@endsection
<!-- ======================= breadcrumb end  ============================ -->
<div class="container py-5">
    <div class="blog_section text-center mb-4">
        <h1 class="fw-bold">{{ __('main.our_blog') }}</h1>
        <p class="fs-6">{{ __('main.read_the_Taponlink_blog_to_learn_more_about') }}</p>
        <div class="">
            <form action="">
                <div class="d-flex align-items-center justify-content-center">
                    <div class="mr-3">
                        <input type="text" class="form-control custom-input" name="search"
                            placeholder="{{ __('What are you Looking for') }}">
                    </div>
                    <div class="mx-3">
                        <button class="custom_search_btn" type="submit">{{ __('main.Submit') }}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="container">
        <!-- Featured Blog Section -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="card featured-blog-card border-0">
                    <img src="https://via.placeholder.com/1200x500" class="card-img-top" alt="Featured Blog Post">
                    <div class="card-body">
                        <h4 class="card-title">Featured Blog Post Title</h4>
                        <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque luctus...
                        </p>
                        <a href="#" class="">{{__('main.read_more')}}
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-move-right">
                                <path d="M18 8L22 12L18 16" />
                                <path d="M2 12H22" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Regular Blog Posts Section -->
        <div class="row gy-3">
            <!-- Blog Post 1 -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card blog-card h-100 border-0">
                    <img src="https://via.placeholder.com/600x400" class="card-img-top" alt="Blog Post 1">
                    <div class="card-body">
                        <p class="text-muted">{{__('main.posted_on')}}: January 1, 2024</p>
                        <h5 class="card-title">Blog Post Title 1</h5>
                        <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque luctus...
                        </p>
                        <a href="#" class="">{{__('main.read_more')}}
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-move-right">
                                <path d="M18 8L22 12L18 16" />
                                <path d="M2 12H22" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Blog Post 2 -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card blog-card h-100 border-0">
                    <img src="https://via.placeholder.com/600x400" class="card-img-top" alt="Blog Post 2">
                    <div class="card-body">
                        <p class="text-muted">{{__('main.posted_on')}}: February 5, 2024</p>
                        <h5 class="card-title">Blog Post Title 2</h5>
                        <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin quis
                            risus...</p>
                        <a href="#" class="">{{__('main.read_more')}}
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-move-right">
                                <path d="M18 8L22 12L18 16" />
                                <path d="M2 12H22" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Blog Post 3 -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card blog-card h-100 border-0">
                    <img src="https://via.placeholder.com/600x400" class="card-img-top" alt="Blog Post 3">
                    <div class="card-body">
                        <p class="text-muted">{{__('main.posted_on')}}: March 10, 2024</p>
                        <h5 class="card-title">Blog Post Title 3</h5>
                        <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc molestie...
                        </p>
                        <a href="#" class="">{{__('main.read_more')}}
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-move-right">
                                <path d="M18 8L22 12L18 16" />
                                <path d="M2 12H22" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- <div class="row gy-3">
        <!-- Blog Post 1 -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card blog-card h-100 border-0">
                <img src="https://via.placeholder.com/600x400" class="card-img-top" alt="Blog Post 1">
                <div class="card-body">
                    <h5 class="card-title">Blog Post Title 1</h5>
                    <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque luctus...</p>
                    <a href="#" class="btn btn-primary">{{__('main.read_more')}}</a>
                </div>
            </div>
        </div>

        <!-- Blog Post 2 -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card blog-card h-100 border-0">
                <img src="https://via.placeholder.com/600x400" class="card-img-top" alt="Blog Post 2">
                <div class="card-body">
                    <h5 class="card-title">Blog Post Title 2</h5>
                    <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin quis risus...
                    </p>
                    <a href="#" class="btn btn-primary">{{__('main.read_more')}}</a>
                </div>
            </div>
        </div>

        <!-- Blog Post 3 -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card blog-card h-100 border-0">
                <img src="https://via.placeholder.com/600x400" class="card-img-top" alt="Blog Post 3">
                <div class="card-body">
                    <h5 class="card-title">Blog Post Title 3</h5>
                    <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc molestie...</p>
                    <a href="#" class="btn btn-primary">{{__('main.read_more')}}</a>
                </div>
            </div>
        </div>
    </div> --}}

    <!-- Pagination (optional) -->
    <nav aria-label="Page navigation">
        <ul class="pagination justify-content-center mt-4">
            <li class="page-item disabled">
                <a class="page-link" href="#" tabindex="-1">Previous</a>
            </li>
            <li class="page-item"><a class="page-link" href="#">1</a></li>
            <li class="page-item"><a class="page-link" href="#">2</a></li>
            <li class="page-item"><a class="page-link" href="#">3</a></li>
            <li class="page-item">
                <a class="page-link" href="#">Next</a>
            </li>
        </ul>
    </nav>
</div>
@endsection

@push('script')
{{-- <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/intlTelInput.min.js"></script>

<script>
    const input = document.querySelector("#phone");
    window.intlTelInput(input, {
        initialCountry: "us",
        separateDialCode: true,
        autoPlaceholder: false,
        utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/utils.js",
    });
</script> --}}
@endpush
