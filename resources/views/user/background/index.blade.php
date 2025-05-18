@extends('user.layouts.app')

@section('title')
    {{ $title ?? 'Taponlink' }}
@endsection
@section('background', 'active')

@push('style')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/css/intlTelInput.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="{{ asset('assets/css/dropify.min.css') }}">
    <style>
        .card-carousel {
            display: inline-grid;
            grid-column-gap: 20px;
            grid-row-gap: 20px;
            border-radius: 12px;
            display: flex;
            width: 100%;
            overflow: auto;
        }

        .preview_background_section {
            width: 100% !important;
            overflow: auto;
            display: flex;
        }

        .mini-card {
            height: 100%;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            cursor: pointer;
            text-align: center;
            width: 150px;
        }

        .card-carousel .form-check-label {
            border: 2px solid transparent;
            border-radius: 8px;
            margin-bottom: 12px;
        }

        .card-carousel .form-check-input:checked~.form-check-label {
            border-color: #8f60de;
        }

        .mini-card .media {
            position: relative;
            background-size: cover;
            background-position: center;
        }

        .mini-card img {
            width: 100%;
        }

        .mini-card svg {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: auto;
            z-index: 1;
        }

        .mini-card h1 {
            color: #333;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            font-size: 17px;
            padding-top: 13px;
            margin-bottom: 12px;
            font-weight: 500;
            padding-right: 5px;
            padding-left: 5px;
        }

        .mini-card.personal .media {
            background-color: var(--bg-primary);
            height: 150px;
        }


        .background_img_show {
            height: 80%;
            width: 80%;
        }

        .download_btn {
            padding: 8px 60px;
            font-size: 20px;
            background: #8f60de;
            color: #fff !important;
        }

        .upload-btn {
            display: inline-flex;
            align-items: center;
            padding: 60px 70px;
            background-color: #fff;
            color: #000;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: background-color 0.2s ease-in-out;
            position: relative;
        }

        .upload-btn svg {
            width: 30px;
            height: 30px;
            margin-right: 8px;
            fill: currentColor;
        }

        .upload-btn input[type="file"] {
            display: none;
        }

        .swiper-wrapper {
            display: flex;
        }

        .swiper-slide {
            object-fit: cover;
        }

        .swiper-slide img {
            width: 100%;
            object-fit: cover;
        }

        .pre_btn .swiper-next {
            position: absolute;
            z-index: 1;
            top: 50%;
            transform: translateY(-50%);
            pointer-events: auto;
        }

        .swiper-slide {
            position: relative;
            z-index: 1;
        }

        .swiper-next,
        .swiper-prev {
            height: 35px;
            width: 35px;
            border-radius: 100px;
            background: #000000b3;
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 5;
        }

        .pre_btn {
            top: 43%;
            transform: translateY(-50%);
            z-index: 5;
            right: 12px;
        }

        .swiper-slide img {
            width: 100%;
            object-fit: cover;
            cursor: pointer;
        }

        .pre_btn .swiper-next {
            position: absolute;
            right: 0;
            z-index: 5;
            top: 14px;
        }

        .next_btn {
            left: 6px;
            top: 53%;
            transform: translateY(-50%);
            z-index: 5;
        }

        .swiper-button-prev {
            left: 10px;
        }

        .sticky-section {
            position: sticky;
            top: 0;
            background: #f1f5f9;
        }

        .card_banner {
            border-left: 1px dashed #fff !important;
            padding-left: 10px;
        }

        .background-image {
            object-fit: unset;
            height: 360px;
            width: 640px !important;
            /* height: 80%;
                                                                                                        width: 100% !important; */
        }

        .background-image-container {
            max-width: 640px;
            height: 360px;
            overflow: hidden;
            width: 100%;
        }

        .card_info {
            color: #fff;
            padding: 9px;
            font-size: 11px;
            left: 12px;
            position: absolute;
            top: 6px;
            z-index: 1;
        }

        .card_info:after {
            background-image: radial-gradient(39.33% 45.17% at 49.86% 50.22%, rgba(0, 0, 0, 0.42) 0%, rgba(0, 0, 0, 0) 100%);
            content: "";
            height: 300%;
            left: -62.5%;
            pointer-events: none;
            position: absolute;
            top: -100%;
            width: 225%;
            z-index: -1;
        }

        .create_section {
            position: absolute;
            bottom: 5px;
            right: 6px;
            color: #fff;
            padding: 3px 6px;
            font-size: 9px;
        }

        .create_section:before {
            background-image: radial-gradient(39.33% 45.17% at 49.86% 50.22%, rgba(0, 0, 0, 0.42) 0%, rgba(0, 0, 0, 0) 100%);
            content: "";
            height: 300%;
            left: -62.5%;
            pointer-events: none;
            position: absolute;
            top: -100%;
            width: 225%;
            z-index: -1;
        }

        .upload-btn.active {
            border: 2px solid var(--bg-primary);
            background-color: #8a2be214;
            color: #8A2BE2;
        }

        .mini-card .card_shape2 {
            inset: 0px;
            clip-path: polygon(0px 0px, 100% 0px, 100% calc(100% - 3rem), 0px 100%);
        }

        .custom-shape-divider-bottom-1731908600 {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            overflow: hidden;
            line-height: 0;
        }

        .custom-shape-divider-bottom-1731908600 svg {
            position: relative;
            display: block;
            width: calc(100% + 1.3px);
            height: 35px;
        }

        .custom-shape-divider-bottom-1731908600 .shape-fill {
            fill: #FFFFFF;
        }

        .sticky-section:before {
            background-image: linear-gradient(rgb(240 240 240), rgba(241, 241, 241, 0));
            top: 100%;
            content: "";
            height: 1rem;
            left: 0px;
            position: absolute;
            right: 0px;
            z-index: 1;
        }

        .card_info .name {
            font-size: 14px;
            line-height: 15px;
        }

        .card_info .accreditations {
            font-size: 10px;
            line-height: 13px;
        }

        .accreditations {}

        .card_info .title {
            font-size: 11px;
            height: 11px;
        }

        .qrcode_img img {
            height: 97.5729px;
            width: 97.5729px;
            background: #fff;
            border-radius: 6px;
        }

        .qrcode_img {
            margin-right: 30px;
        }
    </style>
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('main.backgrounds') }}</li>
@endsection

