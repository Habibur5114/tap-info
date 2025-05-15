<style>
    @media (max-width:767px) {
        body.sidebar-mini .main-sidebar {
            position: fixed !important;
            height: 100vh;
            left: 250px;
        }
    }
    @media (max-width:991px) {

        body:not(.sidebar-mini-md):not(.sidebar-mini-xs):not(.layout-top-nav) .content-wrapper,
        body:not(.sidebar-mini-md):not(.sidebar-mini-xs):not(.layout-top-nav) .main-footer,
        body:not(.sidebar-mini-md):not(.sidebar-mini-xs):not(.layout-top-nav) .main-header {
            margin-left: 0;
        }

        body.sidebar-mini.sidebar-collapse .main-sidebar {
            left: 0;
        }

        body.sidebar-mini .navbar-nav #pushmenu-button {
            position: fixed;
            z-index: 99999;
            background: white;
             /* opacity: 1; */
            top: 10px;
            left: 250px;
        }

        body.sidebar-mini.sidebar-collapse .navbar-nav #pushmenu-button {
            position: static;
            background-color: transparent;
        }
    }
</style>
<!-- ======================= header start  ============================ -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light py-0 pr-0">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <div>
            <a class="toggle_bar"  id="pushmenu-button" href="#" role="button" id="toggleIcon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                    class="lucide lucide-chevron-left">
                    <path d="m15 18-6-6 6-6" />
                </svg>
            </a>
        </div>

        {{-- <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ route('home') }}" target="_blank" class="nav-link">
                <i class="fas fa-globe fa-2"></i>
            </a>
        </li> --}}
        <li class="nav-item d-none d-sm-inline-block"><a href="javascript:void(0)"
                class="nav-link">{{ $title ?? '' }}</a></li>
    </ul>
    <ul class="navbar-nav ml-auto d-flex align-items-center">
        @php
            $lang_code = checkFrontLanguageSession() ?? geDefaultLanguage()->iso_code;
            $languages = getAllLanguageWithFullData();
            // Find the selected language from the collection
            $selectedLanguage = $languages->firstWhere('iso_code', $lang_code);
        @endphp
        <li class="nav-link">
            {{-- <div class="dropdown">
                <a class="dropdown-toggle px-0 text-dark" href="#" role="button" id="dropdownMenuLink"
                    data-toggle="dropdown" aria-expanded="false">
                    <img class="flag" src="{{ asset($selectedLanguage->icon) }}"
                        alt="{{ $lang_code == 'en' ? 'English' : ($lang_code == 'de' ? 'German' : 'German') }}">
                    {{ getLanguageByKey(checkFrontLanguageSession()) }}
                </a>
                <ul class="dropdown-menu p-2 dropdown-menu-left" aria-labelledby="dropdownMenuLink">
                    @foreach (getAllLanguageWithFullData() as $key => $language)
                        <li class="languageSelection m-2" data-prefix-value="{{ $language->iso_code }}">
                            <img class="flag" src="{{ asset($language->icon) }}" alt="">
                            <span style="cursor: pointer;">{{ $language->name }}</span>
                        </li>
                    @endforeach
                </ul>
            </div> --}}
            <div class="btn-group">
                <button type="button" class="bg-transparent border-0" data-toggle="dropdown" aria-expanded="false">
                    <img class="flag" src="{{ asset($selectedLanguage->icon) }}"
                        alt="{{ $lang_code == 'en' ? 'English' : ($lang_code == 'de' ? 'German' : 'German') }}">
                    {{-- {{ getLanguageByKey(checkFrontLanguageSession()) }} --}}
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" class="lucide lucide-chevron-down">
                        <path d="m6 9 6 6 6-6" />
                    </svg>
                </button>
                <div class="dropdown-menu dropdown-menu-right">
                    @foreach (getAllLanguageWithFullData() as $key => $language)
                        <button type="button" class="languageSelection dropdown-item"
                            data-prefix-value="{{ $language->iso_code }}">
                            <img class="flag" src="{{ asset($language->icon) }}" alt="">
                            <span style="cursor: pointer;">{{ $language->name }}</span>
                        </button>
                    @endforeach
                </div>
        </li>


        <li class="nav-item userDropdown">
            <div class="user_downdown d-flex align-items-center justify-content-between" data-toggle="dropdown">
                <div class="d-flex align-items-center">
                    <div class="mr-0 mr-sm-3">
                        <img src="{{ getProfile(auth()->user()->image) }}" class="rounded-pill" width="40"
                            alt="">
                    </div>
                    <div class="d-none d-sm-block">
                        <h6 class="m-0">{{ Auth::user()->name ?? '' }} {{ Auth::user()->last_name ?? '' }}</h6>
                        <span>{{ Auth::user()->email ?? '' }}</span>
                    </div>
                </div>
                <div class="">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" class="lucide lucide-chevron-down">
                        <path d="m6 9 6 6 6-6" />
                    </svg>
                </div>
            </div>
            <div class="dropdown-menu dropdown-menu-right">
                <a href="{{ route('user.setting') }}" class="dropdown-item mb-1 d-flex align-items-center">
                    <div class="icon mr-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-user">
                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                    </div>
                    <span>{{ __('main.account') }}</span>
                </a>

                <a href="{{ route('user.upgrade.plan') }}" class="dropdown-item mb-1 d-flex align-items-center">
                    <div class="icon mr-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-boxes">
                            <path
                                d="M2.97 12.92A2 2 0 0 0 2 14.63v3.24a2 2 0 0 0 .97 1.71l3 1.8a2 2 0 0 0 2.06 0L12 19v-5.5l-5-3-4.03 2.42Z" />
                            <path d="m7 16.5-4.74-2.85" />
                            <path d="m7 16.5 5-3" />
                            <path d="M7 16.5v5.17" />
                            <path
                                d="M12 13.5V19l3.97 2.38a2 2 0 0 0 2.06 0l3-1.8a2 2 0 0 0 .97-1.71v-3.24a2 2 0 0 0-.97-1.71L17 10.5l-5 3Z" />
                            <path d="m17 16.5-5-3" />
                            <path d="m17 16.5 4.74-2.85" />
                            <path d="M17 16.5v5.17" />
                            <path
                                d="M7.97 4.42A2 2 0 0 0 7 6.13v4.37l5 3 5-3V6.13a2 2 0 0 0-.97-1.71l-3-1.8a2 2 0 0 0-2.06 0l-3 1.8Z" />
                            <path d="M12 8 7.26 5.15" />
                            <path d="m12 8 4.74-2.85" />
                            <path d="M12 13.5V8" />
                        </svg>
                    </div>
                    <span>{{ __('main.subscription') }}</span>
                </a>

                <a href="{{ route('user.profile') }}" class="dropdown-item mb-1 d-flex align-items-center">
                    <div class="icon mr-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-circle-fading-arrow-up">
                            <path d="M12 2a10 10 0 0 1 7.38 16.75" />
                            <path d="m16 12-4-4-4 4" />
                            <path d="M12 16V8" />
                            <path d="M2.5 8.875a10 10 0 0 0-.5 3" />
                            <path d="M2.83 16a10 10 0 0 0 2.43 3.4" />
                            <path d="M4.636 5.235a10 10 0 0 1 .891-.857" />
                            <path d="M8.644 21.42a10 10 0 0 0 7.631-.38" />
                        </svg>
                    </div>
                    <span>{{ __('main.upgrade') }}</span>
                </a>
                <a href="javascript:void(0)" class="border-top dropdown-item mt-1 d-flex align-items-center"
                    style="padding-bottom: 0px;"></a>
                <a href="{{ route('logout') }}"
                    class="dropdown-item  d-flex align-items-center @yield('logout') text-danger"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <div class="icon mr-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-log-out">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            <polyline points="16 17 21 12 16 7" />
                            <line x1="21" x2="9" y1="12" y2="12" />
                        </svg>
                    </div>
                    <span>{{ __('main.logout') }}</span>
                </a>
                <form class="logout" id="logout-form" action="{{ route('logout') }}" method="POST">
                    @csrf
                </form>
            </div>
        </li>
    </ul>
</nav>
<!-- ======================= header end  ============================ -->
