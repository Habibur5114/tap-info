@extends('frontend.layouts2.master')

@section('title')
    {{ $title ?? '' }}
@endsection

@section('meta')
    <meta property="og:title" content="{{ $seo->title ?? $og_title }}" />
    <meta property="og:description" content="{{ $seo->description ?? $og_description }}" />
    <meta property="og:image" content="{{ asset($seo->image ?? $og_image) }}" />
    <meta name="description" content="{{ $seo->meta_description ?? $og_description }}">
    <meta name="keywords" content="{{ $seo->keywords ?? $meta_keywords }}">
@endsection

@push('style')
    {{-- <style>
        .swiperThumbs {
            position: relative;
            display: flex;
            justify-content: center;
            /* Center the swiper container */
            align-items: center;
            /* Vertically center the swiper */
            width: 100%;
            /* Ensure it spans full width */
            height: 100%;
            /* Ensure it spans full height */
        }

        #swiperThumbs {
            display: flex;
            justify-content: center;
            /* Center the swiper-slide items */
            align-items: center;
            /* Vertically align the images */
            gap: 10px;
            /* Add space between the images if needed */
        }

        .swiper-slide img {
            max-width: 100%;
            /* Ensure images fit within their container */
            height: auto;
            /* Maintain aspect ratio */
            object-fit: cover;
            /* Optional: Ensure images cover the area of the swiper */
        }

        .swiper-prev,
        .swiper-next {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            /* Vertically center the buttons */
            background: rgba(0, 0, 0, 0.5);
            /* Optional: Add background color to the arrows */
            padding: 10px;
            border-radius: 50%;
            cursor: pointer;
            z-index: 10;
        }

        .swiper-prev {
            left: 10px;
            /* Position the previous button on the left */
        }

        .swiper-next {
            right: 10px;
            /* Position the next button on the right */
        }
    </style> --}}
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


