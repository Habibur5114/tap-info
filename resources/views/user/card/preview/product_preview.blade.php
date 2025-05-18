<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <title>Product Details</title>

    <!-- Primary Meta Tags -->
    <meta name="description" content="{{ $product->description }}">
    <meta name="keywords" content="{{ $product->name }}">

    <!-- Open Graph / Facebook / WhatsApp Meta Tags -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $product->name }}">
    <meta property="og:description" content="{{ $product->description }}">
    <meta property="og:image" content="{{ asset($product->image) }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">

    <!-- Twitter Meta Tags (optional) -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $product->name }}">
    <meta name="twitter:description" content="{{ $product->description }}">
    <meta name="twitter:image" content="{{ asset($product->image) }}">

    {{-- style  --}}
    <!-- favicon -->
    <link rel="icon" href="{{ asset($setting->favicon) }}">
    <!-- google fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- css -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    {{-- toastr style  --}}
    <link rel="stylesheet" href="{{ asset('massage/toastr/toastr.css') }}">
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

</head>

<body style="background-color:#fafafa;">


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
                                    <p class="product-price h5"> <span class="ms-2">-</span>
                                        {{ $product->currency->symbol ?? '$' }}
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

    {{-- javascript  --}}
    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
</body>

</html>
