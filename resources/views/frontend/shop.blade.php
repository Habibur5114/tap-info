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
                        <a
                            href="{{ route('frontend.shop', ['category' => $row->product_cat_slug, 'slug' => $row->slug]) }}">
                            <img src="{{ asset(@$row->colorsActive->first()->image) }}"
                                class="product_image w-100 rounded" alt="First Image">
                        </a>
                    </div>

                    <div class="img_2">
                        <a
                            href="{{ route('frontend.shop', ['category' => $row->product_cat_slug, 'slug' => $row->slug]) }}">
                            <img src="{{ asset(@$row->colorsActive->skip(1)->first()->image ?? @$row->colorsActive->first()->image) }}"
                                class="w-100 rounded" alt="Second Image">
                        </a>
                    </div>

                    {{-- Add to cart button --}}
                    <div class="add_to_cart position-absolute">
                        <form id="addToCartForm-{{ $row->id }}" class="addToCartForm"
                            action="{{ route('frontend.addToCart') }}" method="post">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $row->id }}">
                            <input type="hidden" name="color_id" value="{{ @$row->colorsActive?->first()->id }}">
                            <input type="hidden" name="price" id="product-price" value="{{ $row->price }}">
                            <input type="hidden" class="qty" id="qty_number" name="qty" readonly value="1">
                            <button type="submit" class="btn btn-dark">Add to Cart</button>
                        </form>
                    </div>
                </div>
                <div class="product_content">
                    <h3 class="mb-2">
                        <a href="{{ route('frontend.shop', ['category' => $row->product_cat_slug, 'slug' => $row->slug]) }}"
                            class="title">
                            {{ $row->name }}
                        </a>
                    </h3>
                    <p class="price mb-2">{{ getCurrencySymbol() }} <span
                            class="product-price">{{ number_format($row->colorsActive->first()->extra_price ?? $row->price, 2) }}</span>
                    </p>
                </div>
                <div class="color_variation">
                    <div class="color_lists d-inline align-items-center">
                        @foreach ($row->colorsActive as $key => $color)
                            <div class="form-check d-inline">
                                <input class="form-check-input color-selector" type="radio"
                                    name="color_{{ $row->slug }}" id="color_{{ $color->id }}"
                                    data-price="{{ $color->extra_price }}" data-id="{{ $color->id }}"
                                    data-image="{{ asset($color->image) }}" {{ $loop->first ? 'checked' : '' }}>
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
        // Function to initialize the product's selected color details
        function initializeProductDetails() {
            $('.single_product').each(function() {
                const $product = $(this);
                const $firstChecked = $product.find('.color-selector:checked');

                if ($firstChecked.length) {
                    const selectedColorId = $firstChecked.data('id');
                    const selectedColorPrice = $firstChecked.data('price');

                    const newImage = $firstChecked.data('image');

                    // Set the product image
                    if (newImage) {
                        $product.find('.product_image').attr('src', newImage);
                    }

                    // Update hidden fields with the initial color ID and price
                    $product.find("input[name='color_id']").val(selectedColorId);
                    $product.find("input[name='price']").val(selectedColorPrice);

                }
            });
        }

        // Handle color change
        $('.color-selector').on('change', function() {
            const $product = $(this).closest('.single_product');
            const newImage = $(this).data('image');
            const colorId = $(this).data('id');
            const selectedColorPrice = $(this).data('price');

            // Update product image
            const $productImage = $product.find('.product_image');
            if (newImage) {
                $productImage.attr('src', newImage);
            }

            // Update the product price
            // Update the product price
            const $productPrice = $product.find('.product-price');
            if ($productPrice.length) {
                $productPrice.text(parseFloat(selectedColorPrice).toFixed(
                    2)); // Ensure the price has 2 decimal places
            }

            // Update hidden fields for price and color
            $product.find("input[name='price']").val(selectedColorPrice);
            $product.find("input[name='color_id']").val(colorId);
        });

        // Initialize product details on page load
        initializeProductDetails();
    });
</script>


<script>
    $(document).ready(function() {
        $('.addToCartForm').on('submit', function(e) {
            e.preventDefault();
            const $form = $(this);
            const formData = $form.serialize();

            $.ajax({
                url: $form.attr('action'),
                method: 'POST',
                data: formData,
                success: function(response) {
                    toastr.success(response.success);
                    // $('#cart-count').text(response.cart_count);
                    updateCartCount(response.cart_count);
                    $form[0].reset();
                },
                error: function(xhr) {
                    // Handle error response
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        let errorMessage = Object.values(errors).join('\n');
                        toastr.error(errorMessage);
                    } else if (xhr.status === 400) {
                        let errorMessage = xhr.responseJSON.error || 'An error occurred.';
                        toastr.error(errorMessage);
                    } else {
                        toastr.error('Something went wrong. Please try again.');
                    }
                }
            });
        });

        function updateCartCount(cartCount) {
            $('#cart-count').text(cartCount);

            // Show or hide the cart count based on the quantity
            if (cartCount > 0) {
                $('#cart-count').removeClass('d-none');
            } else {
                $('#cart-count').addClass('d-none');
            }

            // Update cart item display in other places (like cart items in the sidebar)
            $('.cart-items').text(cartCount);
        }
    });
</script>
@endpush
