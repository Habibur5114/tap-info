<style>
    .brand_color {
        color: #8a2be2;
    }
</style>
<style>
    .menu_lists {
        height: calc(65vh - 100px) !important;
        /* Adjust height as needed */
        overflow-y: auto;
        /* Enable vertical scroll */
        scrollbar-width: thin;
        /* For Firefox */
        scrollbar-color: #888 transparent;
        /* For Firefox */
    }

    /* For WebKit browsers (Chrome, Safari) */
    .menu_lists::-webkit-scrollbar {
        width: 6px;
    }

    .menu_lists::-webkit-scrollbar-thumb {
        background-color: #888;
        border-radius: 3px;
    }

    .menu_lists::-webkit-scrollbar-track {
        background: transparent;
    }
</style>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->

    <a href="{{ route('user.dashboard') }}" id="pushmenu-button" class="brand-link py-0 text-center">
        <img src="{{ getLogo($setting->site_logo) }}" alt="{{ $setting->site_name }}" class="" style="height: 60px;">
    </a>

    <!-- Sidebar -->
    <div class="sidebar pt-3">
        <!-- Sidebar Menu -->
        <nav class="">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                data-accordion="false">
                <div class="menu_lists">
                    <li class="nav-item mb-3">
                        <a href="{{ route('user.dashboard') }}" class="nav-link @yield('dashboard')">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon brand_color" width="24"
                                height="24" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <path d="M5 12l-2 0l9 -9l9 9l-2 0"></path>
                                <path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7"></path>
                                <path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6"></path>
                            </svg>
                            <p>
                                {{ __('main.dashboard') }}
                            </p>
                        </a>
                    </li>
                    <li class="nav-item mb-3">
                        <a href="{{ route('user.card.index') }}" class="nav-link @yield('card')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-id-card brand_color">
                                <path d="M16 10h2" />
                                <path d="M16 14h2" />
                                <path d="M6.17 15a3 3 0 0 1 5.66 0" />
                                <circle cx="9" cy="11" r="2" />
                                <rect x="2" y="5" width="20" height="14" rx="2" />
                            </svg>
                            <p>
                                {{ __('main.cards') }}
                            </p>
                        </a>
                    </li>

                    {{-- <li class="nav-item mb-3">
                        <a href="{{ route('user.order.index') }}"
                            class="nav-link {{ request()->routeIs('user.order.index') ? 'active' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-shopping-cart brand_color">
                                <circle cx="9" cy="21" r="2"></circle>
                                <circle cx="19" cy="21" r="2"></circle>
                                <path d="M2.5 2h3l3.6 7.59a2 2 0 0 0 1.8 1.21h7.2a2 2 0 0 0 1.8-1.21L18.5 2h3"></path>
                                <path d="M7.5 6h11l1.5 9h-14l1.5-9z"></path>
                            </svg>
                            <p>{{ __('main.orders') }}</p>
                        </a>
                    </li> --}}


                    <li class="nav-item mb-3">
                        <a href="{{ route('user.contact.index') }}" class="nav-link @yield('contact')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-circle-user-round brand_color">
                                <path d="M18 20a6 6 0 0 0-12 0" />
                                <circle cx="12" cy="10" r="4" />
                                <circle cx="12" cy="12" r="10" />
                            </svg>
                            <p>
                                {{ __('main.contacts') }}
                            </p>
                        </a>
                    </li>

                    <li class="nav-item mb-3">
                        <a href="{{ route('user.background.index') }}" class="nav-link @yield('background')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-image brand_color">
                                <rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
                                <circle cx="9" cy="9" r="2" />
                                <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                            </svg>
                            <p>
                                {{ __('main.backgrounds') }}
                            </p>
                        </a>
                    </li>

                    <li class="nav-item mb-3">
                        <a href="{{ route('user.email_signatures.index') }}" class="nav-link @yield('email_signatures')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-signature brand_color">
                                <path
                                    d="m21 17-2.156-1.868A.5.5 0 0 0 18 15.5v.5a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1c0-2.545-3.991-3.97-8.5-4a1 1 0 0 0 0 5c4.153 0 4.745-11.295 5.708-13.5a2.5 2.5 0 1 1 3.31 3.284" />
                                <path d="M3 21h18" />
                            </svg>
                            <p>
                                {{ __('main.email_signatures') }}
                            </p>
                        </a>
                    </li>



                    <li class="nav-item mb-3">
                        <a href="{{ route('user.analytics.index') }}" class="nav-link @yield('analytics')">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="icon icon-tabler icon-tabler-report-analytics brand_color" width="24"
                                height="24" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <path
                                    d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2">
                                </path>
                                <path d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z">
                                </path>
                                <path d="M9 17v-5"></path>
                                <path d="M12 17v-1"></path>
                                <path d="M15 17v-3"></path>
                            </svg>
                            <p>
                                {{ __('main.analytics') }}
                            </p>
                        </a>
                    </li>


                    <li class="nav-item mb-3">
                        <a href="{{ route('user.wallet.index') }}" class="nav-link @yield('wallet')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-image brand_color">
                                <rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
                                <circle cx="9" cy="9" r="2" />
                                <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                            </svg>
                            <p>
                                {{ __('main.digital_wallet') }}
                            </p>
                        </a>
                    </li>


                    {{-- <li class="nav-item mb-3">
                        <a href="{{ route('user.userproduct.index') }}"
                            class="nav-link {{ request()->routeIs('user.userproduct.index') ? 'active' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                fill="currentColor" class="bi bi-google-play m-1 "
                                style="color:#8a2be2; font-size: 20px;" viewBox="0 0 16 16">
                                <path
                                    d="M14.222 9.374c1.037-.61 1.037-2.137 0-2.748L11.528 5.04 8.32 8l3.207 2.96zm-3.595 2.116L7.583 8.68 1.03 14.73c.201 1.029 1.36 1.61 2.303 1.055zM1 13.396V2.603L6.846 8zM1.03 1.27l6.553 6.05 3.044-2.81L3.333.215C2.39-.341 1.231.24 1.03 1.27" />
                            </svg>
                            <p>{{ __('main.my_store') }}</p>
                        </a>
                    </li> --}}

                    <li class="nav-item mb-3">
                        <a href="{{ route('user.whatsappstore.basic') }}"
                            class="nav-link {{ request()->routeIs('user.userproduct.index') ? 'active' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                fill="currentColor" class="bi bi-google-play m-1 "
                                style="color:#8a2be2; font-size: 20px;" viewBox="0 0 16 16">
                                <path
                                    d="M14.222 9.374c1.037-.61 1.037-2.137 0-2.748L11.528 5.04 8.32 8l3.207 2.96zm-3.595 2.116L7.583 8.68 1.03 14.73c.201 1.029 1.36 1.61 2.303 1.055zM1 13.396V2.603L6.846 8zM1.03 1.27l6.553 6.05 3.044-2.81L3.333.215C2.39-.341 1.231.24 1.03 1.27" />
                            </svg>
                            <p>{{ __('main.WhatsappStores') }}</p>
                        </a>
                    </li>

                    {{-- whatsappstore --}}

                </div>



                <div class="bottom_fixed">
                    <li class="nav-item mb-3">
                        <a href="{{ route('user.setting') }}" class="nav-link @yield('setting')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="bevel" class="brand_color">
                                <circle cx="12" cy="12" r="3"></circle>
                                <path
                                    d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z">
                                </path>
                            </svg>
                            <p>
                                {{ __('main.settings') }}
                            </p>
                        </a>
                    </li>
                    <li class="nav-item mb-3"><a href="{{ route('user.support.index') }}"
                            class="nav-link @yield('support')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-message-circle brand_color">
                                <path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z" />
                            </svg>
                            <p>
                                {{ __('main.Support') }}
                            </p>
                        </a>
                    </li>
                    <li class="nav-item mb-3"><a href="{{ route('frontend.help.center') }}" target="_blank"
                            class="nav-link">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-message-circle-question brand_color">
                                <path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z" />
                                <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3" />
                                <path d="M12 17h.01" />
                            </svg>
                            <p>
                                {{ __('main.help_center') }}
                            </p>
                        </a>
                    </li>
                    <li class="nav-item mb-3"><a href="{{ url('/') }}" target="_blank" class="nav-link">
                            <i class="fa-solid fa-earth-asia fa-lg brand_color"></i>
                            <p>
                                {{ __('main.go_to_home') }}
                            </p>
                        </a>
                    </li>
                </div>


                {{-- <li class="nav-item mb-3">
                    <a href="{{ route('logout') }}" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-logout-2"
                            width="24" height="24" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                            fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <path
                                d="M10 8v-2a2 2 0 0 1 2 -2h7a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-7a2 2 0 0 1 -2 -2v-2">
                            </path>
                            <path d="M15 12h-12l3 -3"></path>
                            <path d="M6 15l-3 -3"></path>
                        </svg>
                        <p>
                            {{__('main.logout')}}
                        </p>
                    </a>
                </li> --}}
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
