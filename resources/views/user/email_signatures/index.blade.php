@extends('user.layouts.app')

@section('title')
    {{ $title ?? 'Taponlink' }}
@endsection
@section('email_signatures', 'active')

@push('style')
    <style>
        .card-carousel {
            display: inline-grid;
            grid-column-gap: 20px;
            grid-row-gap: 20px;
            border-radius: 12px;
            display: flex;
            overflow: auto;
        }

        .preview_background_section {
            width: 100% !important;
            overflow: auto;
            display: flex;
            justify-content: center;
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

        .mini-card .card_shape2 {
            inset: 0px;
            clip-path: polygon(0px 0px, 100% 0px, 100% calc(100% - 3rem), 0px 100%);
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

        .mini-card h1 {
            font-family: 'Nunito', sans-serif;
            font-size: 18px;
            font-weight: 600;
            margin: 10px 0;
            color: #333;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }


        .mini-card.personal img {
            display: none;
        }

        .card_info::before {
            content: '';
            position: absolute;
            left: 2px;
            top: 15px;
            bottom: 17px;
            width: 2px;
            border-left: 1px dashed #fff;
        }

        .background-image-container {
            position: relative;
            width: 100%;
            height: 400px;
            overflow: hidden;
        }

        .background-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .sqaure_preview_image {
            -webkit-box-align: center;
            align-items: center;
            background-color: rgb(143, 96, 222);
            border-radius: 1rem;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            height: 12.5rem;
            padding: 1rem;
            position: relative;
            width: 12.5rem;
            background-position: 50% 50%;
            background-size: cover;
            background-repeat: no-repeat;
            margin: auto;
            /* margin-right: 20px; */
        }

        .card_info {
            position: absolute;
            bottom: 0px;
            left: 26px;
            color: #fff;
            padding: 9px;
            font-size: 11px;
        }

        .create_section {
            position: absolute;
            bottom: 5px;
            right: 6px;
            color: #fff;
            padding: 3px 6px;
            font-size: 9px;
        }

        .sqaure_qr_preview {
            -webkit-box-align: center;
            align-items: center;
            background-color: rgb(143, 96, 222);
            border-radius: 1rem;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            height: 12.5rem;
            padding: 1rem;
            position: relative;
            width: 12.5rem;
            background-position: center;
            background-size: 70%;
            background-repeat: no-repeat;
            margin: auto;
        }

        .qr_code_section {
            background-color: rgb(255, 255, 255);
            border: 0.0625rem solid rgba(0, 0, 0, 0.38);
            border-radius: 0.75rem;
            box-sizing: border-box;
            object-position: center top;
            overflow: hidden;
            position: relative;
            max-width: 30rem;
            width: 100%;
        }

        .logo_code_section {
            background-color: rgb(255, 255, 255);
            border: 0.0625rem solid rgba(0, 0, 0, 0.38);
            border-radius: 0.75rem;
            box-sizing: border-box;
            max-width: 30rem;
            min-width: 24rem;
            object-position: center top;
            overflow: hidden;
            position: relative;
        }

        .qr_code_heading {
            display: flex;
        }

        .qr_image {
            border-bottom-right-radius: 0.75rem;
            height: 5.625rem;
            object-fit: cover;
            width: 5.625rem;
        }

        .contact_info p {
            display: flex;
            align-items: center;
            margin: 0;
            padding: 5px 20px;
            font-size: 12px;
        }

        .logo_contact_info p {
            display: flex;
            align-items: center;
            margin: 0;
            font-size: 12px;
        }

        .contact_name p {
            text-align: start !important;
        }

        .contact_name .address,
        .contact_name .title,
        .contact_name {
            font-size: 12px;
        }

        .user_name {
            font-weight: 600;
        }

        .icon-bg {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            background-color: rgb(197, 38, 27);
            color: #fff;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            margin-right: 0.5rem;
            font-size: 11px;
        }

        .qr_code_section button {
            background-color: rgb(197, 38, 27);
            color: #fff;
            border: none;
            padding: 6px 25px;
            border-radius: 14px 2px 0 0;
            font-size: 13px;
            cursor: pointer;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }

        .logo_code_section button {
            background-color: rgb(197, 38, 27);
            color: #fff;
            border: none;
            padding: 8px 25px;
            border-radius: 14px 2px 0 0;
            font-size: 13px;
            cursor: pointer;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }


        .email_nav_pills .nav-link {
            background: rgb(255, 255, 255);
            box-shadow: rgba(0, 0, 0, 0.07) 0px 4px 44px;
            color: rgb(18, 18, 18);
            font-weight: 500;
            border: none;
            border-radius: 25px;
            margin: 14px 0px;
            height: 56px;
            display: flex;
            align-items: center;
        }

        .email_nav_pills .nav-link.active {
            font-weight: 700;
        }

        .email_nav_pills .nav-link:hover {
            background-color: #f4f6f9;
            color: rgb(18, 18, 18) !important;

        }

        .email_nav_pills .nav-pills .nav-link.active,
        .email_nav_pills .nav-pills .show>.nav-link {
            color: #fff !important;
            background-color: var(--bg-primary) !important;
            box-shadow: 0 3px 1px -2px rgba(0, 0, 0, .2), 0 2px 2px 0 rgba(0, 0, 0, .14), 0 1px 5px 0 rgba(0, 0, 0, .12);
        }

        .created_style {
            font-size: 10px;
        }

        /* for Signature tab nav-items  */
        .signature_nav {
            text-align: left;
        }

        .signature_icon {
            font-size: 20px;
        }

        .email_nav_item .small-text {
            font-size: 12px;
            text-transform: none;
            text-align: left;
        }

        .contact_name {
            padding-left: 106px;
            padding-top: 8px;
        }

        .contact_name .user_name {
            font-size: 14px;
            font-weight: 600;
        }

        .user_image {
            position: absolute;
            top: 0;
            left: 0;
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

        .top_nav .nav-link {
            padding: 14px 30px;
            margin: 10px 6px;
            height: auto;
        }



        .signture_timeline {
            border-left: 2px solid rgb(190, 164, 236);
            position: relative;
            list-style: none;
            border-radius: 2px;
            padding-left: 32px;
        }

        .signture_timeline .signture_timeline-item {
            position: relative;
        }

        .signture_timeline .signture_timeline-item:after {
            position: absolute;
            display: block;
            top: 0;
        }

        .signture_timeline .signture_timeline-item:after {
            background-color: rgb(190, 164, 236);
            left: -38px;
            border-radius: 50%;
            height: 11px;
            width: 11px;
            content: "";
            top: 6px;
        }

        .signture_timeline .signture_timeline-item:first-child:after {
            top: 0px;
        }

        .signture_timeline .signture_timeline-item:last-child:after {
            bottom: 0px;
            top: auto;
        }

        .signture_timeline .num {
            display: inline-block;
            font-weight: 800;
            text-align: center;
            color: var(--bg-primary);
            font-size: 17px;
        }

        .timeline_content .info {
            font-size: 20px;
            color: #212121;
            line-height: normal;
        }

        .signture_timeline .btn-primary {
            font-weight: 500;
            box-shadow: 0 3px 1px -2px rgba(0, 0, 0, .2), 0 2px 2px 0 rgba(0, 0, 0, .14), 0 1px 5px 0 rgba(0, 0, 0, .12);
            border: none;
        }

        .text-primary {
            color: #8A2BE2 !important;
        }
    </style>
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('main.backgrounds') }}</li>
@endsection

@section('content')
    <div class="content">
        <div class="container-fluid pt-3">
            <div class="row email_nav_pills">
                <div class="col-12">
                    {{-- ----------------------- Preview Section  ----------------------- --}}
                    <div class="preview_background_section">
                        <div class="card-carousel mb-3">
                            <!-- First Card -->
                            @foreach ($cards as $key => $card)
                                {{-- <div class="mini-card {{ $card->profile_image == null ? 'personal' : '' }}">
                                    <div class="media">
                                        @if (isset($card->profile_image))
                                            <img src="{{ asset($card->profile_image) }}" class="mini_card_image"
                                                alt="sh shuvo">
                                            <svg preserveAspectRatio="xMinYMax meet" viewBox="0 0 246 57"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M 214.7168,6.1113281 C 195.65271,5.9023124 172.37742,11.948182 137.87305,32.529297 110.16613,49.05604 86.980345,56.862784 65.015625,57 H 65 v 1 H 246 V 11.453125 C 236.0775,8.6129313 226.15525,6.2367376 214.7168,6.1113281 Z"
                                                    fill="#ffffff" clip-rule="evenodd" fill-rule="evenodd"></path>
                                                <path
                                                    d="M 0,35.773438 V 58 H 65 L 64.97852,57 C 43.192081,57.127508 22.605139,49.707997 0,35.773438 Z "
                                                    fill="#ffffff" clip-rule="evenodd" fill-rule="evenodd"></path>
                                                <path fill="#8F60DE" clip-rule="evenodd" fill-rule="evenodd"
                                                    d="m 0,16.7221 v 19.052 C 45.4067,63.7643 82.6667,65.4583 137.873,32.5286 193.08,-0.401184 219.54,3.87965 246,11.4535 V 6.51403 C 185.24,-16.8661 135.913,29.331 97.6933,40.8564 59.4733,52.3818 33.6467,44.1494 0,16.7221 Z ">
                                                </path>
                                            </svg>
                                        @else
                                            <svg preserveAspectRatio="xMinYMax meet" viewBox="0 0 246 57"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M 214.7168,6.1113281 C 195.65271,5.9023124 172.37742,11.948182 137.87305,32.529297 110.16613,49.05604 86.980345,56.862784 65.015625,57 H 65 v 1 H 246 V 11.453125 C 236.0775,8.6129313 226.15525,6.2367376 214.7168,6.1113281 Z"
                                                    fill="#ffffff" clip-rule="evenodd" fill-rule="evenodd"></path>
                                                <path
                                                    d="M 0,35.773438 V 58 H 65 L 64.97852,57 C 43.192081,57.127508 22.605139,49.707997 0,35.773438 Z "
                                                    fill="#ffffff" clip-rule="evenodd" fill-rule="evenodd"></path>
                                                <path fill="#628AF8" clip-rule="evenodd" fill-rule="evenodd"
                                                    d="m 0,16.7221 v 19.052 C 45.4067,63.7643 82.6667,65.4583 137.873,32.5286 193.08,-0.401184 219.54,3.87965 246,11.4535 V 6.51403 C 185.24,-16.8661 135.913,29.331 97.6933,40.8564 59.4733,52.3818 33.6467,44.1494 0,16.7221 Z ">
                                                </path>
                                            </svg>
                                        @endif
                                        <input type="hidden" name="name"
                                            value="{{ $card->first_name }} {{ $card->last_name }}">
                                        <input type="hidden" name="address" value="{{ $card->location }}">
                                        <input type="hidden" name="company" value="{{ $card->company }}">
                                        <input type="hidden" name="job_title" value="{{ $card->job_title }}">
                                        <input type="hidden" name="email" value="{{ $card->email }}">
                                        <input type="hidden" name="country_code" value="{{ $card->country_code }}">
                                        <input type="hidden" name="phone" value="{{ $card->phone }}">
                                    </div>
                                    <h1>Work</h1>
                                </div> --}}
                                <div class="form-check p-0">
                                    <input class="form-check-input d-none" type="radio" name="card[]"
                                        id="mini_card_{{ $key }}" @if ($loop->first) checked @endif>
                                    <label class="form-check-label" for="mini_card_{{ $key }}">
                                        <div class="mini-card {{ $card->profile_image == null ? 'personal' : '' }}">
                                            <div class="media {{ $card->template_id == '2' ? 'card_shape2' : '' }}">
                                                @if (isset($card->profile_image))
                                                    <img src="{{ asset($card->profile_image) }}" class="mini_card_image"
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
                                                <h1>Work</h1>
                                            </div>
                                            <input type="hidden" name="name"
                                                value="{{ $card->first_name }} {{ $card->last_name }}">
                                            <input type="hidden" name="address" value="{{ $card->location }}">
                                            <input type="hidden" name="company" value="{{ $card->company }}">
                                            <input type="hidden" name="job_title" value="{{ $card->job_title }}">
                                            <input type="hidden" name="email" value="{{ $card->email }}">
                                            <input type="hidden" name="country_code" value="{{ $card->country_code }}">
                                            <input type="hidden" name="phone" value="{{ $card->phone }}">
                                            <input type="hidden" name="url_alias" value="{{ $card->url_alias }}">
                                        </div>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    {{-- -----------------email signatures Templates----------------------- --}}
                    <div class="">
                        <div class="top_nav">
                            <ul class="nav nav-pills mb-3 justify-content-center" id="pills-tab" role="tablist">
                                <li class="nav-item email_nav_item" role="presentation">
                                    <button class="nav-link active" id="pills-home-tab" data-toggle="pill"
                                        data-target="#pills-square" type="button" role="tab"
                                        aria-controls="pills-square" aria-selected="true">Square</button>
                                </li>
                                <li class="nav-item email_nav_item" role="presentation">
                                    <button class="nav-link" id="pills-profile-tab" data-toggle="pill"
                                        data-target="#pills-qrcode" type="button" role="tab"
                                        aria-controls="pills-qrcode" aria-selected="false">QR Code</button>
                                </li>
                                <li class="nav-item email_nav_item" role="presentation">
                                    <button class="nav-link" id="pills-contact-tab" data-toggle="pill"
                                        data-target="#pills-image" type="button" role="tab" aria-controls="pills-image"
                                        aria-selected="false">Image + Logo</button>
                                </li>
                                <li class="nav-item email_nav_item" role="presentation">
                                    <button class="nav-link" id="pills-contact-tab" data-toggle="pill"
                                        data-target="#pills-logo" type="button" role="tab"
                                        aria-controls="pills-logo" aria-selected="false">Logo</button>
                                </li>
                                <li class="nav-item email_nav_item" role="presentation">
                                    <button class="nav-link" id="pills-contact-tab" data-toggle="pill"
                                        data-target="#pills-text" type="button" role="tab"
                                        aria-controls="pills-text" aria-selected="false">Text</button>
                                </li>
                            </ul>
                        </div>
                        <div class="tab-content text-center" id="pills-tabContent">
                            {{-- --------------------------  Square Tab ------------------------- --}}
                            <div class="tab-pane fade show active" id="pills-square" role="tabpanel"
                                aria-labelledby="pills-square-tab">
                                <div class="d-sm-flex justify-content-center" id="previewSqaureArea">
                                    <div class="sqaure_preview mb-3 mb-sm-0" >
                                        <div class="sqaure_preview_image" style="background-image: url('')">
                                            {{-- <img src="{{ asset('assets/front/images/poster.jpg') }}" class="img-fluid"
                                                alt=""> --}}
                                            <div class="card_info text-left">
                                                <div class="name font-weight-bold"></div>
                                                <div class="address"></div>
                                                <div class="title"></div>
                                                <div class="department"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="sqaure_qr pl-0 pl-sm-3">
                                        <div>
                                            <div class="sqaure_qr_preview">
                                                <div>
                                                    <canvas id="qrcode"></canvas>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-center mt-3">
                                    <p class="created_style text-muted">Created with <a
                                            href="{{ route('home') }}">{{ $setting->site_name }}</a></p>
                                </div>
                                {{-- ------------------------Generate Signature Section ------------------------------------ --}}
                                <div class="">
                                    <div class="d-flex justify-content-center pb-4 mt-5 w-100">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <ul class="nav nav-pills nav-fill email_nav_pills signature_nav mb-3 d-block"
                                                    id="pills-tab" role="tablist">
                                                    <li class="nav-item email_nav_item">
                                                        <a class="nav-link py-2 active" id="pills-google-tab"
                                                            data-toggle="pill" href="#pills-google" role="tab"
                                                            aria-controls="pills-google" aria-selected="true">
                                                            <div class="d-flex align-items-center">
                                                                <div class="signature_icon">
                                                                    <i class="fa-brands fa-google mr-3"></i>
                                                                </div>
                                                                <div>
                                                                    <p class="main-text m-0">GMAIL</p>
                                                                    <p class="small-text m-0">Web</p>
                                                                </div>
                                                            </div>
                                                        </a>
                                                    </li>
                                                    <li class="nav-item outlookweb-nav-item">
                                                        <a class="nav-link py-2 email_nav_item" id="pills-outlookweb-tab"
                                                            data-toggle="pill" href="#pills-outlookweb" role="tab"
                                                            aria-controls="pills-outlookweb" aria-selected="false">
                                                            <div class="d-flex align-items-center">
                                                                <div class="signature_icon">
                                                                    <i class="fa-brands fa-microsoft mr-3"></i>
                                                                </div>
                                                                <div>
                                                                    <p class="main-text m-0">OUTLOOK</p>
                                                                    <p class="small-text m-0">Web</p>
                                                                </div>
                                                            </div>
                                                        </a>
                                                    </li>
                                                    <li class="nav-item email_nav_item">
                                                        <a class="nav-link py-2" id="pills-outlookwindows-tab"
                                                            data-toggle="pill" href="#pills-outlookwindows"
                                                            role="tab" aria-controls="pills-outlookwindows"
                                                            aria-selected="false">
                                                            <div class="d-flex align-items-center">
                                                                <div class="signature_icon">
                                                                    <i class="fa-brands fa-microsoft mr-3"></i>
                                                                </div>
                                                                <div>
                                                                    <p class="main-text m-0">OUTLOOK</p>
                                                                    <p class="small-text m-0">Windows</p>
                                                                </div>
                                                            </div>
                                                        </a>
                                                    </li>
                                                    <li class="nav-item email_nav_item">
                                                        <a class="nav-link py-2" id="pills-outlookmac-tab"
                                                            data-toggle="pill" href="#pills-outlookmac" role="tab"
                                                            aria-controls="pills-outlookmac" aria-selected="false">
                                                            <div class="d-flex align-items-center">
                                                                <div class="signature_icon">
                                                                    <i class="fa-brands fa-microsoft mr-3"></i>
                                                                </div>
                                                                <div>
                                                                    <p class="main-text m-0">OUTLOOK</p>
                                                                    <p class="small-text m-0">Mac</p>
                                                                </div>
                                                            </div>
                                                        </a>
                                                    </li>
                                                    <li class="nav-item email_nav_item">
                                                        <a class="nav-link py-2" id="pills-applemailmac-tab"
                                                            data-toggle="pill" href="#pills-applemailmac" role="tab"
                                                            aria-controls="pills-applemailmac" aria-selected="false">
                                                            <div class="d-flex align-items-center">
                                                                <div class="signature_icon">
                                                                    <i class="fa-brands fa-apple mr-3"></i>
                                                                </div>
                                                                <div>
                                                                    <p class="main-text m-0">APPLE MAIL</p>
                                                                    <p class="small-text m-0">Mac</p>
                                                                </div>
                                                            </div>
                                                        </a>
                                                    </li>
                                                    <li class="nav-item email_nav_item">
                                                        <a class="nav-link py-2" id="pills-applemailiphone-tab"
                                                            data-toggle="pill" href="#pills-applemailiphone"
                                                            role="tab" aria-controls="pills-applemailiphone"
                                                            aria-selected="false">
                                                            <div class="d-flex align-items-center">
                                                                <div class="signature_icon">
                                                                    <i class="fa-brands fa-apple mr-3"></i>
                                                                </div>
                                                                <div>
                                                                    <p class="main-text m-0">APPLE MAIL</p>
                                                                    <p class="small-text m-0">iPhone/iPad</p>
                                                                </div>
                                                            </div>
                                                        </a>
                                                    </li>
                                                    <li class="nav-item email_nav_item">
                                                        <a class="nav-link py-2" id="pills-others-tab" data-toggle="pill"
                                                            href="#pills-others" role="tab"
                                                            aria-controls="pills-others" aria-selected="false">
                                                            <div class="d-flex align-items-center">
                                                                <div class="signature_icon">
                                                                    <i class="fa-solid fa-envelope mr-3"></i>
                                                                </div>
                                                                <div>
                                                                    <p class="main-text m-0">OTHER</p>
                                                                </div>
                                                            </div>
                                                        </a>
                                                    </li>
                                                </ul>

                                            </div>
                                            <div class="col-md-9">
                                                <div class="tab-content pl-xl-4" id="pills-tabContent">

                                                    <div class="tab-pane fade show active" id="pills-google"
                                                        role="tabpanel" aria-labelledby="pills-home-tab">
                                                        <!-- Section: Timeline -->
                                                        <div class="pt-3">
                                                            <ul class="signture_timeline m-0">
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">01</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Generate and copy your signature's
                                                                                    HTML
                                                                                </div>
                                                                                <button type="button"
                                                                                    onclick="copySignature()"
                                                                                    class="btn btn-primary text-uppercase">
                                                                                    Generate Signature And Copy
                                                                                </button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">02</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Click the settings gear and click
                                                                                    "See all settings"
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">03</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    In the "General" tab, scroll down
                                                                                    until you see "Signature"
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">04</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Click the + button
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">05</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Give your signature a name
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">06</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Paste your signature
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">07</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info">
                                                                                    Click "Save Changes"
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                        <!-- Section: Timeline -->

                                                        <div class="text-left mt-5">
                                                            <p class="mb-2">For more detailed instructions:</p>
                                                            <a href="#"
                                                                class="text-primary">https://support.hihello.com/hc/en-us/articles/13636904357275-How-to-Add-an-Email-Signature-to-Gmail</a>
                                                        </div>

                                                    </div>

                                                    <div class="tab-pane fade" id="pills-outlookweb" role="tabpanel"
                                                        aria-labelledby="pills-outlookweb-tab">
                                                        <!-- Section: Timeline -->
                                                        <div class="pt-3">
                                                            <ul class="signture_timeline m-0">
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">01</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Generate and copy your signature's
                                                                                    HTML
                                                                                </div>
                                                                                <button type="button"
                                                                                    class="btn btn-primary text-uppercase">
                                                                                    Generate Signature And Copy
                                                                                </button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">02</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Click the settings gear and click
                                                                                    "See all settings"
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">03</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    In the "General" tab, scroll down
                                                                                    until you see "Signature"
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">04</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Click the + button
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">05</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Give your signature a name
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">06</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Paste your signature
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">07</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info">
                                                                                    Click "Save Changes"
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                        <!-- Section: Timeline -->

                                                        <div class="text-left mt-5">
                                                            <p class="mb-2">For more detailed instructions:</p>
                                                            <a href="#"
                                                                class="text-primary">https://support.hihello.com/hc/en-us/articles/13636904357275-How-to-Add-an-Email-Signature-to-Gmail</a>
                                                        </div>
                                                    </div>

                                                    <div class="tab-pane fade" id="pills-outlookwindows" role="tabpanel"
                                                        aria-labelledby="pills-outlookwindows-tab">
                                                        <!-- Section: Timeline -->
                                                        <div class="pt-3">
                                                            <ul class="signture_timeline m-0">
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">01</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Generate and copy your signature's
                                                                                    HTML
                                                                                </div>
                                                                                <button type="button"
                                                                                    class="btn btn-primary text-uppercase">
                                                                                    Generate Signature And Copy
                                                                                </button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">02</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Click the settings gear and click
                                                                                    "See all settings"
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">03</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    In the "General" tab, scroll down
                                                                                    until you see "Signature"
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">04</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Click the + button
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">05</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Give your signature a name
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">06</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Paste your signature
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">07</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info">
                                                                                    Click "Save Changes"
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                        <!-- Section: Timeline -->

                                                        <div class="text-left mt-5">
                                                            <p class="mb-2">For more detailed instructions:</p>
                                                            <a href="#"
                                                                class="text-primary">https://support.hihello.com/hc/en-us/articles/13636904357275-How-to-Add-an-Email-Signature-to-Gmail</a>
                                                        </div>
                                                    </div>

                                                    <div class="tab-pane fade" id="pills-outlookmac" role="tabpanel"
                                                        aria-labelledby="pills-outlookmac-tab">
                                                        <!-- Section: Timeline -->
                                                        <div class="pt-3">
                                                            <ul class="signture_timeline m-0">
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">01</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Generate and copy your signature's
                                                                                    HTML
                                                                                </div>
                                                                                <button type="button"
                                                                                    class="btn btn-primary text-uppercase">
                                                                                    Generate Signature And Copy
                                                                                </button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">02</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Click the settings gear and click
                                                                                    "See all settings"
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">03</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    In the "General" tab, scroll down
                                                                                    until you see "Signature"
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">04</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Click the + button
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">05</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Give your signature a name
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">06</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Paste your signature
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">07</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info">
                                                                                    Click "Save Changes"
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                        <!-- Section: Timeline -->

                                                        <div class="text-left mt-5">
                                                            <p class="mb-2">For more detailed instructions:</p>
                                                            <a href="#"
                                                                class="text-primary">https://support.hihello.com/hc/en-us/articles/13636904357275-How-to-Add-an-Email-Signature-to-Gmail</a>
                                                        </div>
                                                    </div>

                                                    <div class="tab-pane fade" id="pills-outlookwindows" role="tabpanel"
                                                        aria-labelledby="pills-outlookwindows-tab">
                                                        <!-- Section: Timeline -->
                                                        <div class="pt-3">
                                                            <ul class="signture_timeline m-0">
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">01</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Generate and copy your signature's
                                                                                    HTML
                                                                                </div>
                                                                                <button type="button"
                                                                                    class="btn btn-primary text-uppercase">
                                                                                    Generate Signature And Copy
                                                                                </button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">02</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Click the settings gear and click
                                                                                    "See all settings"
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">03</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    In the "General" tab, scroll down
                                                                                    until you see "Signature"
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">04</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Click the + button
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">05</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Give your signature a name
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">06</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Paste your signature
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">07</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info">
                                                                                    Click "Save Changes"
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                        <!-- Section: Timeline -->

                                                        <div class="text-left mt-5">
                                                            <p class="mb-2">For more detailed instructions:</p>
                                                            <a href="#"
                                                                class="text-primary">https://support.hihello.com/hc/en-us/articles/13636904357275-How-to-Add-an-Email-Signature-to-Gmail</a>
                                                        </div>
                                                    </div>

                                                    <div class="tab-pane fade" id="pills-applemailmac" role="tabpanel"
                                                        aria-labelledby="pills-applemailmac-tab">
                                                        <!-- Section: Timeline -->
                                                        <div class="pt-3">
                                                            <ul class="signture_timeline m-0">
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">01</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Generate and copy your signature's
                                                                                    HTML
                                                                                </div>
                                                                                <button type="button"
                                                                                    class="btn btn-primary text-uppercase">
                                                                                    Generate Signature And Copy
                                                                                </button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">02</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Click the settings gear and click
                                                                                    "See all settings"
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">03</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    In the "General" tab, scroll down
                                                                                    until you see "Signature"
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">04</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Click the + button
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">05</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Give your signature a name
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">06</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Paste your signature
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">07</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info">
                                                                                    Click "Save Changes"
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                        <!-- Section: Timeline -->

                                                        <div class="text-left mt-5">
                                                            <p class="mb-2">For more detailed instructions:</p>
                                                            <a href="#"
                                                                class="text-primary">https://support.hihello.com/hc/en-us/articles/13636904357275-How-to-Add-an-Email-Signature-to-Gmail</a>
                                                        </div>
                                                    </div>

                                                    <div class="tab-pane fade" id="pills-applemailiphone" role="tabpanel"
                                                        aria-labelledby="pills-applemailiphone-tab">
                                                        <!-- Section: Timeline -->
                                                        <div class="pt-3">
                                                            <ul class="signture_timeline m-0">
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">01</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Generate and copy your signature's
                                                                                    HTML
                                                                                </div>
                                                                                <button type="button"
                                                                                    class="btn btn-primary text-uppercase">
                                                                                    Generate Signature And Copy
                                                                                </button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">02</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Click the settings gear and click
                                                                                    "See all settings"
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">03</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    In the "General" tab, scroll down
                                                                                    until you see "Signature"
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">04</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Click the + button
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">05</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Give your signature a name
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">06</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Paste your signature
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">07</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info">
                                                                                    Click "Save Changes"
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                        <!-- Section: Timeline -->

                                                        <div class="text-left mt-5">
                                                            <p class="mb-2">For more detailed instructions:</p>
                                                            <a href="#"
                                                                class="text-primary">https://support.hihello.com/hc/en-us/articles/13636904357275-How-to-Add-an-Email-Signature-to-Gmail</a>
                                                        </div>
                                                    </div>

                                                    <div class="tab-pane fade" id="pills-others" role="tabpanel"
                                                        aria-labelledby="pills-others-tab">
                                                        <!-- Section: Timeline -->
                                                        <div class="pt-3">
                                                            <ul class="signture_timeline m-0">
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">01</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Generate and copy your signature's
                                                                                    HTML
                                                                                </div>
                                                                                <button type="button"
                                                                                    class="btn btn-primary text-uppercase">
                                                                                    Generate Signature And Copy
                                                                                </button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">02</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Click the settings gear and click
                                                                                    "See all settings"
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">03</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    In the "General" tab, scroll down
                                                                                    until you see "Signature"
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">04</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Click the + button
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">05</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Give your signature a name
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item mb-5">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">06</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info mb-2">
                                                                                    Paste your signature
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li class="signture_timeline-item">
                                                                    <div class="">
                                                                        <div class="d-flex">
                                                                            <div class="num mr-4">07</div>
                                                                            <div class="timeline_content text-left">
                                                                                <div class="info">
                                                                                    Click "Save Changes"
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                        <!-- Section: Timeline -->

                                                        <div class="text-left mt-5">
                                                            <p class="mb-2">For more detailed instructions:</p>
                                                            <a href="#"
                                                                class="text-primary">https://support.hihello.com/hc/en-us/articles/13636904357275-How-to-Add-an-Email-Signature-to-Gmail</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- -----------------------------------  Qr code Tab    ----------------------------------- --}}
                            <div class="tab-pane fade" id="pills-qrcode" role="tabpanel"
                                aria-labelledby="pills-qrcode-tab">
                                <div class="d-flex justify-content-center">
                                    <div class="qr_code_section previewArea">
                                        <div class="qr_code_heading align-items-center">
                                            <div class="user_image mr-3">
                                                <img src="" class="qr_image" alt="">
                                            </div>
                                            <div class="">
                                                <div class="contact_name">
                                                    <p class="user_name name m-0"></p>
                                                    <p class="address m-0"></p>
                                                    <p class="title m-0 italic"></p>
                                                    <p class="department m-0"></p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between m-2">
                                            <div class="contact_info">
                                                <p class="email"><span class="icon-bg"><i
                                                            class="fa-solid fa-envelope"></i></span>
                                                    <span class="emailValue"></span>
                                                </p>
                                                <p class="phone"><span class="icon-bg"><i
                                                            class="fa-solid fa-phone"></i></span>
                                                    <span class="phoneValue"></span>

                                                </p>
                                            </div>
                                            <div>
                                                <img src="{{ asset('assets/front/images/qr_code.webp') }}" alt=""
                                                    height="100" width="100" class="img-fluid">
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <button>{{ __('main.save_contact') }}</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-center mt-3">
                                    <p class="created_style text-muted">Created with <a
                                            href="{{ route('home') }}">{{ $setting->site_name }}</a></p>
                                </div>
                            </div>
                            {{-- -----------------------------------  Image Tab    ----------------------------------- --}}
                            <div class="tab-pane fade" id="pills-image" role="tabpanel"
                                aria-labelledby="pills-image-tab">
                                <div class="d-flex justify-content-center">
                                    <div class="qr_code_section previewArea">
                                        <div class="qr_code_heading align-items-center">
                                            <div class="user_image mr-3">
                                                <img src="" class="qr_image" alt="">
                                            </div>
                                            <div class="">
                                                <div class="contact_name">
                                                    <p class="user_name name m-0"></p>
                                                    <p class="address m-0"></p>
                                                    <p class="title m-0 italic"></p>
                                                    <p class="department m-0"></p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between m-2">
                                            <div class="contact_info">
                                                <p class="email">
                                                    <span class="icon-bg"><i class="fa-solid fa-envelope"></i></span>
                                                    <span class="emailValue"></span>
                                                </p>
                                            </div>
                                            <div class="contact_info">
                                                <p class="phone">
                                                    <span class="icon-bg"><i class="fa-solid fa-phone"></i></span>
                                                    <span class="phoneValue"></span>
                                                </p>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <button>{{ __('main.save_contact') }}</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-center mt-3">
                                    <p class="created_style text-muted">Created with <a
                                            href="{{ route('home') }}">{{ $setting->site_name }}</a></p>
                                </div>

                            </div>
                            {{-- -----------------------------------  Logo Tab    ----------------------------------- --}}
                            <div class="tab-pane fade" id="pills-logo" role="tabpanel" aria-labelledby="pills-logo-tab">
                                <div class="d-flex justify-content-center m-2">
                                    <div class="logo_code_section previewArea">
                                        <div class="qr_code_heading align-items-center p-3">
                                            <div class="">
                                                <div class="contact_name p-0">
                                                    <p class="user_name name m-0">sh shuvo</p>
                                                    <p class="address m-0">Quaerat quod quo dol</p>
                                                    <p class="title m-0 italic">Bartlett Mcbride Co</p>
                                                    <p class="department m-0"></p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex pr-3 pl-3 pb-3">
                                            <div class="logo_contact_info mr-3">
                                                <p class="email">
                                                    <span class="icon-bg"><i class="fa-solid fa-envelope"></i></span>
                                                    <span class="emailValue"></span>
                                                </p>
                                            </div>
                                            <div class="logo_contact_info">
                                                <p class="phone">
                                                    <span class="icon-bg"><i class="fa-solid fa-phone"></i></span>
                                                    <span class="phoneValue"></span>
                                                </p>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <button>{{ __('main.save_contact') }}</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-center mt-3">
                                    <p class="created_style text-muted">Created with <a
                                            href="{{ route('home') }}">{{ $setting->site_name }}</a></p>
                                </div>
                            </div>
                            {{-- ----------------------------------- Text Tab ----------------------------------- --}}
                            <div class="tab-pane fade" id="pills-text" role="tabpanel" aria-labelledby="pills-text-tab">
                                <div class="d-flex justify-content-center m-2">
                                    <div class="logo_code_section previewArea">
                                        <div class="qr_code_heading align-items-center p-3">
                                            <div class="">
                                                <div class="contact_name p-0">
                                                    <p class="user_name name m-0">sh shuvo</p>
                                                    <p class="address m-0">Quaerat quod quo dol</p>
                                                    <p class="title m-0 italic">Bartlett Mcbride Co</p>
                                                    <p class="department m-0"></p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex pr-3 pl-3 pb-3">
                                            <div class="logo_contact_info mr-3">
                                                <p class="email">
                                                    <span class="icon-bg"><i class="fa-solid fa-envelope"></i></span>
                                                    <span class="emailValue"></span>
                                                </p>
                                            </div>
                                            <div class="logo_contact_info">
                                                <p class="phone">
                                                    <span class="icon-bg"><i class="fa-solid fa-phone"></i></span>
                                                    <span class="phoneValue"></span>
                                                </p>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <button>{{ __('main.save_contact') }}</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-center mt-3">
                                    <p class="created_style text-muted">Created with <a
                                            href="{{ route('home') }}">{{ $setting->site_name }}</a></p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>



@endsection

@push('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/qrcode/build/qrcode.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    {{-- copy Signature to clipboard --}}
    <script>
        function copySignature() {
            const previewArea = document.getElementById('previewSqaureArea');

            html2canvas(previewArea).then((canvas) => {
                // Convert the canvas to an image
                canvas.toBlob((blob) => {
                    const item = new ClipboardItem({
                        'image/png': blob
                    });
                    navigator.clipboard.write([item]).then(() => {
                        Swal.fire({
                            icon: 'success',
                            title: 'Copied!',
                            text: 'Preview has been copied to the clipboard!',
                            showConfirmButton: true,
                            // timer: 2000
                        });
                    }).catch((err) => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops!',
                            text: 'Something went wrong while copying.',
                        });
                        console.error('Error copying to clipboard:', err);
                    });
                });
            }).catch((err) => {
                console.error('Error generating preview:', err);
            });
        }
    </script>

    <!-- Initialize Swiper -->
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


        $(document).ready(function() {
            // Function to update card_info based on given card element
            function updateCardInfo(card) {
                var name = card.find('input[name="name"]').val();
                var address = card.find('input[name="address"]').val();
                var company = card.find('input[name="company"]').val();
                var jobTitle = card.find('input[name="job_title"]').val();
                var email = card.find('input[name="email"]').val();
                var countryCode = card.find('input[name="country_code"]').val();
                var phone = card.find('input[name="phone"]').val();
                var imageUrl = card.find('.mini_card_image').attr('src');
                var urlAlias = card.find('input[name="url_alias"]').val();


                // Update the card_info section with the retrieved values
                $('.card_info .name').text(name);
                $('.card_info .address').text(address);
                $('.card_info .title').text(company);
                $('.card_info .department').text(jobTitle);
                $('.sqaure_preview_image').css('background-image', 'url(' + imageUrl + ')');



                $('.contact_name .name').text(name);
                $('.contact_name .address').text(address);
                $('.contact_name .title').text(company);
                $('.contact_name .department').text(jobTitle);
                if (imageUrl) {
                    // Show the .user_image and set the image source
                    $('.user_image').removeClass('d-none');
                    $('.user_image .qr_image').attr('src', imageUrl);
                    $('.contact_name').removeClass('ml-4 mt-4'); // Reset styling
                } else {
                    // Hide the .user_image if no image is available
                    $('.user_image').addClass('d-none');
                    $('.contact_name').addClass('ml-4 mt-4'); // Apply styling
                }


                // Update and conditionally display email
                if (email && email.trim() !== "") {
                    $('.logo_contact_info .email').removeClass('d-none');
                    $('.logo_contact_info .email .emailValue').text(email);

                } else {
                    $('.email').addClass('d-none');
                }

                // Update and conditionally display phone
                if (countryCode && phone && phone.trim() !== "") {
                    $('.phone').removeClass('d-none');
                    $('.phone .phoneValue').text(`+${countryCode} ${phone}`);
                } else {
                    $('.phone').addClass('d-none');
                }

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
                    width: 165,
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

            // Set default values from the first mini-card if available
            var firstCard = $('.mini-card').first();
            if (firstCard.length) {
                updateCardInfo(firstCard);
                firstCard.addClass('active'); // Mark the first card as active by default
            }
            // var firstCard = $('.mini-card').first();
            // updateCardInfo(firstCard);

            // Handle the click event on each mini-card
            $(document).on('click', '.mini-card', function() {
                $('.mini-card').removeClass('active'); // Remove active class from all
                $(this).addClass('active'); // Add active class to the clicked card
                updateCardInfo($(this));
            });
            // $(document).on('click', '.mini-card', function() {
            //     updateCardInfo($(this));
            // });
        });


        $(document).ready(function() {
            $('#generateSaveButton').click(function(e) {
                e.preventDefault();
                $('#copyButton').show();
            });

            $('#copyButton').click(function() {
                const previewArea = $('#previewSqaureArea')[0]; // Get the DOM element

                // Check if the previewArea exists
                if (previewArea) {
                    html2canvas(previewArea).then(canvas => {
                        // Convert canvas to Blob
                        canvas.toBlob(function(blob) {
                            // Create a new ClipboardItem
                            const item = new ClipboardItem({
                                'image/png': blob
                            });

                            // Write the ClipboardItem to the clipboard
                            navigator.clipboard.write([item]).then(function() {
                                alert('Image copied to clipboard!');
                            }).catch(function(error) {
                                console.error('Error copying image to clipboard:',
                                    error);
                            });
                        });
                    }).catch(function(error) {
                        console.error('Error generating canvas:', error);
                    });
                } else {
                    console.error('Preview area not found');
                }
            });
        });
    </script>
@endpush
