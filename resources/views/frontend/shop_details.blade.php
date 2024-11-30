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


<!-- ======================= shop details start   ============================ -->
<div class="shop_sections py-5">
    <div class="container">
        <div class="row gy-4 gy-lg-0">
            <div class="col-lg-6">
                <div class="shop_gallery">
                    <div class="swiper swiperGallery">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <img src="{{ asset('assets/images/products/1.webp') }}" alt="Image">
                            </div>
                            <div class="swiper-slide">
                                <img src="{{ asset('assets/images/products/2.webp') }}" alt="Image">
                            </div>
                            <div class="swiper-slide">
                                <img src="{{ asset('assets/images/products/3.webp') }}" alt="Image">
                            </div>
                            <div class="swiper-slide">
                                <img src="{{ asset('assets/images/products/4.webp') }}" alt="Image">
                            </div>
                            <div class="swiper-slide">
                                <img src="{{ asset('assets/images/products/5.webp') }}" alt="Image">
                            </div>
                            <div class="swiper-slide">
                                <img src="{{ asset('assets/images/products/6.webp') }}" alt="Image">
                            </div>
                        </div>
                        {{-- <div class="swiper-button-next"></div> --}}
                        {{-- <div class="swiper-button-prev"></div> --}}
                    </div>
                    <div thumbsSlider="" class="swiper swiperThumbs">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <img src="{{ asset('assets/images/products/1.webp') }}" alt="Image">
                            </div>
                            <div class="swiper-slide">
                                <img src="{{ asset('assets/images/products/2.webp') }}" alt="Image">
                            </div>
                            <div class="swiper-slide">
                                <img src="{{ asset('assets/images/products/3.webp') }}" alt="Image">
                            </div>
                            <div class="swiper-slide">
                                <img src="{{ asset('assets/images/products/4.webp') }}" alt="Image">
                            </div>
                            <div class="swiper-slide">
                                <img src="{{ asset('assets/images/products/5.webp') }}" alt="Image">
                            </div>
                            <div class="swiper-slide">
                                <img src="{{ asset('assets/images/products/6.webp') }}" alt="Image">
                            </div>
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
                    <div class="price mb-3">{{ getCurrencySymbol() }} {{ $product->price }}</div>
                    <div class="delivery_date mb-3"><strong class="text-primary">Delivery Between:</strong> Sat Nov 23 -
                        Sat Nov 30</div>
                    <div class="color mb-3">
                        <h6 class="mb-3">Color: <span id="color_name">Black</span></h6>
                        <div class="color_variation">
                            <div class="color_lists d-inline align-items-center">
                                @foreach ($product->colors as $item)
                                    <div class="form-check d-inline">
                                        <input class="form-check-input" type="radio" checked name=""
                                            id="" value="{{ $item->color_code }}">
                                        <label class="form-check-label " for=""></label>
                                    </div>
                                @endforeach

                                {{-- <div class="form-check d-inline">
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
                                </div> --}}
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
                                        stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-minus">
                                        <path d="M5 12h14" />
                                    </svg>
                                </div>
                                <div class="">
                                    <input type="number" class="qty" id="qty_number" readonly min="1"
                                        max="100" value="1">
                                </div>
                                <div class="qty_btn qty_plus">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus">
                                        <path d="M5 12h14" />
                                        <path d="M12 5v14" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="add_to_cart">
                        <a href="#" class="btn btn-primary w-100 rounded-pill py-3">Add to Cart</a>
                    </div>

                </div>
            </div>
        </div>
        <div class="mt-5">
            <ul class="nav nav-pills nav-fill mb-4 p-0" id="pills-tab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link d-flex align-items-center justify-content-center active"
                        id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button"
                        role="tab" aria-controls="pills-home" aria-selected="true">
                        <div class="me-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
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
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-monitor-smartphone">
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
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-truck">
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
                <div class="tab-pane fade show active" id="pills-home" role="tabpanel"
                    aria-labelledby="pills-home-tab" tabindex="0">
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

        // quantity
        $(".qty_plus").click(function() {
            $("#qty_number").val(parseInt($("#qty_number").val()) + 1);
        });

        $(".qty_minus").click(function() {
            var currentValue = parseInt($("#qty_number").val());
            if (currentValue > 1) {
                $("#qty_number").val(currentValue - 1);
            }
        });

        // gallery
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
        var swiper2 = new Swiper(".swiperGallery", {
            spaceBetween: 10,
            centeredSlides: true,
            thumbs: {
                swiper: swiper,
            },
        });
    });
</script>
@endpush
