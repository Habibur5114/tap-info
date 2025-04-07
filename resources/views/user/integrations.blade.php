@extends('user.layouts.app')

@section('title')
    {{ $title ?? 'Taponlink' }}
@endsection
@section('setting', 'active')
@section('integrations', 'active')

@push('style')
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('main.integrations') }}</li>
@endsection

@section('content')
    <!-- ======================= Setting start  ============================ -->
    <div class="content">
        <div class="container-fluid pt-3">
            <div class="row">
                <div class="col-xl-3">
                    @include('user.setting_sidebar')
                </div>
                <div class="col-xl-9">
                    <div class="row">
                        <div class="col-xl-6">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">{{ __('main.integrations') }}</h4>
                                </div>
                                <div class="card-body">
                                    <div
                                        class="intergration_wrap border-bottom mb-4 border-light border-light-subtle mb-2 pb-2">
                                        <div class="d-sm-flex align-items-center justify-content-between pb-2">
                                            <div class="d-flex align-items-center mb-4 mb-sm-0">
                                                <div class="logo mr-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48"
                                                        width="35" height="35">
                                                        <path fill="#fbc02d"
                                                            d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12 s5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24s8.955,20,20,20 s20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z" />
                                                        <path fill="#e53935"
                                                            d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039 l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z" />
                                                        <path fill="#4caf50"
                                                            d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36 c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z" />
                                                        <path fill="#1565c0"
                                                            d="M43.611,20.083L43.595,20L42,20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571 c0.001-0.001,0.002-0.001,0.003-0.002l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.35,43.611,20.083z" />
                                                    </svg>
                                                </div>
                                                <div class="">
                                                    <h4>Google
                                                        <sup class="text-sm bg-light rounded-pill px-2 text-primary py-1"
                                                            style="background:rgb(143, 96, 222)">
                                                            Pro
                                                        </sup>
                                                        
                                                    </h4>
                                                    <p>{{__('main.sync_your_contacts_with_your_google_account')}}</p>
                                                    @if(!empty(auth()->user()->google_access_token))
                                                    <div>
                                                        <a href="{{route('google.contact.sync')}}" class="d-flex align-items-center">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"><path fill="currentColor" d="M4 20v-2h2.75l-.4-.35q-1.3-1.15-1.825-2.625T4 12.05q0-2.775 1.662-4.938T10 4.25v2.1Q8.2 7 7.1 8.563T6 12.05q0 1.125.425 2.188T7.75 16.2l.25.25V14h2v6zm10-.25v-2.1q1.8-.65 2.9-2.212T18 11.95q0-1.125-.425-2.187T16.25 7.8L16 7.55V10h-2V4h6v2h-2.75l.4.35q1.225 1.225 1.788 2.663T20 11.95q0 2.775-1.662 4.938T14 19.75"/></svg>
                                                            <span>Sync contacts</span>
                                                        </a>
                                                    </div>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="">
                                                {{-- onclick="showComingSoon(event)" --}}
                                                @if(!empty(auth()->user()->google_access_token))
                                                    <a href="" style="pointer-events: none;" aria-disabled="true"
                                                        class="btn btn-light rounded-pill text-sm px-3">{{__('main.connected')}}</a>
                                                @else
                                                    <a href="{{route('google.contact.connect')}}" 
                                                        class="btn btn-light rounded-pill text-sm px-3">{{__('main.connect')}}</a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div
                                        class="intergration_wrap border-bottom mb-4 border-light border-light-subtle mb-2 pb-2">
                                        <div class="d-sm-flex align-items-center justify-content-between pb-2">
                                            <div class="d-flex align-items-center mb-4 mb-sm-0">
                                                <div class="logo mr-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48"
                                                        width="35" height="35">
                                                        <path fill="#039be5"
                                                            d="M44,8.5v9.257c0,0.796-0.316,1.559-0.879,2.121L21.879,41.121C21.316,41.684,20.553,42,19.757,42 H10.5C9.119,42,8,40.881,8,39.5v-9.257c0-0.796,0.316-1.559,0.879-2.121L30.121,6.879C30.684,6.316,31.447,6,32.243,6H41.5 C42.881,6,44,7.119,44,8.5z" />
                                                        <path fill="#1976d2"
                                                            d="M44,30.24v9.26c0,1.381-1.119,2.5-2.5,2.5h-9.26c-0.794,0-1.555-0.315-2.117-0.877L26,37v-8 c0-2.761,2.239-5,5-5h8l4.123,4.123C43.685,28.685,44,29.446,44,30.24z" />
                                                        <path fill="#4dd0e1"
                                                            d="M8,17.76V8.5C8,7.119,9.119,6,10.5,6h9.26c0.794,0,1.555,0.315,2.117,0.877L26,11v8 c0,2.761-2.239,5-5,5h-8l-4.123-4.123C8.315,19.315,8,18.554,8,17.76z" />
                                                        <path fill="#1976d2"
                                                            d="M22.319,34H5.681C4.753,34,4,33.247,4,32.319V15.681C4,14.753,4.753,14,5.681,14h16.638 C23.247,14,24,14.753,24,15.681v16.638C24,33.247,23.247,34,22.319,34z" />
                                                        <path fill="#fff"
                                                            d="M17.276,20.625h-4.317v2.524H17v1.618h-4.041v2.622h4.547V29H11V19h6.276L17.276,20.625z" />
                                                    </svg>
                                                </div>
                                                <div class="">
                                                    <h4>Exchange
                                                        <sup class="text-sm bg-light rounded-pill px-2 text-primary py-1"
                                                            style="background:rgb(143, 96, 222)">
                                                            Pro
                                                        </sup>
                                                    </h4>
                                                    <p>{{__('main.sync_your_contacts_with_your_exchange_account')}}</p>
                                                </div>
                                            </div>
                                            <div class="">
                                                <a href="#" onclick="showComingSoon(event)"
                                                    class="btn btn-light rounded-pill text-sm px-3">{{__('main.connect')}}</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="intergration_wrap border-bottom border-light border-light-subtle mb-2 pb-2">
                                        <div class="d-sm-flex align-items-center justify-content-between pb-2">
                                            <div class="d-flex align-items-center mb-4 mb-sm-0">
                                                <div class="logo mr-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35"
                                                        preserveAspectRatio="xMidYMid" viewBox="0 0 256 256" id="zapier">
                                                        <path fill="#FF4A00"
                                                            d="M159.999 128.056a76.55 76.55 0 0 1-4.915 27.024 76.745 76.745 0 0 1-27.032 4.923h-.108c-9.508-.012-18.618-1.75-27.024-4.919A76.557 76.557 0 0 1 96 128.056v-.112a76.598 76.598 0 0 1 4.91-27.02A76.492 76.492 0 0 1 127.945 96h.108a76.475 76.475 0 0 1 27.032 4.923 76.51 76.51 0 0 1 4.915 27.02v.112zm94.223-21.389h-74.716l52.829-52.833a128.518 128.518 0 0 0-13.828-16.349v-.004a129 129 0 0 0-16.345-13.816l-52.833 52.833V1.782A128.606 128.606 0 0 0 128.064 0h-.132c-7.248.004-14.347.62-21.265 1.782v74.716L53.834 23.665A127.82 127.82 0 0 0 37.497 37.49l-.028.02A128.803 128.803 0 0 0 23.66 53.834l52.837 52.833H1.782S0 120.7 0 127.956v.088c0 7.256.615 14.367 1.782 21.289h74.716l-52.837 52.833a128.91 128.91 0 0 0 30.173 30.173l52.833-52.837v74.72a129.3 129.3 0 0 0 21.24 1.778h.181a129.15 129.15 0 0 0 21.24-1.778v-74.72l52.838 52.837a128.994 128.994 0 0 0 16.341-13.82l.012-.012a129.245 129.245 0 0 0 13.816-16.341l-52.837-52.833h74.724c1.163-6.91 1.77-14 1.778-21.24v-.186c-.008-7.24-.615-14.33-1.778-21.24z" />
                                                    </svg>
                                                </div>
                                                <div class="">
                                                    <h4>Zapier
                                                        <sup class="text-sm bg-light rounded-pill px-2 text-primary py-1"
                                                            style="background:rgb(143, 96, 222)">
                                                            Pro
                                                        </sup>
                                                    </h4>
                                                    <p>{{__('main.sync_your_contacts_with_your_zapier_account')}}</p>
                                                </div>
                                            </div>
                                            <div class="">
                                                <a href="#" onclick="showComingSoon(event)"
                                                    class="btn btn-light rounded-pill text-sm px-3">{{__('main.connect')}}</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="card unlock_card">
                                <div class="card-body">
                                    <img src="{{ asset('assets/images/integrations.png') }}" class="w-100 mb-3"
                                        alt="">
                                    <h5>{{ __('main.Unlock Integrations with Taponlink Professional') }}</h5>
                                    <p>{{ __('main.Unlock the full potential of Taponlink with our premium plans! Enjoy advanced features like custom QR codes, NFC integration, enhanced analytics, and professional branding. Take your networking to the next level—upgrade now and leave a lasting impression!') }}</p>
                                    <a href="{{ route('user.allPlan') }}"
                                        class="btn btn-primary px-5 py-3 rounded-pill text-sm">{{ __('main.upgrade_to_professional') }}</a>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ======================= Setting end  ============================ -->
@endsection

@push('script')
    <script>
        function showComingSoon(event) {
            event.preventDefault();
            Swal.fire({
                icon: 'info',
                title: 'Coming Soon!',
                text: 'This feature will be available shortly.',
                confirmButtonText: 'Got it'
            });
        }
    </script>
@endpush
