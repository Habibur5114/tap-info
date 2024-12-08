@extends('user.layouts.app')

@section('title')
    {{ $data['title'] ?? 'Taponlink' }}
@endsection
@section('card', 'active')

@push('style')
    <style>
        body{
            overflow: hidden;
        }
        .tooltip-inner {
            max-width: 300px;
            background: #2d3748;
            font-size: 15px;
        }

        .tooltip-arrow {
            border-top-color: #2d3748 !important;
            border-bottom-color: #2d3748 !important;
            border-left-color: #2d3748 !important;
            border-right-color: #2d3748 !important;
        }
    </style>
@endpush


@section('content')
    <div class="content p-0">
        <div class="container-fluid p-0">
            <div class="row no-gutters">
                {{-- --------------------- Card Preview---------------------- --}}
                <div class="col-lg-5 col-xl-3">

                </div>
                {{-- --------------------- Card Form---------------------- --}}
                <div class="col-lg-7 col-xl-9">
                    <div class="position-relative">
                        <div class="card_tabs bg-white shadow-sm pt-3">
                            <nav>
                                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                    <button class="nav-link active" id="nav-share-info-tab" data-toggle="tab"
                                        data-target="#nav-share-info" type="button" role="tab"
                                        aria-controls="nav-share-info" aria-selected="true">
                                        Share
                                    </button>
                                    <button class="nav-link" id="nav-setting-tab" data-toggle="tab"
                                        data-target="#nav-setting" type="button" role="tab" aria-controls="nav-setting"
                                        aria-selected="false">
                                        Settings
                                    </button>
                                    <div class="card_settings_btn">
                                        <button type="button" class="btn btn-outline-light">
                                            <img src="{{ asset('assets/images/icons/download.svg') }}" alt="Download">
                                        </button>
                                        <button type="button" class="btn btn-outline-light">
                                            <img src="{{ asset('assets/images/icons/duplicate.svg') }}" alt="Duplicate">
                                        </button>
                                        <button type="button" class="btn btn-outline-light">
                                            <img src="{{ asset('assets/images/icons/transfer.svg') }}" alt="Transfer">
                                        </button>
                                        <button type="button" class="btn btn-outline-light">
                                            <img src="{{ asset('assets/images/icons/virtual.svg') }}"
                                                alt="Virtual Background">
                                        </button>
                                        <button type="button" class="btn btn-outline-light">
                                            <img src="{{ asset('assets/images/icons/download.svg') }}"
                                                alt="Email Signature">
                                        </button>
                                        <a href="#" class="btn btn-primary">
                                            <img src="{{ asset('assets/images/icons/edit.svg') }}" alt="Edit">
                                            Edit
                                        </a>
                                    </div>
                                </div>
                            </nav>
                        </div>
                        <div class="card_create_form bg-white shadow-sm" style="padding-right: 0 !important;">
                            <div class="card_tabs">
                                <div class="tab-content" id="nav-tabContent">
                                    {{-- share --}}
                                    <div class="tab-pane fade show active p-4" id="nav-share-info" role="tabpanel"
                                        aria-labelledby="nav-share-info-tab">

                                        <div class="card_analytics mb-4">
                                            <div class="row">
                                                <div class="col-xl-8">
                                                    <div class="row">
                                                        <div class="col-sm-6 col-md-4 col-lg-6 col-xl-4 mb-3">
                                                            <div
                                                                class="analytics_card border card h-100 shadow-none border-light p-3 rounded">
                                                                <div
                                                                    class="d-flex align-items-center justify-content-between mb-2">
                                                                    <div class="name text-uppercase">Total Views</div>
                                                                    <div class="info_tooltip">
                                                                        <button type="button"
                                                                            class="border-0 bg-transparent"
                                                                            data-toggle="tooltip" data-placement="bottom"
                                                                            data-html="true"
                                                                            title="<strong>0 Total Views</strong><br>The total number of views received by the cards currently displayed.">
                                                                            <img src="{{ asset('assets/images/icons/info.svg') }}"
                                                                                alt="Info">
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                                <div class="number">0</div>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6 col-md-4 col-lg-6 col-xl-4 mb-3">
                                                            <div
                                                                class="analytics_card border card h-100 shadow-none border-light p-3 rounded">
                                                                <div
                                                                    class="d-flex align-items-center justify-content-between mb-2">
                                                                    <div class="name text-uppercase">Total Saved</div>
                                                                    <div class="info_tooltip">
                                                                        <button type="button"
                                                                            class="border-0 bg-transparent"
                                                                            data-toggle="tooltip" data-placement="bottom"
                                                                            data-html="true"
                                                                            title="<strong>0 Total Views</strong><br>The total number of saved received by the cards currently displayed.">
                                                                            <img src="{{ asset('assets/images/icons/info.svg') }}"
                                                                                alt="Info">
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                                <div class="number">0</div>
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-md-4 col-lg-12 col-xl-4 mb-3">
                                                            <div
                                                                class="analytics_card border card  h-100 shadow-none border-light p-3 rounded">
                                                                <div
                                                                    class="d-flex align-items-center justify-content-between mb-2">
                                                                    <div class="name text-uppercase">Total Contacts</div>
                                                                    <div class="info_tooltip">
                                                                        <button type="button"
                                                                            class="border-0 bg-transparent"
                                                                            data-toggle="tooltip" data-placement="bottom"
                                                                            data-html="true"
                                                                            title="<strong>0 Total Views</strong><br>The total number of contacts added by the cards currently displayed.">
                                                                            <img src="{{ asset('assets/images/icons/info.svg') }}"
                                                                                alt="Info">
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                                <div class="number">0</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xl-4 mb-3">
                                                    <div
                                                        class="analytics_card border card h-100 shadow-none border-light p-3 rounded">
                                                        <div class="grid_h">
                                                            <div class="name">View all analytics</div>
                                                            <a href="#"
                                                                class="view_all_analytics d-flex align-items-center">
                                                                <span>Go to Dashbaord</span>
                                                                <svg class="ml-2" viewBox="0 0 24 24" width="16"
                                                                    height="16" focusable="false"
                                                                    class="chakra-icon css-1j5r502">
                                                                    <path fill="currentColor"
                                                                        d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z">
                                                                    </path>
                                                                </svg>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="card_share_wrap mb-4">
                                            <div class="row d-flex align-items-center">
                                                <div class="col-md-6 col-lg-12 col-xl-6">
                                                    <div class="qr_code text-center">
                                                        <div
                                                            class="qr_code_preview mb-2 position-relative overflow-hidden">
                                                            <a href="#" class="stretched-link">
                                                                {!! QrCode::size(180)->generate(route('card.preview', $card->url_alias)) !!}
                                                            </a>
                                                        </div>
                                                        <p class="m-0">Scan or click to preview</p>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-lg-12 col-xl-6">
                                                    <div class="card_share text-center">
                                                        <h5 class="title mb-3">Share your card</h5>
                                                        <button type="button" class="btn btn-light"
                                                            style="max-width:200px;">
                                                            <svg viewBox="0 0 24 24" width="15" focusable="false"
                                                                class="chakra-icon css-onkibi" aria-hidden="true">
                                                                <path fill="currentColor"
                                                                    d="M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z">
                                                                </path>
                                                            </svg>
                                                            Copy Link
                                                        </button>
                                                        <div class="mt-4 mb-2">
                                                            <span class="divider">Or share by</span>
                                                        </div>
                                                        <button type="button" class="btn btn-light">
                                                            <svg viewBox="0 0 20 20" width="15" focusable="false"
                                                                class="chakra-icon css-onkibi" aria-hidden="true">
                                                                <path
                                                                    d="M8.66671 12.6667C8.66671 10.4601 10.46 8.66675 12.6667 8.66675C13.4 8.66675 14.08 8.86675 14.6667 9.20675V4.00008C14.6667 3.64646 14.5262 3.30732 14.2762 3.05727C14.0261 2.80722 13.687 2.66675 13.3334 2.66675H2.66671C1.92671 2.66675 1.33337 3.26008 1.33337 4.00008V12.0001C1.33337 12.3537 1.47385 12.6928 1.7239 12.9429C1.97395 13.1929 2.31309 13.3334 2.66671 13.3334H8.72671C8.69337 13.1134 8.66671 12.8934 8.66671 12.6667ZM2.66671 5.33341V4.00008L8.00004 7.33342L13.3334 4.00008V5.33341L8.00004 8.66675L2.66671 5.33341ZM13.3334 14.6667V13.3334H10.6667V12.0001H13.3334V10.6667L15.3334 12.6667L13.3334 14.6667Z"
                                                                    fill="currentColor"></path>
                                                            </svg>
                                                            Email
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="row">
                                            <div class="col-md-6 col-lg-12 col-xl-6">
                                                <div
                                                    class="analytics_card border card m-0 h-100 shadow-none border-light rounded">
                                                    <div class="row d-flex align-items-center">
                                                        <div class="col-sm-8">
                                                            <div class="p-3">
                                                                <div class="grid_h">
                                                                    <div class="name">
                                                                        <span>Your QR Code
                                                                        </span>
                                                                        <p>
                                                                            Have someone scan your QR Code from their phone!
                                                                            This works best with the Taponlink mobile app!
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                                <div class="">
                                                                    <a href="#" class="app_btn mr-2">
                                                                        <svg viewBox="0 0 24 24" width="12" focusable="false" class="chakra-icon css-onkibi" aria-hidden="true"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><path d="M15 3h6v6"></path><path d="M10 14L21 3"></path></g></svg>
                                                                        App Store
                                                                    </a>
                                                                    <a href="#" class="app_btn">
                                                                        <svg viewBox="0 0 24 24" width="12" focusable="false" class="chakra-icon css-onkibi" aria-hidden="true"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><path d="M15 3h6v6"></path><path d="M10 14L21 3"></path></g></svg>
                                                                        Play Store
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <div class="">
                                                                <img src="{{ asset('assets/app-promo.png') }}" class="img-fluid" alt="app-promo">
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="col-md-6 col-lg-12 col-xl-6">
                                                <div
                                                    class="analytics_card border card m-0 h-100 shadow-none border-light rounded">
                                                    <div class="row d-flex align-items-center">
                                                        <div class="col-sm-8">
                                                            <div class="p-3">
                                                                <div class="grid_h">
                                                                    <div class="name">
                                                                        <span>Your Brand Toolkit</span>
                                                                        <p>
                                                                            There are so many ways to leverage your card. Create an Email Signature or a Virtual Background!
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                                <div class="">
                                                                    <a href="#" class="app_btn mr-2">
                                                                        <svg viewBox="0 0 20 20" width="12" focusable="false" class="chakra-icon css-onkibi" aria-hidden="true"><path d="M16.0708 4H3.56342C2.70354 4 2.00782 4.70354 2.00782 5.56342L2 14.944C2 15.8038 2.70354 16.5074 3.56342 16.5074H16.0708C16.9307 16.5074 17.6342 15.8038 17.6342 14.944V5.56342C17.6342 4.70354 16.9307 4 16.0708 4ZM15.7581 7.32227L10.2314 10.7774C9.98127 10.9338 9.65295 10.9338 9.4028 10.7774L3.87611 7.32227C3.68068 7.1972 3.56342 6.98614 3.56342 6.75944C3.56342 6.23569 4.13407 5.92301 4.57965 6.19661L9.81711 9.47198L15.0546 6.19661C15.5001 5.92301 16.0708 6.23569 16.0708 6.75944C16.0708 6.98614 15.9535 7.1972 15.7581 7.32227Z" fill="currentColor"></path></svg>
                                                                       Email Signatures
                                                                    </a>
                                                                    <a href="#" class="app_btn">
                                                                        <svg viewBox="0 0 20 20" width="12" focusable="false" class="chakra-icon css-onkibi" aria-hidden="true"><path clip-rule="evenodd" d="M1.66675 3.33342C1.66675 2.41294 2.41294 1.66675 3.33341 1.66675H16.6667C17.5872 1.66675 18.3334 2.41294 18.3334 3.33341V16.6667C18.3334 17.5872 17.5872 18.3334 16.6667 18.3334H3.33342C2.41294 18.3334 1.66675 17.5872 1.66675 16.6667V3.33342ZM4.16675 13.3334V15.8334H8.75008L11.6667 12.5001L8.59473 9.08673C8.24361 8.69659 7.62359 8.7243 7.30866 9.1442L4.16675 13.3334ZM10.4167 15.8334H15.8334V13.7501L14.7801 12.4334C14.4588 12.0318 13.854 12.0142 13.5099 12.3965L10.4167 15.8334Z" fill="currentColor" fill-rule="evenodd"></path></svg>
                                                                        Virtual Backgrounds
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <div class="">
                                                                <img src="{{ asset('assets/brand-promo.png') }}" class="img-fluid" alt="brand-promo">
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    {{-- setting --}}
                                    <div class="tab-pane fade" id="nav-setting" role="tabpanel"
                                        aria-labelledby="nav-setting-tab">
                                        fdsf
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection

@push('script')
    <script>
        $(function() {
            $('[data-toggle="tooltip"]').tooltip()
        })
    </script>
@endpush
