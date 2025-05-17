@extends('user.card.preview.app')

@section('title')
    Product Details ({{ $product->name }})
@endsection

@section('meta')
    <meta name="description" content="{{ $product->description }}">
    <meta name="keywords" content="{{ $product->name }}">
    <!-- Open Graph / Social Media Meta Tags (optional but recommended) -->
    <meta property="og:title" content="{{ $product->name }}">
    <meta property="og:description" content="{{ $product->description }}">
    <meta property="og:image" content="{{ asset($product->image) }}" />
@endsection

@push('style')
    <style>
        .social_links .social_item:hover {
            background: {{ hexToRgba($product->card_color, 0.2) }};
        }

        .card_btn:hover {
            background-color: {{ hexToRgba($product->card_color, 0.8) }} !important;
            border-color: {{ hexToRgba($product->card_color, 0.8) }} !important;
        }

        .card_btn:checked+.btn,
        .card_btn.active,
        .card_btn.show,
        .card_btn:first-child:active,
        :not(.card_btn)+.card_btn:active {
            background-color: #6a04c9 !important;
            border-color: #6a04c9 !important;
        }

        .business-hour-section {
            max-width: 500px;
            margin: 0 auto;
        }

        .section-heading h2 {
            font-weight: 600;
        }

        .font-business-hour {
            font-size: 1rem;
            font-weight: 500;
        }

        .mb-10 {
            margin-bottom: 10px;
        }

        .product-card {
            transition: transform 0.3s;
            cursor: pointer;
            height: 100%;
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            overflow: hidden;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }

        .product-image {
            width: 100%;
            max-height: 500px;
            object-fit: cover;
        }


        .product-title {
            color: #6a04c9;
            font-size: 28px;
            font-weight: bold;
        }

        .product-price {
            color: #6a04c9;
            font-size: 26px;
            font-weight: bold;
        }

        .product-details {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            font-size: 18px;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('assets/css/card_preview.css') }}">
@endpush
@section('content')
    <div class="row justify-content-center">
        <div class=" col-md-6">
            {{-- <div class="card_preview m-3 overflow-hidden"> --}}

            <div class="container py-2 mt-5">
                {{-- <div class="section-heading text-center overflow-hidden mb-2">
                    <h4 class="mb-0" style="color: #6a04c9 !important;"><i class="fa-solid fa-store"></i> My Store</h4>
                </div> --}}
                <div class="row mt-2 g-2">

                    <div class="col-12 col-md-12 col-lg-12">
                        <div class="product-card h-100">
                            <img src="{{ asset($product->image) }}" class="product-image card-img-top"
                                alt="Premium Headphones">
                            <div class="card-body p-4">
                                <div class="d-flex">
                                    <h5 class="card-title product-title">{{ $product->name }}</h5> 
                                    <p class="product-price h5"> <span class="ms-2">-</span> {{ $product->currency->symbol ?? '$' }}
                                        {{ $product->price }}</p>
                                </div>
                                <p class="card-text product-details">{{ $product->description }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- </div> --}}
        </div>
    </div>
@endsection
