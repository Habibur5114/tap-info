@if (!request()->routeIs('login') && !request()->routeIs('register') && !request()->is('password/reset*'))
<!-- ======================= hero start  ============================ -->
@php
    $homeContent = DB::table('home_page_contents')->first();
    $localLanguage = Session::get('languageName');
@endphp
    <div class="hero-section pt-60 pb-60">
        <div class="container">
            <div class="hero-content text-center">
                <h4 class="mb-4">
                    <h2 class="title mb-4">
                        @if ($localLanguage == 'en')
                           {{$homeContent->col19_en}}
                        @else
                            {{$homeContent->col19_gr}}
                        @endif
                    </h2>
                </h4>
                {{-- <h4 class="mb-4">{{__('messages.footer.ready_to_dive')}}.</h4> --}}
                <a href="{{route('login')}}" class="btn btn-primary">{{__('messages.footer.start_now')}}</a>
            </div>
        </div>
    </div>
<!-- ======================= hero end  ============================ -->
@endif
<!-- ======================= footer start ============================ -->
    <footer class="footer-section">
        <div class="container">
            <div class="d-sm-flex align-items-center justify-content-between text-center text-sm-start">
                <div class="copyright mb-3 mb-sm-0">
                    <p class="m-0">© 2024 Venmeo.de {{__('messages.footer.rights_reserved')}}.</p>
                </div>
                <div class="">
                    <div class="footer-link">
                        <ul>
                            @if(checkCustomPage('privacy-policy'))
                            <li class="me-3"><a href="{{route('frontend.privacy-policy')}}">{{__('messages.footer.privacy_policy')}}</a></li>
                            @endif
                            @if(checkCustomPage('terms-and-conditions'))
                            <li><a href="{{route('frontend.terms-condition')}}">{{__('messages.footer.terms_conditions')}}</a></li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </footer>
<!-- ======================= footer end ============================ -->
