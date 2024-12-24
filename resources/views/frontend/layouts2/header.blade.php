@php
    $lang_code = checkFrontLanguageSession() ?? geDefaultLanguage()->iso_code;
    $languages = getAllLanguageWithFullData();
    $selectedLanguage = $languages->firstWhere('iso_code', $lang_code);
    $feartures = DB::table('blogs')
        ->where('is_feature_post', '1')
        ->where('status', 1)
        ->orderBy('order_id', 'asc')
        ->get();
@endphp
<div class="header_section bg-white sticky-top py-2 py-xl-0">
    <div class="container">
        <nav class="navbar navbar-expand-lg p-0">
            <div class="container-fluid p-0">
                <a class="navbar-brand p-0" href="{{ route('home') }}">
                    <img src="{{ asset($setting->site_logo) }}" alt="{{ $setting->site_name }}">
                </a>
                <div class="d-block d-lg-none navbar_right">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="me-1 me-sm-3">
                            <a href="{{ route('frontend.showCart') }}" class="text-primary position-relative ps-3 pe-2 py-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shopping-cart"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>
                                <span
                                    class="cart-count bg-primary badge text-white position-absolute top-0 start-100 translate-middle text-dark notification {{ session('cart') && array_sum(array_column(session('cart'), 'quantity')) > 0 ? '' : 'd-none' }}">
                                    {{ session('cart') ? array_sum(array_column(session('cart'), 'quantity')) : 0 }}
                                </span>
                            </a>
                        </div>
                        <div class="dropdown me-1 me-lg-3">
                            <button class="nav-link py-3 bg-transparent border-0 dropdown-toggle" type="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <img class="flag" src="{{ asset($selectedLanguage->icon) }}"
                                    alt="{{ $selectedLanguage->name }}" height="20" width="20">
                                {{ getLanguageByKey($lang_code) }}
                                <i class="dropdown_icon fa-solid fa-angle-down"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end resource_menu">
                                <div class="dropdown_menu p-3 py-2">
                                    @foreach ($languages as $language)
                                        <li class="languageSelection mb-2 dropdown-item"
                                            data-prefix-value="{{ $language->iso_code }}">
                                            <img class="flag me-2" src="{{ asset($language->icon) }}"
                                                alt="{{ $language->name }}" height="20" width="20">
                                            <span style="cursor: pointer;">{{ $language->name }}</span>
                                        </li>
                                    @endforeach
                                </div>
                            </ul>
                        </div>
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                            data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                            aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>

                    </div>
                </div>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav navbar_left mb-3 mb-lg-0">
                        @if (request()->is('user/onboarding/*'))
                            <!-- When user is in the onboarding flow -->
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('home') }}">Home</a>
                            </li>
                        @else
                            <div class="dropdown">
                                <button class="nav-link bg-transparent border-0 dropdown-toggle" type="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    {{ __('main.Features') }}
                                    <i class="dropdown_icon fa-solid fa-angle-down"></i>
                                </button>
                                <ul class="dropdown-menu">
                                    <div class="dropdown_menu">
                                        <div class="bg-white p-4 w-auto p-lg-0">
                                            @if ($feartures && count($feartures) > 0)

                                                @foreach ($feartures as $frows)
                                                    <li>
                                                        <a class="dropdown-item"
                                                            href="{{ route('frontend.feature', ['slug' => $frows->slug]) }}">
                                                            {{ $frows->title }}
                                                        </a>
                                                    </li>
                                                @endforeach
                                            @else
                                                <h6 class="text-uppercase">
                                                    {{ __('main.You should give feature post from admin under blog') }}
                                                </h6>
                                            @endif

                                            {{-- <li>
                                                <a class="dropdown-item" href="{{route('frontend.email-signature')}}">
                                                    {{__('main.email_signature')}}
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="{{route('frontend.virtual-backgrounds')}}">
                                                    {{__('main.virtual_backgrounds')}}
                                                </a>
                                             </li>

                                            <li>
                                                <a class="dropdown-item" href="">
                                                    {{__('main.sharing_your_card')}}
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="{{route('frontend.business-contact-manager')}}">{{__('main.business_contact_manager')}}
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="{{route('frontend.business-card-scanner')}}">
                                                    {{__('main.business_card_scanner')}}
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="{{route('frontend.NFC-business-cards')}}">
                                                    {{__('main.nFC_business_cards')}}
                                                </a>
                                            </li> --}}
                                        </div>
                                    </div>
                                </ul>
                            </div>

                            {{-- <div class="dropdown">
                                <button class="nav-link bg-transparent border-0 dropdown-toggle" type="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    {{__('main.plans_for')}}
                                    <i class="dropdown_icon fa-solid fa-angle-down"></i>
                                </button>
                                <ul class="dropdown-menu">
                                    <div class="dropdown_menu">
                                        <div class="bg-white p-4 w-auto p-lg-0">
                                            <li><a class="dropdown-item" href="#">{{__('main.Individuals')}}</a></li>
                                            <li><a class="dropdown-item" href="#">{{__('main.Corporate')}}</a>
                                            </li>
                                        </div>
                                    </div>
                                </ul>
                            </div> --}}

                            <div class="dropdown">
                                <button class="nav-link bg-transparent border-0 dropdown-toggle" type="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    {{ __('main.Resources') }}
                                    <i class="dropdown_icon fa-solid fa-angle-down"></i>
                                </button>
                                <ul class="dropdown-menu resource_menu">
                                    <div class="dropdown_menu">
                                        <div class="bg-white p-4 w-auto p-lg-0">
                                            <h6 class="text-uppercase">{{ __('main.Learn') }}</h6>
                                            <li>
                                                <a class="dropdown-item" href="{{ route('frontend.blogs') }}">
                                                    {{ __('main.blog') }}
                                                </a>
                                            </li>
                                            <li><a class="dropdown-item"
                                                    href="{{ route('frontend.help.center') }}">{{ __('main.help_center') }}</a>
                                            </li>
                                            <li><a class="dropdown-item"
                                                    href="{{ route('frontend.security') }}">{{ __('main.Security') }}</a>
                                            </li>
                                            <li><a class="dropdown-item"
                                                    href="{{ route('frontend.privacy') }}">{{ __('main.Privacy') }}</a>
                                            </li>
                                            <li><a class="dropdown-item"
                                                    href="{{ route('frontend.faq') }}">{{ __('main.faq') }}</a> </li>
                                            <div class="border-bottom border-light-subtle py-2 mb-3"></div>
                                            <h6 class="text-uppercase">{{ __('main.company') }}</h6>
                                            <li><a class="dropdown-item"
                                                    href="{{ route('frontend.about') }}">{{ __('main.aboutus') }}</a>
                                            </li>
                                            <li><a class="dropdown-item"
                                                    href="{{ route('frontend.careers') }}">{{ __('main.Careers') }}</a>
                                            </li>
                                            <li><a class="dropdown-item"
                                                    href="{{ route('frontend.press') }}">{{ __('main.Press') }}</a>
                                            </li>
                                            <li><a class="dropdown-item"
                                                    href="{{ route('frontend.legal') }}">{{ __('main.Legal') }}</a>
                                            </li>
                                        </div>
                                    </div>
                                </ul>
                            </div>
                            <li class="nav-item">
                                <a class="nav-link"
                                    href="{{ route('frontend.pricing') }}">{{ __('main.pricing') }}</a>
                            </li>
                        @endif
                    </ul>
                    <ul
                        class="navbar-nav navbar_left ms-2 me-2 me-lg-0 ms-lg-auto navbar_right text-end d-lg-flex align-items-lg-center">
                        <div class="dropdown d-none d-lg-block">
                            <button class="nav-link bg-transparent border-0 dropdown-toggle" type="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <img class="flag" src="{{ asset($selectedLanguage->icon) }}"
                                    alt="{{ $selectedLanguage->name }}" height="20" width="20">
                                {{ getLanguageByKey($lang_code) }}
                                <i class="dropdown_icon fa-solid fa-angle-down"></i>
                            </button>
                            <ul class="dropdown-menu resource_menu p-3 py-2">
                                <div class="dropdown_menu">
                                    @foreach ($languages as $language)
                                        <li class="languageSelection m-2 dropdown-item"
                                            data-prefix-value="{{ $language->iso_code }}">
                                            <img class="flag me-2" src="{{ asset($language->icon) }}"
                                                alt="{{ $language->name }}" height="20" width="20">
                                            <span style="cursor: pointer;">{{ $language->name }}</span>
                                        </li>
                                    @endforeach
                                </div>
                            </ul>
                        </div>

                        {{-- <li class="nav-link me-0 me-lg-2 me-xl-3">
                            <div class="dropdown">
                                <a class="dropdown-toggle px-0 text-dark" href="#" role="button" id="dropdownMenuLink"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <img class="flag" src="{{ asset($selectedLanguage->icon) }}"
                                        alt="{{ $selectedLanguage->name }}" height="20" width="20">
                                    {{ getLanguageByKey($lang_code) }}
                                </a>
                                <ul class="dropdown-menu p-2" aria-labelledby="dropdownMenuLink">
                                    <div class="dropdown_menu">
                                    @foreach ($languages as $language)
                                    <li class="languageSelection m-2" data-prefix-value="{{ $language->iso_code }}">
                                        <img class="flag" src="{{ asset($language->icon) }}" alt="{{ $language->name }}" height="20" width="20">
                                        <span style="cursor: pointer;">{{ $language->name }}</span>
                                    </li>
                                    @endforeach
                                </div>
                                </ul>
                            </div>
                        </li> --}}

                        @if (request()->is('user/onboarding/*'))
                        <li class="nav-link me-0 me-lg-2 me-xl-3">
                            <a href="{{ route('logout') }}"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                class="btn btn-light login me-0 me-lg-2 me-xl-3">
                                {{ __('main.logout') }}
                            </a>

                            <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                class="d-none">
                                @csrf
                            </form>
                        </li>
                    @else
                        @guest
                            <li class="nav-item pb-4 pb-lg-0"> <a href="{{ route('login') }}"
                                    class="btn btn-light login me-0 me-lg-2 me-xl-3">{{ __('main.Log in') }}
                                </a> </li>
                        @endguest
                        <li class="nav-item pb-2 pb-lg-0">
                            @if (auth()->check())
                                <a href="{{ route('user.dashboard') }}" class="btn btn-primary"> <i
                                        class="fa fa-user"></i>
                                    {{ Auth::user()->name }}
                                    </i>
                                </a>
                            @else
                                <a href="{{ auth()->check() ? route('user.card.create') : route('register') }}"
                                    class="btn btn-primary">
                                    {{ __('main.Create_a_FREE_Card') }}
                                </a>
                            @endif
                        </li>

                        <li class="nav-item pb-4 mx-1 pb-lg-0 d-none d-lg-inline-block">
                            <a href="{{ route('frontend.showCart') }}" class="text-primary position-relative ps-3 pe-2 py-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shopping-cart"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>
                                <span
                                    class="cart-count bg-primary badge position-absolute text-white top-0 start-100 translate-middle text-dark notification {{ session('cart') && array_sum(array_column(session('cart'), 'quantity')) > 0 ? '' : 'd-none' }}">
                                    {{ session('cart') ? array_sum(array_column(session('cart'), 'quantity')) : 0 }}
                                </span>
                            </a>
                        </li>


                        @endif
                    </ul>
                </div>
            </div>
        </nav>
    </div>
</div>