@section('content')
    <div class="content">
        <div class="container-fluid pt-2">
            <div class="row">
                <div class="col-12">
                    {{-- ----------------------- Preview Section  ----------------------- --}}
                    <div class="preview_background_section">
                        <div>
                            <div class="card-carousel">
                                <!-- First Card -->
                                @foreach ($cards as $key => $card)
                                    <div class="form-check p-0">
                                        <input class="form-check-input d-none" type="radio" name="card[]"
                                            id="mini_card_{{ $key }}"
                                            @if (request('active_card_id') == $card->id) checked @elseif($loop->first) checked @endif>
                                        <label class="form-check-label" for="mini_card_{{ $key }}">
                                            <div class="mini-card {{ $card->profile_image == null ? 'personal' : '' }}">
                                                <div class="media {{ $card->template_id == '2' ? 'card_shape2' : '' }}">
                                                    @if (isset($card->profile_image))
                                                        <img src="{{ asset($card->profile_image) }}"
                                                            alt="{{ $card->first_name }} {{ $card->last_name }}">
                                                    @endif
                                                    @if ($card->template_id == '1')
                                                        <svg preserveAspectRatio="xMinYMax meet" viewBox="0 0 246 57"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M 214.7168,6.1113281 C 195.65271,5.9023124 172.37742,11.948182 137.87305,32.529297 110.16613,49.05604 86.980345,56.862784 65.015625,57 H 65 v 1 H 246 V 11.453125 C 236.0775,8.6129313 226.15525,6.2367376 214.7168,6.1113281 Z"
                                                                fill="#ffffff" clip-rule="evenodd" fill-rule="evenodd">
                                                            </path>
                                                            <path
                                                                d="M 0,35.773438 V 58 H 65 L 64.97852,57 C 43.192081,57.127508 22.605139,49.707997 0,35.773438 Z "
                                                                fill="#ffffff" clip-rule="evenodd" fill-rule="evenodd">
                                                            </path>
                                                            <path fill="#8A2BE2" clip-rule="evenodd" fill-rule="evenodd"
                                                                d="m 0,16.7221 v 19.052 C 45.4067,63.7643 82.6667,65.4583 137.873,32.5286 193.08,-0.401184 219.54,3.87965 246,11.4535 V 6.51403 C 185.24,-16.8661 135.913,29.331 97.6933,40.8564 59.4733,52.3818 33.6467,44.1494 0,16.7221 Z ">
                                                            </path>
                                                        </svg>
                                                    @elseif($card->template_id == '3')
                                                        <div class="custom-shape-divider-bottom-1731908600">
                                                            <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg"
                                                                viewBox="0 0 1200 120" preserveAspectRatio="none">
                                                                <path
                                                                    d="M598.97 114.72L0 0 0 120 1200 120 1200 0 598.97 114.72z"
                                                                    class="shape-fill"></path>
                                                            </svg>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="">
                                                    <h1>{{ $card->card_name ?? '' }}</h1>
                                                </div>
                                                <input type="hidden" name="name"
                                                    value="{{ $card->first_name }} {{ $card->last_name }}">
                                                <input type="hidden" name="address" value="{{ $card->location }}">
                                                <input type="hidden" name="company" value="{{ $card->company }}">
                                                <input type="hidden" name="job_title" value="{{ $card->job_title }}">
                                                <input type="hidden" name="url_alias" value="{{ $card->url_alias }}">
                                            </div>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- backgroud image shows with card info --}}
                    <div class="sticky-section sticky-top mt-4 mb-5">
                        <div class="row align-items-center">
                            <div class="col-lg-5 mb-4 mb-lg-0">
                                <div class="background-image-container">
                                    <div class="position-relative overflow-hidden">
                                        <img src="{{ asset($categories->first()->backgroundImages->first()->image) }}"
                                            alt="" id="selected-image" class="img-fluid background-image">
                                        <div class="card_info w-100 d-flex align-items-center justify-content-between">
                                            <div class="card_banner border-0" style="max-width:300px;">
                                                <div class="name font-weight-bold"></div>
                                                <div class="accreditations"></div>
                                                <div class="title"></div>
                                                <div class="department"></div>
                                            </div>
                                            <div class="qrcode_img text-right">
                                                <div>
                                                    <canvas id="qrcode"></canvas>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="create_section">
                                            <p class="m-0">Created with</p>
                                            <p class="m-0">{{ $setting->site_name }}</p>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-7">
                                <div class="text-center">
                                    <a href="" class="btn download_btn">
                                        {{ __('main.download') }}
                                    </a>
                                    <p class="mt-3">
                                        {{ __('main.Your_custom_background_will_save_as_a_1920x1080_image') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ---------------- Background Image Section ------------ --}}
                    <div class="backgoround_section">
                        <div class="upload_img mb-3">
                            <h4 class="card-title mb-3 w-100"><strong>{{ __('main.Use_Your_Own') }}</strong></h4>
                            <label class="upload-btn" id="upload-image-container">
                                <svg viewBox="0 0 24 24">
                                    <path
                                        d="M19 6V18H11V20H19C20.103 20 21 19.103 21 18V6C21 4.897 20.103 4 19 4L6 4C4.897 4 4 4.897 4 6V13H6L6 6L19 6Z">
                                    </path>
                                    <path d="M10.4545 11.6667L8 15H17L13.7273 10L11.2727 13.3333L10.4545 11.6667Z"></path>
                                    <path d="M6.75 15H5.25V17.25H3V18.75H5.25V21H6.75V18.75H9V17.25H6.75V15Z"></path>
                                </svg>
                                {{ __('main.Upload_Image') }}
                                <input type="file" id="upload-image-input" accept="image/png, image/jpeg, image/jpg">
                            </label>
                        </div>
                        <div class="">
                            @foreach ($categories as $category)
                                @if ($category->backgroundImages->isNotEmpty())
                                    <div class="w-100 overflow-hidden">
                                        <h3 class="card-title mb-3 d-block"><strong>{{ $category->name }}</strong></h3>
                                    </div>
                                    <div class="swiper mySwiper-{{ $category->id }} position-relative mb-3"
                                        data-category-id="{{ $category->id }}">
                                        @if ($category->backgroundImages->count() >= 6)
                                            <div class="pre_btn position-absolute">
                                                <div class="swiper-next next-{{ $category->id }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                        class="lucide lucide-chevron-right">
                                                        <path d="m9 18 6-6-6-6" />
                                                    </svg>
                                                </div>
                                            </div>
                                            <div class="next_btn position-absolute">
                                                <div class="swiper-prev prev-{{ $category->id }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                        class="lucide lucide-chevron-left">
                                                        <path d="m15 18-6-6 6-6" />
                                                    </svg>
                                                </div>
                                            </div>
                                        @endif
                                        <div class="swiper-wrapper">
                                            @foreach ($category->backgroundImages as $image)
                                                <div class="swiper-slide">
                                                    <img src="{{ asset($image->image) }}" alt="{{ $category->name }}"
                                                        class="img-fluid slider_img rounded">
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

