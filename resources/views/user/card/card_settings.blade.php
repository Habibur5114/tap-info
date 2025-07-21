@extends('user.layouts.app')

@section('title')
    {{ $data['title'] ?? 'Taponlink' }}
@endsection
@section('card', 'active')

@push('style')
    <style>
        @media screen and (min-width:992px) {
            body {
                overflow: hidden;
            }
        }

        .tooltip-inner {
            max-width: 300px;
            background: #2d3748;
            font-size: 15px;
        }

        .card_settings_btn .btn-primary {
            max-width: 90px !important;
            width: 100%;
            border-radius: 8px !important;
            font-size: 15px;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: space-around;
        }

        .card_settings_btn {
            display: flex;
            justify-content: space-between;
            column-gap: 8px;
        }

        .custom-control-input:checked~.custom-control-label::before {
            border-color: #9C27B0;
            background-color: #9C27B0;
        }

        .card_shape .form-check-input[type="radio"]:checked+.form-check-label {
            color: var(--selected-color, #7239d6);
            border-color: var(--selected-border-color, #7239d6);
        }

        .card_shape .form-check-label {
            color: var(--bg-primary);

        }

        .social_links ul li a i {
            background: var(--selected-color, #7239d6);
        }

        .morder_card {
            min-height: 200px;
            background: #fff;
            inset: 0px;
            clip-path: polygon(0px 0px, 100% 0px, 100% calc(100% - 7rem), 0px 100%);
        }

        .card_preview .morder_card_logo {
            float: right;
            margin-top: -146px;
            top: 0;
            right: 13px;
        }

        .card_preview .morder_card_logo img {
            width: 130px;
            border-radius: 100px;
            padding: 0;
        }

        .sleek_cover_photo {
            inset: 0px;
            clip-path: circle(100% at 50% 0%);
            position: relative;
        }

        .sleek_profile_info {
            background: #fff;
            margin: 0px 33px;
            text-align: center;
            border-radius: 11px;
            padding: 10px 15px;
            margin-top: -64px;
            position: relative;
            margin-bottom: 20px;
        }

        .card_preview .sleek_card_logo {
            top: inherit;
        }

        @media screen and (max-width:991px) {
            .card_template {
                height: 100svh !important;
                max-width: 25rem;
                overflow-y: auto;
            }

            .offcanvas_mobile {
                position: fixed;
                top: 60px;
                left: -100%;
                opacity: 0;
                z-index: 5;
                background: #eaeaea;
                height: 100%;
                transition: left 0.3s ease-out, opacity 0.3s ease-out;
            }

            .closeButton {
                position: absolute;
                right: 1px;
                top: 18px;
                background: #fff;
                width: 26px;
                height: 30px;
                display: flex;
                justify-content: center;
                align-items: center;
                border-radius: 4px;
                z-index: 99;
                cursor: pointer;
            }

            .offcanvas_mobile.open {
                left: 0;
                opacity: 1;
            }
        }

        @media screen and (max-width:575px) {
            .card_preview .morder_card_logo img {
                max-width: 100px;
            }
        }

        .swal-button {
            padding: 8px 20px !important;
        }

        .disabled-link {
            pointer-events: none;
            /* Disable clicking */
            opacity: 0.6;
            /* Make the link appear disabled */
        }

        .inquery_badge {
            position: absolute;
            top: 5px;
            right: 105px;
            background-color: red;
            color: white;
            padding: 2px 6px;
            font-size: 12px;
            border-radius: 50%;
            font-weight: bold;
            line-height: 1;
        }

        @media screen and (max-width:1200px) {
            .inquery_badge {
                position: absolute;
                top: 228px;
                right: 70px;
                background-color: red;
                color: white;
                padding: 2px 2px;
                font-size: 10px;
                border-radius: 50%;
                font-weight: bold;
                line-height: 1;
            }
        }
    </style>
@endpush
@php
    $inquiryCount = \App\Models\Inquiry::where('vcard_id', $card->id)->count();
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
@endphp


@section('content')
    <div class="content p-0">
        <div class="container-fluid p-0">
            <div class="row no-gutters">
                {{-- --------------------- Card Preview---------------------- --}}
                <div class="col-lg-5 col-xl-3">
                    <div class="card-preview">
                        <div class="bg-white px-3 py-3 d-block d-lg-none">
                            <button class="btn btn-light cardPreview text-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-log-out">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                    <polyline points="16 17 21 12 16 7" />
                                    <line x1="21" x2="9" y1="12" y2="12" />
                                </svg>
                                <span>{{ __('main.card_preview') }}</span>
                            </button>
                        </div>
                        <div class="offcanvas_mobile">
                            <div class="closeButton d-inline-flex d-lg-none">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-arrow-left-to-line">
                                    <path d="M3 19V5" />
                                    <path d="m13 6-6 6 6 6" />
                                    <path d="M7 12h14" />
                                </svg>
                            </div>
                            @if ($card->template_id == '1')
                                @include('user.card.card_settings.template1')
                            @elseif ($card->template_id == '2')
                                @include('user.card.card_settings.template2')
                            @else
                                @include('user.card.card_settings.template3')
                            @endif
                        </div>
                    </div>
                </div>
                {{-- --------------------- Card Form---------------------- --}}
                <div class="col-lg-7 col-xl-9">
                    <div class="position-relative">
                        <div class="card_tabs bg-white shadow-sm" style="border-bottom:1px solid #E2E8F0">
                            <div class="d-flex align-items-center px-3 justify-content-between">
                                <div class="">
                                    <nav>
                                        <div class="nav nav-tabs border-0" id="nav-tab" role="tablist">
                                            <button
                                                class="nav-link py-3 {{ request('active_tab') == 'settings' ? '' : 'active' }}"
                                                id="nav-share-info-tab" data-toggle="tab" data-target="#nav-share-info"
                                                type="button" role="tab" aria-controls="nav-share-info"
                                                aria-selected="true">
                                                {{ __('main.share') }}
                                            </button>
                                            <button
                                                class="nav-link py-3 {{ request('active_tab') == 'settings' ? 'active' : '' }}"
                                                id="nav-setting-tab" data-toggle="tab" data-target="#nav-setting"
                                                type="button" role="tab" aria-controls="nav-setting"
                                                aria-selected="false">
                                                {{ __('main.settings') }}
                                            </button>
                                        </div>
                                    </nav>
                                </div>
                                <div class="">
                                    <div class="card_settings_btn">
                                        {{-- desktop --}}
                                        <div class="d-none d-xl-inline-flex" style="column-gap: 8px;">

                                             <a class="btn btn-outline-light" data-toggle="tooltip" href="javascript:void(0)" data-id="{{ $card->id }}" title="{{ __('main.vcard.share') }}"
                                                                class="dropdown-item plan-check pl-2" data-url="{{ route('card.cs.preview', $card->url_alias) }}"
                                                                data-card_url="{{ $card->url_alias }}" data-card_name="{{ $card->name }}"
                                                                data-job_title="{{ $card->job_title }}" data-company="{{ $card->company }}"
                                                                data-name="{{ $card->first_name.' '.$card->last_name }}" data-card_id="{{ $card->url_alias }}"
                                                                data-card_id_unique="{{ $card->url_alias }}" data-profile_image="{{ $card->profile_image }}"
                                                                onclick="openShareModal(this);">
                                                            {{-- <span>{{ __('main.wallet') }}</span> --}}
                                                          <img src="{{ asset('assets/images/icons/wallet.svg') }}" alt="Digital Wallets">
                                                        </a>

                                            <button type="button" class="btn btn-outline-light" data-toggle="tooltip"
                                                data-placement="bottom" data-html="true" title="Download"
                                                id="downloadQrCodeButton">
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    width="18" height="18" viewBox="0 0 24 24"
                                                    fill="none" stroke="#5f1e9c" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-download">
                                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                                    <polyline points="7 10 12 15 17 10"/>
                                                    <line x1="12" x2="12" y1="15" y2="3"/>
                                                </svg>
                                                {{-- <img src="{{ asset('assets/images/icons/download.svg') }}" alt="Download"> --}}
                                            </button>
                                            <button type="button" id="duplicate-card-btn" class="btn btn-outline-light"
                                                data-toggle="tooltip" data-placement="bottom" data-html="true"
                                                title="Duplicate"
                                                data-url="{{ route('user.card.card.duplicate', $card->id) }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                                    viewBox="0 0 24 24" fill="none" stroke="#5f1e9c"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-copy">
                                                    <rect width="14" height="14" x="8" y="8" rx="2" ry="2"/>
                                                    <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/>
                                                </svg>
                                                {{-- <img src="{{ asset('assets/images/icons/duplicate.svg') }}" alt="Duplicate"> --}}
                                            </button>
                                            <button type="button" class="btn btn-outline-light" data-toggle="modal"
                                                data-target="#cardTransferModal" title="Transfer">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                                    fill="none" stroke="#5f1e9c" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-arrow-right-left">
                                                    <path d="m16 3 4 4-4 4"/>
                                                    <path d="M20 7H4"/>
                                                    <path d="m8 21-4-4 4-4"/>
                                                    <path d="M4 17h16"/>
                                                </svg>
                                                {{-- <img src="{{ asset('assets/images/icons/transfer.svg') }}" alt="Transfer"> --}}
                                            </button>

                                            <a href="{{ route('user.background.index', ['active_card_id' => $card->id]) }}"
                                                class="btn btn-outline-light" data-toggle="tooltip" data-placement="bottom"
                                                data-html="true" title="Virtual Background">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                                    viewBox="0 0 24 24" fill="none" stroke="#5f1e9c" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-images">
                                                    <path d="M18 22H4a2 2 0 0 1-2-2V6"/>
                                                    <path d="m22 13-1.296-1.296a2.41 2.41 0 0 0-3.408 0L11 18"/>
                                                    <circle cx="12" cy="8" r="2"/>
                                                    <rect width="16" height="16" x="6" y="2" rx="2"/>
                                                </svg>
                                                {{-- <img src="{{ asset('assets/images/icons/virtual.svg') }}"
                                                    alt="Virtual Background"> --}}
                                            </a>
                                            <a href="{{ route('user.email_signatures.index', ['active_card_id' => $card->id]) }}"
                                                class="btn btn-outline-light" data-toggle="tooltip"
                                                data-placement="bottom" data-html="true" title="Email Signature">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                                    viewBox="0 0 24 24" fill="none" stroke="#5f1e9c" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-mail">
                                                    <rect width="20" height="16" x="2" y="4" rx="2"/>
                                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                                </svg>
                                                {{-- <img src="{{ asset('assets/images/icons/email-signature.svg') }}"
                                                    alt="Email Signature"> --}}
                                            </a>

                                            <a href="{{ route('user.card.inquiries', $card->id) }}" style="width: 100px"
                                                class="btn btn-outline-light" data-toggle="tooltip"
                                                data-placement="bottom" data-html="true" title="inquiries">
                                                {{ __('main.inquiries') }}
                                                @if ($inquiryCount > 0)
                                                    <span class="inquery_badge">{{ $inquiryCount }}</span>
                                                @endif
                                            </a>

                                            <a href="{{ route('user.card.edit', $card->url_alias) }}"
                                                class="btn btn-primary about-section
                                                 @if ($card->status == 0) disabled-link @endif"
                                                @if ($card->status == 0) data-bs-toggle="tooltip"
                                                    title="This card is disabled and cannot be edited" @endif>
                                                <svg class="mr-2" xmlns="http://www.w3.org/2000/svg" width="16"
                                                    height="16" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round" class="lucide lucide-pencil">
                                                    <path
                                                        d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                                                    <path d="m15 5 4 4" />
                                                </svg>
                                                {{ __('main.edit') }}
                                            </a>

                                        </div>

                                        {{-- mobile --}}
                                        <div class="dropdown d-block d-xl-none">
                                            <button class="btn btn-light" type="button" data-toggle="dropdown"
                                                aria-expanded="false">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-ellipsis">
                                                    <circle cx="12" cy="12" r="1" />
                                                    <circle cx="19" cy="12" r="1" />
                                                    <circle cx="5" cy="12" r="1" />
                                                </svg>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <button type="button" class="dropdown-item" id="downloadQrCodeButton">
                                                    <img class="mr-2"
                                                        src="{{ asset('assets/images/icons/download.svg') }}"
                                                        alt="Download">
                                                    <span>{{ __('main.download') }}</span>
                                                </button>
                                                <button type="button" id="duplicate-card-btn" class="dropdown-item"
                                                    data-url="{{ route('user.card.card.duplicate', $card->id) }}">
                                                    <img class="mr-2"
                                                        src="{{ asset('assets/images/icons/duplicate.svg') }}"
                                                        alt="Duplicate">
                                                    <span>Duplicate</span>
                                                </button>
                                                <button type="button" class="dropdown-item">
                                                    <img class="mr-2"
                                                        src="{{ asset('assets/images/icons/transfer.svg') }}"
                                                        alt="Transfer">
                                                    <span>Transfer</span>
                                                </button>
                                                <a href="{{ route('user.background.index', ['active_card_id' => $card->id]) }}"
                                                    class="dropdown-item">
                                                    <img class="mr-2"
                                                        src="{{ asset('assets/images/icons/virtual.svg') }}"
                                                        alt="Virtual Background">
                                                    <span>{{ __('main.virtual_background') }}</span>
                                                </a>
                                                <a href="{{ route('user.email_signatures.index', ['active_card_id' => $card->id]) }}"
                                                    class="dropdown-item">
                                                    <img class="mr-2"
                                                        src="{{ asset('assets/images/icons/email-signature.svg') }}"
                                                        alt="Email Signature">
                                                    <span>{{ __('main.email_signature') }}</span>
                                                </a>
                                                <a href="{{ route('user.card.inquiries', $card->id) }}"
                                                    class="dropdown-item">
                                                    <i class="fa-solid fa-clipboard-question px-1 mr-2"></i>
                                                    <span>{{ __('main.inquiries') }}</span>
                                                    @if ($inquiryCount > 0)
                                                        <span class="inquery_badge">{{ $inquiryCount }}</span>
                                                    @endif
                                                </a>
                                                <a href="{{ route('user.card.edit', $card->url_alias) }}"
                                                    class="dropdown-item @if ($card->status == 0) disabled-link @endif">
                                                    <svg class="mr-2" xmlns="http://www.w3.org/2000/svg" width="16"
                                                        height="16" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round" class="lucide lucide-pencil">
                                                        <path
                                                            d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                                                        <path d="m15 5 4 4" />
                                                    </svg>
                                                    <span>{{ __('main.edit') }}</span>
                                                </a>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card_create_form bg-white shadow-sm" style="padding-right: 0 !important;">
                            <div class="card_tabs">
                                {{-- <form action="{{route('user.card.cardSettings.update', $card->url_alias)}}" method="post">
                                    @csrf --}}
                                <div class="tab-content" id="nav-tabContent">

                                    {{-- share --}}
                                    <div class="tab-pane fade p-4 {{ request('active_tab') == 'settings' ? '' : 'show active' }}"
                                        id="nav-share-info" role="tabpanel" aria-labelledby="nav-share-info-tab">

                                        <div class="card_analytics mb-4">
                                            <div class="row">
                                                <div class="col-xl-6">
                                                    <div class="row">
                                                        <div class="col-sm-6 col-md-4 col-lg-6 col-xl-4 mb-3">
                                                            <div
                                                                class="analytics_card border card h-100 shadow-none border-light p-3 rounded">
                                                                <div
                                                                    class="d-flex align-items-center justify-content-between mb-2">
                                                                    <div class="name text-uppercase">
                                                                        {{ __('main.total_views') }}</div>
                                                                    <div class="info_tooltip">
                                                                        <button type="button"
                                                                            class="border-0 bg-transparent"
                                                                            data-toggle="tooltip" data-placement="bottom"
                                                                            data-html="true"
                                                                            title="<strong>{{ $card->total_view }} Total Views</strong><br>The total number of views received by the cards currently displayed.">
                                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                                                viewBox="0 0 24 24" fill="none" stroke="#5f1e9c" stroke-width="2"
                                                                                stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-info">
                                                                                <circle cx="12" cy="12" r="10"/>
                                                                                <path d="M12 16v-4"/>
                                                                                <path d="M12 8h.01"/>
                                                                            </svg>
                                                                            {{-- <img src="{{ asset('assets/images/icons/info.svg') }}"
                                                                                alt="Info"> --}}
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                                <div class="number">{{ $card->total_view }}</div>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6 col-md-4 col-lg-6 col-xl-4 mb-3">
                                                            <div
                                                                class="analytics_card border card h-100 shadow-none border-light p-3 rounded">
                                                                <div class="grid_h">
                                                                    <div class="name">{{ __('main.share_via_sms') }}
                                                                    </div>
                                                                    <a href="javascript:void(0)"
                                                                        class="view_all_analytics d-flex align-items-center smsShareCustom">
                                                                        <span>{{ __('main.send_sms') }}</span>
                                                                        <svg class="ml-2" viewBox="0 0 24 24"
                                                                            width="16" height="16"
                                                                            focusable="false"
                                                                            class="chakra-icon css-1j5r502">
                                                                            <path fill="currentColor"
                                                                                d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z">
                                                                            </path>
                                                                        </svg>
                                                                    </a>
                                                                </div>

                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6 col-md-4 col-lg-6 col-xl-4 mb-3">
                                                            <div
                                                                class="analytics_card border card h-100 shadow-none border-light p-3 rounded">
                                                                <div class="grid_h">
                                                                    <div class="name">{{ __('main.share_via_email') }}
                                                                    </div>
                                                                    <a href="javascript:void(0)"
                                                                        class="view_all_analytics d-flex align-items-center emailShareCustom">
                                                                        <span>{{ __('main.send_email') }}</span>
                                                                        <svg class="ml-2" viewBox="0 0 24 24"
                                                                            width="16" height="16"
                                                                            focusable="false"
                                                                            class="chakra-icon css-1j5r502">
                                                                            <path fill="currentColor"
                                                                                d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z">
                                                                            </path>
                                                                        </svg>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        {{-- <div class="col-sm-6 col-md-4 col-lg-6 col-xl-4 mb-3">
                                                                <div
                                                                    class="analytics_card border card h-100 shadow-none border-light p-3 rounded">
                                                                    <div
                                                                        class="d-flex align-items-center justify-content-between mb-2">
                                                                        <div class="name text-uppercase">Total Saved</div>
                                                                        <div class="info_tooltip">
                                                                            <button type="button"
                                                                                class="border-0 bg-transparent"
                                                                                data-toggle="tooltip"
                                                                                data-placement="bottom" data-html="true"
                                                                                title="<strong>0 Total Views</strong><br>The total number of saved received by the cards currently displayed.">
                                                                                <img src="{{ asset('assets/images/icons/info.svg') }}"
                                                                                    alt="Info">
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                    <div class="number">0</div>
                                                                </div>
                                                            </div>
                                                            <div class="col-12 col-md-4 col-lg-12 col-xl-4 mb-3">
                                                                <div
                                                                    class="analytics_card border card  h-100 shadow-none border-light p-3 rounded">
                                                                    <div
                                                                        class="d-flex align-items-center justify-content-between mb-2">
                                                                        <div class="name text-uppercase">Total Contacts
                                                                        </div>
                                                                        <div class="info_tooltip">
                                                                            <button type="button"
                                                                                class="border-0 bg-transparent"
                                                                                data-toggle="tooltip"
                                                                                data-placement="bottom" data-html="true"
                                                                                title="<strong>0 Total Views</strong><br>The total number of contacts added by the cards currently displayed.">
                                                                                <img src="{{ asset('assets/images/icons/info.svg') }}"
                                                                                    alt="Info">
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                    <div class="number">0</div>
                                                                </div>
                                                            </div> --}}
                                                    </div>
                                                </div>
                                                <div class="col-xl-2 mb-3">
                                                    <div
                                                        class="analytics_card border card h-100 shadow-none border-light p-3 rounded">
                                                        <div class="grid_h">
                                                            <div class="name">{{ __('main.view_all_analytics') }}</div>
                                                            <a href="{{ route('user.dashboard') }}"
                                                                class="view_all_analytics d-flex align-items-center">
                                                                <span>{{ __('main.go_to_dashbaord') }}</span>
                                                                <svg class="ml-2" viewBox="0 0 24 24" width="16"
                                                                    height="16" focusable="false"
                                                                    class="chakra-icon css-1j5r502">
                                                                    <path fill="currentColor"
                                                                        d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z">
                                                                    </path>
                                                                </svg>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xl-2 mb-3">
                                                    <div
                                                        class="analytics_card border card h-100 shadow-none border-light p-3 rounded">
                                                        <div class="grid_h">
                                                            <div class="name">{{ __('main.appointment') }}</div>
                                                            <a href="#" onclick="showComingSoon(event)"
                                                                class="view_all_analytics d-flex align-items-center">
                                                                <span>{{ __('main.views') }}</span>
                                                                <svg class="ml-2" viewBox="0 0 24 24" width="16"
                                                                    height="16" focusable="false"
                                                                    class="chakra-icon css-1j5r502">
                                                                    <path fill="currentColor"
                                                                        d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z">
                                                                    </path>
                                                                </svg>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xl-2 mb-3">
                                                    <div
                                                        class="analytics_card border card h-100 shadow-none border-light p-3 rounded">
                                                        <div class="grid_h">
                                                            <div class="name">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                                                    fill="none" stroke="#5f1e9c" stroke-width="2" stroke-linecap="round"
                                                                    stroke-linejoin="round"
                                                                    class="lucide lucide-smartphone-nfc-icon lucide-smartphone-nfc mr-1">
                                                                    <rect width="7" height="12" x="2" y="6" rx="1" />
                                                                    <path d="M13 8.32a7.43 7.43 0 0 1 0 7.36" />
                                                                    <path d="M16.46 6.21a11.76 11.76 0 0 1 0 11.58" />
                                                                    <path d="M19.91 4.1a15.91 15.91 0 0 1 .01 15.8" />
                                                                </svg>
                                                                {{ __('main.nfc') }}
                                                            </div>
                                                            <a href="{{route('user.card.nfc')}}"
                                                                class="scroll-to-nfc d-flex align-items-center view_all_analytics">
                                                                <span>{{ __('main.use_nfc') }}</span>
                                                                <svg class="ml-2" viewBox="0 0 24 24" width="16"
                                                                    height="16" focusable="false"
                                                                    class="chakra-icon css-1j5r502">
                                                                    <path fill="currentColor"
                                                                        d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z">
                                                                    </path>
                                                                </svg>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                                {{-- Wallet --}}
                                                {{-- <div class="col-sm-3 col-md-2 col-lg-2 col-xl-2 mb-3">
                                                    <div class="analytics_card border card h-100 shadow-none border-light p-3 rounded">
                                                        <div class="grid_h">
                                                            <div class="name">{{ __('main.digital_wallet') }}</div>
                                                        <a href="javascript:void(0)" data-id="{{ $card->id }}" title="{{ __('main.vcard.share') }}"
                                                                    class="dropdown-item plan-check pl-2" data-url="{{ route('card.cs.preview', $card->url_alias) }}"
                                                                    data-card_url="{{ $card->url_alias }}" data-card_name="{{ $card->name }}"
                                                                    data-job_title="{{ $card->job_title }}" data-company="{{ $card->company }}"
                                                                    data-name="{{ $card->first_name.' '.$card->last_name }}" data-card_id="{{ $card->url_alias }}"
                                                                    data-card_id_unique="{{ $card->url_alias }}" data-profile_image="{{ $card->profile_image }}"
                                                                    onclick="openShareModal(this);">
                                                                <span>{{ __('main.wallet') }}</span>
                                                                <svg class="ml-2" viewBox="0 0 24 24" width="16" height="16" focusable="false"
                                                                    class="chakra-icon css-1j5r502">
                                                                    <path fill="currentColor" d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"></path>
                                                                </svg>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div> --}}
                                            </div>
                                        </div>

                                        <div class="card_share_wrap mb-4">
                                            <div class="row d-flex align-items-center">
                                                <div class="col-md-6 col-lg-12 col-xl-6">
                                                    <div class="qr_code text-center">
                                                        <div class="qr_code_preview mb-2 position-relative overflow-hidden"
                                                            id="qrCodeContainer">
                                                            <a href="{{ route('card.preview', $card->url_alias) }}"
                                                                target="_blank">
                                                                {!! QrCode::size(180)->style($qr_style)->eye($qr_eye_style)->color($r, $g, $b)->backgroundColor($br, $bg, $bb)->generate(route('card.preview', $card->url_alias)) !!}



                                                            </a>
                                                        </div>
                                                        <p class="m-0">{{ __('main.scan_or_click_to_preview') }}</p>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-lg-12 col-xl-6">

                                                    <div class=" p-3 p-lg-5">
                                                        <div class="card_share text-center">
                                                            <h5 class="title mb-3">{{ __('main.share_your_card') }}</h5>
                                                            <button type="button" class="btn btn-light"
                                                                id="copy-link-btn"
                                                                data-url="{{ route('card.preview', $card->url_alias) }}"
                                                                style="max-width:200px;"
                                                                @if ($card->status == 0) disabled title="This card is inactive and cannot be shared." @endif>
                                                                <svg viewBox="0 0 24 24" width="15" stroke="#5f1e9c" focusable="false"
                                                                    class="chakra-icon css-onkibi" aria-hidden="true">
                                                                    <path fill="currentColor"
                                                                        d="M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z">
                                                                    </path>
                                                                </svg>
                                                                {{ __('main.copy_link') }}
                                                            </button>
                                                            {{-- <div class="mt-4 mb-2">
                                                                    <span class="divider">Or share by</span>
                                                                </div>
                                                                <button type="button" class="btn btn-light emailShare">
                                                                    <svg viewBox="0 0 20 20" width="15"
                                                                        focusable="false" class="chakra-icon css-onkibi"
                                                                        aria-hidden="true">
                                                                        <path
                                                                            d="M8.66671 12.6667C8.66671 10.4601 10.46 8.66675 12.6667 8.66675C13.4 8.66675 14.08 8.86675 14.6667 9.20675V4.00008C14.6667 3.64646 14.5262 3.30732 14.2762 3.05727C14.0261 2.80722 13.687 2.66675 13.3334 2.66675H2.66671C1.92671 2.66675 1.33337 3.26008 1.33337 4.00008V12.0001C1.33337 12.3537 1.47385 12.6928 1.7239 12.9429C1.97395 13.1929 2.31309 13.3334 2.66671 13.3334H8.72671C8.69337 13.1134 8.66671 12.8934 8.66671 12.6667ZM2.66671 5.33341V4.00008L8.00004 7.33342L13.3334 4.00008V5.33341L8.00004 8.66675L2.66671 5.33341ZM13.3334 14.6667V13.3334H10.6667V12.0001H13.3334V10.6667L15.3334 12.6667L13.3334 14.6667Z"
                                                                            fill="currentColor"></path>
                                                                    </svg>
                                                                    Email
                                                                </button> --}}
                                                        </div>

                                                        <div class="card_email_form" style="display: none">
                                                            <h5 class="title mb-3">{{ __('main.‍email_your_card') }}</h5>
                                                            {{-- <form action="#" method="post"> --}}
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <input type="text" name="email_name"
                                                                            id="name" class="form-control"
                                                                            placeholder="Name">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <input type="email" name="email"
                                                                            id="email" class="form-control"
                                                                            placeholder="Email">
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <div class="form-group">
                                                                        <textarea name="message" class="form-control" id="message" cols="30" rows="3"
                                                                            placeholder="Message (optional)"></textarea>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="d-flex align-items-center justify-content-between">
                                                                <div class="">
                                                                    <button type="button" class="btn btn-light back-btn">
                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                            width="15" height="15"
                                                                            viewBox="0 0 24 24" fill="none"
                                                                            stroke="currentColor" stroke-width="2"
                                                                            stroke-linecap="round" stroke-linejoin="round"
                                                                            class="lucide lucide-chevron-left">
                                                                            <path d="m15 18-6-6 6-6" />
                                                                        </svg>
                                                                        {{ __('main.‍go_back') }}
                                                                    </button>
                                                                </div>
                                                                <div class="">
                                                                    <button type="submit" class="btn btn-primary">
                                                                        {{ __('main.‍send') }}
                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                            width="15" height="15"
                                                                            viewBox="0 0 24 24" fill="none"
                                                                            stroke="currentColor" stroke-width="2"
                                                                            stroke-linecap="round" stroke-linejoin="round"
                                                                            class="lucide lucide-send">
                                                                            <path
                                                                                d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z" />
                                                                            <path d="m21.854 2.147-10.94 10.939" />
                                                                        </svg>
                                                                    </button>
                                                                </div>
                                                            </div>

                                                            {{-- </form> --}}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="row">
                                            <div class="col-md-6 col-lg-12 col-xl-6">
                                                <div
                                                    class="analytics_card border card m-0 h-100 shadow-none border-light rounded">
                                                    <div class="row d-flex align-items-center">
                                                        <div class="col-sm-8">
                                                            <div class="p-3">
                                                                <div class="grid_h">
                                                                    <div class="name">
                                                                        <span>{{ __('main.Your QR Code') }}
                                                                        </span>
                                                                        <p>
                                                                            {{ __('main.scan_qr_msg') }}
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                                <div class="">
                                                                    <a href="#" class="app_btn mr-2"
                                                                        onclick="showComingSoon(event)">
                                                                        <svg viewBox="0 0 24 24" width="12"
                                                                            focusable="false"
                                                                            class="chakra-icon css-onkibi"
                                                                            aria-hidden="true">
                                                                            <g fill="none" stroke="currentColor"
                                                                                stroke-linecap="round" stroke-width="2">
                                                                                <path
                                                                                    d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6">
                                                                                </path>
                                                                                <path d="M15 3h6v6"></path>
                                                                                <path d="M10 14L21 3"></path>
                                                                            </g>
                                                                        </svg>
                                                                        {{ __('main.app_store') }}
                                                                    </a>
                                                                    <a href="#" class="app_btn"
                                                                        onclick="showComingSoon(event)">
                                                                        <svg viewBox="0 0 24 24" width="12"
                                                                            focusable="false"
                                                                            class="chakra-icon css-onkibi"
                                                                            aria-hidden="true">
                                                                            <g fill="none" stroke="currentColor"
                                                                                stroke-linecap="round" stroke-width="2">
                                                                                <path
                                                                                    d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6">
                                                                                </path>
                                                                                <path d="M15 3h6v6"></path>
                                                                                <path d="M10 14L21 3"></path>
                                                                            </g>
                                                                        </svg>
                                                                        {{ __('main.app_store') }}
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <div class="text-center">
                                                                <img src="{{ asset('assets/app-promo.png') }}"
                                                                    class="img-fluid" alt="app-promo">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-lg-12 col-xl-6">
                                                <div
                                                    class="analytics_card border card m-0 h-100 shadow-none border-light rounded">
                                                    <div class="row d-flex align-items-center">
                                                        <div class="col-sm-8">
                                                            <div class="p-3">
                                                                <div class="grid_h">
                                                                    <div class="name">
                                                                        <span>{{ __('main.your_brand_toolkit') }}</span>
                                                                        <p>
                                                                            {{ __('main.toolkit_msg') }}
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                                <div class="">
                                                                    <a href="{{ route('user.email_signatures.index') }}"
                                                                        class="app_btn mr-2">
                                                                        <svg viewBox="0 0 20 20" width="12"
                                                                            focusable="false"
                                                                            class="chakra-icon css-onkibi"
                                                                            aria-hidden="true">
                                                                            <path
                                                                                d="M16.0708 4H3.56342C2.70354 4 2.00782 4.70354 2.00782 5.56342L2 14.944C2 15.8038 2.70354 16.5074 3.56342 16.5074H16.0708C16.9307 16.5074 17.6342 15.8038 17.6342 14.944V5.56342C17.6342 4.70354 16.9307 4 16.0708 4ZM15.7581 7.32227L10.2314 10.7774C9.98127 10.9338 9.65295 10.9338 9.4028 10.7774L3.87611 7.32227C3.68068 7.1972 3.56342 6.98614 3.56342 6.75944C3.56342 6.23569 4.13407 5.92301 4.57965 6.19661L9.81711 9.47198L15.0546 6.19661C15.5001 5.92301 16.0708 6.23569 16.0708 6.75944C16.0708 6.98614 15.9535 7.1972 15.7581 7.32227Z"
                                                                                fill="currentColor"></path>
                                                                        </svg>
                                                                        {{ __('main.email_signature') }}
                                                                    </a>
                                                                    <a href="{{ route('user.background.index') }}"
                                                                        class="app_btn">
                                                                        <svg viewBox="0 0 20 20" width="12"
                                                                            focusable="false"
                                                                            class="chakra-icon css-onkibi"
                                                                            aria-hidden="true">
                                                                            <path clip-rule="evenodd"
                                                                                d="M1.66675 3.33342C1.66675 2.41294 2.41294 1.66675 3.33341 1.66675H16.6667C17.5872 1.66675 18.3334 2.41294 18.3334 3.33341V16.6667C18.3334 17.5872 17.5872 18.3334 16.6667 18.3334H3.33342C2.41294 18.3334 1.66675 17.5872 1.66675 16.6667V3.33342ZM4.16675 13.3334V15.8334H8.75008L11.6667 12.5001L8.59473 9.08673C8.24361 8.69659 7.62359 8.7243 7.30866 9.1442L4.16675 13.3334ZM10.4167 15.8334H15.8334V13.7501L14.7801 12.4334C14.4588 12.0318 13.854 12.0142 13.5099 12.3965L10.4167 15.8334Z"
                                                                                fill="currentColor" fill-rule="evenodd">
                                                                            </path>
                                                                        </svg>
                                                                        {{ __('main.virtual_backgrounds') }}
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <div class="text-center">
                                                                <img src="{{ asset('assets/brand-promo.png') }}"
                                                                    class="img-fluid" alt="brand-promo">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- setting --}}
                                    <div class="tab-pane fade {{ request('active_tab') == 'settings' ? 'show active' : '' }}"
                                        id="nav-setting" role="tabpanel" aria-labelledby="nav-setting-tab">
                                        <div class="p-4">
                                            <div class="pb-3">
                                                <h5 class="heading mb-2">{{ __('main.design') }}</h5>
                                                <p class="mb-0 text-sm text-muted">
                                                    {{ __('main.edit_the_details_of_this_card') }}.</p>
                                                <hr class="divider mt-4">
                                            </div>
                                            <form
                                                action="{{ route('user.card.cardSettings.update', ['slug' => $card->url_alias, 'active_tab' => 'settings']) }}"
                                                method="post" id="card_name_settings form">
                                                @csrf
                                                <div class="py-3">
                                                    <div class="row d-flex align-items-center">
                                                        <div
                                                            class="col-md-7 col-lg-12 col-xl-5 mb-3 mb-md-0 mb-lg-3 mb-xl-0">
                                                            <h5 class="heading mb-2">{{ __('main.card_name') }}</h5>
                                                            <p class="mb-0 text-sm text-muted">
                                                                {{ __('main.change_the_name_of_this_card') }}
                                                            </p>
                                                        </div>
                                                        <div class="col-md-4 col-lg-12 col-xl-5">
                                                            <input type="text" name="card_name"
                                                                value="{{ $card->card_name }}" id="card_name"
                                                                class="form-control">
                                                        </div>
                                                    </div>
                                                    <hr class="divider mt-4">
                                                </div>
                                                {{-- Qr code Logo --}}
                                                {{-- <div class="py-3">
                                                    <div class="row">
                                                        <div
                                                            class="col-md-7 col-lg-12 col-xl-5 mb-3 mb-md-0 mb-lg-3 mb-xl-0">
                                                            <h5 class="heading mb-2">QR Code Logo</h5>
                                                            <p class="mb-0 text-sm text-muted">
                                                                Change the logo inside the QR code.
                                                            </p>
                                                        </div>
                                                        <div class="col-md-4 col-lg-12 col-xl-5">
                                                            <div class="">
                                                                <div class="d-flex align-items-center mb-4">
                                                                    <div class="mr-5">
                                                                        <div class="selectedImage">
                                                                            <img src="{{ asset('assets/default.png') }}"
                                                                                width="80" class="rounded"
                                                                                alt="default image">
                                                                        </div>
                                                                    </div>
                                                                    <div class="">
                                                                        <button type="button"
                                                                            class="btn btn-light text-sm d-flex align-items-center">
                                                                            <svg class="mr-2"
                                                                                xmlns="http://www.w3.org/2000/svg"
                                                                                width="16" height="16"
                                                                                viewBox="0 0 24 24" fill="none"
                                                                                stroke="currentColor" stroke-width="2"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round"
                                                                                class="lucide lucide-plus">
                                                                                <path d="M5 12h14" />
                                                                                <path d="M12 5v14" />
                                                                            </svg>
                                                                            <span>Add</span>
                                                                        </button>
                                                                    </div>
                                                                </div>

                                                                <div class="rounded bg-light p-2"
                                                                    style="max-width:198px;">
                                                                    {!! QrCode::size(180)->generate(route('card.preview', $card->url_alias)) !!}
                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>
                                                    <hr class="divider mt-4">
                                                </div> --}}
                                                {{-- tracking code --}}
                                                {{-- <div class="py-3">
                                                    <div class="row">
                                                        <div
                                                            class="col-md-7 col-lg-12 col-xl-5 mb-3 mb-md-0 mb-lg-3 mb-xl-0">
                                                            <h5 class="heading mb-2">Tracking Code</h5>
                                                            <p class="mb-0 text-sm text-muted">Add a tracking code to this
                                                                card.
                                                            </p>
                                                        </div>
                                                        <div class="col-md-4 col-lg-12 col-xl-5">
                                                            <div class="trackingField"></div>
                                                            <div class="tracking_form">
                                                                <button type="button"
                                                                    class="addNewTracking btn btn-light text-sm d-flex align-items-center">
                                                                    <svg class="mr-2" xmlns="http://www.w3.org/2000/svg"
                                                                        width="16" height="16" viewBox="0 0 24 24"
                                                                        fill="none" stroke="currentColor"
                                                                        stroke-width="2" stroke-linecap="round"
                                                                        stroke-linejoin="round"
                                                                        class="lucide lucide-plus">
                                                                        <path d="M5 12h14" />
                                                                        <path d="M12 5v14" />
                                                                    </svg>
                                                                    <span>Add New</span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <hr class="divider mt-4">
                                                </div> --}}
                                                {{-- Personalized Link --}}
                                                <div class="py-3">
                                                    <div class="row d-flex align-items-center">
                                                        <div
                                                            class="col-md-7 col-lg-12 col-xl-5 mb-3 mb-md-0 mb-lg-3 mb-xl-0">
                                                            <h5 class="heading mb-2 d-flex align-items-center">
                                                                <span
                                                                    class="mr-2">{{ __('main.personalized_link') }}</span>
                                                                <span data-toggle="tooltip" data-placement="right"
                                                                    data-html="true"
                                                                    title="We support letters, numbers and dashes">
                                                                    <img src="{{ asset('assets/images/icons/info.svg') }}"
                                                                        alt="">
                                                                </span>
                                                            </h5>
                                                            <p class="mb-0 text-sm text-muted">
                                                                {{ __('main.create_your_own_link_to_further_your_brand') }}
                                                            </p>
                                                        </div>
                                                        <div class="col-md-4 col-lg-12 col-xl-5">
                                                            <div class="">
                                                                <input type="text" name="personalized_link"
                                                                    class="form-control mb-2"
                                                                    value="{{ $card->url_alias }}"
                                                                    id="personalized_link">
                                                                <p class="text-muted text-sm m-0">
                                                                    https://taponlink.com/XXXXXX-XXXX-XXXX-XXXX-XXXXXXXX
                                                                </p>
                                                                {{-- <div class="personalized_check custom-control custom-switch shadow-none"
                                                                    style="display: none">
                                                                    <input type="checkbox" name="randomize"
                                                                        class="custom-control-input shadow-none"
                                                                        value="1" id="randomize">
                                                                    <label class="custom-control-label" for="randomize">
                                                                        Randomize link to prevent guessing
                                                                    </label>
                                                                </div> --}}
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <hr class="divider mt-4">
                                                </div>
                                                <div class="py-3">
                                                    <div class="row d-flex align-items-center">
                                                        <div
                                                            class="col-md-7 col-lg-12 col-xl-5 mb-3 mb-md-0 mb-lg-3 mb-xl-0">
                                                            <h5 class="heading mb-2 d-flex align-items-center">
                                                                <span class="mr-2">{{ __('main.self_branding') }}</span>
                                                                <span data-toggle="tooltip" data-placement="right"
                                                                    data-html="true"
                                                                    title="We support letters, numbers and dashes">
                                                                    <img src="{{ asset('assets/images/icons/info.svg') }}"
                                                                        alt="">
                                                                </span>
                                                            </h5>
                                                            @if ($card->user->self_branding == 1)
                                                                <p class="mb-0 text-sm text-muted">
                                                                    {{ __('main.create_your_branding_text') }}
                                                                </p>
                                                            @else
                                                                <p class="mb-0 text-sm text-danger">
                                                                    {{ __('main.upgrade_your_plan_for_self_branding') }}
                                                                </p>
                                                            @endif
                                                        </div>
                                                        <div class="col-md-4 col-lg-12 col-xl-5">
                                                            <div class="">
                                                                <input type="text" name="self_branding"
                                                                    class="form-control mb-2"
                                                                    value="{{ $card->self_branding }}"
                                                                    id="self_branding"
                                                                    {{ $card->user->self_branding == 1 ? '' : 'readonly' }}>
                                                                {{-- <p class="text-muted text-sm m-0">
                                                                    https://taponlink.com/XXXXXX-XXXX-XXXX-XXXX-XXXXXXXX
                                                                </p> --}}
                                                                {{-- <div class="personalized_check custom-control custom-switch shadow-none"
                                                                    style="display: none">
                                                                    <input type="checkbox" name="randomize"
                                                                        class="custom-control-input shadow-none"
                                                                        value="1" id="randomize">
                                                                    <label class="custom-control-label" for="randomize">
                                                                        Randomize link to prevent guessing
                                                                    </label>
                                                                </div> --}}
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <hr class="divider mt-4">
                                                </div>
                                                {{-- pause card --}}
                                                <div class="py-3">
                                                    <div class="row d-flex align-items-center">
                                                        <div
                                                            class="col-md-7 col-lg-12 col-xl-5 mb-3 mb-md-0 mb-lg-3 mb-xl-0">
                                                            <h5 class="heading mb-2">{{ __('main.pause_card') }}</h5>
                                                            <p class="mb-0 text-sm text-muted">
                                                                {{ __('main.create_your_own_link_to_further_your_brand') }}
                                                            </p>
                                                        </div>
                                                        <div class="col-md-4 col-lg-12 col-xl-5">
                                                            <div class="custom-control custom-switch shadow-none">
                                                                <input type="checkbox" name="pause_card"
                                                                    class="custom-control-input shadow-none"
                                                                    value="1"
                                                                    {{ $card->status == 0 ? 'checked' : '' }}
                                                                    id="pause_card">
                                                                <label class="custom-control-label"
                                                                    for="pause_card"></label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <hr class="divider mt-4">
                                                </div>
                                                <div class="py-3">
                                                    <div class="row d-flex align-items-center">
                                                        <div
                                                            class="col-md-7 col-lg-12 col-xl-5 mb-3 mb-md-0 mb-lg-3 mb-xl-0">
                                                            <h5 class="heading mb-2">{{ __('main.enable_store') }}</h5>
                                                            <p class="mb-0 text-sm text-muted">
                                                                {{ __('main.to_show_your_products_enable_this_option') }}
                                                            </p>
                                                        </div>
                                                        <div class="col-md-4 col-lg-12 col-xl-5">
                                                            <div class="custom-control custom-switch shadow-none">
                                                                <input type="checkbox" name="store_active"
                                                                    class="custom-control-input shadow-none"
                                                                    value="1"
                                                                    {{ $card->store_active == 1 ? 'checked' : '' }}
                                                                    id="store_active">
                                                                <label class="custom-control-label"
                                                                    for="store_active"></label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <hr class="divider mt-4">
                                                </div>
                                            </form>
                                            {{-- delete card --}}
                                            <div class="py-3">
                                                <div class="row d-flex align-items-center">
                                                    <div class="col-md-7 col-lg-12 col-xl-5 mb-3 mb-md-0 mb-lg-3 mb-xl-0">
                                                        <h5 class="heading mb-2">{{ __('main.delete') }}</h5>
                                                        <p class="mb-0 text-sm text-muted">
                                                            {{ __('main.delete_this_card_permanently') }}
                                                        </p>
                                                    </div>
                                                    <div class="col-md-4 col-lg-12 col-xl-5">
                                                        <a href="#" class="btn btn-danger px-4 delete-card-btn"
                                                            data-card-id="{{ $card->id }}"
                                                            data-url="{{ route('user.card.destroy', $card->id) }}">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="18"
                                                                height="18" viewBox="0 0 24 24" fill="none"
                                                                stroke="currentColor" stroke-width="2"
                                                                stroke-linecap="round" stroke-linejoin="round"
                                                                class="lucide lucide-trash-2">
                                                                <path d="M3 6h18" />
                                                                <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                                                <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                                                <line x1="10" x2="10" y1="11"
                                                                    y2="17" />
                                                                <line x1="14" x2="14" y1="11"
                                                                    y2="17" />
                                                            </svg>
                                                            {{ __('main.delete') }}
                                                        </a>
                                                    </div>
                                                </div>
                                                <hr class="divider mt-4">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{-- save button --}}
                                <div class="tab-pane fade show active" id="nav-setting" role="tabpanel"
                                    aria-labelledby="nav-setting-tab">
                                    <div
                                        class="card_fixed_btn bg-white py-3 pr-5 justify-content-end d-flex z-3 position-relative">
                                        {{-- <button type="button" class="btn btn-light mr-4">Cancel</button> --}}
                                        <button type="submit" id="saveButton"
                                            class="btn btn-primary">{{ __('main.save') }}</button>
                                    </div>
                                </div>
                                {{-- </form> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <!-- Modal -->
    <div class="modal fade" id="cardTransferModal" tabindex="-1" role="dialog"
        aria-labelledby="cardTransferModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="cardTransferModalLabel">Card Transfer</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('user.card.transfer', $card->id) }}" method="post">
                        @csrf
                        <div class="alert alert-light d-flex align-items-center" role="alert">
                            <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-info">
                                    <circle cx="12" cy="12" r="10" />
                                    <path d="M12 16v-4" />
                                    <path d="M12 8h.01" />
                                </svg>
                            </div>
                            <div class="mx-3">
                                <small>
                                    {{ __('main.transfer_note_modal') }}
                                </small>
                            </div>
                        </div>
                        <div>
                            <small>{{ __('main.enter_an_email_to_transfer_this_card') }}</small>
                        </div>
                        <hr>

                        <div class="form-group">
                            <label for="emailInput">{{ __('main.email') }}</label>
                            <input type="email" class="form-control" name="email" value="{{ old('email') }}"
                                id="emailInput" placeholder="{{ __('main.enter_email_address') }}">
                        </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-dismiss="modal">{{ __('main.close') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('main.transfer') }}</button>
                </div>
                </form>
            </div>
        </div>
    </div>

 <!-- ======================= Wallet Modal Start  ============================ -->
    {{-- Share Modal --}}
    <div class="modal fade" id="cardDetailsModal" data-backdrop="static" data-keyboard="false"
        aria-labelledby="cardDetailsModalLabel" aria-hidden="true" tabindex="-1">
        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="cardDetailsModalLabel">{{__('main.vcard.add_wallet')}}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="mt-4">
                        <p>{{__('main.vcard.share_link')}}</p>
                        <p>
                            <i class="fas fa-link text-secondary fw-bolder fa-1x"></i>
                            <span class="text-secondary" id="shareLink"></span>
                            <button class="float-right btn btn-sm btn-primary " id="copyURL" data-share-url="">
                                <i class="far fa-copy text-light"></i>
                            </button>
                        </p>
                    </div>
                    <div class="hr-text">{{__('main.vcard.add_wallet')}}</div>
                    <div class="walletPass">
                        <p>{{__('main.vcard.share_wallet_pass')}}</p>
                        <div class="allWallet">
                            <a id="appleWallet" href="javascript:void(0)" class="text-decoration-none">
                                <div style="padding: 8px; display: inline-block;">
                                    <img src="{{asset('assets/images/wallet/applepass.png')}}"
                                    alt="{{__('main.vcard.add_a_wallet_pass')}}"
                                    style="width: 280px; min-height: 48px; height: auto; border-radius: 100px; margin-bottom: 15px; filter: blur(0.5px);">
                                </div>
                                {{-- <p><i class="fab fa-apple"></i> {{__('messages.vcard.add_a_wallet_pass')}}</p> --}}
                            </a>
                            <a id="googleWallet" href="javascript:void(0)" class="text-decoration-none">
                                <div style="padding: 8px; display: inline-block;">
                                    <img
                                        src="{{ asset('assets/images/wallet/googlepass_' . App::getLocale() . '.png') }}"
                                        alt="{{__('main.vcard.add_g_wallet_pass')}}"
                                        style="min-height: 48px; height: auto; width: auto;"
                                    />
                                </div>
                                {{-- <img src="{{asset('assets/images/wallet/googlepass_en.png')}}" alt="{{__('main.vcard.add_g_wallet_pass')}}"> --}}
                                {{-- <p><i class="fas fa-wallet"></i> {{__('main.vcard.add_g_wallet_pass')}}</p> --}}
                            </a>
                        </div>
                    </div>
                    <div class="hr-text">{{__('main.vcard.scan_qr')}}</div>
                    <div class="qrcode_section">
                        <p>{{__('main.vcard.share_qr')}}</p>
                        <div class="d-flex justify-content-around align-items-center">
                            <div class="awp-vcard-qrcode">
                            </div>
                            <button class="btn btn-primary download_btn" id="">{{__('main.vcard.download_qr')}}</button>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-dismiss="modal" type="button">{{__('main.vcard.close')}}</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Apple wallet Modal --}}
    <div class="modal fade" id="addToAppleWalletModal" data-backdrop="static"
        aria-labelledby="addToAppleWalletModalLabel" aria-hidden="true" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addToAppleWalletModalLabel">{{__('main.vcard.add_a_wallet')}}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-5">
                            <div class="card-header p-2"
                                    style="background-color: #fafafa; border: 1px solid #E4E5E7;">
                                <div class="p-3 awp-preview appleDesign"
                                        style="background-color: {{ $user->apple_bg_color ?? '#16212f' }}; color: {{ $user->apple_text_color ?? '#ffffff' }};">
                                    <div class="d-flex justify-content-between align-items-center awp-company-details">
                                        <div class="awp-company-logo">
                                            <img src="{{getPhoto(getSetting()->site_logo)}}" id="profile_image_apple" height="50px" alt="company">
                                        </div>
                                        <div class="text-end">
                                            <h5 class="text-uppercase m-0" style="font-size: 15px;">{{__('main.vcard.company_name')}}</h5>
                                            <h6 class="m-0"><small>{{auth()->user()->wallet_name ?? getSetting()->site_name }}</small></h6>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between mt-5 awp-profile-detail">
                                        <div>
                                            <div class="font-fs-12 text-uppercase">{{__('main.common.name')}}</div>
                                            <div class="d-flex mt-1">
                                                <span class="awp-profile-name">{{ $user->name . ' ' . $user->last_name }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-4 row d-flex justify-content-between align-items-baseline">
                                        <div class="col-md-6 mb-3">
                                            <div class="label-email font-fs-12 text-uppercase">{{__('main.common.email')}}</div>
                                            <div class="awp-profile-email text-break font-fs-12">
                                                {{ $user->email }}
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <div class="label-email font-fs-12 text-uppercase">{{__('main.vcard.contact')}}</div>
                                            <div class="awp-profile-email text-break font-fs-12">
                                                {{ $user->contact }}
                                            </div>
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <div class="label-email font-fs-12 text-uppercase">{{__('main.vcard.address')}}</div>
                                            <div class="text-break font-fs-12">
                                                {{$user->address}}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="awp-vcard-qrcode-cont">
                                        <div class="m-auto awp-vcard-qrcode">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <p><strong>*{{__('main.vcard.digital_wallet_image')}}.</strong></p>
                        </div>

                        <div class="col-md-7">
                            <h2>{{__('main.vcard.get_a_pass')}}</h2>
                            <p>{{__('main.vcard.customize_wallet_pass')}}.</p>
                            <div class="row">
                                <div class="col-xl-10">
                                    <div class="form-group">
                                        <input class="form-control" id="apple_bg_color" name="apple_bg_color" readonly
                                                disabled type="hidden" value="{{ $user->apple_bg_color ?? '#16212f' }}">
                                    </div>
                                    <div class="form-group">
                                        <input class="form-control" id="apple_text_color" name="apple_text_color" readonly
                                                disabled type="hidden" value="{{ $user->apple_text_color ?? '#ffffff' }}">
                                    </div>
                                    <p><strong>{{__('main.vcard.customize_wallet_color')}}</strong></p>
                                </div>
                            </div>

                            <div class="card border-1">
                                <div class="card-body m-0 p-2">
                                    <p class="text-center fw-bolder mb-1">{{__('main.vcard.scan_qr')}}</p>
                                    <div class="d-flex align-items-center">
                                        <div class="appleWalletLinkQrCode"></div>
                                        <div class="col-8 ">
                                            <h6 class="appleWalletLink text-truncate"></h5>
                                            <h6 class="text-primary appleWalletLinkCopy mt-4" id="copyURL"
                                                style="cursor: pointer">
                                                {{__('main.vcard.copy_url')}}</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="hr-text">{{__('main.vcard.or')}}</div>
                            <form id="sendGoogleWalletEmail" action="{{route('user.wallet.postEmail')}}" method="post">
                                @csrf
                                <input class="sendGoogleWalletEmailCardId" name="card_id" type="hidden">
                                <div class="form-group">
                                    <label for="email">{{__('main.vcard.send_mail')}}</label>
                                    <input class="form-control" id="email" name="email" type="email"
                                            value="{{ $user->email }}" readonly>
                                </div>
                                <div class="d-flex justify-content-end gap-2 mt-2">
                                    <button class="btn btn-success mr-2" data-dismiss="modal" type="button"
                                            aria-label="Close">{{__('main.vcard.close')}}
                                    </button>
                                    <button class="btn btn-primary" type="submit">{{__('main.vcard.send')}}</button>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Google wallet Modal --}}
    <div class="modal fade" id="addToGoogleWalletModal" data-backdrop="static"
        aria-labelledby="addToGoogleWalletModalLabel" aria-hidden="true" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addToGoogleWalletModalLabel">{{__('main.vcard.add_g_wallet')}}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-5">
                            <div class="card-header p-2"
                                    style="background-color: #fafafa; border: 1px solid #E4E5E7;">
                                <div class="p-3 awp-preview googleDesign"
                                        style="background-color: {{ $user->g_bg_color ?? '#16212f' }}; color: rgb(255, 255, 255);">
                                        <div class="text-start">
                                            <img height="20" class="g-wallet-logo" id="profile_image_google"
                                                src="{{getPhoto(getSetting()->site_logo)}}">
                                            <span class="awp-company-name text-center mt-2 ms-2 mb-3">

                                            </span>
                                        </div>
                                        <div class="mt-5">
                                            <div class="font-fs-12 text-uppercase">{{__('main.common.name')}}</div>
                                            <div class="d-flex mt-1">
                                                <span class="awp-profile-name">{{ $user->first_name . ' ' . $user->last_name }}</span>
                                            </div>
                                        </div>
                                    <div class="awp-vcard-qrcode-cont">
                                        <div class="m-auto awp-vcard-qrcode">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <p><strong>*{{__('main.vcard.digital_wallet_image')}}.</strong></p>
                        </div>
                        <div class="col-md-7">
                            <h2>{{__('main.vcard.get_g_pass')}}</h2>
                            <p>{{__('main.vcard.customize_wallet_pass')}}.</p>

                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="form-group mb-3">
                                        <div class="input-group">
                                            <input class="form-control" id="g_bg_color"  type="hidden"
                                                    value="{{ $user->g_bg_color ?? '#ffffff' }}">
                                        </div>
                                    </div>
                                    <p><strong>{{__('main.vcard.customize_wallet_color')}}</strong></p>
                                </div>
                            </div>
                            <div class="card border-1">
                                <div class="card-body m-0 p-2">
                                    <p class="text-center fw-bolder mb-1">{{__('main.vcard.scan_qr')}}</p>
                                    <div class="d-flex align-items-center">
                                        <div class="col-4 googleWalletLinkQrCode"></div>
                                        <div class="col-8 ">
                                            <h6 class="googleWalletLink text-truncate"></h5>
                                            <h6 class="text-primary googleWalletLinkCopy mt-4" style="cursor: pointer">
                                                {{__('main.vcard.copy_url')}}</h4>
                                        </div>

                                    </div>

                                </div>
                            </div>
                            <div class="hr-text">{{__('main.vcard.or')}}</div>
                            <form id="sendGoogleWalletEmail" action="{{route('user.wallet.postEmail')}}" method="post">
                                @csrf
                                <input class="sendGoogleWalletEmailCardId" name="card_id" type="hidden">
                                <div class="form-group">
                                    <label for="email">{{__('main.vcard.send_mail')}}</label>
                                    <input class="form-control" id="email" name="email" type="email"
                                            value="{{ $user->email }}" readonly>
                                </div>

                                <div class="d-flex justify-content-end gap-2 mt-2">
                                    <button class="btn btn-success mr-2" data-dismiss="modal" type="button"
                                            aria-label="Close">{{__('main.vcard.close')}}
                                    </button>
                                    <button class="btn btn-primary" type="submit">{{__('main.vcard.send')}}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ======================= Modal End  ============================ -->


