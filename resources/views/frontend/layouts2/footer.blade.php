{{-- footer start --}}
<div class="footer_section pb-3 @if (Auth::user() && count(Auth::user()->card) == 0) pt-3 @else pt-5 @endif">
    <div class="container">
        <div class="row d-flex justify-content-center">
            <div class="col-xl-10">
                {{-- @if (Auth::user() && count(Auth::user()->card) == 0)
                    <div class="copyright text-center pt-1">
                        <p class="m-0">Copyright © 2021-{{ date('Y') }} {{ $setting->site_name }}. All rights
                            reserved</p>
                        <p class="m-0">{{ $setting->copyright_text }}</p>
                    </div>
                @else --}}
                    <div class="row gy-4 gy-lg-0 row-cols-2 row-cols-md-3 row-cols-lg-5">
                        <div class="col">
                            <div class="footer_widget mb-4">
                                <h3>{{ $setting->site_name ?? '' }}</h3>
                            </div>
                            <div class="footer_links">
                                <ul>
                                    <li><a href="{{ route('frontend.pricing') }}">{{ __('main.pricing') }}</a></li>
                                    <li><a href="{{ route('frontend.blogs') }}">{{ __('main.blog') }}</a></li>
                                    <li><a href="{{ route('frontend.faq') }}">{{ __('main.faq') }}</a></li>
                                    <li><a href="{{ route('frontend.help.center') }}">{{ __('main.help_center') }}</a>
                                    </li>
                                    <li><a href="{{ route('login') }}">{{ __('main.Profile_Login') }}</a></li>
                                    <li><a href="{{ route('frontend.shop') }}">{{ __('main.shop') }}</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col">
                            <div class="footer_widget mb-4">
                                <h3>{{ __('main.Explore') }}</h3>
                            </div>
                            <div class="footer_links">
                                <ul>
                                    <li><a
                                            href="{{ route('frontend.digital-business-cards') }}">{{ __('main.digital_business_cards') }}</a>
                                    </li>
                                    <li><a
                                            href="{{ route('frontend.sharing-business-card') }}">{{ __('main.sharing_business_card') }}</a>
                                    </li>
                                    <li><a
                                            href="{{ route('frontend.NFC-business-cards') }}">{{ __('main.nFC_business_cards') }}</a>
                                    </li>
                                    <li><a
                                            href="{{ route('frontend.email-signature') }}">{{ __('main.email_signature') }}</a>
                                    </li>
                                    <li><a
                                            href="{{ route('frontend.business-contact-manager') }}">{{ __('main.Contact_Manager') }}</a>
                                    </li>
                                    <li><a
                                            href="{{ route('frontend.business-card-scanner') }}">{{ __('main.business_card_scanner') }}</a>
                                    </li>


                                </ul>
                            </div>
                        </div>
                        <div class="col">
                            <div class="footer_widget mb-4">
                                <h3>{{ __('main.company') }}</h3>
                            </div>
                            <div class="footer_links">
                                <ul>
                                    <li><a href="{{ route('frontend.about') }}">{{ __('main.aboutus') }}</a></li>
                                    <li><a href="{{ route('frontend.press') }}">{{ __('main.Press') }}</a></li>
                                    <li><a href="{{ route('frontend.careers') }}">{{ __('main.Careers') }}</a></li>
                                    <li><a href="{{ route('frontend.contact') }}">{{ __('main.contactus') }}</a></li>
                                    <li><a
                                            href="{{ route('frontend.trust-report') }}">{{ __('main.Trust_Report') }}</a>
                                    </li>
                                    <li><a
                                            href="{{ route('frontend.privacy-policy') }}">{{ __('main.Privacy_Policy') }}</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="col">
                            <div class="footer_widget mb-4">
                                <h3>{{ __('main.Legal') }}</h3>
                            </div>
                            <div class="footer_links">
                                <ul>
                                    <li><a
                                            href="{{ route('frontend.privacy-notice') }}">{{ __('main.Privacy_Notice') }}</a>
                                    </li>
                                    <li><a
                                            href="{{ route('frontend.terms-condition') }}">{{ __('main.Terms_of_Service') }}</a>
                                    </li>
                                    <li><a
                                            href="{{ route('frontend.data-privacy-addendum') }}">{{ __('main.Data_Privacy_Addendum') }}</a>
                                    </li>
                                    <li><a
                                            href="{{ route('frontend.refund-policy') }}">{{ __('main.Refund_Policy') }}</a>
                                    </li>
                                    <li><a
                                            href="{{ route('frontend.shipping-policy') }}">{{ __('main.Shipping_Policy') }}</a>
                                    </li>
                                    {{-- <li><a href="#">Contact Information</a></li> --}}
                                </ul>
                            </div>
                        </div>
                        <div class="col">
                            <div class="social_icon">
                                <ul>
                                    @if ($setting->twitter_url)
                                        <li><a target="_blank" href="{{ $setting->twitter_url }}"><i
                                                    class="fab fa-x-twitter"></i></a></li>
                                    @endif
                                    @if ($setting->linkedin_url)
                                        <li><a target="_blank" href="{{ $setting->linkedin_url }}"><i
                                                    class="fab fa-linkedin"></i></a></li>
                                    @endif
                                    @if ($setting->facebook_url)
                                        <li><a target="_blank" href="{{ $setting->facebook_url }}"><i
                                                    class="fab fa-facebook"></i></a></li>
                                    @endif
                                    @if ($setting->youtube_url)
                                        <li><a target="_blank" href="{{ $setting->youtube_url }}"><i
                                                    class="fab fa-youtube"></i></a></li>
                                    @endif


                                </ul>
                            </div>
                            <div>
                                <address>
                                    {!! $setting->address !!}
                                </address>

                                <div>{{ $setting->support_email }}</div>
                            </div>

                        </div>
                    </div>

                    <div class="copyright text-center border-top border-dark pt-4 mt-4">
                        {{-- <p class="m-0">Copyright © 2021-{{ date('Y') }} {{ $setting->site_name }}. All rights
                            reserved</p> --}}
                        <p class="m-0">{{ $setting->copyright_text }}</p>
                    </div>
                {{-- @endif --}}

            </div>
        </div>
    </div>
</div>
