<!-- ======================= header start  ============================ -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <div>
            <a class="toggle_bar" data-widget="pushmenu" href="#" role="button" id="toggleIcon">
                <i class="fa fa-angle-left"></i>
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
                <button type="button" class="bg-transparent border-0 dropdown-toggle" data-toggle="dropdown"
                    aria-expanded="false">
                    <img class="flag" src="{{ asset($selectedLanguage->icon) }}"
                        alt="{{ $lang_code == 'en' ? 'English' : ($lang_code == 'de' ? 'German' : 'German') }}">
                    {{-- {{ getLanguageByKey(checkFrontLanguageSession()) }} --}}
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
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-down"><path d="m6 9 6 6 6-6"/></svg>
                </div>
            </div>
            <div class="dropdown-menu dropdown-menu-right">
                <a href="{{ route('user.setting') }}" class="dropdown-item">
                    <i class="fa fa-user"></i>
                    {{ __('main.account') }}
                </a>

                <a href="{{ route('user.subscription.index') }}" class="dropdown-item">
                    <i class="fa fa-address-card" aria-hidden="true"></i>
                    {{ __('main.subscription') }}
                </a>

                <a href="{{ route('user.profile') }}" class="dropdown-item">
                    <i class="fa fa-diamond-turn-right" aria-hidden="true"></i>
                    {{ __('main.upgrade') }}
                </a>
                <a href="javascript:void(0)" class="border-top dropdown-item mt-1" style="padding-bottom: 0px;"></a>
                <a href="{{ route('logout') }}" class="dropdown-item @yield('logout') text-danger"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fa fa-sign-out-alt"></i> {{ __('main.logout') }}
                </a>
                <form class="logout" id="logout-form" action="{{ route('logout') }}" method="POST">
                    @csrf
                </form>
            </div>
        </li>
    </ul>
</nav>
<!-- ======================= header end  ============================ -->
