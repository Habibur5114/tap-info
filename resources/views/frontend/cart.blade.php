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
        /* @media (min-width: 1025px) {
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
                                            } */

        .wrap-table-shopping-cart {
            overflow: auto;
            border-left: 1px solid #e6e6e6;
            border-right: 1px solid #e6e6e6;
        }

        .table-shopping-cart {
            border-collapse: collapse;
            width: 100%;
            min-width: 680px;
        }

        .table-shopping-cart tr {
            border-top: 1px solid #e6e6e6;
            border-bottom: 1px solid #e6e6e6;
        }

        .table-shopping-cart .table_head th {
            font-size: 13px;
            color: #555;
            text-transform: uppercase;
            line-height: 1.6;
            padding-top: 15px;
            padding-bottom: 15px;
        }

        td {
            padding: 10px 20px;
        }

        .table-shopping-cart .table_head th {
            font-size: 13px;
            color: #555;
            text-transform: uppercase;
            line-height: 1.6;
            padding: 15px 25px;
        }

        /* Chrome, Safari, Edge, Opera */
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* Firefox */
        input[type=number] {
            -moz-appearance: textfield;
        }

        .quantity-input {
            width: 70px;
            -moz-appearance: textfield;
            appearance: none;
            -webkit-appearance: none;
        }

        .qty_btn {
            border: 1px solid #ddd;
            padding: 10px 10px;
            background: #fafafa;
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
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="pe-lg-4">
                    <div class="mb-2">
                        <h5 class="fw-bold mb-4">{{ __('main.shopping_cart') }}</h5>
                        @php
                            $cart = session('cart');

                            $totalQuantity = $cart && is_array($cart) ? array_sum(array_column($cart, 'quantity')) : 0;
                        @endphp
                    </div>

                    <div class="wrap-table-shopping-cart">
                        <table class="table-shopping-cart text-center">
                            <tbody>
                                <tr class="table_head">
                                    <th class="column-1 text-start">{{ __('main.product') }}</th>
                                    <th class="column-4">{{ __('main.quantity') }}</th>
                                    <th class="column-3">{{ __('main.price') }}</th>
                                    <th class="column-5 text-end">{{ __('main.remove') }}</th>
                                </tr>
                                @forelse ($carts as $cart)
                                    <tr class="table_row">
                                        <td class="column-1 d-flex align-items-center">
                                            <div class="how-itemcart1 me-3">
                                                <img src="{{ asset($cart['color']['image'] ?? null) }}" width="100"
                                                    class="rounded-3" width="200" alt="Cotton T-shirt">
                                            </div>
                                            <div class="text-start">
                                                <h6>Color: {{ $cart['color']['name'] ?? null }} <br></h6>
                                                <h5 class="m-0">{{ $cart['product']['name'] ?? null }}</h5>
                                            </div>
                                        </td>
                                        <td class="column-4">
                                            <div class="qty_box d-flex align-items-center justify-content-center">
                                                <button data-mdb-button-init
                                                    class="qty_btn border-end-0 decrement-quantity"
                                                    data-cart-id="{{ $cart['cart_id'] }}">
                                                    <i class="fas fa-minus"></i>
                                                </button>
                                                <input type="number" readonly
                                                    class="form-control text-center form-control-sm quantity-input rounded-0"
                                                    value="{{ $cart['quantity'] }}"
                                                    data-cart-id="{{ $cart['cart_id'] }}" min="1" />
                                                <button data-mdb-button-init
                                                    class="qty_btn border-start-0 increment-quantity"
                                                    data-cart-id="{{ $cart['cart_id'] }}">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </div>
                                        </td>
                                        <td class="column-3">{{ getCurrencySymbol() }}
                                            {{ number_format($cart['price'] ?? @$cart['product']->price, 2) }}</td>
                                        <td class="column-5 text-end">
                                            <button class="btn btn-link text-danger delete-item"
                                                data-cart-id="{{ $cart['cart_id'] }}">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5">{{ __('main.your_cart_is_empty') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>


                    {{-- @forelse ($carts as $cart)
                        <div class="row mb-2 d-flex justify-content-between align-items-center">
                            <hr class="my-4">
                            <div class="col-md-2 col-lg-2 col-xl-2">
                                <img src="{{ asset($cart['color']['image'] ?? null) }}" class="img-fluid rounded-3"
                                    alt="Cotton T-shirt">
                            </div>
                            <div class="col-md-3 col-lg-3 col-xl-3">
                                <h6 class="text-muted">Color: {{ $cart['color']['name'] ?? null }}</h6>
                                <h6 class="mb-0">{{ $cart['product']['name'] ?? null }}</h6>
                            </div>
                            <div class="col-md-3 col-lg-3 col-xl-2 d-flex text-center">
                                <button data-mdb-button-init class="btn btn-link px-2 decrement-quantity"
                                    data-cart-id="{{ $cart['cart_id'] }}">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <input type="number" class="form-control form-control-sm quantity-input"
                                    value="{{ $cart['quantity'] }}" data-cart-id="{{ $cart['cart_id'] }}"
                                    min="1" />
                                <button data-mdb-button-init class="btn btn-link px-2 increment-quantity"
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
                        <p class="text-center">{{ __('main.your_cart_is_empty') }}</p>
                    @endforelse --}}

                    <div class="pt-5 mb-4">
                        <h6 class="mb-0">
                            <a href="{{ route('frontend.shop') }}" class="btn btn-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-left">
                                    <path d="m15 18-6-6 6-6" />
                                </svg>
                                {{ __('main.back_to_shop') }}
                            </a>
                        </h6>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="p-4 bg-body-tertiary rounded">
                    <h5 class="fw-bold mb-3">{{ __('main.order_summary') }}</h5>
                    <hr class="mb-0">
                    <div class="py-4">
                        <div class="d-flex justify-content-between">
                            <p class="text-uppercase">
                                item{{ $totalQuantity > 1 ? 's' : '' }}
                                <span
                                    class="cart-items">{{ session('cart') ? array_sum(array_column(session('cart'), 'quantity')) : 0 }}</span>
                            </p>
                            <p>{{ getCurrencySymbol() }}
                                <sapn class="total-price">
                                    {{ number_format($total_price, 2) }}
                                </sapn>
                            </p>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <p class="text-uppercase mb-3">{{ __('main.vat') }}({{ $default_vat }}%)</p>
                            <p class="mb-3">{{ getCurrencySymbol() }}
                                <sapn class="vat-amount">
                                    {{ number_format($vat_amount, 2) ?? 0.0 }}
                                </sapn>
                            </p>
                        </div>

                        <div class="d-flex justify-content-between">
                            <p class="text-uppercase mb-0">{{ __('main.shipping_cost') }}</p>
                            <p class="m-0">{{ getCurrencySymbol() }}
                                {{ number_format($shipping_cost, 2) ?? 0.0 }}</p>
                        </div>
                    </div>
                    <hr class="mt-0">
                    <div class="d-flex justify-content-between">
                        <h6 class="text-uppercase"><strong>{{ __('main.total_price') }}</strong></h6>
                        <h6>{{ getCurrencySymbol() }}
                            <sapn class="grand-total-price">
                                {{ number_format($grand_total, 2) }}
                            </sapn>
                        </h6>
                    </div>

                    @if ($cart)
                        <a href="{{ route('frontend.checkout') }}" data-mdb-button-init data-mdb-ripple-init
                            class="btn btn-primary checkout_btn mt-4 w-100 {{ $cart ? '' : 'disabled' }}" data-mdb-ripple-color="dark"
                             >
                            {{ __('main.checkout') }}
                        </a>
                    @endif


                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('script')
<script>
    $(document).ready(function() {
        $('.delete-item').on('click', function(event) {
            event.preventDefault();
            const cartId = $(this).data('cart-id');
            const row = $(this).closest('.table_row');

            Swal.fire({
                title: '{{ __('main.are_you_sure') }}',
                text: '{{ __('MAIN.do_you_want_to_remove_this_item_from_the_cart') }}',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: '{{ __('main.remove') }}',
                cancelButtonText: '{{ __('main.cancel') }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route('cart.delete') }}',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            cart_id: cartId
                        },
                        dataType: 'json', // <-- Ensure JSON response
                        success: function(response) {
                            if (response.status === 'success') {
                                row.remove();
                                updateCartCount(response.cart_count);
                                $('.cart-items').text(response.cart_count);
                                $('.total-price').text(parseFloat(response
                                    .total_price).toFixed(2));
                                $('.vat-amount').text(parseFloat(response
                                    .vat_amount).toFixed(2));
                                $('.grand-total-price').text(
                                    (parseFloat(response.total_price) +
                                        parseFloat('{{ $shipping_cost }}') +
                                        parseFloat(response.vat_amount))
                                    .toFixed(2)
                                );
                                toastr.success(response.message);
                            } else {
                                toastr.error(response.message);
                            }
                        },
                        error: function(xhr, status, error) {
                            console.log(xhr.responseText);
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
            $('.cart-count').text(cartCount);
            // Show or hide the cart count based on the quantity
            if (cartCount > 0) {
                $('.cart-count').removeClass('d-none');
                $('.checkout_btn').fadeIn();
            } else {
                $('.cart-count').addClass('d-none');
                $('.checkout_btn').fadeOut();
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