@endsection

@push('script')
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/intlTelInput.min.js"></script>
    <script src="{{ asset('assets/js/dropify.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/qrcode/build/qrcode.min.js"></script>

    <!-- Initialize Swiper -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            @foreach ($categories as $category)
                new Swiper(".mySwiper-{{ $category->id }}", {
                    slidesPerView: 6,
                    spaceBetween: 30,
                    freeMode: true,
                    navigation: {
                        nextEl: ".next-{{ $category->id }}",
                        prevEl: ".prev-{{ $category->id }}",
                    },
                    breakpoints: {
                        0: {
                            slidesPerView: 1
                        },
                        500: {
                            slidesPerView: 3
                        },
                        768: {
                            slidesPerView: 3
                        },
                        992: {
                            slidesPerView: 4
                        },
                        1200: {
                            slidesPerView: 5
                        },
                        1400: {
                            slidesPerView: 6
                        },
                    },
                });
            @endforeach
        });
        $(document).ready(function() {
            // Target all swiper slides
            $('.swiper-slide').on('click', function() {
                // Get the src of the clicked image
                const imgSrc = $(this).find('img').attr('src');
                // Update the src of the image in the sticky section
                $('#selected-image').attr('src', imgSrc);
                $('#upload-image-container').removeClass('active');
            });
        });
        // $(document).ready(function() {
        //     // Use event delegation to handle clicks on all swiper slides across categories
        //     $(document).on('click', '.swiper-slide', function() {
        //         // Get the src of the clicked image
        //         const categoryId = $(this).closest('.swiper').data('category-id'); // Assuming you're storing the category ID
        //         const imgSrc = $(this).find('img.slider_img').attr('src');
        //         // Check if imgSrc is valid and not empty
        //         $('#selected-image').css('background-image', 'url(' + imgSrc + ')'); // Set the new one
        //     });
        // });
    </script>
    <script>
        $(document).ready(function() {
            $('.download_btn').on('click', function(event) {
                event.preventDefault(); // Prevent the default behavior of the link

                html2canvas($('.background-image-container')[0]).then(function(canvas) {
                    // Convert the canvas to a Blob and download it as a .jpg file
                    canvas.toBlob(function(blob) {
                        const link = document.createElement('a');
                        link.href = URL.createObjectURL(blob);
                        link.download = 'custom-background.jpg';
                        link.click();

                        // Release the object URL after the download
                        URL.revokeObjectURL(link.href);
                    }, 'image/jpeg', 0.95); // 'image/jpeg' for JPEG format, 0.95 for quality
                });
            });
        });


        // Function to update card_info based on given card element
        $(document).ready(function() {
            function updateCardInfo(card) {
                var name = card.find('input[name="name"]').val();
                var address = card.find('input[name="address"]').val();
                var company = card.find('input[name="company"]').val();
                var jobTitle = card.find('input[name="job_title"]').val();
                var urlAlias = card.find('input[name="url_alias"]').val();

                // Update the card_info section with the retrieved values
                $('.card_info .name').text(name);
                $('.card_info .accreditations').text(address);
                $('.card_info .title').text(company);
                $('.card_info .department').text(jobTitle);

                updateQRCode(urlAlias);

            }


            function updateQRCode(urlAlias) {
                const canvas = document.getElementById('qrcode');
                const data = `{{ config('app.url') }}/${urlAlias}`; // Your QR Code data

                // Clear the existing QR code
                const context = canvas.getContext('2d');
                context.clearRect(0, 0, canvas.width, canvas.height);

                // Generate a new QR code
                QRCode.toCanvas(canvas, data, {
                    width: 100,
                    margin: 2
                }, function(error) {
                    if (error) console.error(error);

                    const logo = new Image();
                    logo.src = '/uploads/logo/tap.jpg';
                    logo.onload = function() {
                        const qrWidth = canvas.width;
                        const qrHeight = canvas.height;

                        const logoSize = qrWidth / 5; // Make logo 1/5th of QR size

                        // Calculate the position for the logo (centered)
                        const logoX = (qrWidth - logoSize) / 2;
                        const logoY = (qrHeight - logoSize) / 2;

                        // Draw the logo over the QR code
                        context.drawImage(logo, logoX, logoY, logoSize, logoSize);
                    };
                });
            }

            // Set default values from the first mini-card
            // var firstCard = $('.mini-card').first();
            var firstCard = $('input[name="card[]"]:checked').siblings('label').find('.mini-card');
            updateCardInfo(firstCard);

            // Handle the click event on each mini-card
            $(document).on('click', '.mini-card', function() {
                updateCardInfo($(this));
            });
        });

        $('#upload-image-input').on('change', function(event) {
            const file = event.target.files[0];

            // If a file is selected, add the active class to the container div
            if (file) {
                $('#upload-image-container').addClass('active');

                // Optional: Show the uploaded image
                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#selected-image').attr('src', e.target.result);
                };
                reader.readAsDataURL(file);
            } else {
                // If no file is selected, remove the active class
                $('#upload-image-container').removeClass('active');
            }
        });
    </script>
@endpush
