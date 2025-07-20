<!-- Navbar -->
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
            background: rgba(195, 0, 255, 0.986);
            /* border-radius: 10%; */
            padding: 5px;
            top: 10px;
            left: 250px;
        }

        body.sidebar-mini.sidebar-collapse .navbar-nav #pushmenu-button {
            position: static;
            background-color: transparent;
        }
    }
</style>
<nav class="main-header navbar navbar-expand navbar-white navbar-light sticky-top" style="padding: 10px 0px;">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">

            <a class="nav-link" id="pushmenu-button" href="#" role="button">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                    class="lucide lucide-align-justify">
                    <path d="M3 12h18" />
                    <path d="M3 18h18" />
                    <path d="M3 6h18" />
                </svg>
            </a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ route('home') }}" target="_blank" class="nav-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                    class="lucide lucide-globe">
                    <circle cx="12" cy="12" r="10" />
                    <path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20" />
                    <path d="M2 12h20" />
                </svg>
            </a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ route('cacheClear') }}" class="nav-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                    class="lucide lucide-paintbrush">
                    <path d="m14.622 17.897-10.68-2.913" />
                    <path
                        d="M18.376 2.622a1 1 0 1 1 3.002 3.002L17.36 9.643a.5.5 0 0 0 0 .707l.944.944a2.41 2.41 0 0 1 0 3.408l-.944.944a.5.5 0 0 1-.707 0L8.354 7.348a.5.5 0 0 1 0-.707l.944-.944a2.41 2.41 0 0 1 3.408 0l.944.944a.5.5 0 0 0 .707 0z" />
                    <path
                        d="M9 8c-1.804 2.71-3.97 3.46-6.583 3.948a.507.507 0 0 0-.302.819l7.32 8.883a1 1 0 0 0 1.185.204C12.735 20.405 16 16.792 16 15" />
                </svg>
            </a>
        </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">

        @php
        $lang_code = checkFrontLanguageSession() ?? geDefaultLanguage()->iso_code;
        $languages = getAllLanguageWithFullData();
        // Find the selected language from the collection
        $selectedLanguage = $languages->firstWhere('iso_code', $lang_code) ?? $languages->first();
        // dd($lang_code);
        @endphp
        <li class="nav-link">
            <div class="dropdown">
                <a class="dropdown-toggle px-0 text-dark" href="#" role="button" id="dropdownMenuLink"
                    data-toggle="dropdown" aria-expanded="false">
                    <img class="flag" src="{{ asset(@$selectedLanguage->icon) }}"
                        alt="{{ $lang_code == 'en' ? 'English' : ($lang_code == 'de' ? 'German' : 'German') }}">

                    {{ getLanguageByKey(checkFrontLanguageSession()) }}
                </a>
                <ul class="dropdown-menu p-2" aria-labelledby="dropdownMenuLink">
                    @foreach (getAllLanguageWithFullData() as $key => $language)
                    <li class="languageSelection m-2" data-prefix-value="{{ $language->iso_code }}">
                        <img class="flag" src="{{ asset($language->icon) }}" alt="No Image">
                        <span style="cursor: pointer;">{{ $language->name }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
        </li>
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#">
                <span class="image ">
                    <img src="{{ getProfile(Auth::user()->image) }}" alt="{{ auth::user()->name }}"
                        class="rounded-pill shadow-sm" width="30">
                    {{ Auth::guard('admin')->user()->name ?? '' }}
                </span>

                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                    class="lucide lucide-chevron-down">
                    <path d="m6 9 6 6 6-6" />
                </svg>
            </a>



            <div class="dropdown-menu dropdown-menu-md dropdown-menu-right" style="width:260px">

                <div class="text-center">
                    <span class="image">
                        <img src="{{ getProfile(Auth::user()->image) }}" alt="{{ Auth::user()->name }}"
                            class="rounded-pill shadow-sm" width="50">
                    </span>
                </div>


                <h6 class="text-center mt-2">{{ Auth::guard('admin')->user()->name ?? '' }}</h6>
                <h6 class="text-center " style="font-size: 13px">{{ Auth::guard('admin')->user()->email ?? '' }}</h6>

                  <hr>
                <a href="{{ route('admin.profile') }}" class="dropdown-item"><i class="fa fa-user" style="color: green;"></i>

                    {{ __('main.profile') }}</a>
                <div class="dropdown-divider"></div>
                <a href="{{ route('logout') }}" class="dropdown-item text-danger"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i
                        class="fa fa-sign-out"></i> {{ __('main.logout') }}</a>
                <form class="logout" id="logout-form" action="{{ route('logout') }}" method="POST">
                    @csrf
                </form>
            </div>
        </li>


    </ul>
</nav>
<!-- /.navbar -->