@endsection

@push('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"
        integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script>
        $(document).on('click', '#saveButton', function() {
            $('#card_name_settings\\ form').submit();
        });
    </script>
    <script>
        $(document).on('click', '.delete-card-btn', function(e) {
            e.preventDefault();

            const url = $(this).data('url');

            swal({
                title: "Are you sure?",
                text: "Once deleted, this action cannot be undone!",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            }).then((willDelete) => {
                if (willDelete) {
                    $.ajax({
                        url: url,
                        type: 'GET',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        },
                        success: function(response) {
                            swal("Deleted!", response.message, "success").then(() => {
                                window.location.href = '/user/card';
                            });
                        },
                        error: function() {
                            swal("Error!", "An unexpected error occurred.", "error");
                        }
                    });
                }
            });
        });

        $(document).on('click', '#duplicate-card-btn', function(e) {
            e.preventDefault();

            const url = $(this).data('url');
            console.log(url);

            swal({
                title: "Are you sure?",
                text: "Do you want to duplicate this card?",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            }).then((willDuplicate) => {
                if (willDuplicate) {
                    $.ajax({
                        url: url,
                        type: 'POST',
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content'),
                        },
                        success: function(response) {
                            if (response.message === 'Card duplicated successfully') {
                                swal("Duplicated!",
                                        "The card has been duplicated successfully.", "success")
                                    .then(() => {
                                        location.reload();
                                    });
                            } else {
                                swal("Error!", "An error occurred while duplicating the card.",
                                    "error");
                            }
                        },
                        error: function() {
                            swal("Error!", "An unexpected error occurred.", "error");
                        }
                    });
                }
            });
        });
    </script>


    <script>
        function copyToClipboard(text) {
            const tempInput = document.createElement('input');
            tempInput.value = text;
            document.body.appendChild(tempInput);
            tempInput.select();
            document.execCommand('copy');
            document.body.removeChild(tempInput);

            // Optional: Toast notification or alert
            alert('Copied');
        }

        $(document).ready(function() {
            $('#copy-link-btn').on('click', function() {
                var url = $(this).data('url');
                navigator.clipboard.writeText(url).then(function() {
                    swal("Success!", "The card preview link has been copied to your clipboard.",
                        "success");
                }).catch(function(error) {
                    swal("Error!", "Failed to copy the link. Please try again.", "error");
                });
            });
        });

        // QR code download
        $("#downloadQrCodeButton").on("click", function() {
            var qrCodeSvg = $("#qrCodeContainer svg"); // Get the SVG element generated by QrCode::generate()

            if (qrCodeSvg.length) {
                // Convert the SVG to PNG using canvas
                var svgData = new XMLSerializer().serializeToString(qrCodeSvg[0]);
                var canvas = document.createElement("canvas");
                var ctx = canvas.getContext("2d");

                var img = new Image();
                img.onload = function() {
                    const padding = 20; // Add padding for the outline
                    const outlineWidth = 5; // Outline width

                    // Set canvas dimensions with padding
                    canvas.width = img.width + padding * 2;
                    canvas.height = img.height + padding * 2;

                    // Draw white background
                    ctx.fillStyle = "white";
                    ctx.fillRect(0, 0, canvas.width, canvas.height);

                    // Draw the outline
                    ctx.strokeStyle = "black"; // Outline color
                    ctx.lineWidth = outlineWidth;
                    ctx.strokeRect(
                        padding - outlineWidth / 2,
                        padding - outlineWidth / 2,
                        img.width + outlineWidth,
                        img.height + outlineWidth
                    );

                    // Draw the QR code
                    ctx.drawImage(img, padding, padding);

                    // Convert canvas to PNG URL
                    var pngUrl = canvas.toDataURL("image/png");

                    // Create a link element to trigger the download
                    var link = document.createElement("a");
                    link.href = pngUrl;
                    link.download = "qr_code.png"; // Set the name of the downloaded file
                    link.click(); // Simulate a click to trigger the download
                };
                img.src = "data:image/svg+xml;base64," + btoa(
                    svgData); // Convert the SVG string to a base64 data URL
            } else {
                alert("QR code not found.");
            }
        });




        $(function() {
            $('[data-toggle="tooltip"]').tooltip()
        })

        $(document).ready(function() {
            // show card email form
            $('body').on('click', '.emailShare', function() {
                $('.card_share').slideUp();
                $('.card_email_form').slideDown();
            });
            $('body').on('click', '.back-btn', function() {
                $('.card_share').slideDown();
                $('.card_email_form').slideUp();
            });

            // Personalized link
            $('body').on('keyup', '#personalized_link', function() {
                if ($(this).val().trim() !== '') {
                    $('.personalized_check').addClass('d-block');
                } else {
                    $('.personalized_check').removeClass('d-block');
                }
            });
            $('body').on('change', '#randomize', function() {
                if ($(this).is(':checked')) {
                    $('#personalized_link').prop('disabled', true);
                } else {
                    $('#personalized_link').prop('disabled', false);
                }
            });

            // add tracking number
            $('body').on('click', '.addNewTracking', function() {
                let html = `
                    <div class="d-flex align-items-center tracking_field mb-2">
                        <div class="mr-2">
                            <input type="text" name="tracking_number" class="form-control">
                        </div>
                        <div class="">
                            <button type="button" class="text-danger bg-transparent border-0 remove-tracking">
                                <img src="{{ asset('assets/images/icons/trash.svg') }}" alt="">
                            </button>
                        </div>
                    </div>
                `
                $('.trackingField').append(html);
            });
            // Remove a tracking number
            $('body').on('click', '.remove-tracking', function() {
                $(this).closest('.tracking_field').remove();
            });


            // mobile device card preview
            $('body').on('click', '.cardPreview', function() {
                $('.offcanvas_mobile').addClass('open');
                $('body').css({
                    'overflow': 'hidden',
                    'margin-right': '16px',
                });
            });

            // Close the off-canvas menu
            $('body').on('click', '.closeButton', function() {
                $('.offcanvas_mobile').removeClass('open');
                $('body').css({
                    'overflow': '',
                    'margin-right': '0',
                });
            });



        });
    </script>

    <script>
        $(document).ready(function() {
            document.querySelector('.emailShareCustom').addEventListener('click', function() {
                var url = '{{ route('home') }}/{{ $card->url_alias }}';
                var subject = 'Check out this link';
                var body = 'Visit Link: ' + url;

                // Create a mailto link with prefilled subject and body
                var mailtoLink = 'mailto:?subject=' + encodeURIComponent(subject) + '&body=' +
                    encodeURIComponent(body);

                // Redirect to the mailto link to open the user's default email client
                window.location.href = mailtoLink;
            });

            document.querySelector('.smsShareCustom').addEventListener('click', function() {
                var phoneNumber = prompt('Enter the phone number to share your contact info:');
                if (phoneNumber) {
                    var smsLink =
                        `sms:${phoneNumber}?body=Check out my profile: {{ config('app.url') }}/{{ $card->url_alias }}`;
                    window.location.href = smsLink; // Open SMS app with the pre-filled message
                }
            });

        });
    </script>
    <script>
        function showComingSoon(event) {
            event.preventDefault();
            Swal.fire({
                icon: 'info',
                title: 'Coming Soon!',
                text: 'This feature will be available shortly.',
                confirmButtonText: 'Got it'
            });
        }
    </script>
    {{-- <script>
        document.querySelectorAll('.scroll-to-nfc').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector('#nfc-info');
                if (target) {
                    window.scrollTo({
                        top: target.offsetTop - 80, // adjust for any fixed navbar
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script> --}}







<script type="text/javascript" src="{{ asset('assets/js/jquery-qrcode.min.js') }}"></script>
<script src="{{ asset('assets/js/coloris.min.js') }}"></script>
<script>

    $(document).on('click', '.download_btn', function () {
        let src = $(".awp-vcard-qrcode img");
        let {
            currentSrc,
            dataset
        } = src[0]
        let base64Image = currentSrc;
        // Create a Blob from the Base64 data
        let byteCharacters = atob(base64Image.split(',')[1]);
        let byteNumbers = new Array(byteCharacters.length);
        for (let i = 0; i < byteCharacters.length; i++) {
            byteNumbers[i] = byteCharacters.charCodeAt(i);
        }
        let byteArray = new Uint8Array(byteNumbers);
        let blob = new Blob([byteArray], {
            type: 'image/png'
        });

        // Create a download link
        let link = document.createElement('a');
        link.href = window.URL.createObjectURL(blob);
        link.download = 'downloaded_image.png';

        // Simulate a click on the link to trigger the download
        document.body.appendChild(link);
        link.click();

        // Remove the link from the DOM
        document.body.removeChild(link);
    })

    function openShareModal(button) {
        let {
            url,
            name,
            card_name,
            job_title,
            company,
            card_url,
            card_id,
            card_id_unique,
            profile_image
        } = button.dataset;
        let g_wallete_url = '';
        let apple_wallete_url ='';

        $('#shareLink').html(url)
        $('#copyURL').attr("data-share-url", url)
        $('.googleWalletLinkCopy').attr("data-share-url", g_wallete_url)
        $('.appleWalletLinkCopy').attr("data-share-url", apple_wallete_url)
        $('#googleWallet').attr("data-url", card_id)
        $('#appleWallet').attr("data-url", card_id)
        $('#googleWallet').attr("data-card_id_unique", card_id_unique)
        $('#appleWallet').attr("data-card_id_unique", card_id_unique)

        $('#googleWallet').attr("data-avater", profile_image)
        $('#appleWallet').attr("data-avater", profile_image)
        $('.sendGoogleWalletEmailCardId').val(card_id)
        $('.awp-company-name').html(card_name)
        $('.awp-profile-designation').html(job_title)
        $('.awp-profile-name').html(name)
        $('.googleWalletLink').html(g_wallete_url)
        $('.appleWalletLink').html(apple_wallete_url)
        $('#cardDetailsModal').modal('show');
        let div = ".awp-vcard-qrcode";
        makeQRCode(url, div);
    }

    function makeQRCode(qr_text, idClass) {

        let qrparams = {
            render: 'image',
            minVersion: 3,
            mode: Number(0),
            fill: "#797e85",
            background: "#ffffff",
            size: 120,
            left: 0,
            top: 0,
            text: qr_text,
            radius: 0.5,
            label: 'QR Code',
            quiet: 3,
        };

        $(idClass).html("")

        $(document).ready(function () {
            $(idClass).qrcode(qrparams);
        });
    }

    $(document).on('click', '#copyURL', function () {
        let url = $(this).data('share-url');
        let newURl = url.replace(/\\/g, '');
        let bg_color = $('#apple_bg_color').val().replace(/^#/, '');
        let text_color = $('#apple_text_color').val().replace(/^#/, '');

        navigator.clipboard.writeText(newURl.replace(/\\/g, '') + `?background=${bg_color}&text_color=${text_color}`);
        toastr.success('Text has been copied to the clipboard');

    })

    $(document).on('click', '.googleWalletLinkCopy', function () {
        let url = $(this).data('share-url');
        let newURl = url.replace(/\\/g, '');
        let bg_color = $('#g_bg_color').val().replace(/^#/, '');

        console.log(bg_color)
        navigator.clipboard.writeText(newURl + `?background=${bg_color}`);
        toastr.success('Text has been copied to the clipboard');

    })

    $(document).on('click', '#appleWallet', function (e) {

        $('#cardDetailsModal').modal('hide');

        let card_url = $(this).data('url');
        let card_id_unique = $(this).data('card_id_unique');
        let profile_image = $(this).data('avater');
        let {avater}=$(this)[0].dataset;

        // $('#profile_image_apple').attr('src',avater);

        let bg_color = $('#apple_bg_color').val().replace(/^#/, '');
        let text_color = $('#apple_text_color').val().replace(/^#/, '');


        let g_wallete_url = @js(route('wallet.gpasswallet')) +`/${card_url}`;
        let apple_wallete_url = @js(route('wallet.applepasswallet')) +`/${card_url}`;

        let div = $('.appleWalletLinkQrCode');
        makeQRCode(apple_wallete_url+ `?background=${bg_color}&text_color=${text_color}`, $('.appleWalletLinkQrCode'));


        $('#shareLink').html(card_url)
        $('#copyURL').attr("data-share-url", card_url)
        $('.googleWalletLinkCopy').attr("data-share-url", g_wallete_url)
        $('.appleWalletLinkCopy').attr("data-share-url", apple_wallete_url)
        $('.googleWalletLink').html(g_wallete_url)
        $('.appleWalletLink').html(apple_wallete_url)
        $('.sendGoogleWalletEmailCardId').val(card_id_unique)

        $('#addToAppleWalletModal').modal('show');
    });

    $(document).on('click', '#googleWallet', function () {
        $('#cardDetailsModal').modal('hide');
        let card_url = $(this).data('url');
        let card_id_unique = $(this).data('card_id_unique');
        let {avater}=$(this)[0].dataset;

        console.log(card_url);


        let g_wallete_url = @js(route('wallet.gpasswallet')) +`/${card_url}`;
        let apple_wallete_url = @js(route('wallet.applepasswallet')) +`/${card_url}`;

        let bg_color = $('#g_bg_color').val().replace(/^#/, '');
        makeQRCode(g_wallete_url + `?background=${bg_color}`, $('.googleWalletLinkQrCode'));


        $('#shareLink').html(card_url)
        $('#copyURL').attr("data-share-url", card_url)
        $('.googleWalletLinkCopy').attr("data-share-url", g_wallete_url)
        $('.appleWalletLinkCopy').attr("data-share-url", apple_wallete_url)
        $('.googleWalletLink').html(g_wallete_url)
        $('.appleWalletLink').html(apple_wallete_url)
        $('.sendGoogleWalletEmailCardId').val(card_id_unique)


        $('#addToGoogleWalletModal').modal('show');
    });

</script>
@endpush