<!-- ======================= shop details start   ============================ -->
<div class="shop_sections py-5">
    <div class="container">
        <div class="row gy-4 gy-lg-0">
            <div class="col-lg-6">
                <div class="shop_gallery">
                    <div class="swiper swiperGallery">
                        <div class="swiper-wrapper">
                            @foreach ($product->colors as $color)
                                <div class="swiper-slide single_product">
                                    <img src="{{ asset($color->image) }}" alt="Image">
                                </div>
                            @endforeach

                        </div>
                        {{-- <div class="swiper-button-next"></div> --}}
                        {{-- <div class="swiper-button-prev"></div> --}}
                    </div>
                    <div thumbsSlider="" id="swiperThumbs" class=" swiper swiperThumbs">
                        <div class="swiper-wrapper">
                            @foreach ($product->colors as $color)
                                <div class="swiper-slide">
                                    <img src="{{ asset($color->image) }}" alt="Image">
                                </div>
                            @endforeach

                        </div>
                        <div class="swiper-next">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-chevron-right">
                                <path d="m9 18 6-6-6-6" />
                            </svg>
                        </div>
                        <div class="swiper-prev">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-chevron-left">
                                <path d="m15 18-6-6 6-6" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <form id="addToCartForm" action="{{ route('frontend.addToCart') }}" method="post">
                    @csrf
                    <div class="shop_info">
                        <h3>{{ $product->name }}</h3>
                        <div class="shop_rating mb-3">
                            <i class="star fa fa-star"></i>
                            <i class="star fa fa-star"></i>
                            <i class="star fa fa-star"></i>
                            <i class="star fa fa-star"></i>
                            <i class="star fa fa-star"></i>
                            <span>Based on 50,000+ reviews</span>
                        </div>
                        <div class="price mb-3">{{ getCurrencySymbol() }} <span
                                id="product-price">{{ $product->price }}</span></div>
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="color_id" value="{{ $product->colors?->first()->id }}">
                        <input type="hidden" name="price" id="product-price" value="{{ $product->price }}">
                        {{-- <div class="delivery_date mb-3"><strong class="text-primary">Delivery Between:</strong> Sat Nov
                            23 -
                            Sat Nov 30</div> --}}
                        <div class="color mb-3">
                            <h6 class="mb-3">Color: <span id="color_name">{{ $color->name }}</span></h6>
                            <div class="color_variation">
                                <div class="color_lists d-inline align-items-center">
                                    @foreach ($product->colors as $color)
                                        <div class="form-check d-inline swiper-slide">
                                            <input class="form-check-input color-selector" type="radio" name="color"
                                                data-image="{{ asset($color->image) }}" data-id="{{ $color->id }}"
                                                data-name="{{ $color->name }}" data-price="{{ $color->extra_price }}"
                                                {{ $loop->first ? 'checked' : '' }} id="color_{{ $color->id }}"
                                                value="{{ $color->color_code }}">
                                            <label class="form-check-label color_{{ $color->id }}"
                                                for="color_{{ $color->id }}"
                                                style="background-color: {{ $color->color_code }}"></label>
                                        </div>
                                    @endforeach

                                </div>
                            </div>
                        </div>
                        <div class="quantity">
                            <h6>Quantity:</h6>
                            <div class="qty_items mb-3 border rounded-pill">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="qty_btn qty_minus">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="lucide lucide-minus">
                                            <path d="M5 12h14" />
                                        </svg>
                                    </div>
                                    <div class="">
                                        <input type="number" class="qty" id="qty_number" name="qty" readonly
                                            min="1" max="100" value="1">
                                    </div>
                                    <div class="qty_btn qty_plus">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="lucide lucide-plus">
                                            <path d="M5 12h14" />
                                            <path d="M12 5v14" />
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="add_to_cart">
                            <button type="submit" class="btn btn-primary w-100 rounded-pill py-3">Add to
                                Cart</button>
                            <a href="{{ route('frontend.shop') }}"
                                class="btn btn-success w-100 rounded-pill py-3 mt-2">Continue Shopping</a>
                        </div>
                </form>
            </div>
        </div>
    </div>
    <div class="mt-5">
        <ul class="nav nav-pills nav-fill mb-4 p-0" id="pills-tab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link d-flex align-items-center justify-content-center active" id="pills-home-tab"
                    data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab"
                    aria-controls="pills-home" aria-selected="true">
                    <div class="me-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round"
                            class="icon icon-tabler icons-tabler-outline icon-tabler-info-octagon">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path
                                d="M12.802 2.165l5.575 2.389c.48 .206 .863 .589 1.07 1.07l2.388 5.574c.22 .512 .22 1.092 0 1.604l-2.389 5.575c-.206 .48 -.589 .863 -1.07 1.07l-5.574 2.388c-.512 .22 -1.092 .22 -1.604 0l-5.575 -2.389a2.036 2.036 0 0 1 -1.07 -1.07l-2.388 -5.574a2.036 2.036 0 0 1 0 -1.604l2.389 -5.575c.206 -.48 .589 -.863 1.07 -1.07l5.574 -2.388a2.036 2.036 0 0 1 1.604 0z" />
                            <path d="M12 9h.01" />
                            <path d="M11 12h1v4h1" />
                        </svg>
                    </div>
                    <span>Description</span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link d-flex align-items-center justify-content-center" id="pills-profile-tab"
                    data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab"
                    aria-controls="pills-profile" aria-selected="false">
                    <div class="icon me-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-monitor-smartphone">
                            <path d="M18 8V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v7a2 2 0 0 0 2 2h8" />
                            <path d="M10 19v-3.96 3.15" />
                            <path d="M7 19h5" />
                            <rect width="6" height="10" x="16" y="12" rx="2" />
                        </svg>
                    </div>
                    <span>Compatibility</span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link d-flex align-items-center justify-content-center border-end-0"
                    id="pills-contact-tab" data-bs-toggle="pill" data-bs-target="#pills-contact" type="button"
                    role="tab" aria-controls="pills-contact" aria-selected="false">
                    <div class="icon me-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-truck">
                            <path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2" />
                            <path d="M15 18H9" />
                            <path
                                d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14" />
                            <circle cx="17" cy="18" r="2" />
                            <circle cx="7" cy="18" r="2" />
                        </svg>
                    </div>
                    <span>Shipping & Returns</span>
                </button>
            </li>
        </ul>
        <div class="tab-content" id="pills-tabContent">
            <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab"
                tabindex="0">
                <div class="shop_details_tap">
                    {!! $product->description !!}
                </div>
            </div>
            <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab"
                tabindex="0">
                <div class="shop_details_tap">
                    <p class="mb-3">
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. In perspiciatis atque possimus
                        tempore. Amet cum impedit, sequi soluta officia earum eos unde quo quos architecto expedita?
                        Officia, itaque libero ipsam fugit incidunt ea mollitia fugiat magnam ad cumque, labore
                        maxime quam? Ducimus ipsa corrupti reiciendis a molestiae non asperiores ipsam?
                    </p>
                    <p>
                        Lorem ipsum dolor, sit amet consectetur adipisicing elit. Voluptatibus pariatur corporis
                        harum deserunt in! Est dolor doloribus omnis voluptates accusamus praesentium odit veritatis
                        voluptate impedit eos a, exercitationem repudiandae id minima tempore libero, eveniet eaque
                        laboriosam iusto dicta quaerat error ad! Atque rerum similique voluptatibus provident vitae
                        quisquam error eum deleniti maiores omnis unde praesentium quis dolore tempore, porro totam
                        dolorem perferendis numquam optio, quae deserunt. Amet laboriosam aliquam odio optio numquam
                        possimus officiis nulla consectetur exercitationem minima voluptate repellat, iusto ipsam
                        asperiores veniam ipsa ea distinctio dolore modi atque deserunt quam voluptatum perferendis.
                        Optio esse quidem ratione excepturi doloribus!
                    </p>
                </div>
            </div>
            <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab"
                tabindex="0">
                <div class="shop_details_tap">
                    <p class="mb-3">
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. In perspiciatis atque possimus
                        tempore. Amet cum impedit, sequi soluta officia earum eos unde quo quos architecto expedita?
                        Officia, itaque libero ipsam fugit incidunt ea mollitia fugiat magnam ad cumque, labore
                        maxime quam? Ducimus ipsa corrupti reiciendis a molestiae non asperiores ipsam?
                    </p>
                    <p>
                        Lorem ipsum dolor, sit amet consectetur adipisicing elit. Voluptatibus pariatur corporis
                        harum deserunt in! Est dolor doloribus omnis voluptates accusamus praesentium odit veritatis
                        voluptate impedit eos a, exercitationem repudiandae id minima tempore libero, eveniet eaque
                        laboriosam iusto dicta quaerat error ad! Atque rerum similique voluptatibus provident vitae
                        quisquam error eum deleniti maiores omnis unde praesentium quis dolore tempore, porro totam
                        dolorem perferendis numquam optio, quae deserunt. Amet laboriosam aliquam odio optio numquam
                        possimus officiis nulla consectetur exercitationem minima voluptate repellat, iusto ipsam
                        asperiores veniam ipsa ea distinctio dolore modi atque deserunt quam voluptatum perferendis.
                        Optio esse quidem ratione excepturi doloribus!
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<!-- ======================= shop details end  ============================ -->

