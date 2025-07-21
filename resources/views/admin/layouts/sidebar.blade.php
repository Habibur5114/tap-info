<style>
    .brand_color {
        color: #8a2be2;
    }

    /* For inactive nav items */
    .nav-link:not(.active) .nav-icon {
        stroke: #8a2be2;
    }

    /* For active nav items (optional - if you want to style active differently) */
    .nav-link.active .nav-icon {
        stroke: white !important;
        /* or any other color you prefer */
    }
</style>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <div class="text-center bg-white py-1" style="border-bottom: 1px solid #dee2e6;">
        <a href="{{ route('admin.dashboard') }}">
            <img src="{{ getLogo($setting->admin_logo) }}" width="150" height="52"alt="{{ $setting->site_name }}"
                class="brand-image">
            {{-- <span class="brand-text font-weight-light">{{ $setting->site_name }}</span> --}}
        </a>
    </div>
    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                data-accordion="false">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link @yield('dashboard')">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round" class="nav-icon lucide lucide-house-plus">
                            <path
                                d="M13.22 2.416a2 2 0 0 0-2.511.057l-7 5.999A2 2 0 0 0 3 10v9a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7.354" />
                            <path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8" />
                            <path d="M15 6h6" />
                            <path d="M18 3v6" />
                        </svg>
                        <p>{{ __('main.dashboard') }}</p>
                    </a>
                </li>
                @if (Auth::user()->can('admin.customer.index'))
                    <li class="nav-item">
                        <a href="{{ route('admin.customer.index') }}" class="nav-link @yield('customer')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="nav-icon lucide lucide-users">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                            </svg>
                            <p>{{ __('main.customers') }}</p>
                        </a>
                    </li>
                @endif

                @if (Auth::user()->can('admin.card.view'))
                    <li class="nav-item">
                        <a href="{{ route('admin.card.index') }}" class="nav-link @yield('card')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="nav-icon lucide lucide-id-card">
                                <path d="M16 10h2" />
                                <path d="M16 14h2" />
                                <path d="M6.17 15a3 3 0 0 1 5.66 0" />
                                <circle cx="9" cy="11" r="2" />
                                <rect x="2" y="5" width="20" height="14" rx="2" />
                            </svg>
                            <p>{{ __('main.card') }}</p>
                        </a>
                    </li>
                @endif

                @if (Auth::user()->can('admin.plan.index'))
                    <li class="nav-item">
                        <a href="{{ route('admin.plan.index') }}" class="nav-link @yield('plan')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="nav-icon lucide lucide-badge-dollar-sign">
                                <path
                                    d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z" />
                                <path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8" />
                                <path d="M12 18V6" />
                            </svg>
                            <p>{{ __('main.plan') }}</p>
                        </a>
                    </li>
                @endif
                @if (Auth::user()->can('admin.support.view'))
                    <li class="nav-item">
                        <a href="{{ route('admin.support.index') }}" class="nav-link @yield('support')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-message-circle">
                                <path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z" />
                            </svg>
                            <p>{{ __('main.Support') }}</p>
                        </a>
                    </li>
                @endif

                @if (Auth::user()->can('admin.transaction.view'))
                    <li class="nav-item">
                        <a href="{{ route('admin.transaction.index') }}" class="nav-link @yield('transaction')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="nav-icon lucide lucide-dollar-sign">
                                <line x1="12" x2="12" y1="2" y2="22" />
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                            </svg>
                            <p>{{ __('main.transactions') }}</p>
                        </a>
                    </li>
                @endif
                {{-- <li class="nav-item">
                    <a href="{{ route('admin.industry.index') }}"
                        class="nav-link {{ Request::routeIs('admin.industry.index') ? 'active' : '' }}">
                        <i class="fa fa-building"></i>
                        {{ __('Industry') }}
                    </a>
                </li> --}}
                {{-- <li class="nav-item">
                    <a href="{{ route('admin.location.index') }}"
                        class="nav-link {{ Request::routeIs('admin.location.index') ? 'active' : '' }}">
                        <i class="fa fa-location-dot"></i>
                        {{ __('Location') }}
                    </a>
                </li> --}}
                {{-- <li class="nav-item">
                    <a href="{{ route('admin.investment.index') }}"
                        class="nav-link {{ Request::routeIs('admin.investment.index') ? 'active' : '' }}">
                        <i class="fa fa-dollar"></i>
                        {{ __('Investment') }}
                    </a>
                </li> --}}
                {{-- <li class="nav-item">
                    <a href="{{ route('admin.franchises.index') }}"
                        class="nav-link {{ Request::routeIs('admin.franchises.index') ? 'active' : '' }} @yield('franchises_create')">
                        <i class="fa fa-file"></i>
                        {{ __('All Listing') }}
                    </a>
                </li>
                --}}

                @if (Auth::user()->can('admin.blog-post.view') ||
                        Auth::user()->can('admin.blog-category.index') ||
                        Auth::user()->can('admin.help-center.view'))
                    <li class="nav-item @yield('blogDropdown')">
                        <a href="#" class="nav-link">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="nav-icon lucide lucide-file-pen-line">
                                <path
                                    d="m18 5-2.414-2.414A2 2 0 0 0 14.172 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2" />
                                <path
                                    d="M21.378 12.626a1 1 0 0 0-3.004-3.004l-4.01 4.012a2 2 0 0 0-.506.854l-.837 2.87a.5.5 0 0 0 .62.62l2.87-.837a2 2 0 0 0 .854-.506z" />
                                <path d="M8 18h1" />
                            </svg>
                            <p> {{ __('main.blog') }} <i class="fas fa-angle-left right"></i> </p>
                        </a>
                        <ul class="nav nav-treeview @yield('blockDropdownMenu')">
                            @if (Auth::user()->can('admin.blog-category.index'))
                                <li class="nav-item">
                                    <a href="{{ route('admin.blog-category.index') }}"
                                        class="nav-link @yield('blog-category')">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>{{ __('main.blog_category') }}</p>
                                    </a>
                                </li>
                            @endif

                            @if (Auth::user()->can('admin.blog-post.index'))
                                <li class="nav-item">
                                    <a href="{{ route('admin.blog-post.index') }}"
                                        class="nav-link  @yield('blog-post')">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>{{ __('main.blog_post') }}</p>
                                    </a>
                                </li>
                            @endif

                            @if (Auth::user()->can('admin.help-center.view'))
                                <li class="nav-item">
                                    <a href="{{ route('admin.help-center.index') }}"
                                        class="nav-link  @yield('help-center')">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>{{ __('main.help_center') }}</p>
                                    </a>
                                </li>
                            @endif

                        </ul>
                    </li>
                @endif


                {{-- @if (Auth::user()->can('admin.category.index'))
                    <li class="nav-item">
                        <a href="{{ route('admin.category.index') }}" class="nav-link @yield('category')">
                            <i class="fa fa-address-book"></i>
                            {{ __('Category') }}
                        </a>
                    </li>
                @endif --}}
                {{--
                @if (Auth::user()->can('admin.subcategory.index'))
                    <li class="nav-item">
                        <a href="{{ route('admin.subcategory.index') }}" class="nav-link @yield('subcategory')">
                            <i class="fa fa-address-book"></i>
                            {{ __('Sub Category') }}
                        </a>
                    </li>
                @endif --}}


                @if (Auth::user()->can('admin.contact.index'))
                    <li class="nav-item">
                        <a href="{{ route('admin.contact.index') }}" class="nav-link  @yield('contact')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="nav-icon lucide lucide-square-user">
                                <rect width="18" height="18" x="3" y="3" rx="2" />
                                <circle cx="12" cy="10" r="3" />
                                <path d="M7 21v-2a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v2" />
                            </svg>
                            <p>{{ __('main.contact') }}</p>
                        </a>
                    </li>
                @endif

                {{-- <li class="nav-item">
                    <a href="{{ route('admin.product.index') }}" class="nav-link  @yield('product')">
                        <i class="nav-icon fa-brands fa-product-hunt"></i>
                        <p>{{ __('main.products') }}</p>
                    </a>
                </li> --}}

                @if (Auth::user()->can('admin.product.view') || Auth::user()->can('admin.category.index'))
                    <li class="nav-item @yield('shop')">
                        <a href="#" class="nav-link">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="nav-icon lucide lucide-shopping-bag">
                                <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                                <path d="M3 6h18" />
                                <path d="M16 10a4 4 0 0 1-8 0" />
                            </svg>
                            <p> {{ __('main.shop') }} <i class="fas fa-angle-left right"></i> </p>
                        </a>
                        <ul class="nav nav-treeview @yield('product')">
                            @if (Auth::user()->can('admin.product.view'))
                                <li class="nav-item">
                                    <a href="{{ route('admin.product.index') }}" class="nav-link @yield('product')">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>{{ __('main.product') }}</p>
                                    </a>
                                </li>
                            @endif

                            @if (Auth::user()->can('admin.category.index'))
                                <li class="nav-item">
                                    <a href="{{ route('admin.product-category.index') }}"
                                        class="nav-link  @yield('category')">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>{{ __('main.category') }}</p>
                                    </a>
                                </li>
                            @endif


                        </ul>
                    </li>
                @endif

                @if (Auth::user()->can('admin.order.view'))
                    <li class="nav-item">
                        <a href="{{ route('admin.product-order.index') }}" class="nav-link @yield('orders')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="nav-icon lucide lucide-shopping-cart">
                                <circle cx="8" cy="21" r="1" />
                                <circle cx="19" cy="21" r="1" />
                                <path
                                    d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                            </svg>
                            <p>{{ __('main.orders') }}</p>
                        </a>
                    </li>
                @endif


                <li class="nav-item @yield('backgroundDropdown')">
                    <a href="#" class="nav-link">
                        <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="nav-icon lucide lucide-images">
                            <path d="M18 22H4a2 2 0 0 1-2-2V6" />
                            <path d="m22 13-1.296-1.296a2.41 2.41 0 0 0-3.408 0L11 18" />
                            <circle cx="12" cy="8" r="2" />
                            <rect width="16" height="16" x="6" y="2" rx="2" />
                        </svg>
                        {{-- <i class="nav-icon fa fa-file-pen"></i> --}}
                        <p> {{ __('main.backgrounds') }} <i class="fas fa-angle-left right"></i> </p>
                    </a>
                    <ul class="nav nav-treeview @yield('blockDropdownMenu')">
                        {{-- @if (Auth::user()->can('admin.blog-category.index')) --}}
                        <li class="nav-item">
                            <a href="{{ route('admin.background-category.index') }}"
                                class="nav-link @yield('background-category')">
                                <i class="far fa-circle nav-icon"></i>
                                <p>{{ __('main.background_category') }}</p>
                            </a>
                        </li>
                        {{-- @endif --}}

                        {{-- @if (Auth::user()->can('admin.blog-post.index')) --}}
                        <li class="nav-item">
                            <a href="{{ route('admin.background-image.index') }}"
                                class="nav-link  @yield('background-image')">
                                <i class="far fa-circle nav-icon"></i>
                                <p>{{ __('main.background_image') }}</p>
                            </a>
                        </li>
                        {{-- @endif --}}

                    </ul>
                </li>

                @if (Auth::user()->can('admin.faq-category.index') || Auth::user()->can('admin.faq.index'))
                    <li class="nav-item @yield('faqDropdown')">
                        <a href="#" class="nav-link">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="nav-icon lucide lucide-shield-question">
                                <path
                                    d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" />
                                <path d="M9.1 9a3 3 0 0 1 5.82 1c0 2-3 3-3 3" />
                                <path d="M12 17h.01" />
                            </svg>
                            <p> {{ __('main.faq') }} <i class="fas fa-angle-left right"></i> </p>
                        </a>
                        <ul class="nav nav-treeview @yield('blockDropdownMenu')">
                            @if (Auth::user()->can('admin.faq-category.index'))
                                <li class="nav-item">
                                    <a href="{{ route('admin.faq-category.index') }}"
                                        class="nav-link @yield('faq-category')">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>{{ __('main.faq_category') }}</p>
                                    </a>
                                </li>
                            @endif

                            @if (Auth::user()->can('admin.faq.index'))
                                <li class="nav-item">
                                    <a href="{{ route('admin.faq.index') }}" class="nav-link @yield('faq')">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>{{ __('main.faq_list') }}</p>
                                    </a>
                                </li>
                            @endif

                        </ul>
                    </li>
                @endif



                @if (Auth::user()->can('admin.plan.view'))
                    <li class="nav-item">
                        <a href="{{ route('admin.plan.index') }}" active class="nav-link @yield('plan')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round" class="nav-icon lucide lucide-boxes">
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
                                <path d="M12 8 7 5.12" />
                                <path d="M12 8l4.97-2.88" />
                            </svg>
                            <p>{{ __('main.plan') }}</p>
                        </a>
                    </li>
                @endif

                @if (Auth::user()->can('admin.cpage.index'))
                    <li class="nav-item">
                        <a href="{{ route('admin.cpage.index') }}" class="nav-link  @yield('cpage')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="nav-icon lucide lucide-book-open">
                                <path d="M12 7v14" />
                                <path
                                    d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z" />
                            </svg>
                            <p>{{ __('main.custom_page') }}</p>
                        </a>
                    </li>
                @endif

                @if (Auth::user()->can('admin.seo.index'))
                    <li class="nav-item">
                        <a href="{{ route('admin.seo.index') }}" class="nav-link @yield('seo')">
                            <svg xmlns="http://www.w3.or2/2000/svg" 2idth="24" height="20"
                                viewBox="0 0 24 24" class="nav-icon">
                                <path fill="none" stroke="black" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="M7
                            8H4a1 1 0 0 0-1 1v2a1 1 0 0 0 1 1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H3m11 0h-4V8h4m-3 4h2m4-3a1 1 0 0 1 1-1h2a1 1 0 0 1
                            1 1v6a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1z" />
                            </svg>
                            <p>{{ __('main.seo') }}</p>
                        </a>
                    </li>
                @endif
                {{-- <li class="nav-item">
                    <a href="{{ route('admin.cpage.index') }}"
                        class="nav-link {{ Request::routeIs('admin.cpage.index') ? 'active' : '' }} @yield('cpage_create')">
                        <i class=" fa fa-award"></i>
                        {{ __('Brand') }}
                    </a>
                </li> --}}

                {{-- @if (Auth::user()->can('admin.partner.index')) --}}
                <li class="nav-item">
                    <a href="{{ route('admin.slider.index') }}" class="nav-link @yield('slider')">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round" class="nav-icon lucide lucide-book-image">
                            <path d="m20 13.7-2.1-2.1a2 2 0 0 0-2.8 0L9.7 17" />
                            <path
                                d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H19a1 1 0 0 1 1 1v18a1 1 0 0 1-1 1H6.5a1 1 0 0 1 0-5H20" />
                            <circle cx="10" cy="8" r="2" />
                        </svg>
                        <p>{{ __('main.sliders') }}</p>
                    </a>
                </li>

                {{-- <li class="nav-item">
                    <a href="{{ route('admin.partner.index') }}" class="nav-link  @yield('brand')">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round" class="nav-icon lucide lucide-handshake">
                            <path d="m11 17 2 2a1 1 0 1 0 3-3" />
                            <path
                                d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4" />
                            <path d="m21 3 1 11h-2" />
                            <path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3" />
                            <path d="M3 4h8" />
                        </svg>
                        <p>{{ __('main.partners') }}</p>
                    </a>
                </li> --}}
                <li class="nav-item">
                    <a href="{{ route('admin.customer-review.index') }}" class="nav-link @yield('testimonial')"
                        title="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round" class="nav-icon lucide lucide-star">
                            <path
                                d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z" />
                        </svg>
                        <p>{{ __('main.customer_reviews') }}</p>
                    </a>
                </li>
                {{-- @endif --}}

                {{--

                <li class="nav-item ">
                    <a href="javascript:;" class="nav-link ">
                        <i class="nav-icon far fa-envelope"></i>
                        <p>
                            Newsletter
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.newsletter.list') }}"
                                class="nav-link @yield('newsletter')">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Email List</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Send Mail</p>
                            </a>
                        </li>

                    </ul>
                </li> --}}



                {{-- <li class="nav-item @yield('location_menu')">
                    <a href="#" class="nav-link ">
                        <i class="nav-icon far fa-envelope"></i>
                        <p>Location<i class="fas fa-angle-left right"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        @if (Auth::user()->can('admin.country.index'))
                            <li class="nav-item">
                                <a href="{{ route('admin.country.index') }}" class="nav-link @yield('country')">
                                    <i class="fas fa-cog nav-icon"></i>
                                    <p>Country</p>
                                </a>
                            </li>
                        @endif
                        @if (Auth::user()->can('admin.region.index'))
                            <li class="nav-item">
                                <a href="{{ route('admin.region.index') }}" class="nav-link @yield('region')">
                                    <i class="fas fa-globe nav-icon"></i>
                                    <p>Region</p>
                                </a>
                            </li>
                        @endif
                        @if (Auth::user()->can('admin.city.index'))
                            <li class="nav-item">
                                <a href="{{ route('admin.city.index') }}" class="nav-link @yield('city')">
                                    <i class="fas fa-globe nav-icon"></i>
                                    <p>city</p>
                                </a>
                            </li>
                        @endif
                    </ul>
                </li> --}}


                <li class="nav-item @yield('manage-admin')">
                    <a href="#" class="nav-link">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round" class="nav-icon lucide lucide-user-cog">
                            <circle cx="18" cy="15" r="3" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M10 15H6a4 4 0 0 0-4 4v2" />
                            <path d="m21.7 16.4-.9-.3" />
                            <path d="m15.2 13.9-.9-.3" />
                            <path d="m16.6 18.7.3-.9" />
                            <path d="m19.1 12.2.3-.9" />
                            <path d="m19.6 18.7-.4-1" />
                            <path d="m16.8 12.3-.4-1" />
                            <path d="m14.3 16.6 1-.4" />
                            <path d="m20.7 13.8 1-.4" />
                        </svg>
                        <p> {{ __('main.manage_admin') }} <i class="fas fa-angle-left right"></i> </p>
                    </a>
                    <ul class="nav nav-treeview @yield('product')">
                        <li class="nav-item">
                            <a href="{{ route('admin.admins.index') }}" class="nav-link @yield('admin-user')">
                                {{-- <svg xmlns="http://www.23.org/2000/2vg" width="24" height="20"
                                    viewBox="0 0 36 36" class="nav-icon">
                                    <path fill="white" d="M14.68 14.81a6.76 6.76 0 1 1 6.76-6.75a6.77 6.77
                                        0 0 1-6.76 6.75m0-11.51a4.76 4.76 0 1 0 4.76 4.76a4.76 4.76 0 0 0-4.76-4.76"
                                        class="clr-i-outline clr-i-outline-path-1" />
                                    <path fill="white" d="M16.42
                                        31.68A2.14 2.14 0 0 1 15.8 30H4v-5.78a14.81 14.81 0 0 1 11.09-4.68h.72a2.2 2.2 0 0 1 .62-1.85l.12-.11c-.47 0-1-.06-1.46-.06A16.47 16.47 0 0 0 2.2 23.26a1
                                        1 0 0 0-.2.6V30a2 2 0 0 0 2 2h12.7Z"
                                        class="clr-i-outline clr-i-outline-path-2" />
                                    <path fill="white" d="M26.87 16.29a.37.37 0 0 1 .15 0a.42.42 0 0 0-.15 0"
                                        class="clr-i-outline clr-i-outline-path-3" />
                                    <path fill="white" d="m33.68 23.32l-2-.61a7.21 7.21 0 0 0-.58-1.41l1-1.86A.38.38 0 0 0 32 19l-1.45-1.45a.36.36
                                        0 0 0-.44-.07l-1.84 1a7.15 7.15 0 0 0-1.43-.61l-.61-2a.36.36 0 0 0-.36-.24h-2.05a.36.36 0 0 0-.35.26l-.61 2a7 7 0 0 0-1.44.6l-1.82-1a.35.35 0 0
                                        0-.43.07L17.69 19a.38.38 0 0 0-.06.44l1 1.82a6.77 6.77 0 0 0-.63 1.43l-2 .6a.36.36 0 0 0-.26.35v2.05A.35.35 0 0 0 16 26l2 .61a7 7 0 0 0 .6 1.41l-1
                                        1.91a.36.36 0 0 0 .06.43l1.45 1.45a.38.38 0 0 0 .44.07l1.87-1a7.09 7.09 0 0 0 1.4.57l.6 2a.38.38 0 0 0 .35.26h2.05a.37.37 0 0 0 .35-.26l.61-2.05a6.92
                                        6.92 0 0 0 1.38-.57l1.89 1a.36.36 0 0 0 .43-.07L32 30.4a.35.35 0 0 0 0-.4l-1-1.88a7 7 0 0 0 .58-1.39l2-.61a.36.36 0 0 0 .26-.35v-2.1a.36.36 0 0
                                        0-.16-.35M24.85 28a3.34 3.34 0 1 1 3.33-3.33A3.34 3.34 0 0 1 24.85 28"
                                        class="clr-i-outline clr-i-outline-path-4" />
                                    <path fill="none" d="M0 0h36v36H0z" />
                                </svg> --}}
                                <i class="far fa-circle nav-icon"></i>
                                <p>{{ __('main.admins') }}</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.roles.index') }}" class="nav-link @yield('admin-roles')">
                                {{-- <svg xmlns="http://www.23.org/2000/2vg" width="24" height="20"
                                    viewBox="0 0 24 24" class="nav-icon">
                                    <circle cx="17" cy="15.5" r="1.12" fill="white"
                                        fill-rule="evenodd" />
                                    <path fill="white" fill-rule="evenodd"
                                        d="M17 17.5c-.73 0-2.19.36-2.24 1.08c.5.71 1.32 1.17 2.24 1.17s1.74-.46 2.24-1.17c-.05-.72-1.51-1.08-2.24-1.08" />
                                    <path fill="white" fill-rule="evenodd"
                                        d="M18 11.09V6.27L10.5 3L3 6.27v4.91c0 4.54 3.2 8.79 7.5 9.82c.55-.13 1.08-.32 1.6-.55A5.973 5.973
                                        0 0 0 17 23c3.31 0 6-2.69 6-6c0-2.97-2.16-5.43-5-5.91M11 17c0 .56.08 1.11.23 1.62c-.24.11-.48.22-.73.3c-3.17-1-5.5-4.24-5.5-7.74v-3.6l5.5-2.4l5.5
                                        2.4v3.51c-2.84.48-5 2.94-5 5.91m6 4c-2.21 0-4-1.79-4-4s1.79-4 4-4s4 1.79 4 4s-1.79 4-4 4" />
                                </svg> --}}
                                <i class="far fa-circle nav-icon"></i>
                                <p>{{ __('main.admin_roles') }}</p>
                            </a>
                        </li>

                    </ul>
                </li>

                {{-- <li class="nav-item">
                    <a href="{{ route('admin.permissions.index') }}"
                        class="nav-link @yield('admin-permissions')">
                        <svg xml2s="http://w2w.w3.org/2000/svg" width="24" height="20" viewBox="0 0 32 32" class="nav-icon"><path fill="white" d="M12 4a5 5 0 1 1-5 5a5 5 0 0 1
                            5-5m0-2a7 7 0 1 0 7 7a7 7 0 0 0-7-7m10 28h-2v-5a5 5 0 0 0-5-5H9a5 5 0 0 0-5 5v5H2v-5a7 7 0 0 1 7-7h6a7 7 0 0 1 7
                            7zm3-13.82l-2.59-2.59L21 15l4 4l7-7l-1.41-1.41z"/>
                        </svg>
                        <p>{{ __('Admin permissions') }}</p>
                    </a>
                </li> --}}

                @if (Auth::user()->can('admin.settings.general') ||
                        Auth::user()->can('admin.settings.home.content') ||
                        Auth::user()->can('admin.settings.Smtp.mail'))
                    <li class="nav-item @yield('settings_menu') ">
                        <a href="{{ route('admin.settings') }}" class="nav-link ">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="nav-icon lucide lucide-settings">
                                <path
                                    d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <p>{{ __('main.settings') }}<i class="fas fa-angle-left right"></i></p>
                        </a>

                        <ul class="nav nav-treeview @yield('settings_menu')">
                            @if (Auth::user()->can('admin.settings.general'))
                                <li class="nav-item">
                                    <a href="{{ route('admin.settings.general') }}"
                                        class="nav-link @yield('general')">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>{{ __('main.general_settings') }}</p>
                                    </a>
                                </li>
                            @endif
                            {{-- @if (Auth::user()->can('admin.settings.home.content')) --}}
                            <li class="nav-item">
                                <a href="{{ route('admin.settings.home.content') }}"
                                    class="nav-link @yield('home')">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>{{ __('main.home_page_content') }}</p>
                                </a>
                            </li>
                            {{-- @endif --}}
                            <li class="nav-item">
                                <a href="{{ route('admin.settings.language') }}" class="nav-link @yield('language')">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>{{ __('main.language') }}</p>
                                </a>
                            </li>
                            {{-- @if (Auth::user()->can('admin.settings.Smtp.mail')) --}}
                            <li class="nav-item">
                                <a href="{{ route('admin.settings.Smtp.mail') }}"
                                    class="nav-link @yield('smtp')">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>{{ __('main.test_mail') }}</p>
                                </a>
                            </li>
                            {{-- @endif --}}
                            {{-- <li class="nav-item">
                            <a href="{{ route('admin.settings.Currency.index') }}" class="nav-link @yield('currency')">
                                <i class="fas fa-dollar-sign nav-icon"></i>
                                <p>Currency</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.settings.MobileApp.index') }}"
                                class="nav-link @yield('mobile_app')">
                                <i class="fas fa-mobile nav-icon"></i>
                                <p>Mobile App Config</p>
                            </a>
                        </li> --}}

                        </ul>
                    </li>
                @endif
            </ul>
        </nav>
    </div>
</aside>
