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

    $total_price = $carts->sum(fn($cart) => $cart['price'] * $cart['quantity']);
    $vat_amount = ($total_price * $default_vat) / 100;
    $vat_amount = ($total_price * $default_vat) / 100;
    if ($total_price == 0) {
        $shipping_cost = 0;
    }

    $totalQuantity = $cart && is_array($cart) ? array_sum(array_column($cart, 'quantity')) : 0;

    $cod_grand_total = $total_price + $shipping_cost + $vat_amount;
    $payment_fee = ($cod_grand_total * $default_payment_fee) / 100;
    $grand_total = $total_price + $shipping_cost + $vat_amount + $payment_fee;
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
                        <form action="{{ route('frontend.storeOrder') }}" method="post">
                            @csrf
                            <div class="mb-3">
                                <h3>{{__('main.shipping_information')}}</h3>
                                <div class="row">
                                    <div class="col-12 col-md-6">
                                        <label for="" class="form-label">{{__('main.first_name')}} <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="shipping_fname"
                                            value="{{ auth()->user()->name ?? null }}" placeholder="{{__('main.first_name')}}"
                                            required>
                                    </div>
                                    <div class="col-12 col-md-6 mt-3 mt-md-0">
                                        <label for="" class="form-label">{{__('main.last_name')}} <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="shipping_lname"
                                            value="{{ auth()->user()->last_name ?? null }}" placeholder="{{__('main.last_name')}}"
                                            required>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="" class="form-label">{{__('main.address')}} <span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" rows="3" name="shipping_address" placeholder="{{__('main.address')}}" required>{{ auth()->user()->address ?? null }}</textarea>
                            </div>
                            <div class="mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-6">
                                        <label for="" class="form-label">{{__('main.country')}} <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select py-2" name="shipping_country"
                                            onchange="setCity(this)" required>
                                            <option selected disabled>{{__('main.select_country')}}</option>
                                            @foreach ($countries as $item)
                                                <option data-id="{{ $item->id }}" value="{{ $item->name }}">
                                                    {{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-12 col-md-6 mt-3 mt-md-0">
                                        <label for="" class="form-label">{{__('main.city')}}</label>
                                        <select class="form-select py-2" name="shipping_city" id="cityId">
                                            <option selected disabled>{{__('main.select_city')}}</option>
                                            {{-- @foreach ($cities as $item)
                                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                                            @endforeach --}}
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="row">
                                    <div class="col-12 col-md-6">
                                        <label for="" class="form-label">{{__('main.postal_code')}} <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="shipping_postcode"
                                            placeholder="{{__('main.postal_code')}}" required>
                                    </div>
                                    <div class="col-12 col-md-6 mt-3 mt-md-0" required>
                                        <label for="" class="form-label">{{__('main.phone')}} <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="shipping_phone" class="form-control"
                                            value="{{ auth()->user()->phone ?? null }}" maxlength="15"
                                            placeholder="{{__('main.phone')}}">
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">{{__('main.select_payment_method')}}<span
                                        class="text-danger">*</span></label>
                                <div class="d-flex flex-wrap">
                                    <div class="form-check d-flex align-items-center m-2" style="cursor: pointer;">
                                        <input type="radio" class="form-check-input me-2" style="cursor: pointer;"
                                            id="paypal" name="payment_method" value="paypal" checked>
                                        <label class="form-check-label d-flex align-items-center"
                                            style="cursor: pointer;" for="paypal">
                                            <img src="{{asset('assets/paypal.png')}}"
                                                alt="{{__('main.paypal')}}" width="30" class="me-2 rounded-circle">
                                            {{__('main.paypal')}}
                                        </label>
                                    </div>
                                    <div class="form-check d-flex align-items-center m-2" style="cursor: pointer;">
                                        <input type="radio" class="form-check-input me-2" id="stripe"
                                            name="payment_method" value="stripe" style="cursor: pointer;">
                                        <label class="form-check-label d-flex align-items-center" for="stripe"
                                            style="cursor: pointer;">
                                            <img src="{{asset('assets/stripe.png')}}" alt="{{__('main.stripe')}}"
                                                width="30" class="me-2 rounded-circle">
                                            {{__('main.stripe')}}
                                        </label>
                                    </div>
                                    <div class="form-check d-flex align-items-center m-2" style="cursor: pointer;">
                                        <input type="radio" class="form-check-input me-2" id="cod"
                                            name="payment_method" value="cod" style="cursor: pointer;">
                                        <label class="form-check-label d-flex align-items-center" for="cod"
                                            style="cursor: pointer;">
                                            {{__('main.cash_on_delivery')}}
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="type" value="1">
                            <input type="hidden" name="order_date"
                                value="{{ \Carbon\Carbon::now()->toDateString() }}">
                            <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                            <input type="hidden" name="quantity" value="{{ $totalQuantity }}">
                            <input type="hidden" name="total_price" value="{{ $total_price ?? null }}">
                            <input type="hidden" name="grand_total_price" value="{{ $grand_total ?? null }}">
                            <input type="hidden" name="payment_fee" value="{{ $payment_fee }}">
                            <input type="hidden" name="shipping_cost" value="{{ $shipping_cost }}">
                            <input type="hidden" name="vat" value="{{ $vat_amount }}">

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
                            <button
                                type="submit" class="btn btn-lg btn-primary mt-4 w-100">{{__('main.submit')}}</button>
                        </form>

                    </div>
                </div>
            </div>
            <div class="col-12 col-md-5 right-section order-1 order-md-2 bg-body-tertiary">
                <div class="row justify-content-start">
                    <div class="col-12 col-md-9">
                        <div class="p-4">
                            <div class="d-flex justify-content-between">
                                <h3 class=" my-4">{{__('main.order_summary')}}</h3>

                                <h6 class="mt-4"><a href="{{ route('frontend.shop') }}" class="text-body"><i
                                            class="fas fa-long-arrow-alt-left me-2"></i>{{ __('main.back_to_shop') }}</a></h6>
                            </div>
                            @forelse ($carts as $cart)
                                <div class="row mb-4 d-flex justify-content-between align-items-center">
                                    <div class="col-3">
                                        <img src="{{ asset($cart['color']['image'] ?? null) }}"
                                            class="img-fluid rounded-3" width="100px" alt="Product Image">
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
                                <p class="text-center">{{__('main.your_cart_is_empty')}}</p>
                            @endforelse
                            <hr class="my-4 border-top border-dark">
                            <div class="d-flex justify-content-between">
                                <h6 class="text-uppercase">
                                    {{-- item{{ $totalQuantity > 1 ? 's' : '' }} --}}
                                    {{__('main.items')}}
                                    <span class="cart-items">{{ $totalQuantity }}</span>
                                </h6>
                                <h6>{{ getCurrencySymbol() }} <span
                                        class="total-price">{{ number_format($total_price, 2) }}</span>
                                </h6>
                            </div>
                            <div class="d-flex justify-content-between">
                                <h6 class="text-uppercase">{{__('main.vat')}}({{ $default_vat }}%)</h6>
                                <h6>{{ getCurrencySymbol() }} {{ number_format($vat_amount, 2) ?? 0.0 }}</h6>
                            </div>
                            <div class="d-flex justify-content-between">
                                <h6 class="text-uppercase">{{__('main.payment_fee')}}(<span
                                        class="payment-fee-percentage">{{ $default_payment_fee }}%</span>)</h6>
                                <h6 class="payment-fee">{{ getCurrencySymbol() }}
                                    {{ number_format($payment_fee, 2) ?? 0.0 }}</h6>
                            </div>
                            <div class="d-flex justify-content-between mb-4">
                                <h6 class="text-uppercase mb-3">{{__('main.shipping_cost')}}</h6>
                                <h6>{{ getCurrencySymbol() }} {{ number_format($shipping_cost, 2) ?? 0.0 }}</h6>
                            </div>
                            <hr class="my-4 border-top border-dark">
                            <div class="d-flex justify-content-between">
                                <h5 class="text-uppercase">{{__('main.total_price')}}</h5>
                                <h5 class="grand-total">{{ getCurrencySymbol() }}
                                    {{ number_format($grand_total, 2) }}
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
<script>
    function setCity(selectElement) {
        var countryId = selectElement.options[selectElement.selectedIndex].getAttribute('data-id');
        $.ajax({
            type: "GET",
            url: "{{ route('get-city-by-country') }}",
            data: {
                id: countryId,
            },
            dataType: "JSON", // Corrected typo in 'dataType'
            success: function(response) {
                var option =
                    '<option value="" disabled selected>{{__('main.select_city')}}</option>';
                $.each(response, function(key, value) {
                    option += '<option value="' + value.name + '">' + value.name + '</option>';
                });
                $('#cityId').html(option); // Corrected to use 'html()' instead of 'append()'
            }
        });
    }

    // Handle payment fee adjustment for COD
    document.querySelectorAll('input[name="payment_method"]').forEach(input => {
        input.addEventListener('change', function() {
            var paymentFeeElement = document.querySelector('.payment-fee');
            var paymentFeePercentageElement = document.querySelector('.payment-fee-percentage');
            var grandTotalElement = document.querySelector('.grand-total');
            var hiddenGrandTotalField = document.querySelector('input[name="grand_total_price"]');
            var hiddenPaymentFeeField = document.querySelector('input[name="payment_fee"]');

            var codSelected = this.value === 'cod';

            if (codSelected) {
                // Set payment fee and percentage to 0 for COD
                paymentFeeElement.textContent = "{{ getCurrencySymbol() }} 0.00";
                paymentFeePercentageElement.textContent = "0%";
                updateGrandTotal(0, hiddenGrandTotalField,
                hiddenPaymentFeeField); // Pass 0 as payment fee
            } else {
                // Calculate and update payment fee and percentage for other methods
                var feePercentage = {{ $default_payment_fee }};
                var totalBeforeFee = {{ $total_price + $shipping_cost + $vat_amount }};
                var newPaymentFee = (totalBeforeFee * feePercentage) / 100;

                paymentFeeElement.textContent = "{{ getCurrencySymbol() }} " + newPaymentFee.toFixed(
                2);
                paymentFeePercentageElement.textContent = feePercentage + "%";
                updateGrandTotal(newPaymentFee, hiddenGrandTotalField,
                hiddenPaymentFeeField); // Update with calculated fee
            }
        });
    });

    function updateGrandTotal(paymentFee, hiddenGrandTotalField, hiddenPaymentFeeField) {
        var totalPrice = {{ $total_price + $shipping_cost + $vat_amount }};
        var grandTotalElement = document.querySelector('.grand-total');
        var newGrandTotal = totalPrice + paymentFee;

        // Update visible total price
        grandTotalElement.textContent = "{{ getCurrencySymbol() }} " + newGrandTotal.toFixed(2);

        // Update hidden fields
        hiddenGrandTotalField.value = newGrandTotal.toFixed(2);
        hiddenPaymentFeeField.value = paymentFee.toFixed(2);
    }
</script>
@endpush
