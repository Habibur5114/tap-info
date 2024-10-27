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
    .page-link {
    box-shadow: none !important;
    margin: 0px 11px;
    border-radius: 50px !important;
    color: #212122;
    font-weight: 600;
    width: 45px;
    height: 45px;
    text-align: center;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #EEE;
}
</style>
@endpush
@php
    $lang = checkFrontLanguageSession() ?? geDefaultLanguage()->iso_code;
@endphp
@section('content')
    <!-- ======================= breadcrumb start  ============================ -->
@section('breadcrumb')
    <li class="breadcrumb-item">{{ __('main.shop') }}</li>
@endsection
<!-- ======================= breadcrumb end  ============================ -->
<div class="container py-5">
    <div class="text-center mb-4">
        <h1 class="fw-bold fs-2">{{ __('main.our_shop') }}</h1>
        <p class="fs-5">{{ __('main.discover_our_collection_of_products') }}</p>
    </div>

    <div class="row gy-4">
        <!-- Product 1 -->
        @for ($i = 0; $i <= 7; $i++)
            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="card product-card h-100 border rounded">
                    <img src="{{ asset('assets/front/images/product1.webp') }}" class="card-img-top" alt="Product 1">
                    <div class="card-body py-0 pb-4 text-center">
                        <h5 class="fs-5 mb-3">
                            <a href="#" class="text-dark">Lorem ipsum, dolor sit amet consectetur adipisicing elit.</a>
                        </h5>
                        <p class="fs-5 text-primary">$20.00</p>
                        <hr>
                        <a href="#" class="text-dark fs-6">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-shopping-cart">
                                <circle cx="8" cy="21" r="1" />
                                <circle cx="19" cy="21" r="1" />
                                <path
                                    d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                            </svg>
                            {{ __('main.add_to_cart') }}
                        </a>
                    </div>
                </div>
            </div>
        @endfor
    </div>

    <!-- Pagination (optional) -->
    <nav class="mt-5">
        <ul class="pagination justify-content-center mt-4">
            <li class="page-item disabled">
                <a class="page-link" href="#" tabindex="-1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-left"><path d="m15 18-6-6 6-6"/></svg>
                </a>
            </li>
            <li class="page-item"><a class="page-link" href="#">1</a></li>
            <li class="page-item"><a class="page-link" href="#">2</a></li>
            <li class="page-item"><a class="page-link" href="#">3</a></li>
            <li class="page-item">
                <a class="page-link" href="#">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-right"><path d="m9 18 6-6-6-6"/></svg>
                </a>
            </li>
        </ul>
    </nav>
</div>
@endsection

@push('script')
@endpush
