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
                        <form action="{{ route('frontend.storeOrder') }}" method="post" id="payment-form">
                            @csrf
                            <div class="mb-3">
                                <h3>Shipping Information</h3>
                                <div class="row">
                                    <div class="col-12 col-md-6">
                                        <input type="text" class="form-control" name="shipping_fname"
                                            placeholder="First Name" required>
                                    </div>
                                    <div class="col-12 col-md-6 mt-3 mt-md-0">
                                        <input type="text" class="form-control" name="shipping_lname"
                                            placeholder="Last Name" required>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <textarea class="form-control" rows="2" name="shipping_address" placeholder="Address" required></textarea>
                            </div>
                            <div class="mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-6">
                                        <label for="" class="form-label">Country</label>
                                        <select class="form-select" name="shipping_country" required>
                                            <option selected disabled>Select Country</option>
                                            @foreach ($countries as $item)
                                                <option value="{{ $item->name }}">{{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-12 col-md-6 mt-3 mt-md-0">
                                        <label for="" class="form-label">City</label>
                                        <select class="form-select" name="shipping_city" required>
                                            <option selected disabled>Select City</option>
                                            @foreach ($cities as $item)
                                                <option value="{{ $item->name }}">{{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-6">
                                        <input type="text" class="form-control" name="shipping_postcode"
                                            placeholder="Postal Code" required>
                                    </div>
                                    <div class="col-12 col-md-6 mt-3 mt-md-0">
                                        <input type="number" name="shipping_phone" class="form-control"
                                            placeholder="Phone">
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Select Payment Method</label>
                                <div class="d-flex flex-wrap">
                                    <div class="form-check d-flex align-items-center m-2">
                                        <input type="radio" class="form-check-input me-2" id="paypal"
                                            name="payment_method" value="paypal" checked>
                                        <label class="form-check-label d-flex align-items-center" for="paypal">
                                            <img src="https://www.paypalobjects.com/webstatic/icon/pp258.png"
                                                alt="PayPal" width="30" class="me-2 rounded-circle">
                                            PayPal
                                        </label>
                                    </div>
                                    <div class="form-check d-flex align-items-center m-2">
                                        <input type="radio" class="form-check-input me-2" id="stripe"
                                            name="payment_method" value="stripe">
                                        <label class="form-check-label d-flex align-items-center" for="stripe">
                                            <img src="https://stripe.com/img/v3/home/twitter.png" alt="Stripe"
                                                width="30" class="me-2 rounded-circle">
                                            Stripe
                                        </label>
                                    </div>
                                    {{-- <div class="form-check d-flex align-items-center m-2">
                                        <input type="radio" class="form-check-input me-2" id="cod"
                                            name="payment_method" value="cod">
                                        <label class="form-check-label d-flex align-items-center" for="cod">
                                            Cash on Delivery
                                        </label>
                                    </div> --}}
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="card-element" class="form-label">Credit or Debit Card</label>
                                <div id="card-element"></div>
                                <div id="card-errors" role="alert"></div>
                            </div>
                            <input type="hidden" name="type" value="1">
                            <input type="hidden" name="order_date"
                                value="{{ \Carbon\Carbon::now()->toDateString() }}">
                            <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                            <input type="hidden" name="quantity" value="{{ $totalQuantity }}">
                            <input type="hidden" name="total_price"
                                value="{{ $carts->sum(fn($cart) => $cart['price'] * $cart['quantity']) }}">
                            <input type="hidden" name="grand_total_price"
                                value="{{ $carts->sum(fn($cart) => $cart['price'] * $cart['quantity']) + $shipping_cost }}">

                            @foreach ($carts as $index => $cart)
                                <input type="hidden" name="order_details[{{ $index }}][product_id]"
                                    value="{{ $cart['product']['id'] }}">
                                <input type="hidden" name="order_details[{{ $index }}][product_name]"
                                    value="{{ $cart['product']['name'] }}">
                                <input type="hidden" name="order_details[{{ $index }}][product_color_id]"
                                    value="{{ $cart['color']['id'] }}">
                                <input type="hidden" name="order_details[{{ $index }}][product_color_name]"
                                    value="{{ $cart['color']['name'] }}">
                                <input type="hidden" name="order_details[{{ $index }}][quantity]"
                                    value="{{ $cart['quantity'] }}">
                                <input type="hidden" name="order_details[{{ $index }}][line_price]"
                                    value="{{ $cart['price'] }}">
                                <input type="hidden" name="order_details[{{ $index }}][total_price]"
                                    value="{{ $cart['price'] * $cart['quantity'] }}">
                            @endforeach
                            <button type="submit" class="btn btn-lg btn-primary mt-4 w-100">Submit</button>
                        </form>

                        {{-- <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                var stripe = Stripe(
                                    'sk_test_51KbYm2Gh5kKYxQzXlZLFkENyfxZBouldMhZ4wlUQW8TsphxjX0xxgd3ZxV5kFn9z9lfCuozl0EcUGBD6dS5qXDFr00LXUVFOAl'
                                ); // Replace with your Stripe public key
                                var elements = stripe.elements();
                                var card = elements.create('card');
                                card.mount('#card-element');

                                var form = document.getElementById('payment-form');
                                form.addEventListener('submit', function(event) {
                                    event.preventDefault(); // Prevent default form submission

                                    // Create a Stripe token when the form is submitted
                                    stripe.createToken(card).then(function(result) {
                                        if (result.error) {
                                            // If an error occurs, show the error message
                                            var errorElement = document.getElementById('card-errors');
                                            errorElement.textContent = result.error.message;
                                        } else {
                                            // Add the token to the form as a hidden input field
                                            var stripeToken = result.token.id;
                                            var hiddenInput = document.createElement('input');
                                            hiddenInput.setAttribute('type', 'hidden');
                                            hiddenInput.setAttribute('name', 'stripeToken');
                                            hiddenInput.setAttribute('value', stripeToken);
                                            form.appendChild(hiddenInput);

                                            // Now submit the form
                                            form.submit(); // Submit the form with the Stripe token included
                                        }
                                    });
                                });
                            });
                        </script> --}}

                    </div>
                </div>
            </div>
            <div class="col-12 col-md-5 right-section order-1 order-md-2 bg-body-tertiary">
                <div class="row justify-content-start">
                    <div class="col-12 col-md-9">
                        <div class="p-4">
                            <div class="d-flex justify-content-between">
                                <h3 class=" my-4">Order Summary</h3>

                                <h6 class="mt-4"><a href="{{ route('frontend.shop') }}" class="text-body"><i
                                            class="fas fa-long-arrow-alt-left me-2"></i>Back to shop</a></h6>
                            </div>
                            @forelse ($carts as $cart)
                                <div class="row mb-4 d-flex justify-content-between align-items-center">
                                    <div class="col-3">
                                        <img src="{{ asset($cart['color']['image'] ?? null) }}"
                                            class="img-fluid rounded-3" width="50px" alt="Product Image">
                                    </div>
                                    <div class="col-5">
                                        <div class="d-flex justify-content-between">
                                            <div class="">
                                                <p class="mb-0">{{ $cart['product']['name'] ?? null }}</p>
                                                <small class="text-muted">{{ $cart['color']['name'] ?? null }}</small>
                                            </div>
                                            <p>x{{ $cart['quantity'] }}</p>
                                        </div>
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
{{-- <script>
    document.addEventListener('DOMContentLoaded', function() {
        var stripe = Stripe(
            'pk_test_51QSZ4GP9ZjxXC1lq6cSXRHcaMQMCk9deM71dLO9L2QJBVklWKUItcf9OXiV8LxWZ1xEXrODi9mAwDVOzATAgpeHu00YPf4mwNO'
            ); // Replace with your Stripe public key
        var elements = stripe.elements();
        var card = elements.create('card');
        card.mount('#card-element'); // Mount the Stripe card element in the form

        var form = document.getElementById('payment-form');

        form.addEventListener('submit', function(event) {
            event.preventDefault(); // Prevent default form submission

            // Create a Stripe token when the form is submitted
            stripe.createToken(card).then(function(result) {
                if (result.error) {
                    // If an error occurs, show the error message
                    var errorElement = document.getElementById('card-errors');
                    errorElement.textContent = result.error.message;
                } else {
                    // Add the token to the form as a hidden input field
                    var stripeToken = result.token.id;
                    var hiddenInput = document.createElement('input');
                    hiddenInput.setAttribute('type', 'hidden');
                    hiddenInput.setAttribute('name', 'stripeToken');
                    hiddenInput.setAttribute('value', stripeToken);
                    form.appendChild(hiddenInput);

                    // Now submit the form
                    form.submit(); // Submit the form with the Stripe token included
                }
            });
        });
    });
</script> --}}
@endpush
