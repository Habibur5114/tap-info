@php
    // Access the card shapes from the configuration file
    $cardShapes = config()->get('static_array.card_shape');
    // dd($cardShapes);
    $shapeKeys = array_keys($cardShapes); // Get the keys for looping
    $selectedCardShape = session('card.card_shape', '1');
    $cardInfo = session('card_info');
@endphp

<div class="card_infomation">
    {{-- name field --}}
    <div class="form-group mb-2 pb-2">
        <label for="name" class="form-label w-100">
            {{__('main.name')}}
            <span class="tooltip_custom" data-toggle="tooltip" data-placement="top"
                title="This field does not appear on the card.">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="#909090" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="lucide lucide-info">
                    <circle cx="12" cy="12" r="10" />
                    <path d="M12 16v-4" />
                    <path d="M12 8h.01" />
                </svg>
            </span>
        </label>
        <div class="row">
            <div class="col-xl-6">
                <input type="text" name="name" id="name" value="{{ session('card.card_name', old('name')) }}" class="form-control" required>
            </div>
        </div>
    </div>
    <hr class="divider">

    {{-- Design  --}}
    <div class="pt-3 pb-3">
        <h5 class="heading">{{__('main.design')}}</h5>
        <div class="card_shape d-inline pb-3">
            @foreach ($cardShapes as $key => $shape)
            <div class="form-check d-inline p-0 m-0">
                <input class="form-check-input" type="radio" name="card_shape" id="{{ $shape }}" value="{{ $key }}" {{ $selectedCardShape == $key ? 'checked' : '' }}>
                <label class="form-check-label" for="{{ $shape }}">
                    @switch($shape)
                        @case('modern')
                            <div class="premium_badge">
                                <img src="{{ asset('assets/images/icons/premium-badge.svg') }}" alt="Premium Badge">
                            </div>
                        @break
                        @case('sleek')
                            <div class="premium_badge">
                                <img src="{{ asset('assets/images/icons/premium-badge.svg') }}" alt="Premium Badge">
                            </div>
                        @break
                    @endswitch
                    <div class="shape_icon">
                        @switch($shape)
                            @case('classic')
                                <!-- Classic SVG Icon -->
                                <svg viewBox="0 0 72 72" focusable="false" class="chakra-icon chakra-icon css-n9imhz">
                                    <g clip-path="url(#clip0_1931_53838)">
                                        <path d="M0 -24H72V54H0V-24Z" fill="currentColor"></path>
                                        <path d="M72 72.5V39.18C44.16 29.9533 29.568 63.3176 0 41.7337V72.5H72Z" fill="white">
                                        </path>
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_1931_53838">
                                            <rect fill="white" height="72" rx="16" width="72"></rect>
                                        </clipPath>
                                    </defs>
                                </svg>
                                @break

                            @case('modern')
                                <!-- Modern SVG Icon -->
                                <svg viewBox="0 0 72 72" focusable="false" class="chakra-icon chakra-icon css-n9imhz">
                                    <g clip-path="url(#clip0_805_62524)">
                                        <rect fill="white" height="72" rx="16" width="72"></rect>
                                        <g clip-path="url(#clip1_805_62524)">
                                            <path d="M0 -16.875H72V30.3333L0 55.637V-16.875Z" fill="url(#paint0_linear_805_62524)"></path>
                                            <circle cx="53" cy="27.125" fill="#EDF2F7" r="14"></circle>
                                        </g>
                                    </g>
                                    <defs>
                                        <linearGradient gradientUnits="userSpaceOnUse" id="paint0_linear_805_62524" x1="36" x2="36" y1="-16.875" y2="55.637">
                                            <stop offset="0" stop-color="currentColor"></stop>
                                            <stop offset="0.75" stop-color="currentColor" stop-opacity="0.75"></stop>
                                        </linearGradient>
                                        <clipPath id="clip0_805_62524">
                                            <rect fill="white" height="72" rx="16" width="72"></rect>
                                        </clipPath>
                                        <clipPath id="clip1_805_62524">
                                            <rect fill="white" height="72.576" transform="translate(0 -16.875)" width="72"></rect>
                                        </clipPath>
                                    </defs>
                                </svg>
                                @break

                            @case('sleek')
                                <!-- Sleek SVG Icon -->
                                <svg viewBox="0 0 72 72" focusable="false" class="chakra-icon chakra-icon css-n9imhz">
                                    <g clip-path="url(#a)">
                                        <rect fill="#F5F5F5" height="72" rx="16" width="72"></rect>
                                        <circle cx="36" cy="-6.75" fill="currentColor" r="59.625"></circle>
                                        <path d="M15.75 42.75h41.625v13.5H15.75z" fill="#fff"></path>
                                    </g>
                                    <defs>
                                        <clipPath id="a">
                                            <rect fill="#fff" height="72" rx="16" width="72"></rect>
                                        </clipPath>
                                    </defs>
                                </svg>
                                @break
                        @endswitch
                    </div>
                    <span>{{ ucfirst($shape) }}</span>  <!-- Capitalize the key for display -->
                </label>
            </div>
        @endforeach
            {{-- <div class="form-check d-inline p-0 m-0">
                <input class="form-check-input" type="radio" name="card_shape" id="classic" value="classic" checked>
                <label class="form-check-label" for="classic">
                    <div class="shape_icon">
                        <svg viewBox="0 0 72 72" focusable="false" class="chakra-icon chakra-icon css-n9imhz">
                            <g clip-path="url(#clip0_1931_53838)">
                                <path d="M0 -24H72V54H0V-24Z" fill="currentColor"></path>
                                <path d="M72 72.5V39.18C44.16 29.9533 29.568 63.3176 0 41.7337V72.5H72Z" fill="white">
                                </path>
                            </g>
                            <defs>
                                <clipPath id="clip0_1931_53838">
                                    <rect fill="white" height="72" rx="16" width="72"></rect>
                                </clipPath>
                            </defs>
                        </svg>
                    </div>
                    <span>Classic</span>
                </label>
            </div>
            <div class="form-check d-inline p-0">
                <input class="form-check-input" type="radio" name="card_shape" id="modern" value="Modern">
                <label class="form-check-label" for="modern" data-toggle="tooltip" data-placement="top"
                    title="Available with Taponlink Professional">
                    <div class="premium_badge">
                        <img src="{{ asset('assets/images/icons/premium-badge.svg') }}" alt="Premium Badge">
                    </div>
                    <div class="shape_icon">
                        <svg viewBox="0 0 72 72" focusable="false" class="chakra-icon chakra-icon css-n9imhz">
                            <g clip-path="url(#clip0_805_62524)">
                                <rect fill="white" height="72" rx="16" width="72"></rect>
                                <g clip-path="url(#clip1_805_62524)">
                                    <path d="M0 -16.875H72V30.3333L0 55.637V-16.875Z"
                                        fill="url(#paint0_linear_805_62524)">
                                    </path>
                                    <circle cx="53" cy="27.125" fill="#EDF2F7" r="14"></circle>
                                </g>
                            </g>
                            <defs>
                                <linearGradient gradientUnits="userSpaceOnUse" id="paint0_linear_805_62524"
                                    x1="36" x2="36" y1="-16.875" y2="55.637">
                                    <stop offset="0" stop-color="currentColor"></stop>
                                    <stop offset="0.75" stop-color="currentColor" stop-opacity="0.75"></stop>
                                </linearGradient>
                                <clipPath id="clip0_805_62524">
                                    <rect fill="white" height="72" rx="16" width="72"></rect>
                                </clipPath>
                                <clipPath id="clip1_805_62524">
                                    <rect fill="white" height="72.576" transform="translate(0 -16.875)"
                                        width="72"></rect>
                                </clipPath>
                            </defs>
                        </svg>
                    </div>
                    <span>Modern</span>
                </label>
            </div>
            <div class="form-check d-inline p-0">
                <input class="form-check-input" type="radio" name="card_shape" value="sleek" id="sleek">
                <label class="form-check-label" for="sleek" data-toggle="tooltip" data-placement="top"
                    title="Available with Taponlink Professional">
                    <div class="premium_badge">
                        <img src="{{ asset('assets/images/icons/premium-badge.svg') }}" alt="Premium Badge">
                    </div>
                    <div class="shape_icon">
                        <svg viewBox="0 0 72 72" focusable="false" class="chakra-icon chakra-icon css-n9imhz">
                            <g clip-path="url(#a)">
                                <rect fill="#F5F5F5" height="72" rx="16" width="72"></rect>
                                <circle cx="36" cy="-6.75" fill="currentColor" r="59.625"></circle>
                                <path d="M15.75 42.75h41.625v13.5H15.75z" fill="#fff"></path>
                            </g>
                            <defs>
                                <clipPath id="a">
                                    <rect fill="#fff" height="72" rx="16" width="72"></rect>
                                </clipPath>
                            </defs>
                        </svg>
                    </div>
                    <span>Sleek</span>
                </label>
            </div> --}}
        </div>
    </div>

    <hr class="divider">
    {{-- profile and cover photo --}}
    <div class="pt-3">
        <h5 class="heading">{{__('main.add_images')}}</h5>
        <div class="input_file">
            <div class="form-group position-relative">
                <div class="close_img" style="display: none">
                    <button type="button" class="border-0 bg-transparent">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                        fill="#ffffff" stroke="#ddd" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="lucide lucide-circle-x">
                        <circle cx="12" cy="12" r="10" />
                        <path d="m15 9-6 6" />
                        <path d="m9 9 6 6" />
                    </svg>
                    </button>
                </div>
                <label class="custom_file text-center m-0 position-relative overflow-hidden" for="profile_image">
                    <div class="">
                        <img src="{{ session('card.profile_image') ? asset(session('card.profile_image')) : asset('assets/images/icons/plus.svg') }}"
                                alt="Profile Picture" id="avatar">
                        <span>{{__('main.profile_picture')}}</span>
                    </div>
                </label>
                <input type="file" name="profile_image" class="form-control" id="input" style="display: none;" accept="image/*">
            </div>
            <div class="form-group position-relative">
                <div class="close_img" style="display: none">
                    <button type="button" class="border-0 bg-transparent">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="#ffffff" stroke="#ddd" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-circle-x">
                            <circle cx="12" cy="12" r="10" />
                            <path d="m15 9-6 6" />
                            <path d="m9 9 6 6" />
                        </svg>
                    </button>
                </div>
                <label class="custom_file text-center m-0 position-relative overflow-hidden" for="cover_photo">
                    <div class="">
                        <img src="{{ session('card.cover_photo') ? asset(session('card.cover_photo')) : asset('assets/images/icons/plus.svg') }}" alt="cover photo" id="avatar2">
                    </div>
                    <span>{{__('main.cover_photo')}}</span>
                </label>
                <input type="file" name="cover_photo" class="form-control" id="cover_photo" style="display: none;" accept="image/*">
            </div>
        </div>
    </div>
    <hr class="divider">
    {{-- color --}}
    <div class="color pt-3 mb-3">
        <div class="form-group">
            <h5 class="heading">{{__('main.color')}}</h5>
            <div class="d-sm-flex align-items-center align-items-center">
                <div class="mb-2 mb-sm-0 mr-0 mr-sm-2">
                    <div class="color_lists d-inline align-items-center">
                        <div class="form-check d-inline">
                            <div class="premium_badge" data-toggle="tooltip" data-placement="top"
                                title="Available  with taponlink professional">
                                <img src="{{ asset('assets/images/icons/premium-badge.svg') }}" alt="Premium Badge">
                            </div>
                            <button class="custom_color border-0 rounded-pill" type="button" data-toggle="collapse"
                                data-target="#collapseExample" aria-expanded="false" aria-controls="collapseExample">
                            </button>
                        </div>
                    </div>
                </div>
                <div class="color_lists d-inline align-items-center">
                    <div class="form-check d-inline">
                        <input class="form-check-input" type="radio" name="color" id="color_1"
                            value="#8f60DE" {{isset($selectedColor) && $selectedColor == '#8f60DE' ? 'checked' : ''}} {{$selectedColor == Null ? 'checked' : ''}}>
                        <label class="form-check-label color_1" for="color_1"></label>
                    </div>
                    <div class="form-check d-inline">
                        <input class="form-check-input" type="radio" name="color" id="color_2"
                            value="#3A59AE" {{isset($selectedColor) && $selectedColor == '#3A59AE' ? 'checked' : ''}}>
                        <label class="form-check-label color_2" for="color_2"></label>
                    </div>
                    <div class="form-check d-inline">
                        <input class="form-check-input" type="radio" name="color" id="color_3"
                            value="#628AF8" {{isset($selectedColor) && $selectedColor == '#628AF8' ? 'checked' : ''}}>
                        <label class="form-check-label color_3" for="color_3"></label>
                    </div>
                    <div class="form-check d-inline">
                        <input class="form-check-input" type="radio" name="color" id="color_4"
                            value="#6DD3C7" {{isset($selectedColor) && $selectedColor == '#6DD3C7' ? 'checked' : ''}}>
                        <label class="form-check-label color_4" for="color_4"></label>
                    </div>
                    <div class="form-check d-inline">
                        <input class="form-check-input" type="radio" name="color" id="color_5"
                            value="#3BB55D" {{isset($selectedColor) && $selectedColor == '#3BB55D' ? 'checked' : ''}}>
                        <label class="form-check-label color_5" for="color_5"></label>
                    </div>
                    <div class="form-check d-inline">
                        <input class="form-check-input" type="radio" name="color" id="color_6"
                            value="#FFC631" {{isset($selectedColor) && $selectedColor == '#FFC631' ? 'checked' : ''}}>
                        <label class="form-check-label color_6" for="color_6"></label>
                    </div>
                    <div class="form-check d-inline">
                        <input class="form-check-input" type="radio" name="color" id="color_7"
                            value="#FF8C39" {{isset($selectedColor) && $selectedColor == '#FF8C39' ? 'checked' : ''}}>
                        <label class="form-check-label color_7" for="color_7"></label>
                    </div>
                    <div class="form-check d-inline">
                        <input class="form-check-input" type="radio" name="color" id="color_8"
                            value="#EA3A2E" {{isset($selectedColor) && $selectedColor == '#EA3A2E' ? 'checked' : ''}}>
                        <label class="form-check-label color_8" for="color_8"></label>
                    </div>
                    <div class="form-check d-inline">
                        <input class="form-check-input" type="radio" name="color" id="color_9"
                            value="#EE85DD" {{isset($selectedColor) && $selectedColor == '#EE85DD' ? 'checked' : ''}}>
                        <label class="form-check-label color_9" for="color_9"></label>
                    </div>
                    <div class="form-check d-inline">
                        <input class="form-check-input" type="radio" name="color" id="color_10"
                            value="#4A4A4A" {{isset($selectedColor) && $selectedColor == '#4A4A4A' ? 'checked' : ''}}>
                        <label class="form-check-label color_10" for="color_10"></label>
                    </div>
                </div>

            </div>

            <div class="collapse base_colors" id="collapseExample">
                <div class="row pt-3">
                    <div class="col-sm-6 col-xl-3">
                        <label for="" class="form-label">
                            {{__('main.primary_color')}}
                            <span class="tooltip_custom" data-toggle="tooltip" data-placement="top"
                                title="Card design, field icons, hashtags, @mentions">
                                <img src="{{ asset('assets/images/icons/info.svg') }}" alt="info">
                            </span>
                        </label>
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <input type="color" name="primary_color" class="input-group-text p-0"
                                    value="">
                            </div>
                            <input type="text" class="form-control" readonly id="colors" value="#fafafa">
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="form-group">
                            <label for="" class="form-label">
                                {{__('main.primary_accent')}}
                                <span class="tooltip_custom" data-toggle="tooltip" data-placement="top"
                                    title="Symbols inside icons">
                                    <img src="{{ asset('assets/images/icons/info.svg') }}" alt="info">
                                </span>
                            </label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <input type="color" name="primary_accent" class="input-group-text p-0"
                                        value="#ffffff">
                                </div>
                                <input type="text" class="form-control" readonly id="colors" value="#ffffff">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6 col-xl-3">
                        <label for="" class="form-label">
                            {{__('main.secondary_color')}}
                            <span class="tooltip_custom" data-toggle="tooltip" data-placement="top"
                                title="Button Backgrounds">
                                <img src="{{ asset('assets/images/icons/info.svg') }}" alt="info">
                            </span>
                        </label>
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <input type="color" name="secondary_color" class="input-group-text p-0"
                                    value="">
                            </div>
                            <input type="text" class="form-control" readonly id="colors" value="#fafafa">
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="form-group">
                            <label for="" class="form-label">
                                {{__('main.secondary_accent')}}
                                <span class="tooltip_custom" data-toggle="tooltip" data-placement="top"
                                    title="Button Text">
                                    <img src="{{ asset('assets/images/icons/info.svg') }}" alt="info">
                                </span>
                            </label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <input type="color" name="secondary_accent" class="input-group-text p-0"
                                        value="#ffffff">
                                </div>
                                <input type="text" class="form-control" readonly id="colors" value="#ffffff">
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
        <h5 class="heading">{{__('main.personal')}}</h5>
        <div class="row">
            <div class="col-sm-6 col-lg-12 col-xl-6">
                <div class="form-group">
                    <label for="prefix" class="form-label">{{__('main.prefix')}}</label>
                    <input type="text" class="form-control" id="prefix" name="prefix" value="{{ session('card_info.prefix', old('prefix')) }}">
                </div>
            </div>
            <div class="col-sm-6 col-lg-12 col-xl-6">
                <div class="form-group">
                    <label for="firstname" class="form-label">{{__('main.first_name')}} <span>*</span> </label>
                    <input type="text" class="form-control" id="firstname" name="firstname" value="{{ session('card_info.first_name', old('first_name')) }}" required>
                </div>
            </div>
            <div class="col-sm-6 col-lg-12 col-xl-6">
                <div class="form-group">
                    <label for="middlename" class="form-label">{{__('main.middle_name')}}</label>
                    <input type="text" class="form-control" id="middlename" name="middlename" value="{{ session('card_info.middle_name', old('middle_name')) }}">
                </div>
            </div>
            <div class="col-sm-6 col-lg-12 col-xl-6">
                <div class="form-group">
                    <label for="lastname" class="form-label">{{__('main.last_name')}}</label>
                    <input type="text" class="form-control" id="lastname" name="lastname" value="{{ session('card_info.last_name', old('last_name')) }}">
                </div>
            </div>
            <div class="col-sm-6 col-lg-12 col-xl-6">
                <div class="form-group">
                    <label for="suffix" class="form-label">{{__('main.suffix')}}</label>
                    <input type="text" class="form-control" id="suffix" name="suffix"  value="{{ session('card_info.suffix', old('suffix')) }}">
                </div>
            </div>
            <div class="col-sm-6 col-lg-12 col-xl-6">
                <div class="form-group">
                    <label for="accreditations" class="form-label">{{__('main.accreditations')}}</label>
                    <input type="text" class="form-control" id="accreditations" name="accreditations" value="{{ session('card_info.accreditations', old('accreditations')) }}">
                </div>
            </div>
            <div class="col-sm-6 col-lg-12 col-xl-6">
                <div class="form-group">
                    <label for="preferredname" class="form-label">{{__('main.preferred_name')}}</label>
                    <input type="text" class="form-control" id="preferredname" name="preferredname" value="{{ session('card_info.preferred_name', old('preferred_name')) }}">
                </div>
            </div>
            <div class="col-sm-6 col-lg-12 col-xl-6">
                <div class="form-group">
                    <label for="maidenName" class="form-label">{{__('main.maiden_name')}}</label>
                    <input type="text" class="form-control" id="maidenName" name="maidenName" value="{{ session('card_info.maiden_name', old('maiden_name')) }}">
                </div>
            </div>
            <div class="col-sm-6 col-lg-12 col-xl-6">
                <div class="form-group">
                    <label for="pronouns" class="form-label">{{__('main.pronouns')}}</label>
                    <input type="text" class="form-control" id="pronouns" name="pronouns" value="{{ session('card_info.pronouns', old('pronouns')) }}">
                </div>
            </div>
        </div>
    </div>
    <hr class="divider">
    {{-- Affiliation --}}
    <div class="pt-3">
        <h5 class="heading">{{__('main.affiliation')}}</h5>
        <div class="row">
            <div class="col-sm-6 col-lg-12 col-xl-6">
                <div class="form-group">
                    <label for="company" class="form-label">{{__('main.company')}}</label>
                    <input type="text" class="form-control" id="company" name="company" value="{{ session('card_info.company', old('company')) }}">
                </div>
            </div>
            <div class="col-sm-6 col-lg-12 col-xl-6">
                <div class="form-group">
                    <label for="department" class="form-label">{{__('main.department')}}</label>
                    <input type="text" class="form-control" id="department" name="department" value="{{ session('card_info.department', old('department')) }}">
                </div>
            </div>
            <div class="col-sm-6 col-lg-12 col-xl-6">
                <div class="form-group">
                    <label for="location" class="form-label">{{__('main.location')}}</label>
                    <input type="text" class="form-control" id="location" name="location" value="{{ session('card_info.location', old('location')) }}">
                </div>
            </div>
            <div class="col-sm-6 col-lg-12 col-xl-6">
                
            </div>
            <div class="col-sm-6 col-lg-12 col-xl-6">
                <div class="form-group">
                    <label for="title" class="form-label">{{__('main.title')}}</label>
                    <textarea name="title" id="title" cols="30" rows="3" class="form-control">{{ session('card_info.title', old('title')) }}</textarea>
                </div>
            </div>
            <div class="col-sm-6 col-lg-12 col-xl-6">
                <div class="form-group">
                    <label for="headline" class="form-label">{{__('main.headline')}}</label>
                    <textarea name="headline" id="headline" cols="30" rows="3" class="form-control">{{ session('card_info.headline', old('headline')) }}</textarea>
                </div>
            </div>
        </div>
    </div>
</div>
