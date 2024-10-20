<!-- ======================= header start  ============================ -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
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
        <li class="nav-item d-none d-sm-inline-block"><a href="javascript:void(0)" class="nav-link">{{ $title ?? '' }}</a></li>

    </ul>
    <ul class="navbar-nav ml-auto">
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
        {{-- @php
            $lang_code = checkFrontLanguageSession() ?? geDefaultLanguage()->iso_code;
            // dd(getLanguageByKey($lang_code),getLanguageByKey(checkFrontLanguageSession()) );
        @endphp
        <li class="nav-link mr-3">
            <div class="dropdown">
                <a class="dropdown-toggle px-0 text-dark" href="#" role="button" id="dropdownMenuLink"
                    data-toggle="dropdown" aria-expanded="false">
                    <img class="flag" src="{{ asset('assets/images/flags/' . ($lang_code == 'en' ? 'english' :
                                ($lang_code == 'de' ? 'german' : 'german')) . '.png') }}"
                                alt="{{ $lang_code == 'en' ? 'English' : ($lang_code == 'de' ? 'German' : 'German') }}">
                    {{getLanguageByKey($lang_code)}}
                </a>
                <ul class="dropdown-menu p-2" aria-labelledby="dropdownMenuLink">
                    @foreach (getAllLanguageWithFullData() as $key => $language)
                    <li class="languageSelection m-2" data-prefix-value="{{ $language->iso_code }}">
                       @if($language->iso_code == 'en')
                            <img class="flag" src="{{asset('assets/images/flags/english.png')}}" alt="English">
                        @elseif ($language->iso_code == 'de')
                            <img class="flag" src="{{asset('assets/images/flags/german.png')}}" alt="German">
                        @endif
                       <span style="cursor: pointer;">{{ $language->name }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
        </li> --}}
        <li class="nav-item">
            <a class="nav-link p-0 mr-3" data-toggle="dropdown" href="#">
                <img src="{{getProfile(auth()->user()->image)}}" width="35" alt="" class="rounded border">
            </a>
            <div class="dropdown-menu dropdown-menu-right">
                <a href="{{route('user.setting')}}" class="dropdown-item">
                    <i class="fa fa-user"></i>
                    {{__('main.account')}}
                </a>

                <a href="{{route('user.subscription.index')}}" class="dropdown-item">
                    <i class="fa fa-address-card" aria-hidden="true"></i>
                    {{__('main.subscription')}}
                </a>

                <a href="{{route('user.profile')}}" class="dropdown-item">
                    <i class="fa fa-diamond-turn-right" aria-hidden="true"></i>
                    {{__('main.upgrade')}}
                </a>
                <a href="javascript:void(0)" class="border-top dropdown-item mt-1" style="padding-bottom: 0px;"></a>
                <a href="{{ route('logout') }}" class="dropdown-item @yield('logout') text-danger"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fa fa-sign-out-alt"></i> {{__('main.logout')}}
                </a>
                <form class="logout" id="logout-form" action="{{ route('logout') }}" method="POST">
                    @csrf
                </form>
            </div>
        </li>
    </ul>
</nav>
<!-- ======================= header end  ============================ -->
