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

    $cart = session('cart');
    $totalQuantity = $cart && is_array($cart) ? array_sum(array_column($cart, 'quantity')) : 0;

    if ($carts->sum(fn($cart) => $cart['price'] * $cart['quantity']) == 0) {
        $shipping_cost = 0;
    }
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
            <div class="col-12 col-md-7 left-section order-2 order-md-1">
                <div class="row justify-content-center justify-content-md-end">
                    <div class="col-12 col-md-8 m-3 p-4">
                        <form>
                            <div class="mb-3">
                                <h3>Shipping Information</h3>
                                <div class="row">
                                    <div class="col-12 col-md-6">
                                        <input type="text" class="form-control" placeholder="First Name">
                                    </div>
                                    <div class="col-12 col-md-6 mt-3 mt-md-0">
                                        <input type="text" class="form-control" placeholder="Last Name">
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <textarea class="form-control" rows="2" placeholder="Address"></textarea>
                            </div>
                            <div class="mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-6">
                                        <label for="" class="form-label">Country</label>
                                        <select class="form-select">
                                            <option selected disabled>Select Country</option>
                                            @foreach ($countries as $item)
                                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-12 col-md-6 mt-3 mt-md-0">
                                        <label for="" class="form-label">City</label>
                                        <select class="form-select">
                                            <option selected disabled>Select City</option>
                                            @foreach ($cities as $item)
                                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-6">
                                        <input type="text" class="form-control" placeholder="Postal Code">
                                    </div>
                                    <div class="col-12 col-md-6 mt-3 mt-md-0">
                                        <input type="number" class="form-control" placeholder="Phone">
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Select Payment Method</label>
                                <div class="d-flex flex-wrap">
                                    <div class="form-check d-flex align-items-center m-2">
                                        <input type="radio" class="form-check-input me-2" id="paypal"
                                            name="payment-method" value="paypal" checked>
                                        <label class="form-check-label d-flex align-items-center" for="paypal">
                                            <img src="https://www.paypalobjects.com/webstatic/icon/pp258.png"
                                                alt="PayPal" width="30" class="me-2 rounded-circle">
                                            PayPal
                                        </label>
                                    </div>
                                    <div class="form-check d-flex align-items-center m-2">
                                        <input type="radio" class="form-check-input me-2" id="stripe"
                                            name="payment-method" value="stripe">
                                        <label class="form-check-label d-flex align-items-center" for="stripe">
                                            <img src="https://stripe.com/img/v3/home/twitter.png" alt="Stripe"
                                                width="30" class="me-2 rounded-circle">
                                            Stripe
                                        </label>
                                    </div>
                                    <div class="form-check d-flex align-items-center m-2">
                                        <input type="radio" class="form-check-input me-2" id="cod"
                                            name="payment-method" value="cod">
                                        <label class="form-check-label d-flex align-items-center" for="cod">
                                            Cash on Delivery
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-lg btn-dark mt-4 w-100">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-5 right-section order-1 order-md-2" style="background-color: #e1dfec;">
                <div class="row justify-content-start">
                    <div class="col-12 col-md-9">
                        <h3 class="mx-3 p-3">Order Summary</h3>
                        <div class="p-4">
                            @forelse ($carts as $cart)
                                <div class="row mb-4 d-flex justify-content-between align-items-center"
                                    style="font-size: 12px">
                                    <div class="col-3">
                                        <img src="{{ asset($cart['color']['image'] ?? null) }}"
                                            class="img-fluid rounded-3" width="50px" alt="Product Image">
                                    </div>
                                    <div class="col-5">
                                        <p class="mb-0">{{ $cart['product']['name'] ?? null }}</p>
                                        <small class="text-muted">{{ $cart['color']['name'] ?? null }}</small>
                                        <p>x{{ $cart['quantity'] }}</p>
                                    </div>
                                    <div class="col-4 text-end">
                                        <p class="mb-0">{{ getCurrencySymbol() }}
                                            {{ number_format(@$cart['price'] * @$cart['quantity'], 2) }}</p>
                                    </div>
                                </div>
                            @empty
                                <p class="text-center">Your Cart is empty</p>
                            @endforelse
                            <hr class="my-4 border-top border-dark">
                            <div class="d-flex justify-content-between">
                                <h6 class="text-uppercase">
                                    item{{ $totalQuantity > 1 ? 's' : '' }}
                                    <span class="cart-items">{{ $totalQuantity }}</span>
                                </h6>
                                <h6>{{ getCurrencySymbol() }} <span
                                        class="total-price">{{ number_format($carts->sum(fn($cart) => $cart['price'] * $cart['quantity']), 2) }}</span>
                                </h6>
                            </div>
                            <div class="d-flex justify-content-between mb-4">
                                <h6 class="text-uppercase mb-3">Shipping Fee</h6>
                                <h6>{{ getCurrencySymbol() }} {{ number_format($shipping_cost, 2) ?? 0.0 }}</h6>
                            </div>
                            <hr class="my-4 border-top border-dark">
                            <div class="d-flex justify-content-between">
                                <h5 class="text-uppercase">Total price</h5>
                                <h5>{{ getCurrencySymbol() }}
                                    {{ number_format($carts->sum(fn($cart) => $cart['price'] * $cart['quantity']) + $shipping_cost, 2) }}
                                </h5>
                            </div>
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
