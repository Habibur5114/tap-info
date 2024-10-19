<div class="header_section bg-white sticky-top">
    <div class="container">
        <nav class="navbar navbar-expand-lg p-0">
            <div class="container-fluid p-0">
                <a class="navbar-brand" href="{{ route('home') }}">
                    <img src="{{ getSetting()->site_logo ? getSetting()->site_logo : asset('assets/front/images/logo.png ') }}" alt="Logo">
                </a>
                <div class="d-block d-lg-none">
                    <div class="d-flex align-items-center navbar_right">
                        <ul class="me-3">
                            <li class="nav-item me-0 me-lg-2 me-xl-3">
                                <a class="nav-link" href="#">Contact Sales</a>
                            </li>
                        </ul>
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
                                    Platform
                                    <i class="dropdown_icon fa-solid fa-angle-down"></i>
                                </button>
                                <ul class="dropdown-menu">
                                    <div class="dropdown_menu">
                                        <div class="bg-white p-4 w-auto p-lg-0">
                                            <h6 class="text-uppercase">Features</h6>
                                            <li><a class="dropdown-item" href="#">Digital
                                                    Business Cards</a> </li>
                                            <li><a class="dropdown-item" href="#">Email
                                                    Signatures</a> </li>
                                            <li><a class="dropdown-item" href="#">Virtual
                                                    Backgrounds</a> </li>
                                            <div class="border-bottom border-light-subtle py-2 mb-3"></div>
                                            <h6 class="text-uppercase">Tools</h6>
                                            <li><a class="dropdown-item" href="#">Sharing Your
                                                    Card</a> </li>
                                            <li><a class="dropdown-item" href="#">Business
                                                    Contact Manager</a>
                                            </li>
                                            <li><a class="dropdown-item" href="#">Business Card
                                                    Scanner</a> </li>
                                            <li><a class="dropdown-item" href="#">NFC Business
                                                    Cards</a> </li>
                                        </div>
                                    </div>
                                </ul>
                            </div>
                            <div class="dropdown">
                                <button class="nav-link bg-transparent border-0 dropdown-toggle" type="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    Solutions
                                    <i class="dropdown_icon fa-solid fa-angle-down"></i>
                                </button>
                                <ul class="dropdown-menu">
                                    <div class="dropdown_menu">
                                        <div class="bg-white p-4 w-auto p-lg-0">
                                            <h6 class="text-uppercase">Plans
                                                for</h6>
                                            <li><a class="dropdown-item" href="#">Individuals</a></li>
                                            <li><a class="dropdown-item" href="#">Small and
                                                    Mid-Sized Businesses</a>
                                            </li>
                                            <li><a class="dropdown-item" href="#">Enterprise</a>
                                            </li>
                                        </div>
                                    </div>
                                </ul>
                            </div>
                            <div class="dropdown">
                                <button class="nav-link bg-transparent border-0 dropdown-toggle" type="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    Resources
                                    <i class="dropdown_icon fa-solid fa-angle-down"></i>
                                </button>
                                <ul class="dropdown-menu resource_menu">
                                    <div class="dropdown_menu">
                                        <div class="bg-white p-4 w-auto p-lg-0">
                                            <h6 class="text-uppercase">Learn</h6>
                                            <li><a class="dropdown-item" href="#">Blog</a> </li>
                                            <li><a class="dropdown-item" href="#">Help Center</a>
                                            </li>
                                            <li><a class="dropdown-item" href="#">Security</a>
                                            </li>
                                            <li><a class="dropdown-item" href="#">Privacy</a>
                                            </li>
                                            <li><a class="dropdown-item" href="#">FAQ</a> </li>
                                            <div class="border-bottom border-light-subtle py-2 mb-3"></div>
                                            <h6 class="text-uppercase">company</h6>
                                            <li><a class="dropdown-item" href="#">About Us</a>
                                            </li>
                                            <li><a class="dropdown-item" href="#">Careers</a>
                                            </li>
                                            <li><a class="dropdown-item" href="#">Press</a> </li>
                                            <li><a class="dropdown-item" href="#">Legal</a> </li>
                                        </div>
                                    </div>
                                </ul>
                            </div>
                            <li class="nav-item">
                                <a class="nav-link" href="{{route('frontend.pricing')}}">Pricing</a>
                            </li>
                        @endif
                    </ul>
                    <ul class="navbar-nav ms-2 me-2 me-lg-0 ms-lg-auto navbar_right text-end d-lg-flex align-items-lg-center">
                        @php
                            $lang_code = checkFrontLanguageSession() ?? geDefaultLanguage()->iso_code;
                            $languages = getAllLanguageWithFullData();
                            // Find the selected language from the collection
                            $selectedLanguage = $languages->firstWhere('iso_code', $lang_code);
                        @endphp
                       <li class="nav-link">
                            <div class="dropdown">
                                <a class="dropdown-toggle px-0 text-dark" href="#" role="button" id="dropdownMenuLink"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <img class="flag" src="{{ asset($selectedLanguage->icon) }}"
                                        alt="{{ $selectedLanguage->name }}" height="20" width="20">
                                    {{ getLanguageByKey($lang_code) }}
                                </a>
                                <ul class="dropdown-menu p-2" aria-labelledby="dropdownMenuLink">
                                    @foreach ($languages as $language)
                                    <li class="languageSelection m-2" data-prefix-value="{{ $language->iso_code }}">
                                        <img class="flag" src="{{ asset($language->icon) }}" alt="{{ $language->name }}" height="20" width="20">
                                        <span style="cursor: pointer;">{{ $language->name }}</span>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        </li>
                        @if (request()->is('user/onboarding/*'))
                            <a href="{{ route('logout') }}"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                class="btn btn-light login mb-3 mb-lg-0 me-0 me-lg-2 me-xl-3">
                                Logout
                            </a>

                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        @else
                            <li class="nav-item me-0 me-lg-2 me-xl-3 d-none d-lg-block">
                                <a class="nav-link" href="{{route('frontend.contact-sales')}}">Contact Sales</a>
                            </li>
                            <li class="nav-item">
                                @guest
                                    <a href="{{ route('login') }}"
                                        class="btn btn-light login mb-3 mb-lg-0 me-0 me-lg-2 me-xl-3">
                                        Log In
                                    </a>
                                @endguest
                                <a href="{{auth()->check() ? route('user.card.create') : route('register') }}" class="btn btn-primary">
                                    Create a FREE Card
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </nav>
    </div>
</div>
