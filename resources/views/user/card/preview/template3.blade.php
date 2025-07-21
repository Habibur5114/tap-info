@extends('user.card.preview.app')

@section('title')
    {{ $card->card_name ?? $card->meta_title }}
@endsection

@section('meta')
    <meta name="description" content="{{ $card->meta_description }}">
    <meta name="keywords" content="{{ $card->meta_keyword }}">
    <!-- Open Graph / Social Media Meta Tags (optional but recommended) -->
    <meta property="og:title" content="{{ $card->meta_title }}">
    <meta property="og:description" content="{{ $card->meta_description }}">
@endsection

@php
    $qr_color = $card->vcardQr->color ?? '#000000';
    $qr_background_color = $card->vcardQr->bg_color ?? '#ffffff';
    $qr_style = $card->vcardQr->style ?? 'square';
    $qr_eye_style = $card->vcardQr->eye_style ?? 'square';
    function hexToRgb($hex)
    {
        // Remove the "#" if present
        $hex = ltrim($hex, '#');

        // If shorthand (e.g. "f00"), expand it to "ff0000"
        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }

        // Convert to RGB
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));

        return [$r, $g, $b];
    }

    [$r, $g, $b] = hexToRgb($qr_color); //qr color
    [$br, $bg, $bb] = hexToRgb($qr_background_color); //qr background color

    $CSVemail = $card->vcardSocials->where('name', 'email')->first()->url ?? null;
    $CSVwebsite = $card->vcardSocials->where('name', 'website')->first()->url ?? null;
    $CSVphone = $card->vcardSocials->where('name', 'phone')->first()->url ?? null;
@endphp

