<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light" style="padding: 10px 0px;">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ route('home') }}" target="_blank" class="nav-link">
                <i class="fas fa-globe fa-2"></i>
            </a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ route('cacheClear') }}" class="nav-link">
                <i class="fas fa-broom"></i>
            </a>
        </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        {{-- <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li> --}}
        @php
            $lang_code = checkFrontLanguageSession() ?? geDefaultLanguage()->iso_code;
            $languages = getAllLanguageWithFullData();
            // Find the selected language from the collection
            $selectedLanguage = $languages->firstWhere('iso_code', $lang_code);
        @endphp
        <li class="nav-link">
            <div class="dropdown">
                <a class="dropdown-toggle px-0 text-dark" href="#" role="button" id="dropdownMenuLink"
                    data-toggle="dropdown" aria-expanded="false">
                     <img class="flag" src="{{ asset($selectedLanguage->icon) }}"
                                alt="{{ $lang_code == 'en' ? 'English' : ($lang_code == 'de' ? 'German' : 'German') }}">
                    {{-- <img class="flag" src="{{ asset('assets/images/flags/' . ($lang_code == 'en' ? 'english' :
                                ($lang_code == 'de' ? 'german' : 'german')) . '.png') }}"
                                alt="{{ $lang_code == 'en' ? 'English' : ($lang_code == 'de' ? 'German' : 'German') }}"> --}}
                    {{ getLanguageByKey(checkFrontLanguageSession()) }}
                </a>
                <ul class="dropdown-menu p-2" aria-labelledby="dropdownMenuLink">
                    @foreach (getAllLanguageWithFullData() as $key => $language)
                    <li class="languageSelection m-2" data-prefix-value="{{ $language->iso_code }}">
                       {{-- @if($language->iso_code == 'en')
                            <img class="flag" src="{{asset('assets/images/flags/english.png')}}" alt="English">
                        @elseif ($language->iso_code == 'de')
                            <img class="flag" src="{{asset('assets/images/flags/german.png')}}" alt="German">
                        @endif --}}
                        <img class="flag" src="{{asset($language->icon)}}" alt="">
                       <span style="cursor: pointer;">{{ $language->name }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
        </li>
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#">
                <span class="image">
                    <img src="{{ getProfile(Auth::user()->image) }}" alt="{{ auth::user()->name }}"
                        class="rounded shadow-sm" width="30">
                </span>
            </a>
            <div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
                <a href="{{ route('admin.profile') }}" class="dropdown-item"><i class="fa fa-user"></i> {{__('main.profile')}}</a>
                <div class="dropdown-divider"></div>
                <a href="{{ route('logout') }}" class="dropdown-item text-danger"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fa fa-sign-out"></i> {{__('main.logout')}}</a>
                <form class="logout" id="logout-form" action="{{ route('logout') }}" method="POST">
                    @csrf
                </form>
            </div>
        </li>


    </ul>
</nav>
<!-- /.navbar -->