<!-- ======================= how it work start  ============================ -->
<div class="how_it_work py-5 border-top border-bottom border-light-subtle">
    <div class="container">
        <div class="section_heading mb-5 text-center">
            <h4 class="title">How it Work</h4>
        </div>

        <div class="row gy-4 text-center  mb-xl-5">
            <div class="col-sm-6 col-xl-3">
                <div class="card h-100 work_step bg-white p-4 border rounded-4 border-light border-light-subtle">
                    <div class="step_num mb-3">1</div>
                    <div class="step_info">
                        Order your Popl accessory right now
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div
                    class="card h-100 mt-xl-5 work_step bg-white p-4 border rounded-4 border-light border-light-subtle">
                    <div class="step_num mb-3">2</div>
                    <div class="step_info">
                        Setup your digital business card through our free mobile app or dashboard
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card h-100 work_step bg-white p-4 border rounded-4 border-light border-light-subtle">
                    <div class="step_num mb-3">3</div>
                    <div class="step_info">
                        Once delivered, scan the QR code on your Popl accessory to activate
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div
                    class="card h-100 mt-xl-5 work_step bg-white p-4 border rounded-4 border-light border-light-subtle">
                    <div class="step_num mb-3">4</div>
                    <div class="step_info">
                        Start sharing your info using your Popl accessory
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
<!-- ======================= how it work end  ============================ -->