@push('style')
    <style>
        :root {
            --bg-primary: {{ $card->card_color }};
        }

        .card_template {
            max-width: 440px !important;
            margin: auto;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('assets/css/card_preview.css') }}">
    <style>
        .morder_card {
            /* min-height: 440px; */
            inset: 0px;
            clip-path: polygon(0px 0px, 100% 0px, 100% calc(100% - 7rem), 0px 100%);
        }

        .sleek_cover_photo {
            inset: 0px;
            clip-path: circle(100% at 50% 0%);
            position: relative;
        }

        .cover_photo {
            /* min-height: 450px; */
            background: var(--bg-primary);
        }

        .social_links .social_item:hover {
            background: {{ hexToRgba($card->card_color, 0.2) }};
        }

        .card_btn:hover {
            background-color: {{ hexToRgba($card->card_color, 0.8) }} !important;
            border-color: {{ hexToRgba($card->card_color, 0.8) }} !important;
        }


        .card_btn:checked+.btn,
        .card_btn.active,
        .card_btn.show,
        .card_btn:first-child:active,
        :not(.card_btn)+.card_btn:active {
            background-color: #dd5405 !important;
            border-color: #dd5405 !important;
        }

        .sleek_profile_info {
            background: #ffffff;
            margin: 0px 33px;
            text-align: center;
            border-radius: 11px;
            padding: 10px 20px;
            margin-top: -100px;
            position: relative;
            margin-bottom: 20px;
        }

        .card_preview .sleek_card_logo {
            top: inherit;
        }

        .card_preview .logo img {
            width: 100px;
            border-radius: 16px;
            padding: 0 15px;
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

        .bg-card-color {
            background: {{ hexToRgba($card->card_color, 0.8) }};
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
            height: 180px;
            object-fit: cover;
        }

        .product-title {
            color: {{ hexToRgba($card->card_color, 0.8) }};
            font-size: 18px;
            font-weight: bold;
        }

        .product-price {
            color: {{ hexToRgba($card->card_color, 0.8) }};
            font-size: 16px;
            font-weight: bold;
        }

        .product-details {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            font-size: 14px;
        }
    </style>
@endpush

@section('content')
    <div class="card_template">
        <div class="card_preview bg-white m-md-3 overflow-hidden">
            <div class="position-relative">
                <div class="cover_photo sleek_cover_photo" style="{{ !$card->cover_image ? 'height: 350px' : '' }}">
                    <img src="{{ asset($card->cover_image) }}" class="img-fluid w-100" alt="">
                </div>
            </div>
            <div
                class="profile_info sleek_profile_info shadow-sm {{ !$card->prefix &&
                !$card->first_name &&
                !$card->middle_name &&
                !$card->last_name &&
                !$card->suffix &&
                !$card->maiden_name &&
                !$card->accreditations &&
                !$card->job_title &&
                !$card->department &&
                !$card->location &&
                !$card->company
                    ? 'p-4'
                    : '' }}">
                <div class="logo sleek_card_logo mb-3 position-relative">
                    <img src="{{ $card->profile_image ? asset($card->profile_image) : asset('assets/images/user.jpg') }}"
                        class="img-fluid" alt="">
                </div>
                <div class="card_info p-0 border-0">
                    <h2 class="preview__name">
                        {{ $card->prefix }} {{ $card->first_name }} {{ $card->middle_name }} {{ $card->last_name }}
                        {{ $card->suffix }}
                        @if ($card->maiden_name)
                            <span class="maiden-name">({{ $card->maiden_name }})</span>
                        @endif
                        @if ($card->accreditations)
                            <small>{{ $card->accreditations }}</small>
                        @endif
                    </h2>
                    @if ($card->job_title)
                        <h5 class="preview__title">{{ $card->job_title }}</h5>
                    @endif
                    @if ($card->department)
                        <h4 class="preview__department">{{ $card->department }}</h4>
                    @endif
                    @if ($card->company)
                        <h6 class="preview__company">
                            <em>{{ $card->company }}</em>
                        </h6>
                    @endif
                    @if ($card->location)
                        <h6 class="preview__location">
                            <em>{{ $card->location }}</em>
                        </h6>
                    @endif

                </div>
            </div>
            @if ($card->headline || $card->preferred_name || $card->pronouns)
                <div class="p-3 bg-white">
                    <div class="mb-2">
                        <div class="headline mb-4 preview__headline">
                            {{ $card->headline }}
                        </div>
                        @if ($card->preferred_name || $card->pronouns)
                            <div class="goes_by_info">
                                <div>
                                    <svg class="svg_cls" viewBox="0 0 14 14" height="0.875rem" weight="0.875rem"
                                        fill="rgb(154, 154, 154)" stroke="#E2E8F0">
                                        <path
                                            d="M0 3C0 1.89543 0.895431 1 2 1H12C13.1046 1 14 1.89543 14 3V8.625C14 9.72957 13.1046 10.625 12 10.625H5.41128C5.14607 10.625 4.89171 10.7304 4.70418 10.9179L2.26213 13.3599C2.07314 13.5489 1.75 13.4151 1.75 13.1478V11.2083C1.75 10.8862 1.48883 10.625 1.16667 10.625C0.522335 10.625 0 10.1027 0 9.45833V3ZM6.125 4.5H4.375V6.25H5.25V7.125C5.37305 7.125 5.48698 7.10221 5.5918 7.05664C5.69661 7.01107 5.78776 6.94954 5.86523 6.87207C5.94271 6.7946 6.00651 6.70117 6.05664 6.5918C6.10677 6.48242 6.12956 6.36849 6.125 6.25V4.5ZM9.625 4.5H7.875V6.25H8.75V7.125C8.87305 7.125 8.98698 7.10221 9.0918 7.05664C9.19661 7.01107 9.28776 6.94954 9.36523 6.87207C9.44271 6.7946 9.50651 6.70117 9.55664 6.5918C9.60677 6.48242 9.62956 6.36849 9.625 6.25V4.5Z">
                                        </path>
                                    </svg>
                                    <span class="goes_by">Goes by </span>
                                    <span class="preferred_name preview__preferred__name" id="preview_preferred_name">
                                        {{ $card->preferred_name }}</span>
                                    <span class="pronouns_name preview__pronouns__name" id="preview_pronouns_name">
                                        <em>({{ $card->pronouns }})</em>
                                    </span>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
            <div class="social_links bg-white">
                <ul class="m-0 pl-0">
                    @foreach ($card->vcardSocials as $fieldCounter => $field)
                        @php
                            $id = $field->social_field_id;
                            $item = DB::table('fields_inputs')->where('id', $id)->first();
                            $link = '';
                            if ($item->type == 'link' || $item->type == 'username') {
                                $link = $field->url;
                            } elseif ($item->type == 'pdf') {
                                $link = asset($field->url);
                            } elseif ($item->type == 'phone') {
                                $link = 'tel:' . $field->country_code . $field->url;
                            } elseif ($item->type == 'email') {
                                $link = 'mailto:' . $field->url;
                            } elseif ($item->type == 'number') {
                                $link = $item->base_link . '/' . preg_replace('/[^0-9]/', '', $field->url);
                            }
                            // dump($link, $item->type);
                        @endphp
                        <li>
                            <a href="{{ $link }}" target="_blank" class="d-flex align-items-center social_item">
                                <div>
                                    <i class="icon {{ $item->icon }}"></i>
                                </div>
                                <div>
                                    @if ($item->type == 'phone')
                                        <span>{{ $field->country_code }}{{ $field->url }}</span>
                                    @elseif($item->type == 'username' || $item->type == 'pdf')
                                        <span>{{ $field->display_text }}</span>
                                    @elseif($item->type == 'link')
                                        <span>{{ $field->display_text }}</span>
                                    @elseif($item->type == 'email')
                                        <span>{{ $field->url }}</span>
                                    @else
                                        <span>{{ $field->name ?? $field->url }}</span>
                                    @endif
                                    @if ($item->label_type == 'dropdown' && $field->display_text)
                                        @if ($item->type == 'phone')
                                            <p class='m-0' style='font-size: 15px; font-weight:300'>
                                                {{ ucfirst($field->display_text) }}</p>
                                        @else
                                            <p class='m-0' style='font-size: 15px; font-weight:300'>
                                                {{ $field->display_text }}</p>
                                        @endif
                                    @endif
                                </div>
                            </a>
                        </li>
                    @endforeach
                    <li>
                        <a href="#" data-bs-toggle="modal" data-bs-target="#inquiryModal"
                            class="d-flex align-items-center social_item">
                            <div>
                                <i class="icon fa-solid fa-clipboard-question"></i>
                            </div>
                            <div>
                                <span>Inquiries</span>
                                <p class='m-0' style='font-size: 15px; font-weight:300'></p>
                            </div>
                        </a>
                    </li>
                    <!-- Modal -->
                    <div class="modal fade" id="inquiryModal" tabindex="-1" aria-labelledby="inquiryModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog" style="width: auto">
                            <div class="modal-content">
                                <div class="modal-header bg-card-color">
                                    <h5 class="modal-title" id="inquiryModalLabel">Inquiries</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form id="inquiryForm" action="{{ route('user.card.query.submit') }}" method="post">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="name" class="form-label">Name</label>
                                            <input type="text" name="name" class="form-control" id="name"
                                                required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="phone" class="form-label">Phone</label>
                                            <input type="tel" name="phone" class="form-control" id="phone">
                                        </div>
                                        <div class="mb-3">
                                            <label for="email" class="form-label">Email address</label>
                                            <input type="email" name="email" class="form-control" id="email"
                                                required>
                                        </div>
                                        <input type="hidden" name="vcard_id" value="{{ $card->id }}">
                                        <div class="mb-3">
                                            <label for="message" class="form-label">Message</label>
                                            <textarea class="form-control" name="message" id="message" rows="3" required></textarea>
                                        </div>
                                        <div class="col-12 mb-3 mt-2">
                                            <div class="form-check">
                                                <input type="checkbox" name="term_policy_check" class="form-check-input"
                                                    id="privacyPolicyCheckbox" placeholder="" required="">
                                                <label class="form-check-label fs-small primaryfontColor"
                                                    for="privacyPolicyCheckbox" style="  color : #000 !important  ">
                                                    By contacting us, you agree to our <a
                                                        href="{{ route('frontend.terms-condition') }}" target="_blank"
                                                        class="text-decoration-underline link-info primaryfontColor"
                                                        style="font-size: 13px;  color : #000 !important  ">Terms &amp;
                                                        Conditions</a>
                                                    &amp;
                                                    <a href="{{ route('frontend.privacy-policy') }}" target="_blank"
                                                        class="text-decoration-underline link-info primaryfontColor"
                                                        style="font-size: 13px;  color : #000 !important  ">Privacy
                                                        Policy</a>
                                                    <span>.</span> <span class="text-danger">*</span>
                                                </label>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div class="modal-footer text-center">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Close</button>
                                    <button type="submit" form="inquiryForm" class="btn bg-card-color">Send
                                        Message</button>
                                </div>
                                @if ($setting->google_recaptcha3 == '1')
                                    <div>
                                        <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response">
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    {{-- <li>
                        <a href="#" class="d-flex align-items-center social_item">
                            <div>
                                <i class="icon fas fa-globe"></i>
                            </div>
                            <div>
                                <span>Website</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="d-flex align-items-center social_item">
                            <div>
                                <i class="icon fas fa-link"></i>
                            </div>
                            <div>
                                <span>Link</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="d-flex align-items-center social_item">
                            <div>
                                <i class="icon fab fa-instagram"></i>
                            </div>
                            <div>
                                <span>Instagram</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="d-flex align-items-center social_item">
                            <div>
                                <i class="icon fas fa-envelope"></i>
                            </div>
                            <div>
                                <span>Email</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="d-flex align-items-center social_item">
                            <div>
                                <i class="icon fab fa-linkedin"></i>
                            </div>
                            <div>
                                <span>LinkedIn</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="d-flex align-items-center social_item">
                            <div>
                                <i class="icon fab fa-facebook"></i>
                            </div>
                            <div>
                                <span>Facebook</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="d-flex align-items-center social_item">
                            <div>
                                <i class="icon fab fa-x-twitter"></i>
                            </div>
                            <div>
                                <span>X.com</span>
                            </div>
                        </a>
                    </li> --}}
                </ul>
            </div>

            {{-- store --}}
            @if ($card->store_active == 1 && $products->count() > 0)
                <div class="container py-3">
                    <div class="section-heading text-center overflow-hidden mb-2">
                        <h4 class="mb-0" style="color: {{ hexToRgba($card->card_color, 0.8) }} !important;"><i
                                class="fa-solid fa-store"></i> My Store</h4>
                    </div>
                    <div class="row mt-2 g-2">

                        @foreach ($products as $product)
                            @php
                                // Prepare data with proper escaping for JavaScript
                                $productName = str_replace(
                                    ["\r", "\n", "'", "\""],
                                    [' ', ' ', "\\'", "\\\""],
                                    $product->name ?? '',
                                );
                                $productPrice = ($product->currency->symbol ?? '$') . ' ' . ($product->price ?? '');
                                $productDesc = str_replace(
                                    ["\r", "\n", "'", "\""],
                                    [' ', ' ', "\\'", "\\\""],
                                    $product->description ?? '',
                                );
                                $productUrl = route('card.product.preview', [
                                    'id' => $product->id,
                                    'slug' => $product->slug ?? '',
                                ]);
                                $productImage = asset($product->image ?? '');
                            @endphp
                            <div class="col-6 col-md-6 col-lg-6">
                                <div class="product-card h-100"
                                    onclick="shareProductWithPreview(
                                                '{{ $productName }}',
                                                '{{ $productPrice }}',
                                                '{{ $productDesc }}',
                                                '{{ $productUrl }}',
                                                '{{ $productImage }}'
                                            )">
                                    <img src="{{ asset($product->image) }}" class="product-image card-img-top"
                                        alt="Premium Headphones">
                                    <div class="card-body p-2">
                                        <h5 class="card-title product-title">{{ $product->name }}</h5>
                                        <p class="product-price h5">{{ $product->currency->symbol ?? '$' }}
                                            {{ $product->price }}</p>
                                        <p class="card-text product-details">{{ $product->description }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach



                    </div>
                </div>
            @endif


            <div class="container my-5">
                <div class="row justify-content-center">
                    <div class="col-lg-12 col-md-12 col-sm-10">
                        <div class="card shadow-sm border-0">
                            <div class="card-body p-2 text-center">
                                <h2 class="card-title mb-2">QR Code</h2>

                                <div class="qr-container position-relative d-inline-block m-2">
                                    <!-- QR Code SVG -->
                                    {!! QrCode::size(180)->style($qr_style)->eye($qr_eye_style)->color($r, $g, $b)->backgroundColor($br, $bg, $bb)->generate(route('card.preview', $card->url_alias)) !!}

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if (@$card->businessHour->is_active == 1)
                <div class="container my-4">
                    <div class="business-hour-section pt-4 px-4">
                        <div class="section-heading text-center overflow-hidden mb-2">
                            <h2 class="mb-0" style="color: #000 !important;">Business Hours</h2>
                        </div>
                        <div class="business-hours mt-3">
                            <div class="mb-10 d-flex justify-content-between" style="color: #000 !important;">
                                <span class="font-business-hour">Monday:</span>
                                @if ($card->businessHour->monday_status == 1)
                                    <span class="font-business-hour">{{ $card->businessHour->monday_start }} -
                                        {{ $card->businessHour->monday_end }}</span>
                                @else
                                    <span class="font-business-hour">Closed</span>
                                @endif
                            </div>
                            <div class="mb-10 d-flex justify-content-between" style="color: #000 !important;">
                                <span class="font-business-hour">Tuesday:</span>
                                @if ($card->businessHour->tuesday_status == 1)
                                    <span class="font-business-hour">{{ $card->businessHour->tuesday_start }} -
                                        {{ $card->businessHour->tuesday_end }}</span>
                                @else
                                    <span class="font-business-hour">Closed</span>
                                @endif
                            </div>
                            <div class="mb-10 d-flex justify-content-between" style="color: #000 !important;">
                                <span class="font-business-hour">Wednesday:</span>
                                @if ($card->businessHour->wednesday_status == 1)
                                    <span class="font-business-hour">{{ $card->businessHour->wednesday_start }} -
                                        {{ $card->businessHour->wednesday_end }}</span>
                                @else
                                    <span class="font-business-hour">Closed</span>
                                @endif
                            </div>
                            <div class="mb-10 d-flex justify-content-between" style="color: #000 !important;">
                                <span class="font-business-hour">Thursday:</span>
                                @if ($card->businessHour->thursday_status == 1)
                                    <span class="font-business-hour">{{ $card->businessHour->thursday_start }} -
                                        {{ $card->businessHour->thursday_end }}</span>
                                @else
                                    <span class="font-business-hour">Closed</span>
                                @endif
                            </div>
                            <div class="mb-10 d-flex justify-content-between" style="color: #000 !important;">
                                <span class="font-business-hour">Friday:</span>
                                @if ($card->businessHour->friday_status == 1)
                                    <span class="font-business-hour">{{ $card->businessHour->friday_start }} -
                                        {{ $card->businessHour->friday_end }}</span>
                                @else
                                    <span class="font-business-hour">Closed</span>
                                @endif
                            </div>
                            <div class="mb-10 d-flex justify-content-between" style="color: #000 !important;">
                                <span class="font-business-hour">Saturday:</span>
                                @if ($card->businessHour->saturday_status == 1)
                                    <span class="font-business-hour">{{ $card->businessHour->saturday_start }} -
                                        {{ $card->businessHour->saturday_end }}</span>
                                @else
                                    <span class="font-business-hour">Closed</span>
                                @endif
                            </div>
                            <div class="mb-10 d-flex justify-content-between" style="color: #000 !important;">
                                <span class="font-business-hour">Sunday:</span>
                                @if ($card->businessHour->sunday_status == 1)
                                    <span class="font-business-hour">{{ $card->businessHour->sunday_start }} -
                                        {{ $card->businessHour->sunday_end }}</span>
                                @else
                                    <span class="font-business-hour">Closed</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="fixed-bottom z-3">
            {{-- card button --}}
            @if (@$card->user_id == @auth()->user()->id)
                <div class="text-center mt-4 mb-4">
                    <button class="card_btn btn btn-primary text-uppercase">
                        <svg viewBox="0 0 24 24" width="20" height="20" focusable="false"
                            class="chakra-icon css-1f73ss7" aria-hidden="true">
                            <path
                                d="M7 4.25C7 3.69772 7.44772 3.25 8 3.25C8.55228 3.25 9 3.69772 9 4.25V6.25C9 6.80228 8.55228 7.25 8 7.25C7.44772 7.25 7 6.80228 7 6.25V4.25Z"
                                fill="currentColor"></path>
                            <path clip-rule="evenodd"
                                d="M6.5 5.75V6.25C6.5 7.07843 7.17157 7.75 8 7.75C8.82843 7.75 9.5 7.07843 9.5 6.25V5.75H14.5V6.25C14.5 7.07843 15.1716 7.75 16 7.75C16.8284 7.75 17.5 7.07843 17.5 6.25V5.75H20C21.1046 5.75 22 6.64543 22 7.75V18.75C22 19.8546 21.1046 20.75 20 20.75H4C2.89543 20.75 2 19.8546 2 18.75V7.75C2 6.64543 2.89543 5.75 4 5.75H6.5ZM5.99984 11.75C5.99984 10.6454 6.89527 9.75 7.99984 9.75C9.10441 9.75 9.99984 10.6454 9.99984 11.75C9.99984 12.8546 9.10441 13.75 7.99984 13.75C6.89527 13.75 5.99984 12.8546 5.99984 11.75ZM19.4998 11.75C19.776 11.75 19.9998 11.9739 19.9998 12.25C19.9998 12.5261 19.776 12.75 19.4998 12.75H14.4998C14.2237 12.75 13.9998 12.5261 13.9998 12.25C13.9998 11.9739 14.2237 11.75 14.4998 11.75H19.4998ZM19.4998 13.75C19.776 13.75 19.9998 13.9739 19.9998 14.25C19.9998 14.5261 19.776 14.75 19.4998 14.75H14.4998C14.2237 14.75 13.9998 14.5261 13.9998 14.25C13.9998 13.9739 14.2237 13.75 14.4998 13.75H19.4998ZM19.9998 16.25C19.9998 15.9739 19.776 15.75 19.4998 15.75H14.4998C14.2237 15.75 13.9998 15.9739 13.9998 16.25C13.9998 16.5261 14.2237 16.75 14.4998 16.75H19.4998C19.776 16.75 19.9998 16.5261 19.9998 16.25ZM7.99984 14.25C9.86732 14.25 11.4359 15.5298 11.8764 17.2601C12.0127 17.7953 11.5521 18.25 10.9998 18.25H4.99984C4.44755 18.25 3.98701 17.7953 4.12326 17.2601C4.56378 15.5298 6.13236 14.25 7.99984 14.25Z"
                                fill="currentColor" fill-rule="evenodd"></path>
                            <path
                                d="M16 3.25C15.4477 3.25 15 3.69772 15 4.25V6.25C15 6.80228 15.4477 7.25 16 7.25C16.5523 7.25 17 6.80228 17 6.25V4.25C17 3.69772 16.5523 3.25 16 3.25Z"
                                fill="currentColor"></path>
                        </svg>
                        This is your Card
                    </button>
                </div>
            @else
                <div class="text-center mt-4 mb-4">
                    <button class="card_btn btn btn-primary text-uppercase" onclick="saveContacts()">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="icon-tabler icons-tabler-outline icon-tabler-download">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                            <path d="M7 11l5 5l5 -5" />
                            <path d="M12 4l0 12" />
                        </svg>
                        Save Contact
                    </button>
                </div>
            @endif

            <div class="text-center">
                @if ($card->self_branding && $card->user?->self_branding == 1)
                    <a class="site_link" target="_blank">{{ $card->self_branding }}</a>
                @else
                    <a href="{{ route('user.card.index') }}" class="site_link" target="_blank">Digital business card
                        from
                        Taponlink</a>
                @endif
            </div>
        </div>

    </div>
@endsection
@push('script')
    @if ($setting->google_recaptcha3 == '1')
        <script src="https://www.google.com/recaptcha/api.js?render={{ $setting->recaptcha_site_key }}"></script>
        <script>
            grecaptcha.ready(function() {
                console.log("reCAPTCHA is ready");
                grecaptcha.execute('{{ $setting->recaptcha_site_key }}', {
                    action: 'submit'
                }).then(function(token) {
                    document.getElementById('g-recaptcha-response').value = token;
                }).catch(function(error) {
                    console.error("reCAPTCHA execution error:", error);
                });
            });
        </script>
    @endif
    <script>
        function shareProductWithPreview(title, price, details, productUrl) {
            // Get and clean phone number
            const rawPhoneNumber = "{{ $card->user->dial_code }}{{ $card->user->phone ?? '' }}";
            const cleanedNumber = rawPhoneNumber.replace(/\D/g, '');

            // Validate phone number
            if (!cleanedNumber || cleanedNumber.length < 8) { // Adjust minimum length as needed
                alert('Please provide a valid phone number to share this product');
                return;
            }

            // Ensure the number has a country code (you might need to adjust this based on your requirements)
            const phoneNumber = cleanedNumber;

            // Shorten details to 100 characters
            const shortDetails = details.length > 100 ? details.substring(0, 97) + '...' : details;

            // Create the message with product link
            const message = `🏷 *${title}* - ${price}\n${shortDetails}\n\n🔗${productUrl}`;

            // Encode the message for URL
            const encodedMessage = encodeURIComponent(message);

            // Create WhatsApp share URL
            const whatsappUrl = `https://wa.me/${phoneNumber}?text=${encodedMessage}`;

            // Open in new tab
            window.open(whatsappUrl, '_blank');
        }
    </script>
    <script>
        async function saveContacts() {
            try {
                var cardId = '{{ $card->id }}'; // Get the card ID
                var name = '{{ ucwords($card->first_name . ' ' . $card->last_name) }}';
                var filename = '{{ strtolower($card->first_name . '-' . $card->last_name) }}';
                var email = '{{ $CSVemail }}';
                var phone = '{{ $CSVphone }}';
                var jobTitle = '{{ $card->job_title }}';
                var company = '{{ $card->company }}';
                var location = '{{ $card->location }}';
                var website = '{{ $CSVwebsite }}';
                var profilePictureUrl = '{{ asset($card->profile_image) }}';

                // First, increment the save count
                await fetch(`/card/increment-contact-saves/${cardId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                });

                // Fetch the image and convert to base64
                const response = await fetch(profilePictureUrl);
                const blob = await response.blob();
                const base64Data = await new Promise((resolve) => {
                    const reader = new FileReader();
                    reader.onloadend = () => resolve(reader.result.split(',')[1]);
                    reader.readAsDataURL(blob);
                });

                var vCardData = [
                    'BEGIN:VCARD',
                    'VERSION:3.0',
                    'FN:' + name,
                    'EMAIL:' + email,
                    'TEL:' + phone,
                    'TITLE:' + jobTitle,
                    'ORG:' + company,
                    'ADR;TYPE=WORK:' + location,
                    'URL:' + website,
                    'PHOTO;ENCODING=b;TYPE=JPEG:' + base64Data,
                    'END:VCARD'
                ];

                var vCardBlob = new Blob([vCardData.join('\n')], {
                    type: 'text/vcard;charset=utf-8'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(vCardBlob);
                link.download = filename + '.vcf';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            } catch (error) {
                console.error('Error generating vCard:', error);
                // Fallback to version without photo if there's an error
                saveContactsWithoutPhoto();
            }
        }

        // Fallback function without photo
        function saveContactsWithoutPhoto() {
            var name = '{{ ucwords($card->first_name . ' ' . $card->last_name) }}';
            var filename = '{{ strtolower($card->first_name . '-' . $card->last_name) }}';
            var email = '{{ $CSVemail }}';
            var phone = '{{ $CSVphone }}';
            var jobTitle = '{{ $card->job_title }}';
            var company = '{{ $card->company }}';
            var location = '{{ $card->location }}';
            var website = '{{ $CSVwebsite }}';

            var vCardData = [
                'BEGIN:VCARD',
                'VERSION:3.0',
                'FN:' + name,
                'EMAIL:' + email,
                'TEL:' + phone,
                'TITLE:' + jobTitle,
                'ORG:' + company,
                'ADR;TYPE=WORK:' + location,
                'URL:' + website,
                'END:VCARD'
            ];

            var vCardBlob = new Blob([vCardData.join('\n')], {
                type: 'text/vcard;charset=utf-8'
            });
            var link = document.createElement('a');
            link.href = window.URL.createObjectURL(vCardBlob);
            link.download = filename + '.vcf';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
    </script>
@endpush
