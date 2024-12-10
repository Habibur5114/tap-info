<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <div class="text-center bg-white py-1" style="border-bottom: 1px solid #dee2e6;">
        <a href="{{ route('admin.dashboard') }}">
            <img src="{{ getLogo($setting->admin_logo) }}" width="150" alt="{{ $setting->site_name }}"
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
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-house-plus"><path d="M13.22 2.416a2 2 0 0 0-2.511.057l-7 5.999A2 2 0 0 0 3 10v9a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7.354"/><path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/><path d="M15 6h6"/><path d="M18 3v6"/></svg>
                        <p>{{ __('main.dashboard') }}</p>
                    </a>
                </li>
                @if (Auth::user()->can('admin.customer.index'))
                    <li class="nav-item">
                        <a href="{{ route('admin.customer.index') }}" class="nav-link @yield('customer')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-users"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                            <p>{{ __('main.customers') }}</p>
                        </a>
                    </li>
                @endif

                @if (Auth::user()->can('admin.card.index'))
                    <li class="nav-item">
                        <a href="{{ route('admin.card.index') }}" class="nav-link @yield('card')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-id-card"><path d="M16 10h2"/><path d="M16 14h2"/><path d="M6.17 15a3 3 0 0 1 5.66 0"/><circle cx="9" cy="11" r="2"/><rect x="2" y="5" width="20" height="14" rx="2"/></svg>
                            <p>{{ __('main.card') }}</p>
                        </a>
                    </li>
                @endif
                @if (Auth::user()->can('admin.plan.index'))
                    <li class="nav-item">
                        <a href="{{ route('admin.plan.index') }}" class="nav-link @yield('plan')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-badge-dollar-sign"><path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 18V6"/></svg>
                            <p>{{ __('main.plan') }}</p>
                        </a>
                    </li>
                @endif
                @if (Auth::user()->can('admin.transaction.view'))
                    <li class="nav-item">
                        <a href="{{ route('admin.transaction.index') }}" class="nav-link @yield('transaction')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-dollar-sign"><line x1="12" x2="12" y1="2" y2="22"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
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
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-pen-line"><path d="m18 5-2.414-2.414A2 2 0 0 0 14.172 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2"/><path d="M21.378 12.626a1 1 0 0 0-3.004-3.004l-4.01 4.012a2 2 0 0 0-.506.854l-.837 2.87a.5.5 0 0 0 .62.62l2.87-.837a2 2 0 0 0 .854-.506z"/><path d="M8 18h1"/></svg>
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
                                    <a href="{{ route('admin.blog-post.index') }}" class="nav-link  @yield('blog-post')">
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
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-square-user"><rect width="18" height="18" x="3" y="3" rx="2"/><circle cx="12" cy="10" r="3"/><path d="M7 21v-2a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v2"/></svg>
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
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shopping-bag"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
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
                            <i class="fas fa-shopping-cart nav-icon"></i>
                            <p>{{ __('main.orders') }}</p>
                        </a>
                    </li>
                @endif


                <li class="nav-item @yield('backgroundDropdown')">
                    <a href="#" class="nav-link">
                        <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-images nav-icon">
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
                            <i class="nav-icon fa fa-question"></i>
                            {{-- <i class="nav-icon fa fa-file-pen"></i> --}}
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
                        <a href="{{ route('admin.plan.index') }}" class="nav-link @yield('plan')">
                            <i class="nav-icon fas fa-cubes"></i>
                            <p>{{ __('main.plan') }}</p>
                        </a>
                    </li>
                @endif

                @if (Auth::user()->can('admin.cpage.index'))
                    <li class="nav-item">
                        <a href="{{ route('admin.cpage.index') }}" class="nav-link  @yield('cpage')">
                            <i class="nav-icon fa-regular fa-file-lines"></i>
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

                {{-- @if (Auth::user()->can('admin.brand.index')) --}}
                <li class="nav-item">
                    <a href="{{ route('admin.slider.index') }}" class="nav-link  @yield('slider')">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round"
                            class="icon icon-tabler icons-tabler-outline icon-tabler-slideshow">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M15 6l.01 0" />
                            <path d="M3 3m0 3a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v8a3 3 0 0 1 -3 3h-12a3 3 0 0 1 -3 -3z" />
                            <path d="M3 13l4 -4a3 5 0 0 1 3 0l4 4" />
                            <path d="M13 12l2 -2a3 5 0 0 1 3 0l3 3" />
                            <path d="M8 21l.01 0" />
                            <path d="M12 21l.01 0" />
                            <path d="M16 21l.01 0" />
                        </svg>
                        {{ __('main.sliders') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.brand.index') }}" class="nav-link  @yield('brand')">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-sitemap">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M3 15m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v2a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                            <path d="M15 15m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v2a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                            <path d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v2a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                            <path d="M6 15v-1a2 2 0 0 1 2 -2h8a2 2 0 0 1 2 2v1" />
                            <path d="M12 9l0 3" />
                        </svg>
                        {{ __('main.partners') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.customer-review.index') }}" class="nav-link @yield('testimonial')"
                        title="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round"
                            class="icon icon-tabler icons-tabler-outline icon-tabler-message-plus">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M8 9h8" />
                            <path d="M8 13h6" />
                            <path
                                d="M12.01 18.594l-4.01 2.406v-3h-2a3 3 0 0 1 -3 -3v-8a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v5.5" />
                            <path d="M16 19h6" />
                            <path d="M19 16v6" />
                        </svg>
                        {{ __('main.customer_reviews') }}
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
                        <i class="fa-solid fa-user-shield"></i>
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
                            <i class="nav-icon fa fa-gear"></i>
                            <p>{{ __('main.settings') }}<i class="fas fa-angle-left right"></i></p>
                        </a>

                        <ul class="nav nav-treeview @yield('settings_menu')">
                            @if (Auth::user()->can('admin.settings.general'))
                                <li class="nav-item">
                                    <a href="{{ route('admin.settings.general') }}"
                                        class="nav-link @yield('general')">
                                        <i class="fa fa-circle"></i>
                                        <p>{{ __('main.general_settings') }}</p>
                                    </a>
                                </li>
                            @endif
                            {{-- @if (Auth::user()->can('admin.settings.home.content')) --}}
                            <li class="nav-item">
                                <a href="{{ route('admin.settings.home.content') }}"
                                    class="nav-link @yield('home')">
                                    <i class="fa fa-circle"></i>
                                    <p>{{ __('main.home_page_content') }}</p>
                                </a>
                            </li>
                            {{-- @endif --}}
                            <li class="nav-item">
                                <a href="{{ route('admin.settings.language') }}" class="nav-link @yield('language')">
                                    <i class="fa-solid fa-globe"></i>
                                    <p>{{ __('main.language') }}</p>
                                </a>
                            </li>
                            @if (Auth::user()->can('admin.settings.Smtp.mail'))
                                <li class="nav-item">
                                    <a href="{{ route('admin.settings.Smtp.mail') }}"
                                        class="nav-link @yield('smtp')">
                                        <i class="fa fa-circle"></i>
                                        <p>{{ __('main.test_mail') }}</p>
                                    </a>
                                </li>
                            @endif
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