@endsection
@push('script')
<script>
    $(document).ready(function() {
        // Update the main image when a color is selected
        $(".color-selector").change(function() {
            var selectedImage = $(this).data("image");
            var selectedColorId = $(this).data("id");

            var selectedColorName = $(this).data("name");
            var selectedColorPrice = $(this).data("price");

            // Update the main image in the gallery
            $(".swiperGallery .swiper-slide img").attr("src", selectedImage);
            $("#color_name").text(selectedColorName);

            // If selectedColorPrice is null, show the base product price
            if (selectedColorPrice === null || selectedColorPrice === "") {
                selectedColorPrice = "{{ $product->price }}"; // Use the base price
            }

            // Update the product price
            $("#product-price").text(selectedColorPrice);
            $("input[name='price']").val(selectedColorPrice);
            $("input[name='color_id']").val(selectedColorId);

            // Sync the gallery with the selected color
            var slideIndex = $(this).closest(".form-check").index();
            swiper2.slideTo(slideIndex);
        });

        // Initialize Swiper for thumbnails
        var swiper = new Swiper(".swiperThumbs", {
            spaceBetween: 10,
            slidesPerView: 5,
            freeMode: true,
            watchSlidesProgress: true,
            navigation: {
                nextEl: ".swiper-next",
                prevEl: ".swiper-prev",
            },
            breakpoints: {
                0: {
                    slidesPerView: 2
                },
                450: {
                    slidesPerView: 3
                },
                576: {
                    slidesPerView: 4
                },
                768: {
                    slidesPerView: 5
                },
                992: {
                    slidesPerView: 4
                },
                1400: {
                    slidesPerView: 5
                },
            },
        });

        // Initialize Swiper for gallery
        var swiper2 = new Swiper(".swiperGallery", {
            spaceBetween: 10,
            centeredSlides: true,
            thumbs: {
                swiper: swiper
            },
            on: {
                slideChange: function() {
                    // Get the current active slide index
                    var currentSlideIndex = swiper2.activeIndex;

                    // Sync the corresponding color selector
                    $(".color-selector").each(function(index) {
                        if (index === currentSlideIndex) {
                            $(this).prop("checked", true).trigger("change");
                        }
                    });
                },
            },
        });

        // Quantity increase/decrease
        $(".qty_plus").click(function() {
            var quantity = parseInt($("#qty_number").val()) + 1;
            $("#qty_number").val(quantity);
        });

        $(".qty_minus").click(function() {
            var quantity = parseInt($("#qty_number").val());
            if (quantity > 1) {
                $("#qty_number").val(quantity - 1);
            }
        });
    });
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#addToCartForm').on('submit', function(e) {
            e.preventDefault(); // Prevent the default form submission

            let formData = $(this).serialize(); // Serialize the form data

            $.ajax({
                url: $(this).attr('action'), // Use the form's action attribute
                method: 'POST', // Use POST method
                data: formData,
                success: function(response) {
                    // Handle success response
                    toastr.success(response.success);
                    // $('#cart-count').text(response.cart_count);
                    updateCartCount(response.cart_count);

                },
                error: function(xhr) {
                    // Handle error response
                    if (xhr.status === 422) {
                        // Validation errors
                        let errors = xhr.responseJSON.errors;
                        let errorMessage = Object.values(errors).join('\n');
                        toastr.error(errorMessage);
                    } else if (xhr.status === 400) {
                        // Custom application errors
                        let errorMessage = xhr.responseJSON.error || 'An error occurred.';
                        toastr.error(errorMessage);
                    } else {
                        // General errors
                        toastr.error('Something went wrong. Please try again.');
                    }
                }
            });
        });

        function updateCartCount(cartCount) {
            $('.cart-count').text(cartCount);

            // Show or hide the cart count based on the quantity
            if (cartCount > 0) {
                $('.cart-count').removeClass('d-none');
            } else {
                $('.cart-count').addClass('d-none');
            }

            // Update cart item display in other places (like cart items in the sidebar)
            $('.cart-items').text(cartCount);
        }
    });
</script>
@endpush
