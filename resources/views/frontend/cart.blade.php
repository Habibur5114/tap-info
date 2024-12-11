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
        @media (min-width: 1025px) {
            .h-custom {
                height: 100%;
                overflow-y: auto;

            }
        }

        .card-registration .select-input.form-control[readonly]:not([disabled]) {
            font-size: 1rem;
            line-height: 2.15;
            padding-left: .75em;
            padding-right: .75em;
        }

        .card-registration .select-arrow {
            top: 13px;
        }
    </style>
@endpush
@php
    $lang = checkFrontLanguageSession() ?? geDefaultLanguage()->iso_code;
    $total_price = $carts->sum(fn($cart) => $cart['price'] * $cart['quantity']);
    $vat_amount = ($total_price * $default_vat) / 100;
    if ($total_price == 0) {
        $shipping_cost = 0;
    }
    $grand_total = $total_price + $shipping_cost + $vat_amount;

@endphp
@section('content')
    <!-- ======================= breadcrumb start  ============================ -->
@section('breadcrumb')
    <li class="breadcrumb-item">{{ __('main.shop') }}</li>
@endsection
<!-- ======================= breadcrumb end  ============================ -->
<section class="h-100 h-custom" style="background-color: #d2c9ff;">
    <div class="container py-5 h-100">
        <div class="row d-flex justify-content-center align-items-center h-100">
            <div class="col-12">
                <div class="card card-registration card-registration-2" style="border-radius: 15px;">
                    <div class="card-body p-0">
                        <div class="row g-0">
                            <div class="col-lg-8">
                                <div class="p-5">
                                    <div class="d-flex justify-content-between align-items-center mb-5">
                                        <h1 class="fw-bold mb-0">Shopping Cart</h1>
                                        @php
                                            $cart = session('cart');
                                            $totalQuantity =
                                                $cart && is_array($cart)
                                                    ? array_sum(array_column($cart, 'quantity'))
                                                    : 0;
                                        @endphp

                                        <h6 class="mb-0 text-muted">
                                            <span class="cart-items">{{ $totalQuantity }}</span>
                                            item{{ $totalQuantity > 1 ? 's' : '' }}
                                        </h6>
                                    </div>
                                    @forelse ($carts as $cart)
                                        <div class="row mb-4 d-flex justify-content-between align-items-center">
                                            <hr class="my-4">
                                            <div class="col-md-2 col-lg-2 col-xl-2">
                                                <img
                                                    src="{{ asset($cart['color']['image'] ?? null) }}"
                                                    class="img-fluid rounded-3" alt="Cotton T-shirt">
                                            </div>
                                            <div class="col-md-3 col-lg-3 col-xl-3">
                                                <h6 class="text-muted">Color: {{ $cart['color']['name'] ?? null }}</h6>
                                                <h6 class="mb-0">{{ $cart['product']['name'] ?? null }}</h6>
                                            </div>
                                            <div class="col-md-3 col-lg-3 col-xl-2 d-flex">
                                                <button data-mdb-button-init
                                                    class="btn btn-link px-2 decrement-quantity"
                                                    data-cart-id="{{ $cart['cart_id'] }}">
                                                    <i class="fas fa-minus"></i>
                                                </button>

                                                <input type="number"
                                                    class="form-control form-control-sm quantity-input"
                                                    value="{{ $cart['quantity'] }}"
                                                    data-cart-id="{{ $cart['cart_id'] }}" min="1" />

                                                <button data-mdb-button-init
                                                    class="btn btn-link px-2 increment-quantity"
                                                    data-cart-id="{{ $cart['cart_id'] }}">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </div>


                                            <div class="col-md-3 col-lg-2 col-xl-2 offset-lg-1">
                                                <h6 class="mb-0">{{ getCurrencySymbol() }}
                                                    {{ number_format($cart['price'] ?? @$cart['product']->price, 2) }}
                                                </h6>
                                            </div>
                                            <div class="col-md-1 col-lg-1 col-xl-1 text-end">
                                                <button class="btn btn-link text-muted delete-item"
                                                    data-cart-id="{{ $cart['cart_id'] }}">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>

                                            <hr class="my-4">
                                        </div>

                                    @empty
                                        <p class="text-center">Your Cart is empty</p>
                                    @endforelse
                                    <div class="pt-5">
                                        <h6 class="mb-0"><a href="{{ route('frontend.shop') }}" class="text-body"><i
                                                    class="fas fa-long-arrow-alt-left me-2"></i>Back to shop</a></h6>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 bg-body-tertiary">
                                <div class="p-5">
                                    <h3 class="fw-bold mb-5 mt-2 pt-1">Summary</h3>
                                    <hr class="my-4">

                                    <div class="d-flex justify-content-between mb-4">
                                        <h5 class="text-uppercase">
                                            item{{ $totalQuantity > 1 ? 's' : '' }}
                                            <span
                                                class="cart-items">{{ session('cart') ? array_sum(array_column(session('cart'), 'quantity')) : 0 }}</span>
                                        </h5>
                                        <h5>{{ getCurrencySymbol() }}
                                            <sapn class="total-price">
                                                {{ number_format($total_price, 2) }}
                                            </sapn>
                                        </h5>
                                    </div>

                                    <div class="d-flex justify-content-between mb-4">
                                        <h5 class="text-uppercase mb-3">Vat({{ $default_vat }}%)</h5>
                                        <h5 class=" mb-3">{{ getCurrencySymbol() }}
                                            <sapn class="vat-amount">
                                                {{ number_format($vat_amount, 2) ?? 0.0 }}
                                            </sapn>
                                        </h5>
                                    </div>

                                    <div class="d-flex justify-content-between mb-4">
                                        <h5 class="text-uppercase mb-3">Shipping Fee</h5>
                                        <h5 class=" mb-3">{{ getCurrencySymbol() }}
                                            {{ number_format($shipping_cost, 2) ?? 0.0 }}</h5>
                                    </div>


                                    {{-- <h5 class="text-uppercase mb-3">Give code</h5>

                                    <div class="mb-5">
                                        <div data-mdb-input-init class="form-outline">
                                            <input type="text" id="form3Examplea2"
                                                class="form-control form-control-lg" />
                                            <label class="form-label" for="form3Examplea2">Enter your code</label>
                                        </div>
                                    </div> --}}

                                    <hr class="my-4">

                                    <div class="d-flex justify-content-between mb-5">
                                        <h5 class="text-uppercase">Total price</h5>
                                        <h5>{{ getCurrencySymbol() }}
                                            <sapn class="grand-total-price">
                                                {{ number_format($grand_total, 2) }}
                                            </sapn>
                                        </h5>
                                    </div>

                                    <a href="{{ route('frontend.checkout') }}" data-mdb-button-init
                                        data-mdb-ripple-init
                                        class="btn btn-dark btn-block btn-lg {{ $cart ? '' : 'disabled' }}"
                                        data-mdb-ripple-color="dark"
                                        {{ $cart ? '' : 'aria-disabled=true tabindex=-1' }}>
                                        Checkout
                                    </a>


                                </div>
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
    $(document).ready(function() {
        $('.delete-item').on('click', function() {
            const cartId = $(this).data('cart-id');
            const $row = $(this).closest('.row');

            // SweetAlert confirmation dialog
            Swal.fire({
                title: 'Are you sure?',
                text: 'Do you want to remove this item from the cart?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, remove it!',
                cancelButtonText: 'No, cancel!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route('cart.delete') }}',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            cart_id: cartId
                        },
                        success: function(response) {
                            if (response.status === 'success') {
                                // Remove the item row
                                $row.remove();

                                // Update cart count
                                // $('#cart-count').text(response.cart_count);
                                updateCartCount(response.cart_count);
                                $('.cart-items').text(response.cart_count);

                                // Update total price
                                $('.total-price').text(
                                    `${parseFloat(response.total_price).toFixed(2)}`
                                );

                                // Update VAT amount
                                $('.vat-amount').text(
                                    `${parseFloat(response.vat_amount).toFixed(2)}`
                                );

                                // Update grand total 
                                $('.grand-total-price').text(
                                    (parseFloat(response.total_price) +
                                        parseFloat('{{ $shipping_cost }}') +
                                        parseFloat(response.vat_amount))
                                    .toFixed(2)
                                );

                                // Show success message
                                toastr.success(response.message);
                            }
                        },
                        error: function() {
                            alert('An error occurred. Please try again.');
                        }
                    });
                }
            });
        });


        function updateCart(cartId, quantity) {
            $.ajax({
                url: '{{ route('cart.update') }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    cart_id: cartId,
                    quantity: quantity
                },
                success: function(response) {
                    if (response.status === 'success') {
                        // Update total price
                        $('.total-price').text(
                            `${parseFloat(response.total_price).toFixed(2)}`
                        );

                        // Update VAT amount
                        $('.vat-amount').text(
                            `${parseFloat(response.vat_amount).toFixed(2)}`
                        );

                        // Update grand total
                        $('.grand-total-price').text(
                            (parseFloat(response.total_price) + parseFloat(
                                '{{ $shipping_cost }}') + parseFloat(response.vat_amount))
                            .toFixed(2)
                        );
                        toastr.success(response.message);
                        // $('#cart-count').text(response.cart_count);
                        updateCartCount(response.cart_count);
                        $('.cart-items').text(response.cart_count);


                    }
                },
                error: function() {
                    alert('Failed to update quantity. Please try again.');
                }
            });
        }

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

        // Handle increment button click
        $('.increment-quantity').on('click', function() {
            const cartId = $(this).data('cart-id');
            const $input = $(`.quantity-input[data-cart-id="${cartId}"]`);
            let quantity = parseInt($input.val()) + 1;
            $input.val(quantity);
            updateCart(cartId, quantity);
        });

        // Handle decrement button click
        $('.decrement-quantity').on('click', function() {
            const cartId = $(this).data('cart-id');
            const $input = $(`.quantity-input[data-cart-id="${cartId}"]`);
            let quantity = Math.max(parseInt($input.val()) - 1, 1); // Prevent quantity < 1
            $input.val(quantity);
            updateCart(cartId, quantity);
        });

        // Handle manual quantity change
        $('.quantity-input').on('change', function() {
            const cartId = $(this).data('cart-id');
            const quantity = Math.max(parseInt($(this).val()), 1); // Prevent quantity < 1
            $(this).val(quantity);
            updateCart(cartId, quantity);
        });
    });
</script>
@endpush
