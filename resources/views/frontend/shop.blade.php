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
        @foreach ($products as $row)
            <div class="single_product position-relative">
                <div class="product_tag">
                    <span class="text-uppercase">New</span>
                </div>
                <div class="content_image position-relative mb-4 overflow-hidden text-center">
                    <div class="img_1">
                        <a href="{{ route('frontend.shop', ['category'=>$row->product_cat_slug,'slug'=>$row->slug]) }}">
                            <img src="{{ asset($row->colors->first()->image) }}" class="product_image w-100 rounded"
                                alt="First Image">
                        </a>
                    </div>

                    <div class="img_2">
                        <a href="{{ route('frontend.shop', ['category'=>$row->product_cat_slug,'slug'=>$row->slug]) }}">
                            <img src="{{ asset($row->colors->skip(1)->first()->image ?? $row->colors->first()->image) }}"
                                class="w-100 rounded" alt="Second Image">
                        </a>
                    </div>

                    {{-- Add to cart button --}}
                    <div class="add_to_cart position-absolute">
                        <a href="#" class="btn btn-dark">Add to Cart</a>
                    </div>
                </div>
                <div class="product_content">
                    <h3 class="mb-2">
                        <a href="{{ route('frontend.shop', ['category'=>$row->product_cat_slug,'slug'=>$row->slug]) }}" class="title">
                            {{ $row->name }}
                        </a>
                    </h3>
                    <p class="price mb-2">{{ getCurrencySymbol() }} {{ number_format($row->price, 2) }}</p>
                </div>
                <div class="color_variation">
                    <div class="color_lists d-inline align-items-center">
                        @foreach ($row->colors as $key => $color)
                            <div class="form-check d-inline">
                                <input class="form-check-input color-selector" type="radio"
                                    name="color_{{ $row->slug }}" id="color_{{ $color->id }}"
                                    data-id="{{ $color->id }}" data-image="{{ asset($color->image) }}"
                                    {{ $loop->first ? 'checked' : '' }}>
                                <label class="form-check-label" for="color_{{ $color->id }}"
                                    style="background-color: {{ $color->color_code }}">
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

@endsection

@push('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        // Handle color change
        $('.color-selector').on('change', function() {
            const $product = $(this).closest('.single_product');
            const newImage = $(this).data('image');
            const colorId = $(this).data('id');

            const $productImage = $product.find('.product_image');
            if (newImage) {
                $productImage.attr('src', newImage);
            }
        });

        // Set initial image based on the first selected color
        $('.single_product').each(function() {
            const $firstChecked = $(this).find('.color-selector:checked');

            if ($firstChecked.length) {
                const newImage = $firstChecked.data('image');
                $(this).find('.product_image').attr('src', newImage);
            }
        });
    });
</script>
@endpush
