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

                </div>
            </div>
            <div class="col-lg-6">
                <div class="shop_info">
                    <h3>Taponlink Card Lux</h3>
                    <div class="shop_rating mb-3">
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        Based on 50,000+ reviews
                    </div>
                    <div class="price mb-3">$ 3,700.00</div>
                    <div class="delivery_date mb-3"><strong>Delivery Between:</strong> Sat Nov 23 - Sat Nov 30</div>
                    <div class="color mb-3">
                        <h6 class="mb-3">Color: <span id="color_name">Black</span></h6>
                        <div class="color_variation">
                            <div class="color_lists d-inline align-items-center">
                                <div class="form-check d-inline">
                                    <input class="form-check-input" type="radio" checked name="color" id="color_1"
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
                    </div>
                    <div class="color mb-3">
                        <h6>Quantity:</h6>
                    </div>
                </div>
            </div>
        </div>


        <div class="mt-4">
            <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link mb-2 me-3 active" id="pills-home-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home"
                        aria-selected="true">Description</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link mb-2 me-3" id="pills-profile-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile"
                        aria-selected="false">Compatibility</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-contact-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-contact" type="button" role="tab" aria-controls="pills-contact"
                        aria-selected="false">Shipping & Returns</button>
                </li>
            </ul>
            <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab"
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
@endsection
@push('script')
@endpush
