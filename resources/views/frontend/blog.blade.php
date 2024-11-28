@extends('frontend.layouts2.master')

@section('title')
    {{ $title ?? 'Venmeo.de' }}
@endsection

@section('meta')
    <meta property="og:title" content="{{ $og_title ?? '' }}" />
    <meta property="og:description" content="{{ $og_description ?? '' }}" />
    <meta property="og:image" content="{{ asset($og_image) }}" />
    <meta name="description" content="{{ $og_description ?? '' }}">
    <meta name="keywords" content="{{ $meta_keywords ?? '' }}">
@endsection

@push('style')
@endpush
@php
    $lang = checkFrontLanguageSession() ?? geDefaultLanguage()->iso_code;
@endphp
@section('content')

    <!-- ======================= breadcrumb start  ============================ -->
@section('breadcrumb')
    <li class="breadcrumb-item">{{ __('main.pricing') }}</li>
@endsection
<!-- ======================= breadcrumb end  ============================ -->

<div class="blog_section position-relative overflow-hidden">
    @if (isset($catagories) && $catagories->count() > 0)
        <div class="category_filter d-block d-lg-none">
            <button type="button" data-bs-toggle="offcanvas" data-bs-target="#filterOffcanvas" type="button"
                aria-controls="filterOffcanvas">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="lucide lucide-sliders-horizontal">
                    <line x1="21" x2="14" y1="4" y2="4" />
                    <line x1="10" x2="3" y1="4" y2="4" />
                    <line x1="21" x2="12" y1="12" y2="12" />
                    <line x1="8" x2="3" y1="12" y2="12" />
                    <line x1="21" x2="16" y1="20" y2="20" />
                    <line x1="12" x2="3" y1="20" y2="20" />
                    <line x1="14" x2="14" y1="2" y2="6" />
                    <line x1="8" x2="8" y1="10" y2="14" />
                    <line x1="16" x2="16" y1="18" y2="22" />
                </svg>
            </button>
        </div>
    @endif
    <div class="container">
        <div class="py-5 text-center">
            <div class="section_heading">
                <h1 class="title">{{ __('main.our_blog') }}</h1>
                <p class="subtitle">{{ __('main.read_the_Taponlink_blog_to_learn_more_about') }}</p>
            </div>
            <div class="mt-4 blog_search">
                <form action="{{ route('frontend.blogs') }}" method="GET">
                    @csrf
                    <div class="row d-flex justify-content-center">
                        <div class="mb-3 mb-lg-0 col-md-10 col-lg-4">
                            <input type="text" class="form-control custom-input" name="search"
                                placeholder="{{ __('What are you Looking for') }}"
                                value="{{ Request::get('search') }}" required>
                        </div>
                        <div class="col-6 col-md-3 col-lg-2 order-lg-2">
                            <a href="{{ route('frontend.blogs') }}" class="btn btn-danger w-100">
                                {{ __('main.reset') }}
                            </a>
                        </div>
                        <div class="col-6 col-md-3 col-lg-2 order-lg-1">
                            <button class="btn btn-primary w-100" type="submit">{{ __('main.Submit') }}</button>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="blog_seciton pb-5">
    <div class="container pb-4">
        <div class="row gy-4">
            <div class="col-lg-9">
                <div class="row g-md-2">
                    @foreach ($blogs as $item)
                        <div class="col-md-6 col-lg-6 col-xl-4">
                            <div class="card blog-card h-100 p-3 border-light border-light-subtle">
                                <div class="blog_image">
                                    <a href="{{ route('frontend.blogs.details', [$item->cat_slug, $item->slug]) }}">
                                        <img src="{{ getBlogPhoto($item->image) }}"
                                            class="rounded img-fluid" alt="{{ $item->title }}">
                                    </a>
                                </div>
                                <div class="card-body p-0 pt-3">
                                    <p class="post_date">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                            viewBox="0 0 24 24" fill="none" stroke="#a1a1a1" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="lucide lucide-calendar-days">
                                            <path d="M8 2v4" />
                                            <path d="M16 2v4" />
                                            <rect width="18" height="18" x="3" y="4" rx="2" />
                                            <path d="M3 10h18" />
                                            <path d="M8 14h.01" />
                                            <path d="M12 14h.01" />
                                            <path d="M16 14h.01" />
                                            <path d="M8 18h.01" />
                                            <path d="M12 18h.01" />
                                            <path d="M16 18h.01" />
                                        </svg>
                                        {{ date('F d, Y', strtotime($item->created_at)) }}
                                    </p>
                                    <h5 class="mb-1 ">
                                        <a href="{{ route('frontend.blogs.details', [$item->cat_slug, $item->slug]) }}"
                                            class="post_title">
                                            {{ Str::limit($item->title, 50) }}
                                        </a>
                                    </h5>
                                    <p class="post_desc">{{ Str::limit($item->short_description, 80) }}</p>
                                    <a href="{{ route('frontend.blogs.details', [$item->cat_slug, $item->slug]) }}"
                                        class="read_more d-flex align-items-center">
                                        <span>{{ __('main.read_more') }}</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="pagination_nav mt-5 mb-4 mb-lg-0 d-flex justify-content-center">
                    {{ $blogs->links() }}
                </div>
            </div>
            @if (isset($catagories) && $catagories->count() > 0)
                <div class="col-lg-3">
                    <div class="blog_sidebar">
                        <div class="offcanvas offcanvas-start" id="filterOffcanvas"
                            aria-labelledby="filterOffcanvasLabel" tabindex="-1">
                            <div class="d-block d-lg-none">
                                <div class="offcanvas-header bg-light bg-light-subtle">
                                    <div class="offcanvas-title fs-6" id="filterOffcanvasLabel">Blog Categories</div>
                                    <button class="btn-close border-0 bg-transparent" data-bs-dismiss="offcanvas"
                                        type="button" aria-label="Close"></button>
                                </div>
                            </div>
                            <div class="offcanvas-body p-2">
                                <div class="car">
                                    <div class="header d-none d-lg-block mb-3">
                                        <h4>Blog Categories</h4>
                                    </div>
                                    <div class="categorie_list">
                                        <ul>
                                            @foreach ($catagories as $item)
                                                <li>
                                                    <a href="{{ route('frontend.blogs', ['category' => $item->slug]) }}"
                                                        class="cat_name {{ request('category') === $item->slug ? 'active' : '' }}">
                                                        {{ $item->name }}
                                                        <span
                                                            class="cat_count float-end">{{ $item->posts_count }}</span>
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
@push('script')
@endpush
