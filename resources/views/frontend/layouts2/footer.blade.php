{{-- footer start --}}
<div class="footer_section pt-3 pb-3 @if (Auth::user() && count(Auth::user()->card) == 0) fixed-bottom @endif">
    <div class="container">
        <div class="row d-flex justify-content-center">
            <div class="col-xl-9">
                @if (Auth::user() && count(Auth::user()->card) == 0)
                    <div class="copyright text-center pt-1">
                        <p class="m-0">Copyright © 2021-{{ date('Y') }} {{ $setting->site_name }}. All rights
                            reserved</p>
                        <p class="m-0">{{ $setting->copyright_text }}</p>
                    </div>
                @else
                    <div class="row gy-4 gy-lg-0 row-cols-2 row-cols-md-3 row-cols-lg-5">
                        <div class="col">
                            <div class="footer_widget">
                                <h3>{{ $setting->site_name ?? '' }}</h3>
                            </div>
                            <div class="footer_links">
                                <ul>
                                    <li><a href="{{ route('frontend.pricing') }}">Pricing</a></li>
                                    <li><a href="{{ route('frontend.blogs') }}">Blog</a></li>
                                    <li><a href="{{ route('frontend.faq') }}">FAQ</a></li>
                                    <li><a href="{{ route('frontend.help.center') }}">Help Center</a></li>
                                    <li><a href="{{ route('login') }}">Profile Login</a></li>
                                    <li><a href="{{ route('frontend.shop') }}">Shop</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col">
                            <div class="footer_widget">
                                <h3>Explore</h3>
                            </div>
                            <div class="footer_links">
                                <ul>
                                    <li><a href="{{ route('frontend.digital-business-cards') }}">Digital Business
                                            Cards</a></li>
                                    <li><a href="{{ route('frontend.sharing-business-card') }}">Sharing Business
                                            Card</a></li>
                                    <li><a href="{{ route('frontend.NFC-business-cards') }}">NFC Business Cards</a>
                                    </li>
                                    <li><a href="{{ route('frontend.email-signature') }}">Email Signature</a></li>
                                    <li><a href="{{ route('frontend.business-contact-manager') }}">Contact Manager</a>
                                    </li>
                                    <li><a href="{{ route('frontend.business-card-scanner') }}">Business Card
                                            Scanner</a></li>


                                </ul>
                            </div>
                        </div>
                        <div class="col">
                            <div class="footer_widget">
                                <h3>Company</h3>
                            </div>
                            <div class="footer_links">
                                <ul>
                                    <li><a href="{{ route('frontend.about') }}">About Us</a></li>
                                    <li><a href="#">Press</a></li>
                                    <li><a href="#">Careers</a></li>
                                    <li><a href="{{ route('frontend.contact') }}">Contact Us</a></li>
                                    <li><a href="{{ route('frontend.trust-report') }}">Trust Report</a></li>
                                    <li><a href="{{ route('frontend.privacy-policy') }}">Privacy Policy</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col">
                            <div class="footer_widget">
                                <h3>Legal</h3>
                            </div>
                            <div class="footer_links">
                                <ul>
                                    <li><a href="{{ route('frontend.privacy-notice') }}">Privacy Notice</a></li>
                                    <li><a href="{{ route('frontend.terms-condition') }}">Terms of Service</a></li>
                                    <li><a href="{{ route('frontend.data-privacy-addendum') }}">Data Privacy
                                            Addendum</a></li>
                                    <li><a href="{{ route('frontend.refund-policy') }}">Refund Policy</a></li>
                                    <li><a href="{{ route('frontend.shipping-policy') }}">Shipping Policy</a></li>
                                    <li><a href="#">Contact Information</a></li>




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

                    <div class="copyright text-center border-top pt-4 mt-4">
                        <p class="m-0">Copyright © 2021-{{ date('Y') }} {{ $setting->site_name }}. All rights
                            reserved</p>
                        <p class="m-0">{{ $setting->copyright_text }}</p>
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>
