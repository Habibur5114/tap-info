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
    <div class="section_heading text-center mb-5">
        <h1 class="title fs-2">{{ __('main.our_shop') }}</h1>
        <p class="subtitle">{{ __('main.discover_our_collection_of_products') }}</p>
    </div>

    <div class="row gy-5  row-cols-1 row-cols-sm-2 row-cols-md-2 row-cols-lg-3 row-cols-xl-4">
        @forelse ($products as $row)
            <div class="single_product position-relative">
                <div class="product_tag">
                    <span class="text-uppercase">New</span>
                </div>
                <div class="content_image position-relative mb-4 overflow-hidden text-center">
                    <div class="img_1">
                        <a href="{{ route('frontend.shop.details') }}">
                            <img src="{{ asset('assets/images/products/1.webp') }}" class="w-100 rounded"
                                alt="">
                        </a>
                    </div>
                    <div class="img_2">
                        <a href="{{ route('frontend.shop.details') }}">
                            <img src="{{ asset('assets/images/products/2.webp') }}" class="w-100 rounded"
                                alt="">
                        </a>
                    </div>
                    <div class="add_to_cart position-absolute">
                        <a href="#" class="btn btn-dark">Add to Cart</a>
                    </div>
                </div>
                <div class="product_content ">
                    <h3 class="mb-2"><a href="#" class="title">{{ $row->title }}</a></h3>
                    <p class="price mb-2">{{ getCurrencySymbol(3) }} {{ $row->price }}</p>
                </div>
                <div class="color_variation">
                    <div class="color_lists d-inline align-items-center">
                        @foreach ($row->colors as $color)
                            <div class="form-check d-inline">
                                <input class="form-check-input" type="radio" name="color"
                                    id="color_{{ $color->id }}" value="{{ $color->color_code }}">
                                <label class="form-check-label color_{{ $color->id }}"
                                    for="color_{{ $color->id }}"></label>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center">No products available.</p>
        @endforelse
        {{-- @for ($i = 0; $i < 4; $i++) --}}
        {{-- product --}}
        {{-- <div class="single_product position-relative">
                <div class="product_tag">
                    <span class="text-uppercase">WholeSale</span>
                </div>
                <div class="content_image position-relative mb-4 overflow-hidden text-center">
                    <div class="img_1">
                        <a href="{{ route('frontend.shop.details') }}">
                            <img src="{{ asset('assets/images/products/1.webp') }}" class="w-100 rounded"
                                alt="">
                        </a>
                    </div>
                    <div class="img_2">
                        <a href="{{ route('frontend.shop.details') }}">
                            <img src="{{ asset('assets/images/products/2.webp') }}" class="w-100 rounded"
                                alt="">
                        </a>
                    </div>
                    <div class="add_to_cart position-absolute">
                        <a href="#" class="btn btn-dark">Add to Cart</a>
                    </div>
                </div>
                <div class="product_content ">
                    <h3 class="mb-2"><a href="#" class="title">Taponlink Card Lux</a></h3>
                    <p class="price mb-2">TK 34,545</p>
                </div>
                <div class="color_variation">
                    <div class="color_lists d-inline align-items-center">
                        <div class="form-check d-inline">
                            <input class="form-check-input" type="radio" name="color" id="color_1"
                                value="#8f60DE">
                            <label class="form-check-label color_1" for="color_1"></label>
                        </div>
                        <div class="form-check d-inline">
                            <input class="form-check-input" type="radio" name="color" id="color_2"
                                value="#3A59AE">
                            <label class="form-check-label color_2" for="color_2"></label>
                        </div>
                        <div class="form-check d-inline">
                            <input class="form-check-input" type="radio" name="color" id="color_3"
                                value="#628AF8">
                            <label class="form-check-label color_3" for="color_3"></label>
                        </div>
                        <div class="form-check d-inline">
                            <input class="form-check-input" type="radio" name="color" id="color_4"
                                value="#6DD3C7">
                            <label class="form-check-label color_4" for="color_4"></label>
                        </div>
                        <div class="form-check d-inline">
                            <input class="form-check-input" type="radio" name="color" id="color_5"
                                value="#3BB55D">
                            <label class="form-check-label color_5" for="color_5"></label>
                        </div>
                    </div>
                </div>
            </div> --}}
        {{-- product --}}
        {{-- <div class="single_product position-relative">
                <div class="product_tag">
                    <span class="text-uppercase bundle">Bundle</span>
                </div>
                <div class="content_image position-relative mb-4 overflow-hidden text-center">
                    <div class="img_1">
                        <a href="{{ route('frontend.shop.details') }}">
                            <img src="{{ asset('assets/images/products/3.webp') }}" class="w-100 rounded"
                                alt="">
                        </a>
                    </div>
                    <div class="img_2">
                        <a href="{{ route('frontend.shop.details') }}">
                            <img src="{{ asset('assets/images/products/4.webp') }}" class="w-100 rounded"
                                alt="">
                        </a>
                    </div>
                    <div class="add_to_cart position-absolute">
                        <a href="#" class="btn btn-dark">Add to Cart</a>
                    </div>
                </div>
                <div class="product_content ">
                    <h3 class="mb-2"><a href="#" class="title">Taponlink Card Lux</a></h3>
                    <p class="price mb-2">TK 34,545</p>
                </div>
                <div class="color_variation">
                    <div class="color_lists d-inline align-items-center">
                        <div class="form-check d-inline">
                            <input class="form-check-input" type="radio" name="color" id="color_1"
                                value="#8f60DE">
                            <label class="form-check-label color_1" for="color_1"></label>
                        </div>
                        <div class="form-check d-inline">
                            <input class="form-check-input" type="radio" name="color" id="color_2"
                                value="#3A59AE">
                            <label class="form-check-label color_2" for="color_2"></label>
                        </div>
                        <div class="form-check d-inline">
                            <input class="form-check-input" type="radio" name="color" id="color_3"
                                value="#628AF8">
                            <label class="form-check-label color_3" for="color_3"></label>
                        </div>
                        <div class="form-check d-inline">
                            <input class="form-check-input" type="radio" name="color" id="color_4"
                                value="#6DD3C7">
                            <label class="form-check-label color_4" for="color_4"></label>
                        </div>
                        <div class="form-check d-inline">
                            <input class="form-check-input" type="radio" name="color" id="color_5"
                                value="#3BB55D">
                            <label class="form-check-label color_5" for="color_5"></label>
                        </div>
                    </div>
                </div>
            </div> --}}
        {{-- product --}}
        {{-- <div class="single_product position-relative">
                <div class="product_tag">
                    <span class="text-uppercase customize">Customize</span>
                </div>
                <div class="content_image position-relative mb-4 overflow-hidden text-center">
                    <div class="img_1">
                        <a href="{{ route('frontend.shop.details') }}">
                            <img src="{{ asset('assets/images/products/5.webp') }}" class="w-100 rounded"
                                alt="">
                        </a>
                    </div>
                    <div class="img_2">
                        <a href="{{ route('frontend.shop.details') }}">
                            <img src="{{ asset('assets/images/products/6.webp') }}" class="w-100 rounded"
                                alt="">
                        </a>
                    </div>
                    <div class="add_to_cart position-absolute">
                        <a href="#" class="btn btn-dark">Add to Cart</a>
                    </div>
                </div>
                <div class="product_content ">
                    <h3 class="mb-2"><a href="#" class="title">Taponlink Card Lux</a></h3>
                    <p class="price mb-2">TK 34,545</p>
                </div>
                <div class="color_variation">
                    <div class="color_lists d-inline align-items-center">
                        <div class="form-check d-inline">
                            <input class="form-check-input" type="radio" name="color" id="color_1"
                                value="#8f60DE">
                            <label class="form-check-label color_1" for="color_1"></label>
                        </div>
                        <div class="form-check d-inline">
                            <input class="form-check-input" type="radio" name="color" id="color_2"
                                value="#3A59AE">
                            <label class="form-check-label color_2" for="color_2"></label>
                        </div>
                        <div class="form-check d-inline">
                            <input class="form-check-input" type="radio" name="color" id="color_3"
                                value="#628AF8">
                            <label class="form-check-label color_3" for="color_3"></label>
                        </div>
                        <div class="form-check d-inline">
                            <input class="form-check-input" type="radio" name="color" id="color_4"
                                value="#6DD3C7">
                            <label class="form-check-label color_4" for="color_4"></label>
                        </div>
                        <div class="form-check d-inline">
                            <input class="form-check-input" type="radio" name="color" id="color_5"
                                value="#3BB55D">
                            <label class="form-check-label color_5" for="color_5"></label>
                        </div>
                    </div>
                </div>
            </div> --}}
        {{-- @endfor --}}
    </div>

</div>
@endsection

@push('script')
@endpush
