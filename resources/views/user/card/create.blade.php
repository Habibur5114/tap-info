@extends('user.layouts.app')

@section('title')
    {{ $data['title'] ?? 'Taponlink' }}
@endsection
@section('card', 'active')

@push('style')
    <style>
         body {
                overflow: hidden;
            }
    </style>
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('main.create_card') }}</li>
@endsection

@section('content')
    <div class="content p-0">
        <div class="container-fluid p-0">
            <div class="row no-gutters">
                <div class="col-lg-5 col-xl-3 d-none d-lg-block">
                    Card Preview
                </div>
                <div class="col-lg-7 col-xl-9">
                    <form action="#" method="post">
                        <div class="position-relative">
                            <div class="card_tabs bg-white shadow-sm pt-3">
                                <nav>
                                    <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                        <button class="nav-link active" id="nav-display-info-tab" data-toggle="tab"
                                            data-target="#nav-display-info" type="button" role="tab"
                                            aria-controls="nav-display-info" aria-selected="true">
                                            Display and Information
                                        </button>
                                        <button class="nav-link" id="nav-social-tab" data-toggle="tab"
                                            data-target="#nav-social" type="button" role="tab"
                                            aria-controls="nav-social" aria-selected="false">
                                            Social
                                        </button>
                                        <button class="nav-link" id="nav-advance-tab" data-toggle="tab"
                                            data-target="#nav-advance" type="button" role="tab"
                                            aria-controls="nav-advance" aria-selected="false">
                                            Advance
                                        </button>
                                    </div>
                                </nav>
                            </div>
                            <div class="card_create_form bg-white shadow-sm" style="padding-right: 0 !important;">
                                <div class="card_tabs">
                                    <div class="tab-content" id="nav-tabContent">

                                        {{-- Display and Information --}}
                                        <div class="tab-pane fade show active p-4" id="nav-display-info" role="tabpanel"
                                            aria-labelledby="nav-display-info-tab">
                                            <div class="card_infomation">
                                                {{-- name field --}}
                                                <div class="form-group mb-2 pb-2">
                                                    <label for="name" class="form-label w-100">
                                                        Name
                                                        <span class="tooltip_custom" data-toggle="tooltip"
                                                            data-placement="top"
                                                            title="This field does not appear on the card.">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                                height="16" viewBox="0 0 24 24" fill="none"
                                                                stroke="#909090" stroke-width="2" stroke-linecap="round"
                                                                stroke-linejoin="round" class="lucide lucide-info">
                                                                <circle cx="12" cy="12" r="10" />
                                                                <path d="M12 16v-4" />
                                                                <path d="M12 8h.01" />
                                                            </svg>
                                                        </span>
                                                    </label>
                                                    <div class="row">
                                                        <div class="col-xl-6">
                                                            <input type="text" name="name" id="name"
                                                                class="form-control" required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <hr class="divider">

                                                {{-- Design  --}}
                                                <div class="pt-3 pb-3">
                                                    <h5 class="heading">Design</h5>
                                                    <div class="card_shape d-inline pb-3">
                                                        <div class="form-check d-inline p-0 pr-1 pr-sm-3">
                                                            <input class="form-check-input" type="radio" name="card_shape"
                                                                id="classic" value="classic" checked>
                                                            <label class="form-check-label" for="classic">
                                                                <div class="shape_icon">
                                                                    <svg viewBox="0 0 72 72" focusable="false"
                                                                        class="chakra-icon chakra-icon css-n9imhz">
                                                                        <g clip-path="url(#clip0_1931_53838)">
                                                                            <path d="M0 -24H72V54H0V-24Z"
                                                                                fill="currentColor"></path>
                                                                            <path
                                                                                d="M72 72.5V39.18C44.16 29.9533 29.568 63.3176 0 41.7337V72.5H72Z"
                                                                                fill="white"></path>
                                                                        </g>
                                                                        <defs>
                                                                            <clipPath id="clip0_1931_53838">
                                                                                <rect fill="white" height="72"
                                                                                    rx="16" width="72"></rect>
                                                                            </clipPath>
                                                                        </defs>
                                                                    </svg>
                                                                </div>
                                                                <span>Classic</span>
                                                            </label>
                                                        </div>
                                                        <div class="form-check d-inline p-0 pr-1 pr-sm-3">
                                                            <input class="form-check-input" type="radio" name="card_shape"
                                                                id="modern" value="Modern">
                                                            <label class="form-check-label" for="modern">
                                                                <div class="shape_icon">
                                                                    <svg viewBox="0 0 72 72" focusable="false"
                                                                        class="chakra-icon chakra-icon css-n9imhz">
                                                                        <g clip-path="url(#clip0_805_62524)">
                                                                            <rect fill="white" height="72"
                                                                                rx="16" width="72"></rect>
                                                                            <g clip-path="url(#clip1_805_62524)">
                                                                                <path
                                                                                    d="M0 -16.875H72V30.3333L0 55.637V-16.875Z"
                                                                                    fill="url(#paint0_linear_805_62524)">
                                                                                </path>
                                                                                <circle cx="53" cy="27.125"
                                                                                    fill="#EDF2F7" r="14"></circle>
                                                                            </g>
                                                                        </g>
                                                                        <defs>
                                                                            <linearGradient gradientUnits="userSpaceOnUse"
                                                                                id="paint0_linear_805_62524"
                                                                                x1="36" x2="36"
                                                                                y1="-16.875" y2="55.637">
                                                                                <stop offset="0"
                                                                                    stop-color="currentColor"></stop>
                                                                                <stop offset="0.75"
                                                                                    stop-color="currentColor"
                                                                                    stop-opacity="0.75"></stop>
                                                                            </linearGradient>
                                                                            <clipPath id="clip0_805_62524">
                                                                                <rect fill="white" height="72"
                                                                                    rx="16" width="72"></rect>
                                                                            </clipPath>
                                                                            <clipPath id="clip1_805_62524">
                                                                                <rect fill="white" height="72.576"
                                                                                    transform="translate(0 -16.875)"
                                                                                    width="72"></rect>
                                                                            </clipPath>
                                                                        </defs>
                                                                    </svg>
                                                                </div>
                                                                <span>Modern</span>
                                                            </label>
                                                        </div>
                                                        <div class="form-check d-inline p-0">
                                                            <input class="form-check-input" type="radio"
                                                                name="card_shape" value="sleek" id="sleek">
                                                            <label class="form-check-label" for="sleek">
                                                                <div class="shape_icon">
                                                                    <svg viewBox="0 0 72 72" focusable="false"
                                                                        class="chakra-icon chakra-icon css-n9imhz">
                                                                        <g clip-path="url(#a)">
                                                                            <rect fill="#F5F5F5" height="72"
                                                                                rx="16" width="72"></rect>
                                                                            <circle cx="36" cy="-6.75"
                                                                                fill="currentColor" r="59.625"></circle>
                                                                            <path d="M15.75 42.75h41.625v13.5H15.75z"
                                                                                fill="#fff"></path>
                                                                        </g>
                                                                        <defs>
                                                                            <clipPath id="a">
                                                                                <rect fill="#fff" height="72"
                                                                                    rx="16" width="72"></rect>
                                                                            </clipPath>
                                                                        </defs>
                                                                    </svg>
                                                                </div>
                                                                <span>Sleek</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>

                                                <hr class="divider">
                                                {{-- profile and cover photo --}}
                                                <div class="pt-3">
                                                    <h5 class="heading">Add images</h5>
                                                    <div class="input_file">
                                                        <div class="form-group">
                                                            <label class="custom_file text-center m-0"
                                                                for="profile_image">
                                                                <img src="{{ asset('assets/images/icons/plus.svg') }}"
                                                                    alt="Profile Picture"> <br>
                                                                <span>Profile Picture</span>
                                                            </label>
                                                            <input type="file" name="profile_image"
                                                                class="form-control" id="profile_image"
                                                                style="display: none;">
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="custom_file text-center m-0" for="cover_photo">
                                                                <img src="{{ asset('assets/images/icons/plus.svg') }}"
                                                                    alt="Profile Picture"> <br>
                                                                <span>Cover Photo</span>
                                                            </label>
                                                            <input type="file" name="cover_photo" class="form-control"
                                                                id="cover_photo" style="display: none;">
                                                        </div>
                                                    </div>
                                                </div>
                                                <hr class="divider">
                                                {{-- color --}}
                                                <div class="color pt-3 mb-3">
                                                    <div class="form-group">
                                                        <h5 class="heading">Color</h5>
                                                        <div class="d-sm-flex align-items-center align-items-center">
                                                            <div class="mb-2 mb-sm-0 mr-0 mr-sm-2">
                                                                <div class="color_lists d-inline align-items-center">
                                                                    <div class="form-check d-inline">
                                                                        <div class="premium_badge" data-toggle="tooltip"
                                                                            data-placement="top"
                                                                            title="Available  with taponlink professional">
                                                                            <img src="{{ asset('assets/images/icons/premium-badge.svg') }}"
                                                                                alt="Premium Badge">
                                                                        </div>
                                                                        <button class="custom_color border-0 rounded-pill"
                                                                            type="button" data-toggle="collapse"
                                                                            data-target="#collapseExample"
                                                                            aria-expanded="false"
                                                                            aria-controls="collapseExample">
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="color_lists d-inline align-items-center">
                                                                <div class="form-check d-inline">
                                                                    <input class="form-check-input" type="radio"
                                                                        name="color" id="color_1">
                                                                    <label class="form-check-label color_1" for="color_1"
                                                                        value="#8f60DE"></label>
                                                                </div>
                                                                <div class="form-check d-inline">
                                                                    <input class="form-check-input" type="radio"
                                                                        name="color" id="color_2">
                                                                    <label class="form-check-label color_2" for="color_2"
                                                                        value="#3A59AE"></label>
                                                                </div>
                                                                <div class="form-check d-inline">
                                                                    <input class="form-check-input" type="radio"
                                                                        name="color" id="color_3">
                                                                    <label class="form-check-label color_3" for="color_3"
                                                                        value="#628AF8"></label>
                                                                </div>
                                                                <div class="form-check d-inline">
                                                                    <input class="form-check-input" type="radio"
                                                                        name="color" id="color_4">
                                                                    <label class="form-check-label color_4" for="color_4"
                                                                        value="#6DD3C7"></label>
                                                                </div>
                                                                <div class="form-check d-inline">
                                                                    <input class="form-check-input" type="radio"
                                                                        name="color" id="color_5">
                                                                    <label class="form-check-label color_5" for="color_5"
                                                                        value="#3BB55D"></label>
                                                                </div>
                                                                <div class="form-check d-inline">
                                                                    <input class="form-check-input" type="radio"
                                                                        name="color" id="color_6">
                                                                    <label class="form-check-label color_6" for="color_6"
                                                                        value="#FFC631"></label>
                                                                </div>
                                                                <div class="form-check d-inline">
                                                                    <input class="form-check-input" type="radio"
                                                                        name="color" id="color_7">
                                                                    <label class="form-check-label color_7" for="color_7"
                                                                        value="#FF8C39"></label>
                                                                </div>
                                                                <div class="form-check d-inline">
                                                                    <input class="form-check-input" type="radio"
                                                                        name="color" id="color_8">
                                                                    <label class="form-check-label color_8" for="color_8"
                                                                        value="#EA3A2E"></label>
                                                                </div>
                                                                <div class="form-check d-inline">
                                                                    <input class="form-check-input" type="radio"
                                                                        name="color" id="color_9">
                                                                    <label class="form-check-label color_9" for="color_9"
                                                                        value="#EE85DD"></label>
                                                                </div>
                                                                <div class="form-check d-inline">
                                                                    <input class="form-check-input" type="radio"
                                                                        name="color" id="color_10">
                                                                    <label class="form-check-label color_10"
                                                                        for="color_10" value="#4A4A4A"></label>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="collapse base_colors" id="collapseExample">
                                                            <div class="row pt-3">
                                                                <div class="col-sm-6 col-xl-3">
                                                                    <label for="" class="form-label">
                                                                        Primary Color
                                                                        <span class="tooltip_custom" data-toggle="tooltip"
                                                                            data-placement="top"
                                                                            title="Card design, field icons, hashtags, @mentions">
                                                                            <img src="{{ asset('assets/images/icons/info.svg') }}"
                                                                                alt="info">
                                                                        </span>
                                                                    </label>
                                                                    <div class="input-group mb-3">
                                                                        <div class="input-group-prepend">
                                                                            <input type="color" name="primary_color"
                                                                                class="input-group-text p-0"
                                                                                value="">
                                                                        </div>
                                                                        <input type="text" class="form-control"
                                                                            readonly id="colors" value="#fafafa">
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-6 col-xl-3">
                                                                    <div class="form-group">
                                                                        <label for="" class="form-label">
                                                                            Primary Accent
                                                                            <span class="tooltip_custom"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Symbols inside icons">
                                                                                <img src="{{ asset('assets/images/icons/info.svg') }}"
                                                                                    alt="info">
                                                                            </span>
                                                                        </label>
                                                                        <div class="input-group mb-3">
                                                                            <div class="input-group-prepend">
                                                                                <input type="color"
                                                                                    name="primary_accent"
                                                                                    class="input-group-text p-0"
                                                                                    value="#ffffff">
                                                                            </div>
                                                                            <input type="text" class="form-control"
                                                                                readonly id="colors" value="#ffffff">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-sm-6 col-xl-3">
                                                                    <label for="" class="form-label">
                                                                        Secondary Color
                                                                        <span class="tooltip_custom" data-toggle="tooltip"
                                                                            data-placement="top"
                                                                            title="Button Backgrounds">
                                                                            <img src="{{ asset('assets/images/icons/info.svg') }}"
                                                                                alt="info">
                                                                        </span>
                                                                    </label>
                                                                    <div class="input-group mb-3">
                                                                        <div class="input-group-prepend">
                                                                            <input type="color" name="secondary_color"
                                                                                class="input-group-text p-0"
                                                                                value="">
                                                                        </div>
                                                                        <input type="text" class="form-control"
                                                                            readonly id="colors" value="#fafafa">
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-6 col-xl-3">
                                                                    <div class="form-group">
                                                                        <label for="" class="form-label">
                                                                            Secondary Accent
                                                                            <span class="tooltip_custom"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Button Text">
                                                                                <img src="{{ asset('assets/images/icons/info.svg') }}"
                                                                                    alt="info">
                                                                            </span>
                                                                        </label>
                                                                        <div class="input-group mb-3">
                                                                            <div class="input-group-prepend">
                                                                                <input type="color"
                                                                                    name="secondary_accent"
                                                                                    class="input-group-text p-0"
                                                                                    value="#ffffff">
                                                                            </div>
                                                                            <input type="text" class="form-control"
                                                                                readonly id="colors" value="#ffffff">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <hr class="divider">
                                                {{-- Personal  --}}
                                                <div class="pt-3">
                                                    <h5 class="heading">Personal</h5>
                                                    <div class="row">
                                                        <div class="col-sm-6 col-lg-12 col-xl-6">
                                                            <div class="form-group">
                                                                <label for="prefix" class="form-label">Prefix</label>
                                                                <input type="text" class="form-control"
                                                                    id="prefix">
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6 col-lg-12 col-xl-6">
                                                            <div class="form-group">
                                                                <label for="firstname" class="form-label">First
                                                                    Name</label>
                                                                <input type="text" class="form-control"
                                                                    id="firstname">
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6 col-lg-12 col-xl-6">
                                                            <div class="form-group">
                                                                <label for="middlename" class="form-label">Middle
                                                                    Name</label>
                                                                <input type="text" class="form-control"
                                                                    id="middlename">
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6 col-lg-12 col-xl-6">
                                                            <div class="form-group">
                                                                <label for="lastname" class="form-label">Last Name</label>
                                                                <input type="text" class="form-control"
                                                                    id="lastname">
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6 col-lg-12 col-xl-6">
                                                            <div class="form-group">
                                                                <label for="suffix" class="form-label">Suffix</label>
                                                                <input type="text" class="form-control"
                                                                    id="suffix">
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6 col-lg-12 col-xl-6">
                                                            <div class="form-group">
                                                                <label for="accreditations"
                                                                    class="form-label">Accreditations</label>
                                                                <input type="text" class="form-control"
                                                                    id="accreditations">
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6 col-lg-12 col-xl-6">
                                                            <div class="form-group">
                                                                <label for="preferredname" class="form-label">Preferred
                                                                    Name</label>
                                                                <input type="text" class="form-control"
                                                                    id="preferredname">
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6 col-lg-12 col-xl-6">
                                                            <div class="form-group">
                                                                <label for="maidenName" class="form-label">Maiden
                                                                    Name</label>
                                                                <input type="text" class="form-control"
                                                                    id="maidenName">
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6 col-lg-12 col-xl-6">
                                                            <div class="form-group">
                                                                <label for="pronouns" class="form-label">Pronouns</label>
                                                                <input type="text" class="form-control"
                                                                    id="pronouns">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <hr class="divider">
                                                {{-- Affiliation --}}
                                                <div class="pt-3">
                                                    <h5 class="heading">Affiliation</h5>
                                                    <div class="row">
                                                        <div class="col-sm-6 col-lg-12 col-xl-6">
                                                            <div class="form-group">
                                                                <label for="company" class="form-label">Company</label>
                                                                <input type="text" class="form-control"
                                                                    id="company">
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6 col-lg-12 col-xl-6">
                                                            <div class="form-group">
                                                                <label for="department"
                                                                    class="form-label">Department</label>
                                                                <input type="text" class="form-control"
                                                                    id="department">
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6 col-lg-12 col-xl-6">
                                                            <div class="form-group">
                                                                <label for="pronouns" class="form-label">Title</label>
                                                                <textarea name="pronouns" id="pronouns" cols="30" rows="3" class="form-control"></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6 col-lg-12 col-xl-6">
                                                            <div class="form-group">
                                                                <label for="pronouns" class="form-label">Headline</label>
                                                                <textarea name="pronouns" id="pronouns" cols="30" rows="3" class="form-control"></textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Social --}}
                                        <div class="tab-pane fade" id="nav-social" role="tabpanel"
                                            aria-labelledby="nav-social-tab">
                                            <div class="p-4">
                                                <div class="row">
                                                    <div class="col-md-6 col-lg-12 col-xl-6 mb-3">
                                                        <div class="additional_fields">
                                                            <div class="mb-3">
                                                                <div class="title">
                                                                    Additional Fields
                                                                    <span class="tooltip_custom" data-toggle="tooltip"
                                                                        data-placement="top" title=""
                                                                        data-original-title="You can edit and sort these field">
                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                            width="16" height="16"
                                                                            viewBox="0 0 24 24" fill="none"
                                                                            stroke="#909090" stroke-width="2"
                                                                            stroke-linecap="round" stroke-linejoin="round"
                                                                            class="lucide lucide-info">
                                                                            <circle cx="12" cy="12" r="10">
                                                                            </circle>
                                                                            <path d="M12 16v-4"></path>
                                                                            <path d="M12 8h.01"></path>
                                                                        </svg>
                                                                    </span>
                                                                </div>
                                                            </div>

                                                            {{-- add social  field --}}
                                                            <div
                                                                class="add_social_field mb-3 bg-white border-light p-3 shadow-sm">
                                                                <div
                                                                    class="d-flex align-items-center justify-content-between mb-3">
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="sort_bar mr-3">
                                                                            <img src="{{ asset('assets/images/icons/sort.svg') }}"
                                                                                alt="Sort">
                                                                        </div>
                                                                        <div class="social_name">
                                                                            Facebook
                                                                        </div>
                                                                    </div>
                                                                    <div class="close">
                                                                        <button type="button"
                                                                            class="remove border-0 bg-transparent"
                                                                            id="remove_facebook">
                                                                            <img src="{{ asset('assets/images/icons/close.svg') }}"
                                                                                alt="Remove">
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                                <div class="input-form">
                                                                    <div class="form-group">
                                                                        <div class="input-group">
                                                                            <span
                                                                                class="input-group-text bg-white border-right-0">
                                                                                <i class="fab fa-facebook"></i>
                                                                            </span>
                                                                            <input type="text" name="facebook"
                                                                                id="facebook" class="form-control"
                                                                                placeholder="facebook.com/taponlink.com">
                                                                        </div>
                                                                    </div>
                                                                    <div class="form-group m-0">
                                                                        <div class="input-group">
                                                                            <span
                                                                                class="input-group-text bg-white border-right-0"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="This is the text that apppers ont the card">
                                                                                <img src="{{ asset('assets/images/icons/info.svg') }}"
                                                                                    alt="info">
                                                                            </span>
                                                                            <input type="text" name="facebook_test"
                                                                                id="facebook_test" class="form-control"
                                                                                placeholder="Display Text">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div
                                                                class="add_social_field mb-3 bg-white border-light p-3 shadow-sm">
                                                                <div
                                                                    class="d-flex align-items-center justify-content-between mb-3">
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="sort_bar mr-3">
                                                                            <img src="{{ asset('assets/images/icons/sort.svg') }}"
                                                                                alt="Sort">
                                                                        </div>
                                                                        <div class="social_name">
                                                                            Whatsapp
                                                                        </div>
                                                                    </div>
                                                                    <div class="close">
                                                                        <button type="button"
                                                                            class="remove border-0 bg-transparent"
                                                                            id="remove_whatsapp">
                                                                            <img src="{{ asset('assets/images/icons/close.svg') }}"
                                                                                alt="Remove">
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                                <div class="input-form">
                                                                    <div class="form-group">
                                                                        <div class="input-group">
                                                                            <span
                                                                                class="input-group-text bg-white border-right-0">
                                                                                <i class="fab fa-whatsapp"></i>
                                                                            </span>
                                                                            <input type="text" name="whatsapp"
                                                                                id="whatsapp" class="form-control"
                                                                                placeholder="whatsapp.com/taponlink.com">
                                                                        </div>
                                                                    </div>
                                                                    <div class="form-group m-0">
                                                                        <div class="input-group">
                                                                            <span
                                                                                class="input-group-text bg-white border-right-0"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="This is the text that apppers ont the card">
                                                                                <img src="{{ asset('assets/images/icons/info.svg') }}"
                                                                                    alt="info">
                                                                            </span>
                                                                            <input type="text" name="whatsapp_test"
                                                                                id="whatsapp_test" class="form-control"
                                                                                placeholder="Display Text">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 col-lg-12 col-xl-6">
                                                        <div class="social_lists">
                                                            <div class="mb-3">
                                                                <h4 class="heading">social</h4>
                                                                <div class="input-group">
                                                                    <input type="text" name="social" id="social"
                                                                        class="form-control" placeholder="Search">
                                                                </div>
                                                            </div>
                                                            {{-- most popular --}}
                                                            <div class="mb-3">
                                                                <div class="social_wrap">
                                                                    <h6 class="mb-2">Most Popular</h6>
                                                                    <ul>
                                                                        <li>
                                                                            <button type="button" class="btn btn-social">
                                                                                <i class="fas fa-globe"></i>
                                                                                <span>Website</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button" class="btn btn-social">
                                                                                <i class="fas fa-link"></i>
                                                                                <span>Link</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button" class="btn btn-social">
                                                                                <i class="fab fa-instagram"></i>
                                                                                <span>Instagram</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button" class="btn btn-social">
                                                                                <i class="fas fa-envelope"></i>
                                                                                <span>Email</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button" class="btn btn-social">
                                                                                <i class="fab fa-linkedin"></i>
                                                                                <span>LinkedIn</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button" class="btn btn-social">
                                                                                <i class="fab fa-facebook"></i>
                                                                                <span>Facebook</span>
                                                                            </button>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>

                                                            {{-- social --}}
                                                            <div class="mb-3">
                                                                <div class="social_wrap">
                                                                    <h6 class="mb-2">Social</h6>
                                                                    <ul>
                                                                        <li>
                                                                            <button type="button" class="btn btn-social">
                                                                                <i class="fab fa-x"></i>
                                                                                <span>X.com</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button" class="btn btn-social">
                                                                                <i class="fab fa-facebook"></i>
                                                                                <span>Facebook</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button" class="btn btn-social">
                                                                                <i class="fab fa-instagram"></i>
                                                                                <span>Instagram</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button" class="btn btn-social">
                                                                                <i class="fab fa-snapchat-ghost"></i>
                                                                                <span>Snapchat</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button" class="btn btn-social">
                                                                                <i class="fab fa-linkedin"></i>
                                                                                <span>Linkedin</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button" class="btn btn-social">
                                                                                <i class="fab fa-pinterest"></i>
                                                                                <span>Pinterest</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button" class="btn btn-social">
                                                                                <i class="fab fa-tiktok"></i>
                                                                                <span>TikTok</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button" class="btn btn-social">
                                                                                <i class="fab fa-xing"></i>
                                                                                <span>Xing</span>
                                                                            </button>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>

                                                            {{-- Communication --}}
                                                            <div class="mb-3">
                                                                <div class="social_wrap">
                                                                    <h6 class="mb-2">Communication</h6>
                                                                    <ul>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-communication">
                                                                                <i class="fab fa-whatsapp"></i>
                                                                                <span>WhatsApp</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-communication">
                                                                                <i class="fab fa-telegram-plane"></i>
                                                                                <span>Telegram</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-communication">
                                                                                <i class="fab fa-discord"></i>
                                                                                <span>Discord</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-communication">
                                                                                <i class="fab fa-weixin"></i>
                                                                                <span>WeChat</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-communication">
                                                                                <i class="fab fa-line"></i>
                                                                                <span>Line</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-communication">
                                                                                <i
                                                                                    class="fa-brands fa-signal-messenger"></i>
                                                                                <span>Signal</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-communication">
                                                                                <i class="fas fa-envelope"></i>
                                                                                <span>Email</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-communication">
                                                                                <i class="fas fa-phone"></i>
                                                                                <span>Phone</span>
                                                                            </button>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>

                                                            {{-- Conferencing --}}
                                                            <div class="mb-3">
                                                                <div class="social_wrap">
                                                                    <h6 class="mb-2">Conferencing</h6>
                                                                    <ul>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-conferencing">
                                                                                <i class="fa-solid fa-video"></i>
                                                                                <span>Zoom</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-conferencing">
                                                                                <i class="fa-solid fa-people-group"></i>
                                                                                <span>Teams</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-conferencing">
                                                                                <i class="fa-regular fa-handshake"></i>
                                                                                <span>Meet</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-conferencing">
                                                                                <i class="fab fa-skype"></i>
                                                                                <span>Skype</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-conferencing">
                                                                                <i class="fa-brands fa-skype"></i>
                                                                                <span>Webex</span>
                                                                            </button>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>

                                                            {{-- Payment --}}
                                                            <div class="mb-3">
                                                                <div class="social_wrap">
                                                                    <h6 class="mb-2">Payment</h6>
                                                                    <ul>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-payment">
                                                                                <i class="fa-brands fa-vimeo-v"></i>
                                                                                <span>Venmo</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-payment">
                                                                                <i class="fab fa-cc-paypal"></i>
                                                                                <span>PayPal</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-payment">
                                                                                <i class="fab fa-cc-apple-pay"></i>
                                                                                <span>Cash App</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-payment">
                                                                                <i class="fa-solid fa-z"></i>
                                                                                <span>Zelle</span>
                                                                            </button>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>


                                                            {{-- Video --}}
                                                            <div class="mb-3">
                                                                <div class="social_wrap">
                                                                    <h6 class="mb-2">Video</h6>
                                                                    <ul>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-conferencing">
                                                                                <i class="fab fa-youtube"></i>
                                                                                <span>YouTube</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-conferencing">
                                                                                <i class="fab fa-vimeo-v"></i>
                                                                                <span>Vimeo</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-conferencing">
                                                                                <i class="fab fa-tiktok"></i>
                                                                                <span>TikTok</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-conferencing">
                                                                                <i class="fab fa-twitch"></i>
                                                                                <span>Twitch</span>
                                                                            </button>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>

                                                            {{-- Music --}}
                                                            <div class="mb-3">
                                                                <div class="social_wrap">
                                                                    <h6 class="mb-2">Music</h6>
                                                                    <ul>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-conferencing">
                                                                                <i class="fab fa-spotify"></i>
                                                                                <span>Spotify</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-conferencing">
                                                                                <i class="fab fa-apple"></i>
                                                                                <span>Apple Music</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-conferencing">
                                                                                <i class="fab fa-soundcloud"></i>
                                                                                <span>SoundCloud</span>
                                                                            </button>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>

                                                            {{-- Design --}}
                                                            <div class="mb-3">
                                                                <div class="social_wrap">
                                                                    <h6 class="mb-2">Design</h6>
                                                                    <ul>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-conferencing">
                                                                                <i class="fab fa-behance"></i>
                                                                                <span>Behance</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-conferencing">
                                                                                <i class="fab fa-dribbble"></i>
                                                                                <span>Dribbble</span>
                                                                            </button>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>

                                                            {{-- Gaming --}}
                                                            <div class="mb-3">
                                                                <div class="social_wrap">
                                                                    <h6 class="mb-2">Gaming</h6>
                                                                    <ul>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-conferencing">
                                                                                <i class="fab fa-playstation"></i>
                                                                                <span>PSN</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-conferencing">
                                                                                <i class="fab fa-xbox"></i>
                                                                                <span>Xbox Live</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-conferencing">
                                                                                <i class="fa-solid fa-gamepad"></i>
                                                                                <span>Nintendo</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-conferencing">
                                                                                <i class="fab fa-twitch"></i>
                                                                                <span>Twitch</span>
                                                                            </button>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>

                                                            {{-- others --}}
                                                            <div class="mb-3">
                                                                <div class="social_wrap">
                                                                    <h6 class="mb-2">Other</h6>
                                                                    <ul>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-conferencing">
                                                                                <i class="fas fa-globe"></i>
                                                                                <span>Website</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-conferencing">
                                                                                <i class="fas fa-link"></i>
                                                                                <span>Link</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-conferencing">
                                                                                <i class="fab fa-github"></i>
                                                                                <span>GitHub</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-conferencing">
                                                                                <i class="fas fa-calendar-alt"></i>
                                                                                <span>Calendly</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-conferencing">
                                                                                <i class="fas fa-file-pdf"></i>
                                                                                <span>PDF</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-conferencing">
                                                                                <i class="fab fa-patreon"></i>
                                                                                <span>Patreon</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-conferencing">
                                                                                <i class="fas fa-calendar-check"></i>
                                                                                <span>Bookings</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-conferencing">
                                                                                <i class="fas fa-sticky-note"></i>
                                                                                <span>Note</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-conferencing">
                                                                                <i class="fab fa-yelp"></i>
                                                                                <span>Yelp</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-conferencing">
                                                                                <i class="fas fa-map-marker-alt"></i>
                                                                                <span>Address</span>
                                                                            </button>
                                                                        </li>
                                                                        <li>
                                                                            <button type="button"
                                                                                class="btn btn-conferencing">
                                                                                <i class="fas fa-calendar-day"></i>
                                                                                <span>Important Date</span>
                                                                            </button>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Advance --}}
                                        <div class="tab-pane fade" id="nav-advance" role="tabpanel"
                                            aria-labelledby="nav-advance-tab">
                                            <div class="p-4">
                                                Advance
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- save button --}}
                            <div class="card_fixed_btn bg-white p-3 justify-content-end d-flex">
                                <button type="button" class="btn btn-light mr-4">Cancel</button>
                                <button type="submit" class="btn btn-primary">Save</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        // tooltip
        $(function() {
            $('[data-toggle="tooltip"]').tooltip()
        })

        $(document).ready(function() {
            // hide base color
            $('#collapseExample').on('show.bs.collapse', function() {
                $('.color_lists input[name="color"]').prop('checked', false);
            });

            $('.color_lists input[name="color"]').on('change', function() {
                $('#collapseExample').collapse('hide');
            });

            // onchange show color code
            $('.base_colors input[type="color"]').on('input', function() {
                $(this).closest('.input-group').find('input[type="text"]').val($(this).val());
            });



        });
    </script>
@endpush
