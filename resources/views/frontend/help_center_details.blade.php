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
        .hero-image {
            background-image: url("{{ asset($helpCenter->banner_image ?? $help_center_image) }}");
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
            position: relative;
        }

        .search_form {
            box-shadow: 0 20px 25px -5px rgb(0 0 0 / 20%), 0 10px 10px -5px rgb(26 32 44 / 20%);
            border-radius: 6px;
            background: #fff;
            max-width: 650px;
            border: 1px solid #d3d3d3;
            padding: 5px 12px;
        }

        .search_form .form-control {
            border: none !important;
            outline: none !important;
            border-radius: 0px !important;
            font-size: 18px;
            color: #333;
        }

        .search_form .form-control::placeholder {
            color: rgb(123 123 123);
        }

        .search_form .btn-primary {
            background: rgba(113, 81, 173, 1);
            padding: 5px 23px;
            border-radius: 5px !important;
            font-size: 16px;
        }

        .help_center_subcategories ul li {
            position: relative;
            padding: 11px 0px 0px 20px;
        }

        .help_center_subcategories ul li:before {
            content: "\f15c";
            color: rgba(143, 96, 222, 1);
            font-family: "FontAwesome";
            position: absolute;
            left: 0;
            font-size: 16px;
            top: 10px;
        }

        .help_center_subcategories ul li a {
            display: inline-block;
            color: #333;
            font-size: 16px;
            font-weight: 400;
        }

        .help_center_subcategories ul li a:hover {
            color: var(--bg-primary);
        }

        .help_center_subcategories {
            background: rgba(247, 250, 252, 1);
            border-radius: 3px;
            padding: 30px;
        }

        .help_heading:before {
            position: absolute;
            content: "";
            background: rgba(143, 96, 222, 1);
            height: 3px;
            width: 50px;
            bottom: -9px;
        }
    </style>
@endpush
@php
    $localLanguage = Session::get('languageName');
@endphp
@section('content')
    <!-- ======================= breadcrumb start  ============================ -->
@section('breadcrumb')
    <li class="breadcrumb-item">{{ __('main.help_center') }}</li>
@endsection
<!-- ======================= breadcrumb end  ============================ -->

<div id="main-content" class="hero hero-image ">
    <div class="container">
        <div class="hero-inner"></div>
        {{-- <div class="search_form">
            <form action="#" method="POST">
                <div class="input-group">
                    <input type="text" name="search" id="search" placeholder="Search" required
                        class="form-control">
                    <button type="submit" class="btn btn-primary">Search</button>
                </div>
            </form>
        </div> --}}
    </div>
</div>

{{-- breadcrumbs__block --}}
<div class="breadcrumbs__block py-4 border-bottom border-light border-light-subtle mb-4">
    <div class="container">
        <nav>
            <ol class="breadcrumb m-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('frontend.help.center') }}" class="text-dark d-flex align-items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="me-1" width="18" height="18"
                            viewBox="0 0 24 24" fill="none" stroke="#212121" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-house">
                            <path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8" />
                            <path
                                d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                        </svg>
                        {{__('main.taponlink_help_center')}}
                    </a>
                </li>
                <li class="breadcrumb-item text-primary">{{ $helpCenter->title }}</li>
                {{-- <li class="breadcrumb-item text-primary">Setting Up Taponlink Across Devices</li> --}}
            </ol>
        </nav>
    </div>
</div>

<div class="home__categories mb-5">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-8">
                <div class="row">
                    <div class="col-md-2">
                        <div class="mb-4">
                            <img src="{{ asset($helpCenter->logo) }}" width="100px" alt="No Image">
                        </div>
                    </div>
                    <div class="col-md-10">
                        <h3>{{ $helpCenter->title }}</h3>
                        <p class="mb-0">{{ $helpCenter->short_description }}</p>
                    </div>
                </div>


            </div>
            <div class="col-lg-4">
                <div class="help_center_subcategories">
                    <div class="help_heading position-relative mb-3">
                        <h3 class="fs-5 fw-bold">{{__('main.articles_in_this_section')}}</h3>
                    </div>
                    <ul>
                        @foreach ($blogs as $blog)
                            <li><a
                                    href="{{ route('frontend.blogs.details', [$blog->cat_slug, $blog->slug]) }}">{{ $blog->title }}</a>
                            </li>
                        @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ======================= faq end  ============================ -->
@endsection

@push('script')
@endpush
