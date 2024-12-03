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
        /* Styling the placeholder */
        ::placeholder {
            color: #888787 !important;
            font-weight: bold;
            /* Bold text */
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
<section class="h-100 h-custom bg-white">
    <div class="container-fluid">
        <div class="row">
            <!-- Left Side: Scrollable Form -->
            <div class="col-md-7 left-section">
                <div class="row justify-content-end">
                    <div class="col-md-8 m-5 p-5">
                        <form>
                            <div class="mb-3">
                                <h3>Shipping Information</h3>
                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" id=""
                                            placeholder="First Name">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" id=""
                                            placeholder="Last Name">
                                    </div>
                                </div>

                            </div>
                            <div class="mb-3">
                                <textarea class="form-control" id="address" rows="2" placeholder="Address"></textarea>
                            </div>
                            {{-- <div class="mb-3">
                                <textarea class="form-control" id="address" rows="2" placeholder="Apartment,Suite,etc (Optional) "></textarea>
                            </div> --}}
                            <div class="mb-3">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="" class="form-label">Country</label>
                                        <select class="form-select" id="">
                                            <option selected disabled>Select Country</option>
                                            @foreach ($countries as $item)
                                                <option value="{{ $item->id }}">{{ $item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="" class="form-label">City</label>
                                        <select class="form-select" id="">
                                            <option selected disabled>Select City</option>
                                            @foreach ($cities as $item)
                                                <option value="{{ $item->id }}">{{ $item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                            </div>
                            <div class="mb-3">
                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" id=""
                                            placeholder="Postal Code">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="number" class="form-control" id="" placeholder="Phone">
                                    </div>
                                </div>

                            </div>

                            <div class="mb-3">
                                <label class="form-label">Select Payment Method</label>
                                <div class="d-flex">
                                    <div class="form-check d-flex align-items-center m-3">
                                        <input type="radio" class="form-check-input me-2" id="paypal"
                                            name="payment-method" value="paypal" checked>
                                        <label class="form-check-label d-flex align-items-center" for="paypal">
                                            <img src="https://www.paypalobjects.com/webstatic/icon/pp258.png"
                                                alt="PayPal" width="30" class="me-2 rounded-circle">
                                            PayPal
                                        </label>
                                    </div>
                                    <div class="form-check d-flex align-items-center m-3">
                                        <input type="radio" class="form-check-input me-2" id="stripe"
                                            name="payment-method" value="stripe">
                                        <label class="form-check-label d-flex align-items-center" for="stripe">
                                            <img src="https://stripe.com/img/v3/home/twitter.png" alt="Stripe"
                                                width="30" class="me-2 rounded-circle">
                                            Stripe
                                        </label>
                                    </div>
                                    <div class="form-check d-flex align-items-center m-3">
                                        <input type="radio" class="form-check-input me-2" id="cod"
                                            name="payment-method" value="cod">
                                        <label class="form-check-label d-flex align-items-center" for="cod">
                                            {{-- <img src="https://via.placeholder.com/30?text=COD" alt="Cash on Delivery"
                                                width="30" class="me-2 rounded-circle"> --}}
                                            Cash on Delivery
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-lg btn-dark mt-4 p-2">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
            <!-- Right Side: Non-Scrollable Table -->
            <div class="col-md-5 right-section" style="background-color: #e1dfec;">
                <div class="row justify-content-start">
                    <div class="col-md-8">
                        <h2>Order Summary</h2>
                        <div class="p-5">
                            {{-- <h3 class="fw-bold mb-5 mt-2 pt-1">Summary</h3> --}}
                            @forelse ($carts as $cart)
                                <div class="row mb-4 d-flex justify-content-between align-items-center"
                                    style="font-size: 12px">
                                    <div class="col-md-2 col-lg-2 col-xl-2 col-2">
                                        <img
                                            src="{{ asset($cart['color']['image'] ?? null) }}"
                                            class="img-fluid rounded-3" width="50px" alt="Cotton T-shirt">
                                    </div>
                                    <div class="col-md-4 col-lg-4 col-xl-4 col-2 d-flex justify-content-between">
                                        <div>
                                            <p class="mb-0">{{ $cart['product']['name'] ?? null }}</p>
                                            <small class="text-muted">{{ $cart['color']['name'] ?? null }}</small>
                                        </div>
                                        <p class="mx-1">x{{ $cart['quantity'] }}</p>
                                    </div>

                                    <div class="col-md-3 col-lg-3 col-xl-3 col-2 offset-lg-1">
                                        <p class="mb-0">{{ getCurrencySymbol() }}
                                            {{ number_format(@$cart['price'] * @$cart['quantity'], 2) }}
                                        </p>
                                    </div>
                                </div>

                            @empty
                                <p class="text-center">Your Cart is empty</p>
                            @endforelse
                            <hr class="my-4 border-top border-dark">

                            <div class="d-flex justify-content-between mb-4">
                                <h6 class="text-uppercase">
                                    items
                                    <span
                                        class="cart-items">3</span>
                                </h6>
                                <h6>{{ getCurrencySymbol() }}
                                    <sapn class="total-price">
                                        30.00
                                    </sapn>
                                </h6>
                            </div>

                            <div class="d-flex justify-content-between mb-4">
                                <h6 class="text-uppercase mb-3">Shipping Fee</h6>
                                <h6 class=" mb-3">{{ getCurrencySymbol() }}
                                    10.00</h6>
                            </div>
                            <hr class="my-4 border-top border-dark">

                            <div class="d-flex justify-content-between mb-5">
                                <h5 class="text-uppercase">Total price</h5>
                                <h5>{{ getCurrencySymbol() }}
                                    50.00
                                </h5>
                            </div>

                            {{-- <a href="{{ route('frontend.checkout') }}" data-mdb-button-init data-mdb-ripple-init
                                class="btn btn-dark btn-block btn-lg" data-mdb-ripple-color="dark">Checkout</a> --}}

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('script')
@endpush
