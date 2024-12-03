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
        /* body {
                                                                                                                                                                                                                                                                                                                                                height: 100vh;
                                                                                                                                                                                                                                                                                                                                                overflow: hidden;
                                                                                                                                                                                                                                                                                                                                            } */

        .left-section {
            overflow-y: auto;
            height: 100vh;
            padding: 20px;
        }

        .right-section {
            background-color: #f8f9fa;
            padding: 20px;
            height: 100vh;
            position: sticky;
            top: 0;
        }

        /* Styling the placeholder */
        ::placeholder {
            color: #888787 !important;
            font-weight: bold;
            /* Bold text */
        }

        .btn-custom-blue {
            background-color: #275280;
            /* Replace with your desired blue shade */
            color: #fff;
            /* White text */
            border: none;
            /* Remove border if needed */
        }

        .btn-custom-blue:hover {
            background-color: #04284e;
            /* Darker shade for hover effect */
        }
    </style>
    <style>
        .hr-with-text {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 20px 0;
        }

        .hr-with-text::before,
        .hr-with-text::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #ccc;
        }

        .hr-with-text:not(:empty)::before {
            margin-right: 10px;
        }

        .hr-with-text:not(:empty)::after {
            margin-left: 10px;
        }

        .hr-with-text span {
            color: #666;
            font-weight: bold;
            font-size: 14px;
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
                                <h3>Shipping Address</h3>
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
                                <label for="" class="form-label">Payment Method</label>
                                <select class="form-select" id="">
                                    <option selected>Select Pyment Method</option>
                                    <option value="1">Stripe</option>
                                    <option value="2">PayPal</option>
                                    <option value="3">Cash on Delivery</option>

                                </select>
                            </div>

                            {{-- <div class="mb-3">
                                <label for="payment" class="form-label">Payment Method</label>
                                <select class="form-select" id="payment">
                                    <option selected>Select payment method</option>
                                    <option value="1">Credit Card</option>
                                    <option value="2">PayPal</option>
                                    <option value="3">Cash on Delivery</option>
                                </select>
                            </div> --}}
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
                            <h3 class="fw-bold mb-5 mt-2 pt-1">Summary</h3>
                            <hr class="my-4">

                            <div class="d-flex justify-content-between mb-4">
                                <h5 class="text-uppercase">
                                    items
                                    <span
                                        class="cart-items">3</span>
                                </h5>
                                <h5>{{ getCurrencySymbol() }}
                                    <sapn class="total-price">
                                        30.00
                                    </sapn>
                                </h5>
                            </div>

                            <div class="d-flex justify-content-between mb-4">
                                <h5 class="text-uppercase mb-3">Shipping Fee</h5>
                                <h5 class=" mb-3">{{ getCurrencySymbol() }}
                                    10.00</h5>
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
